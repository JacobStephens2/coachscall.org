<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/private/editor_accounts.php';

if (isset($argv[1])) {
    [$file, $operation, $dir, $input] = $argv;
    $accounts = new EditorAccounts($dir);
    if (isset($argv[4])) {
        file_put_contents($argv[4], 'ready');
    }
    $result = match ($operation) {
        'accept' => $accounts->acceptInvitation($input, 'invited-password', 'invited-password'),
        'invite' => $accounts->createInvitation('alice@example.com', $input),
        'reset' => ['status' => $accounts->redeemReset($input, 'reset-password', 'reset-password')],
    };
    echo json_encode($result, JSON_THROW_ON_ERROR);
    exit;
}

function expectSame(mixed $expected, mixed $actual, string $context): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(
            "$context\nExpected: " . var_export($expected, true) . "\nActual: " . var_export($actual, true)
        );
    }
}

function withFixture(callable $test): void
{
    $dir = exec('mktemp -d', $output, $status);
    if ($status !== 0 || $dir === '') {
        throw new RuntimeException('Could not create the editor accounts fixture');
    }
    try {
        $test(new EditorAccounts($dir), $dir);
    } finally {
        foreach (new FilesystemIterator($dir) as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
        rmdir($dir);
    }
}

function firstEditorSetup(): void
{
    withFixture(function (EditorAccounts $accounts, string $dir): void {
        expectSame([], $accounts->editorEmails(), 'new installation needs setup');
        expectSame(
            [EditorAccounts::INVALID_EMAIL, EditorAccounts::PASSWORD_TOO_SHORT, EditorAccounts::PASSWORD_MISMATCH],
            $accounts->setup('invalid', 'short', 'other')['errors'],
            'setup reports all validation errors in form order'
        );
        expectSame([], $accounts->editorEmails(), 'invalid setup leaves the installation empty');

        mkdir("$dir/admin_users.php.lock");
        expectSame([EditorAccounts::SAVE_FAILED], $accounts->setup('ada@example.com', 'first-password', 'first-password')['errors'], 'setup reports save failure');
        rmdir("$dir/admin_users.php.lock");

        $setup = $accounts->setup(' Ada@Example.com ', 'first-password', 'first-password');
        expectSame('ada@example.com', $setup['email'], 'setup returns the canonical email');
        expectSame(['ada@example.com'], $accounts->editorEmails(), 'setup adds the editor');
        expectSame('ada@example.com', $accounts->verifyCredentials(' ADA@example.com ', 'first-password'), 'sign-in verifies the new account');
        expectSame(null, $accounts->verifyCredentials('ada@example.com', 'wrong-password'), 'incorrect password is rejected');
        expectSame([EditorAccounts::EDITOR_EXISTS], $accounts->setup('other@example.com', 'second-password', 'second-password')['errors'], 'setup reports a competing editor');
        expectSame(['ada@example.com'], $accounts->editorEmails(), 'setup preserves the competing editor');
    });
}

function seedLinks(string $path, array $links): void
{
    $map = [];
    foreach ($links as $token => $entry) {
        $map[hash('sha256', $token)] = $entry + ['expires' => time() + 3600];
    }
    expectSame(true, atomic_write($path, json_encode($map, JSON_THROW_ON_ERROR)), "publish fixture $path");
}

function seedEditors(string $dir, array $passwords): void
{
    $users = [];
    foreach ($passwords as $email => $password) {
        $users[$email] = ['hash' => password_hash($password, PASSWORD_DEFAULT), 'created' => 111];
    }
    expectSame(true, atomic_write("$dir/admin_users.php", '<?php return ' . var_export($users, true) . ';'), 'publish fixture editors');
}

function removalAndPasswordChange(): void
{
    withFixture(function (EditorAccounts $accounts, string $dir): void {
        $alice = 'alice@example.com';
        $bob = 'bob@example.com';
        seedEditors($dir, [$alice => 'alice-secret', $bob => 'bob-secret']);
        $usersPath = "$dir/admin_users.php";
        $original = include $usersPath;
        expectSame(EditorAccounts::SELF_REMOVAL, $accounts->remove($alice, ' ALICE@example.com ')['status'], 'self removal is rejected');
        expectSame(EditorAccounts::EDITOR_MISSING, $accounts->remove($alice, 'missing@example.com')['status'], 'missing editor is rejected');
        expectSame(['status' => EditorAccounts::OK, 'email' => $bob], $accounts->remove($alice, ' BOB@example.com '), 'remove returns the canonical email');
        expectSame([$alice], $accounts->editorEmails(), 'removal preserves the other editor');
        expectSame(null, $accounts->verifyCredentials($bob, 'bob-secret'), 'removed editor cannot sign in');
        expectSame([$alice => $original[$alice]], include $usersPath, 'removal preserves the other editor record');
        expectSame(EditorAccounts::ONLY_EDITOR, $accounts->remove($bob, $alice)['status'], 'last editor is protected');
        expectSame(EditorAccounts::EDITOR_MISSING, $accounts->remove($alice, $bob)['status'], 'missing editor takes precedence over only editor');

        expectSame(EditorAccounts::WRONG_PASSWORD, $accounts->changePassword($alice, 'wrong', 'short', 'different'), 'current password is checked first');
        expectSame(EditorAccounts::PASSWORD_TOO_SHORT, $accounts->changePassword($alice, 'alice-secret', 'short', 'different'), 'length is checked before confirmation');
        expectSame(EditorAccounts::PASSWORD_MISMATCH, $accounts->changePassword($alice, 'alice-secret', 'changed-secret', 'different'), 'confirmation is checked');
        unlink("$dir/admin_users.php.lock");
        mkdir("$dir/admin_users.php.lock", 0700);
        expectSame(EditorAccounts::SAVE_FAILED, $accounts->changePassword($alice, 'alice-secret', 'changed-secret', 'changed-secret'), 'password change reports save failure');
        rmdir("$dir/admin_users.php.lock");
        expectSame($alice, $accounts->verifyCredentials($alice, 'alice-secret'), 'rejected changes preserve the password');
        expectSame(EditorAccounts::OK, $accounts->changePassword($alice, 'alice-secret', 'changed-secret', 'changed-secret'), 'change password');
        expectSame($alice, $accounts->verifyCredentials($alice, 'changed-secret'), 'changed password verifies');
        expectSame(null, $accounts->verifyCredentials($alice, 'alice-secret'), 'old password no longer verifies');
        $stored = include $usersPath;
        expectSame(111, $stored[$alice]['created'], 'password change preserves the creation timestamp');
    });
}

function legacyAccountMigration(): void
{
    withFixture(function (EditorAccounts $accounts, string $dir): void {
        $email = 'ada@example.com';
        $legacyPath = "$dir/admin_credentials.php";
        $legacy = ['email' => 'Ada@Example.com', 'hash' => password_hash('legacy-password', PASSWORD_DEFAULT)];
        file_put_contents($legacyPath, '<?php return ' . var_export($legacy, true) . ';');
        mkdir("$dir/admin_users.php.lock");
        expectSame([$email], $accounts->editorEmails(), 'legacy account remains visible when migration cannot take its lock');
        expectSame($email, $accounts->verifyCredentials($email, 'legacy-password'), 'legacy password works when migration cannot take its lock');
        rmdir("$dir/admin_users.php.lock");
        expectSame([$email], $accounts->editorEmails(), 'legacy email is migrated in lowercase');
        unlink($legacyPath);
        expectSame($email, $accounts->verifyCredentials($email, 'legacy-password'), 'migrated account works without legacy file');
        $stored = include "$dir/admin_users.php";
        expectSame($legacy['hash'], $stored[$email]['hash'], 'migration copies the exact legacy hash');
    });
}

function passwordResetLinks(): void
{
    withFixture(function (EditorAccounts $accounts, string $dir): void {
        $alice = 'alice@example.com';
        $bob = 'bob@example.com';
        $path = "$dir/reset.json";
        seedEditors($dir, [$alice => 'alice-secret', $bob => 'bob-secret']);
        $usersPath = "$dir/admin_users.php";
        $original = include $usersPath;
        seedLinks($path, [
            'reset-bob' => ['email' => $bob],
            'orphan' => ['email' => 'missing@example.com'],
            'expired' => ['email' => $alice, 'expires' => time() - 10],
        ]);
        expectSame(null, $accounts->requestReset('missing@example.com'), 'unknown email has no delivery data');
        expectSame(false, $accounts->hasResetLink('expired'), 'expired reset link has no preview');
        expectSame(true, $accounts->hasResetLink('orphan'), 'reset preview checks link presence before account membership');
        expectSame(EditorAccounts::INVALID_LINK, $accounts->redeemReset('expired', 'short', 'other'), 'initial link validity precedes password validation');
        expectSame(EditorAccounts::PASSWORD_TOO_SHORT, $accounts->redeemReset('orphan', 'short', 'other'), 'account membership follows password validation');
        expectSame(EditorAccounts::INVALID_LINK, $accounts->redeemReset('orphan', 'new-password', 'new-password'), 'orphan link cannot be redeemed');

        $requestedAt = time();
        $delivery = $accounts->requestReset(' ALICE@example.com ');
        expectSame($alice, $delivery['email'], 'reset delivery uses canonical email');
        expectSame(1, $delivery['hours'], 'reset email describes a one-hour lifetime');
        $token = $delivery['token'];
        $linkMap = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $stored = $linkMap[hash('sha256', $token)];
        expectSame($alice, $stored['email'], 'reset retains the hashed-token file format');
        expectSame(true, $stored['expires'] >= $requestedAt + 3600 && $stored['expires'] <= time() + 3600, 'stored reset expires in one hour');
        expectSame(false, isset($linkMap[hash('sha256', 'expired')]), 'creating a link prunes expired records');
        expectSame(true, $accounts->hasResetLink($token), 'created reset link is live');
        unlink("$dir/admin_users.php.lock");
        mkdir("$dir/admin_users.php.lock");
        expectSame(EditorAccounts::SAVE_FAILED, $accounts->redeemReset($token, 'reset-secret', 'reset-secret'), 'reset reports an account save failure');
        rmdir("$dir/admin_users.php.lock");
        expectSame(true, $accounts->hasResetLink($token), 'failed update keeps the link');
        expectSame(EditorAccounts::PASSWORD_MISMATCH, $accounts->redeemReset($token, 'reset-secret', 'different'), 'reset validates confirmation');
        expectSame(EditorAccounts::OK, $accounts->redeemReset($token, 'reset-secret', 'reset-secret'), 'redeem reset link');
        expectSame($alice, $accounts->verifyCredentials($alice, 'reset-secret'), 'reset password verifies');
        expectSame(null, $accounts->verifyCredentials($alice, 'alice-secret'), 'reset replaces the old password');
        expectSame($bob, $accounts->verifyCredentials($bob, 'bob-secret'), 'reset preserves other accounts');
        $stored = include $usersPath;
        expectSame(111, $stored[$alice]['created'], 'reset preserves the creation timestamp');
        expectSame($original[$bob], $stored[$bob], 'reset preserves the other editor record');
        expectSame(true, $accounts->hasResetLink('reset-bob'), 'reset preserves other links');
        expectSame(false, $accounts->hasResetLink($token), 'redeemed reset link has no preview');
        expectSame(EditorAccounts::INVALID_LINK, $accounts->redeemReset($token, 'reset-secret', 'reset-secret'), 'redeemed reset link is spent');

        unlink("$dir/reset.json.lock");
        mkdir("$dir/reset.json.lock");
        $bestEffort = $accounts->requestReset($alice);
        expectSame($alice, $bestEffort['email'], 'eligible reset still returns delivery data when token storage fails');
        expectSame(false, $accounts->hasResetLink($bestEffort['token']), 'failed storage did not create a reset link');
    });
}

function invitationLinks(): void
{
    withFixture(function (EditorAccounts $accounts, string $dir): void {
        $alice = 'alice@example.com';
        $bob = 'bob@example.com';
        seedEditors($dir, [$alice => 'alice-secret']);
        $usersPath = "$dir/admin_users.php";
        $original = include $usersPath;
        seedLinks("$dir/invites.json", [
            'pending' => ['email' => 'carol@example.com'],
            'expired' => ['email' => $bob, 'expires' => time() - 10],
            'invalid-email' => ['email' => 'invalid'],
        ]);
        expectSame(EditorAccounts::INVALID_EMAIL, $accounts->createInvitation($alice, 'invalid')['status'], 'invite requires an email address');
        expectSame(['status' => EditorAccounts::EDITOR_EXISTS, 'email' => $alice], $accounts->createInvitation($alice, ' ALICE@example.com '), 'existing editor is ineligible');
        expectSame(null, $accounts->invitedEmail('expired'), 'expired invitation has no preview');
        expectSame(EditorAccounts::INVALID_LINK, $accounts->acceptInvitation('expired', 'short', 'other')['status'], 'initial invitation validity precedes password validation');
        expectSame(EditorAccounts::PASSWORD_TOO_SHORT, $accounts->acceptInvitation('invalid-email', 'short', 'other')['status'], 'password is validated before account creation');
        expectSame(EditorAccounts::SAVE_FAILED, $accounts->acceptInvitation('invalid-email', 'new-password', 'new-password')['status'], 'invalid stored email gives the generic creation failure');

        $requestedAt = time();
        $delivery = $accounts->createInvitation($alice, ' BOB@example.com ');
        expectSame(EditorAccounts::OK, $delivery['status'], 'create invitation');
        expectSame($bob, $delivery['email'], 'invite delivery uses canonical email');
        expectSame(3, $delivery['days'], 'invitation email describes a three-day lifetime');
        $token = $delivery['token'];
        $linkMap = json_decode(file_get_contents("$dir/invites.json"), true, 512, JSON_THROW_ON_ERROR);
        $stored = $linkMap[hash('sha256', $token)];
        expectSame($alice, $stored['by'], 'invitation retains the inviter metadata');
        expectSame(true, $stored['expires'] >= $requestedAt + 259200 && $stored['expires'] <= time() + 259200, 'stored invitation expires in three days');
        expectSame($bob, $accounts->invitedEmail($token), 'created invite previews its email');
        expectSame(EditorAccounts::PASSWORD_MISMATCH, $accounts->acceptInvitation($token, 'bob-secret', 'different')['status'], 'invite validates confirmation');
        expectSame(['status' => EditorAccounts::OK, 'email' => $bob], $accounts->acceptInvitation($token, 'bob-secret', 'bob-secret'), 'redeem invitation');
        expectSame([$alice, $bob], $accounts->editorEmails(), 'acceptance preserves account order');
        expectSame($bob, $accounts->verifyCredentials($bob, 'bob-secret'), 'invited editor can sign in');
        expectSame($alice, $accounts->verifyCredentials($alice, 'alice-secret'), 'acceptance preserves other credentials');
        $stored = include $usersPath;
        expectSame($original[$alice], $stored[$alice], 'acceptance preserves the other editor record');
        expectSame('carol@example.com', $accounts->invitedEmail('pending'), 'acceptance preserves other links');
        expectSame(null, $accounts->invitedEmail($token), 'accepted invite has no preview');
        expectSame(EditorAccounts::INVALID_LINK, $accounts->acceptInvitation($token, 'bob-secret', 'bob-secret')['status'], 'accepted invite is spent');
    });
}

function invitationAcceptedOnlyForNewAccount(): void
{
    withFixture(function (EditorAccounts $accounts, string $dir): void {
        $alice = 'alice@example.com';
        $bob = 'bob@example.com';
        seedEditors($dir, [$alice => 'alice-secret', $bob => 'bob-secret']);
        $original = include "$dir/admin_users.php";
        seedLinks("$dir/invites.json", [
            'bob-invite' => ['email' => ' BOB@example.com '],
        ]);
        expectSame(
            ['status' => EditorAccounts::EDITOR_EXISTS],
            $accounts->acceptInvitation('bob-invite', 'taken-over', 'taken-over'),
            'invitation for an existing editor is refused'
        );
        expectSame($bob, $accounts->verifyCredentials($bob, 'bob-secret'), 'existing editor keeps the current password');
        expectSame(null, $accounts->verifyCredentials($bob, 'taken-over'), 'refused invitation does not set a password');
        expectSame($original, include "$dir/admin_users.php", 'refused invitation preserves editor records');
        expectSame(' BOB@example.com ', $accounts->invitedEmail('bob-invite'), 'refused invitation remains');
    });
}

function acceptanceDeletesOtherInvitationsForThatEmail(): void
{
    withFixture(function (EditorAccounts $accounts, string $dir): void {
        $alice = 'alice@example.com';
        $bob = 'bob@example.com';
        $carol = 'carol@example.com';
        seedEditors($dir, [$alice => 'alice-secret']);
        seedLinks("$dir/invites.json", [
            'bob-invite' => ['email' => $bob, 'by' => $alice],
            'bob-other' => ['email' => ' Bob@Example.com ', 'by' => $alice],
            'carol-invite' => ['email' => $carol, 'by' => $alice],
        ]);
        expectSame(
            ['status' => EditorAccounts::OK, 'email' => $bob],
            $accounts->acceptInvitation('bob-invite', 'bob-secret', 'bob-secret'),
            'new editor accepts one invitation'
        );
        expectSame(null, $accounts->invitedEmail('bob-invite'), 'accepted invitation is spent');
        expectSame(null, $accounts->invitedEmail('bob-other'), 'acceptance deletes every other invitation for that email');
        expectSame($carol, $accounts->invitedEmail('carol-invite'), 'acceptance keeps another email invitation');
        expectSame($bob, $accounts->verifyCredentials($bob, 'bob-secret'), 'accepted editor can sign in');
        expectSame($alice, $accounts->verifyCredentials($alice, 'alice-secret'), 'acceptance preserves the inviter');
    });
}

function removalDeletesInvitationsForThatEmail(): void
{
    withFixture(function (EditorAccounts $accounts, string $dir): void {
        $alice = 'alice@example.com';
        $bob = 'bob@example.com';
        $carol = 'carol@example.com';
        seedEditors($dir, [$alice => 'alice-secret', $bob => 'bob-secret']);
        seedLinks("$dir/invites.json", [
            'bob-invite' => ['email' => $bob],
            'bob-other' => ['email' => ' BOB@example.com '],
            'carol-invite' => ['email' => $carol],
            'expired-bob' => ['email' => $bob, 'expires' => time() - 10],
        ]);
        seedLinks("$dir/reset.json", ['reset-bob' => ['email' => $bob]]);
        expectSame(EditorAccounts::SELF_REMOVAL, $accounts->remove($alice, $alice)['status'], 'self removal is rejected');
        expectSame($bob, $accounts->invitedEmail('bob-invite'), 'rejected removal keeps invitations');
        expectSame(
            ['status' => EditorAccounts::OK, 'email' => $bob],
            $accounts->remove($alice, ' BOB@example.com '),
            'remove editor'
        );
        expectSame(null, $accounts->invitedEmail('bob-invite'), 'removal deletes that email invitation');
        expectSame(null, $accounts->invitedEmail('bob-other'), 'removal deletes every invitation for that email');
        expectSame($carol, $accounts->invitedEmail('carol-invite'), 'removal keeps another email invitation');
        expectSame(true, $accounts->hasResetLink('reset-bob'), 'removal keeps password reset links');
        $remaining = [];
        foreach (json_decode(file_get_contents("$dir/invites.json"), true, 512, JSON_THROW_ON_ERROR) as $entry) {
            $remaining[] = $entry['email'];
        }
        expectSame([$carol], $remaining, 'removal deletes expired invitations for that email too');
        expectSame(EditorAccounts::ONLY_EDITOR, $accounts->remove($carol, $alice)['status'], 'last editor is protected');
        expectSame($carol, $accounts->invitedEmail('carol-invite'), 'rejected removal still keeps the other invitation');
    });
}

function removalKeepsTheEditorWhenInvitationsCannotBeDeleted(): void
{
    withFixture(function (EditorAccounts $accounts, string $dir): void {
        $alice = 'alice@example.com';
        $bob = 'bob@example.com';
        seedEditors($dir, [$alice => 'alice-secret', $bob => 'bob-secret']);
        seedLinks("$dir/invites.json", [
            'bob-invite' => ['email' => $bob],
            'bob-other' => ['email' => ' BOB@example.com '],
        ]);
        chmod("$dir/invites.json", 0000);
        try {
            $removed = $accounts->remove($alice, $bob);
        } finally {
            chmod("$dir/invites.json", 0644);
        }
        if ($removed['status'] === EditorAccounts::OK) {
            expectSame(null, $accounts->invitedEmail('bob-invite'), 'successful removal leaves no invitation');
            expectSame(null, $accounts->verifyCredentials($bob, 'bob-secret'), 'successful removal leaves no editor');
        } else {
            expectSame($bob, $accounts->invitedEmail('bob-invite'), 'failed removal keeps the invitation');
            expectSame($bob, $accounts->verifyCredentials($bob, 'bob-secret'), 'failed removal keeps the editor');
        }
    });

    withFixture(function (EditorAccounts $accounts, string $dir): void {
        $alice = 'alice@example.com';
        $bob = 'bob@example.com';
        seedEditors($dir, [$alice => 'alice-secret', $bob => 'bob-secret']);
        file_put_contents("$dir/invites.json", 'true');
        $removed = $accounts->remove($alice, $bob);
        if ($removed['status'] !== EditorAccounts::OK) {
            expectSame($bob, $accounts->verifyCredentials($bob, 'bob-secret'), 'failed removal does not delete the editor');
        }
    });
}

/**
 * @param list<list<string>> $arguments One list of arguments per PHP worker.
 * @return list<array> Outcomes returned by the workers in start order.
 */
function runWorkers(array $arguments, ?callable $whileRunning = null): array
{
    $workers = [];
    try {
        foreach ($arguments as $args) {
            $process = proc_open(
                [PHP_BINARY, __FILE__, ...$args],
                [0 => ['file', '/dev/null', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $pipes
            );
            expectSame(true, is_resource($process), 'start PHP worker');
            $workers[] = ['process' => $process, 'pipes' => $pipes];
        }
        if ($whileRunning !== null) {
            $whileRunning($workers[0]['process']);
        }
        $results = [];
        $deadline = microtime(true) + 20;
        foreach ($workers as $worker) {
            do {
                $status = proc_get_status($worker['process']);
                if (!$status['running']) {
                    break;
                }
                expectSame(true, microtime(true) < $deadline, 'PHP worker finishes within 20 seconds');
                usleep(20000);
            } while (true);
            expectSame(0, $status['exitcode'], 'PHP worker exit status: ' . stream_get_contents($worker['pipes'][2]));
            $results[] = json_decode(stream_get_contents($worker['pipes'][1]), true, 512, JSON_THROW_ON_ERROR);
        }
        return $results;
    } finally {
        foreach ($workers as $worker) {
            proc_terminate($worker['process']);
            foreach ($worker['pipes'] as $pipe) {
                fclose($pipe);
            }
            proc_close($worker['process']);
        }
    }
}

function runWaitingWriter(string $path, array $arguments, callable $publish): array
{
    $lock = fopen("$path.lock", 'c');
    expectSame(true, is_resource($lock) && flock($lock, LOCK_EX), "hold sibling lock for $path");
    try {
        $ready = "$path.ready";
        [$result] = runWorkers([[...$arguments, $ready]], function ($process) use ($ready, $lock, $publish): void {
            $deadline = microtime(true) + 5;
            while (!file_exists($ready) && microtime(true) < $deadline) {
                usleep(1000);
            }
            expectSame(true, file_exists($ready), 'PHP worker reached the account operation');
            usleep(300000);
            expectSame(true, proc_get_status($process)['running'], 'writer has not finished while the sibling lock is held');
            $publish();
            flock($lock, LOCK_UN);
        });
        return $result;
    } finally {
        fclose($lock);
    }
}

function waitingWritersReadFreshState(): void
{
    withFixture(function (EditorAccounts $accounts, string $dir): void {
        $alice = 'alice@example.com';
        $bob = 'bob@example.com';
        $carol = 'carol@example.com';
        $invitePath = "$dir/invites.json";
        seedEditors($dir, [$alice => 'alice-secret', 'stale@example.com' => 'stale-secret']);
        seedLinks($invitePath, ['accept-bob' => ['email' => $bob]]);
        $accepted = runWaitingWriter("$dir/admin_users.php", ['accept', $dir, 'accept-bob'], function () use ($dir, $alice, $carol): void {
            seedEditors($dir, [$alice => 'alice-secret', $carol => 'carol-secret']);
        });
        expectSame(['status' => EditorAccounts::OK, 'email' => $bob], $accepted, 'waiting account writer accepts its invitation');
        expectSame([$alice, $carol, $bob], $accounts->editorEmails(), 'waiting account writer uses the replacement accounts');
        expectSame($carol, $accounts->verifyCredentials($carol, 'carol-secret'), 'waiting writer preserves new credentials');
        expectSame($bob, $accounts->verifyCredentials($bob, 'invited-password'), 'waiting writer saves invited credentials');
        expectSame(null, $accounts->invitedEmail('accept-bob'), 'waiting account writer spends its link');

        seedLinks($invitePath, ['stale-invite' => ['email' => 'stale@example.com']]);
        $dana = 'dana@example.com';
        $created = runWaitingWriter($invitePath, ['invite', $dir, $dana], function () use ($invitePath): void {
            seedLinks($invitePath, ['fresh-invite' => ['email' => 'fresh@example.com']]);
        });
        expectSame(EditorAccounts::OK, $created['status'], 'waiting token writer creates an invitation');
        expectSame($dana, $accounts->invitedEmail($created['token']), 'waiting token writer saves its link');
        expectSame('fresh@example.com', $accounts->invitedEmail('fresh-invite'), 'waiting token writer keeps the replacement link');
        expectSame(null, $accounts->invitedEmail('stale-invite'), 'waiting token writer did not keep the old map');
    });
}

/** @param resource $lock */
function workerHoldsLock($lock): bool
{
    if (!flock($lock, LOCK_EX | LOCK_NB)) {
        return true;
    }
    flock($lock, LOCK_UN);
    return false;
}

/** Release the account lock once both kinds of redemption have reached it. */
function releaseForCompetingRedemptions(string $dir, $accountLock): void
{
    $inviteLock = fopen("$dir/invites.json.lock", 'c');
    $resetLock = fopen("$dir/reset.json.lock", 'c');
    try {
        $deadline = microtime(true) + 5;
        while (microtime(true) < $deadline) {
            if (workerHoldsLock($inviteLock) && workerHoldsLock($resetLock)) {
                // The workers should still hold their separate link locks while the
                // account lock is held, instead of completing their redemptions.
                usleep(300000);
                if (workerHoldsLock($inviteLock) && workerHoldsLock($resetLock)) {
                    flock($accountLock, LOCK_UN);
                    return;
                }
            }
            usleep(1000);
        }
        throw new RuntimeException('Invitation and reset workers did not both wait for the account lock');
    } finally {
        fclose($inviteLock);
        fclose($resetLock);
    }
}

function concurrentWritersPreserveUnrelatedEntries(): void
{
    withFixture(function (EditorAccounts $accounts, string $dir): void {
        $alice = 'alice@example.com';
        seedEditors($dir, [$alice => 'alice-secret']);
        $emails = [];
        $invitations = [];
        for ($index = 0; $index < 12; $index++) {
            $emails[] = $email = "editor-$index@example.com";
            $invitations[] = ['invite', $dir, $email];
        }
        $redemptions = [];
        foreach (runWorkers($invitations) as $index => $result) {
            expectSame(EditorAccounts::OK, $result['status'], 'concurrent invitation creation succeeds');
            expectSame($emails[$index], $accounts->invitedEmail($result['token']), 'each concurrent invitation remains live');
            $redemptions[] = ['accept', $dir, $result['token']];
        }
        seedLinks("$dir/reset.json", ['reset-alice' => ['email' => $alice]]);
        $accountLock = fopen("$dir/admin_users.php.lock", 'c');
        expectSame(true, is_resource($accountLock) && flock($accountLock, LOCK_EX), 'hold the account lock for both kinds of redemption');
        try {
            $outcomes = runWorkers(
                [...$redemptions, ['reset', $dir, 'reset-alice']],
                function () use ($dir, $accountLock): void {
                    releaseForCompetingRedemptions($dir, $accountLock);
                }
            );
        } finally {
            fclose($accountLock);
        }
        expectSame(['status' => EditorAccounts::OK], array_pop($outcomes), 'concurrent reset redemption succeeds');
        expectSame(false, $accounts->hasResetLink('reset-alice'), 'concurrent reset consumes its link');
        foreach ($outcomes as $index => $result) {
            $email = $emails[$index];
            expectSame(['status' => EditorAccounts::OK, 'email' => $email], $result, 'concurrent invitation acceptance succeeds');
            expectSame($email, $accounts->verifyCredentials($email, 'invited-password'), 'each invited editor can sign in');
            expectSame(null, $accounts->invitedEmail($redemptions[$index][2]), 'each successful acceptance consumes its link');
        }
        expectSame($alice, $accounts->verifyCredentials($alice, 'reset-password'), 'concurrent acceptances preserve the reset password');
        $actual = $accounts->editorEmails();
        $expected = [$alice, ...$emails];
        sort($actual);
        sort($expected);
        expectSame($expected, $actual, 'every editor remains after concurrent acceptances');
    });
}

firstEditorSetup();
echo "PASS first-editor setup and sign-in\n";
removalAndPasswordChange();
legacyAccountMigration();
echo "PASS editor removal, password change, and legacy migration\n";
passwordResetLinks();
invitationLinks();
invitationAcceptedOnlyForNewAccount();
acceptanceDeletesOtherInvitationsForThatEmail();
removalDeletesInvitationsForThatEmail();
removalKeepsTheEditorWhenInvitationsCannotBeDeleted();
echo "PASS reset and invitation validation, delivery, and redemption\n";
waitingWritersReadFreshState();
concurrentWritersPreserveUnrelatedEntries();
echo "PASS waiting writers read fresh files and concurrent writers preserve accounts and links\n";
