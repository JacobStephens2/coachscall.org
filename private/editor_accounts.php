<?php

declare(strict_types=1);

require_once __DIR__ . '/atomic_write.php';

final class EditorAccounts
{
    public const MIN_PASSWORD_LENGTH = 8;

    public const OK = 'ok';
    public const INVALID_EMAIL = 'invalid_email';
    public const PASSWORD_TOO_SHORT = 'password_too_short';
    public const PASSWORD_MISMATCH = 'password_mismatch';
    public const EDITOR_EXISTS = 'editor_exists';
    public const SELF_REMOVAL = 'self_removal';
    public const EDITOR_MISSING = 'editor_missing';
    public const ONLY_EDITOR = 'only_editor';
    public const WRONG_PASSWORD = 'wrong_password';
    public const INVALID_LINK = 'invalid_link';
    public const SAVE_FAILED = 'save_failed';

    private const RESET_HOURS = 1;
    private const INVITE_DAYS = 3;

    private string $usersPath;
    private string $legacyPath;
    private string $resetPath;
    private string $invitesPath;

    public function __construct(string $dataDir = __DIR__ . '/data')
    {
        $this->usersPath = $dataDir . '/admin_users.php';
        $this->legacyPath = $dataDir . '/admin_credentials.php';
        $this->resetPath = $dataDir . '/reset.json';
        $this->invitesPath = $dataDir . '/invites.json';
    }

    /** @return list<string> Emails in their stored order. */
    public function editorEmails(): array
    {
        return array_keys($this->loadUsers());
    }

    public function verifyCredentials(string $email, string $password): ?string
    {
        $email = self::normalizeEmail($email);
        return self::passwordMatches($this->loadUsers(), $email, $password) ? $email : null;
    }

    /** @return array{email: string}|array{errors: list<string>} */
    public function setup(string $email, string $password, string $confirmation): array
    {
        $email = self::normalizeEmail($email);
        $errors = filter_var($email, FILTER_VALIDATE_EMAIL) ? [] : [self::INVALID_EMAIL];
        $errors = array_merge($errors, self::passwordErrors($password, $confirmation));
        if ($errors !== []) {
            return ['errors' => $errors];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $result = $this->updateAccounts(function (array &$users) use ($email, $hash): string {
            if ($users !== []) {
                return self::EDITOR_EXISTS;
            }
            $users[$email] = ['hash' => $hash, 'created' => time()];
            return self::OK;
        });
        if ($result === self::OK) {
            return ['email' => $email];
        }
        if ($result === self::SAVE_FAILED && $this->loadUsers() !== []) {
            $result = self::EDITOR_EXISTS;
        }
        return ['errors' => [$result]];
    }

    /** @return array{status: string, email: string} */
    public function remove(string $actorEmail, string $email): array
    {
        $actorEmail = self::normalizeEmail($actorEmail);
        $email = self::normalizeEmail($email);
        $status = self::removalError($this->readUsers(), $actorEmail, $email);
        if ($status === null) {
            // Invitation lock before the account lock, same as redemption, so acceptance cannot recreate a removed editor.
            $status = $this->withLock($this->invitesPath, function () use ($actorEmail, $email): string {
                $status = self::removalError($this->readUsers(), $actorEmail, $email);
                if ($status !== null) {
                    return $status;
                }
                if (!$this->deleteInvitations($email)) {
                    return self::SAVE_FAILED;
                }
                $status = $this->updateAccounts(function (array &$users) use ($actorEmail, $email): string {
                    $error = self::removalError($users, $actorEmail, $email);
                    if ($error !== null) {
                        return $error;
                    }
                    unset($users[$email]);
                    return self::OK;
                });
                if ($status === self::SAVE_FAILED) {
                    return self::removalError($this->readUsers(), $actorEmail, $email) ?? self::SAVE_FAILED;
                }
                return $status;
            });
            if ($status === null) {
                $status = self::removalError($this->readUsers(), $actorEmail, $email) ?? self::SAVE_FAILED;
            }
        }
        return ['status' => $status, 'email' => $email];
    }

    public function changePassword(
        string $email,
        string $currentPassword,
        string $newPassword,
        string $confirmation
    ): string {
        $email = self::normalizeEmail($email);
        if (!self::passwordMatches($this->readUsers(), $email, $currentPassword)) {
            return self::WRONG_PASSWORD;
        }
        $errors = self::passwordErrors($newPassword, $confirmation);
        if ($errors !== []) {
            return $errors[0];
        }

        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $status = $this->updateAccounts(function (array &$users) use ($email, $currentPassword, $hash): string {
            if (!self::passwordMatches($users, $email, $currentPassword)) {
                return self::WRONG_PASSWORD;
            }
            $users[$email]['hash'] = $hash;
            return self::OK;
        });
        if ($status === self::SAVE_FAILED && !self::passwordMatches($this->readUsers(), $email, $currentPassword)) {
            return self::WRONG_PASSWORD;
        }
        return $status;
    }

    /** @return array{email: string, token: string, hours: int}|null */
    public function requestReset(string $email): ?array
    {
        $email = self::normalizeEmail($email);
        if (!isset($this->readUsers()[$email])) {
            return null;
        }
        $token = $this->createLink($this->resetPath, [
            'email' => $email,
            'expires' => time() + self::RESET_HOURS * 3600,
        ]);
        return ['email' => $email, 'token' => $token, 'hours' => self::RESET_HOURS];
    }

    public function hasResetLink(string $token): bool
    {
        return $this->readLink($this->resetPath, $token) !== null;
    }

    public function redeemReset(string $token, string $password, string $confirmation): string
    {
        $entry = $this->readLink($this->resetPath, $token);
        if ($entry === null) {
            return self::INVALID_LINK;
        }
        $errors = self::passwordErrors($password, $confirmation);
        if ($errors !== []) {
            return $errors[0];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $status = $this->redeemLink($this->resetPath, $token, function (array &$users, array $link) use ($hash): string {
            $email = self::normalizeEmail((string)($link['email'] ?? ''));
            if ($email === '' || !isset($users[$email])) {
                return self::INVALID_LINK;
            }
            if (!is_array($users[$email])) {
                return self::SAVE_FAILED;
            }
            $users[$email]['hash'] = $hash;
            return self::OK;
        });
        if ($status === self::SAVE_FAILED) {
            $email = self::normalizeEmail((string)($entry['email'] ?? ''));
            if (!$this->hasResetLink($token) || !isset($this->readUsers()[$email])) {
                return self::INVALID_LINK;
            }
        }
        return $status;
    }

    /** @return array{status: string, email?: string, token?: string, days?: int} */
    public function createInvitation(string $actorEmail, string $email): array
    {
        $email = self::normalizeEmail($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['status' => self::INVALID_EMAIL];
        }
        if (isset($this->readUsers()[$email])) {
            return ['status' => self::EDITOR_EXISTS, 'email' => $email];
        }
        $token = $this->createLink($this->invitesPath, [
            'email' => $email,
            'expires' => time() + self::INVITE_DAYS * 86400,
            'by' => $actorEmail,
        ]);
        return ['status' => self::OK, 'email' => $email, 'token' => $token, 'days' => self::INVITE_DAYS];
    }

    public function invitedEmail(string $token): ?string
    {
        $entry = $this->readLink($this->invitesPath, $token);
        return $entry === null ? null : (string)($entry['email'] ?? '');
    }

    /** @return array{status: string, email?: string} */
    public function acceptInvitation(string $token, string $password, string $confirmation): array
    {
        if ($this->invitedEmail($token) === null) {
            return ['status' => self::INVALID_LINK];
        }
        $errors = self::passwordErrors($password, $confirmation);
        if ($errors !== []) {
            return ['status' => $errors[0]];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $email = null;
        $status = $this->redeemLink($this->invitesPath, $token, function (array &$users, array $entry) use ($hash, &$email): string {
            $email = self::normalizeEmail((string)($entry['email'] ?? ''));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return self::SAVE_FAILED;
            }
            if (isset($users[$email])) {
                return self::EDITOR_EXISTS;
            }
            $users[$email] = ['hash' => $hash, 'created' => time()];
            return self::OK;
        }, deleteEveryLinkForEmail: true);
        if ($status === self::EDITOR_EXISTS) {
            return ['status' => self::EDITOR_EXISTS];
        }
        return $status === self::OK
            ? ['status' => self::OK, 'email' => $email]
            : ['status' => self::SAVE_FAILED];
    }

    private static function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    /** @return list<string> */
    private static function passwordErrors(string $password, string $confirmation): array
    {
        $errors = [];
        if (strlen($password) < self::MIN_PASSWORD_LENGTH) {
            $errors[] = self::PASSWORD_TOO_SHORT;
        }
        if ($password !== $confirmation) {
            $errors[] = self::PASSWORD_MISMATCH;
        }
        return $errors;
    }

    private static function passwordMatches(array $users, string $email, string $password): bool
    {
        $hash = $users[$email]['hash'] ?? null;
        return is_string($hash) && password_verify($password, $hash);
    }

    private static function removalError(array $users, string $actorEmail, string $email): ?string
    {
        if ($email === $actorEmail) {
            return self::SELF_REMOVAL;
        }
        if (!isset($users[$email])) {
            return self::EDITOR_MISSING;
        }
        return count($users) <= 1 ? self::ONLY_EDITOR : null;
    }

    /** Load accounts, persisting a legacy single-editor file once. */
    private function loadUsers(): array
    {
        clearstatcache(true, $this->usersPath);
        if (is_readable($this->usersPath)) {
            return $this->readUsers();
        }
        clearstatcache(true, $this->legacyPath);
        if (!is_readable($this->legacyPath)) {
            return [];
        }
        $loaded = $this->withLock($this->usersPath, function (): array {
            clearstatcache(true, $this->usersPath);
            if (is_readable($this->usersPath)) {
                return $this->readUsers();
            }
            $users = $this->readUsers();
            if ($users !== []) {
                $this->saveUsers($users);
            }
            return $users;
        });
        return is_array($loaded) ? $loaded : $this->readUsers();
    }

    /** Read the account map without performing migration. */
    private function readUsers(): array
    {
        clearstatcache(true, $this->usersPath);
        if (is_readable($this->usersPath)) {
            $users = self::freshInclude($this->usersPath);
            if (is_array($users)) {
                return $users;
            }
        }
        clearstatcache(true, $this->legacyPath);
        if (is_readable($this->legacyPath)) {
            $legacy = self::freshInclude($this->legacyPath);
            if (is_array($legacy) && isset($legacy['email'], $legacy['hash'])) {
                return [strtolower((string)$legacy['email']) => ['hash' => $legacy['hash'], 'created' => time()]];
            }
        }
        return [];
    }

    private static function freshInclude(string $path): mixed
    {
        clearstatcache(true, $path);
        if (function_exists('opcache_invalidate')) {
            @opcache_invalidate($path, true);
        }
        return include $path;
    }

    private function saveUsers(array $users): bool
    {
        $php = "<?php\n// Content-editor accounts. Not committed to git.\n"
             . 'return ' . var_export($users, true) . ";\n";
        return atomic_write($this->usersPath, $php);
    }

    /** The change receives the fresh account map by reference and returns its outcome. */
    private function updateAccounts(callable $change): string
    {
        $result = $this->withLock($this->usersPath, function () use ($change): string {
            $users = $this->readUsers();
            $result = $change($users);
            if ($result === self::OK && !$this->saveUsers($users)) {
                return self::SAVE_FAILED;
            }
            return $result;
        });
        return $result ?? self::SAVE_FAILED;
    }

    /** Eligible requests return delivery data even if the token cannot be stored. */
    private function createLink(string $path, array $entry): string
    {
        $token = bin2hex(random_bytes(32));
        $this->withLock($path, function () use ($path, $token, $entry): void {
            $links = $this->readLinks($path) ?? [];
            $now = time();
            foreach ($links as $key => $link) {
                if (!is_array($link) || ($link['expires'] ?? 0) < $now) {
                    unset($links[$key]);
                }
            }
            $links[hash('sha256', $token)] = $entry;
            $this->saveLinks($path, $links);
        });
        return $token;
    }

    private function readLink(string $path, string $token): ?array
    {
        return $token === '' ? null : self::liveLink($this->readLinks($path), hash('sha256', $token));
    }

    private static function liveLink(?array $links, string $key): ?array
    {
        $entry = $links[$key] ?? null;
        return is_array($entry) && time() < (int)($entry['expires'] ?? 0) ? $entry : null;
    }

    private function readLinks(string $path): ?array
    {
        clearstatcache(true, $path);
        if (!is_readable($path)) {
            return [];
        }
        $map = json_decode((string)file_get_contents($path), true) ?: [];
        return is_array($map) ? $map : null;
    }

    private function saveLinks(string $path, array $links): bool
    {
        $json = json_encode($links);
        return $json !== false && atomic_write($path, $json);
    }

    /**
     * Hold the link lock through the account update and consumption of the link.
     * When $deleteEveryLinkForEmail is true, success also deletes every other stored link for that email.
     */
    private function redeemLink(string $path, string $token, callable $change, bool $deleteEveryLinkForEmail = false): string
    {
        $key = hash('sha256', $token);
        $status = $this->withLock($path, function () use ($path, $key, $change, $deleteEveryLinkForEmail): string {
            $links = $this->readLinks($path);
            $entry = self::liveLink($links, $key);
            if ($entry === null || !is_array($links)) {
                return self::INVALID_LINK;
            }
            $status = $this->updateAccounts(function (array &$users) use ($change, $entry): string {
                return $change($users, $entry);
            });
            if ($status !== self::OK) {
                return $status;
            }
            $email = self::normalizeEmail((string)($entry['email'] ?? ''));
            foreach ($links as $linkKey => $link) {
                if ($linkKey === $key || ($deleteEveryLinkForEmail && self::invitationForEmail($link, $email))) {
                    unset($links[$linkKey]);
                }
            }
            return $this->saveLinks($path, $links) ? self::OK : self::SAVE_FAILED;
        });
        return $status ?? self::SAVE_FAILED;
    }

    /** Drop every invitation for an email. Caller holds the invitation lock. */
    private function deleteInvitations(string $email): bool
    {
        clearstatcache(true, $this->invitesPath);
        if (!file_exists($this->invitesPath)) {
            return true;
        }
        if (!is_readable($this->invitesPath)) {
            return false;
        }
        $links = $this->readLinks($this->invitesPath);
        if (!is_array($links)) {
            return false;
        }
        $changed = false;
        foreach ($links as $key => $link) {
            if (self::invitationForEmail($link, $email)) {
                unset($links[$key]);
                $changed = true;
            }
        }
        return !$changed || $this->saveLinks($this->invitesPath, $links);
    }

    private static function invitationForEmail(mixed $link, string $email): bool
    {
        return is_array($link) && self::normalizeEmail((string)($link['email'] ?? '')) === $email;
    }

    /** The sibling lock stays in place when the data file is replaced by rename. */
    private function withLock(string $path, callable $operation): mixed
    {
        $lockPath = $path . '.lock';
        $lock = @fopen($lockPath, 'c');
        if ($lock === false) {
            return null;
        }
        @chmod($lockPath, 0640);
        if (!@flock($lock, LOCK_EX)) {
            fclose($lock);
            return null;
        }
        try {
            return $operation();
        } finally {
            @flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}
