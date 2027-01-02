<?php

// Run with: php tests/content-editor.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function expectSame($expected, $actual, string $context): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(
            "$context\nExpected: " . var_export($expected, true) . "\nActual: " . var_export($actual, true)
        );
    }
}

function request(string $url, ?array $post = null, string $cookie = '', array $extraHeaders = []): array
{
    $headers = $extraHeaders;
    if ($cookie !== '') {
        $headers[] = "Cookie: $cookie";
    }
    $options = ['ignore_errors' => true, 'follow_location' => 0, 'timeout' => 5];
    if ($post !== null) {
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        $options['method'] = 'POST';
        $options['content'] = http_build_query($post);
    }
    $options['header'] = $headers;
    $body = file_get_contents($url, false, stream_context_create(['http' => $options]));
    if ($body === false) {
        throw new RuntimeException("Request failed: $url");
    }
    $responseHeaders = [];
    foreach (array_slice($http_response_header, 1) as $line) {
        [$name, $value] = explode(': ', $line, 2);
        $responseHeaders[strtolower($name)] = $value;
    }
    return [(int) explode(' ', $http_response_header[0])[1], $responseHeaders, $body];
}

function pageDom(string $html): DOMXPath
{
    $document = new DOMDocument();
    $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    return new DOMXPath($document);
}

function checkPublicTagline(string $url, string $path, string $tagline): DOMXPath
{
    [$status, , $body] = request($url . $path);
    expectSame(200, $status, "$path public render");
    $page = pageDom($body);
    $paragraph = '//p[@class="subhead tagline"]';
    expectSame(1, $page->query($paragraph)->length, "$path one footer tagline");
    expectSame($tagline, $page->evaluate("string($paragraph)"), "$path literal footer tagline");
    expectSame(1, substr_count($body, htmlspecialchars($tagline, ENT_QUOTES, 'UTF-8')), "$path escaped tagline occurs once");
    return $page;
}

function checkIntroductionCopy(DOMXPath $page, string $path, array $expected): void
{
    $key = $path === '/' ? 'home' : ltrim($path, '/');
    $heading = str_replace("\r\n", "\n", $expected["$key.hero.heading"]);
    $subhead = $expected["$key.hero.subhead"];
    $column = '//div[@class="introRowFirstDiv"]//div[@class="order-lg-1 introText col-lg-8"]';
    $title = "$column/h1";
    $subtitle = "$column/p[@class='subhead']";
    expectSame(1, $page->query($title)->length, "$key one introduction heading");
    expectSame(1, $page->query($subtitle)->length, "$key one introduction subheading");
    expectSame($heading, $page->evaluate("string($title)"), "$key literal heading");
    expectSame($subhead, $page->evaluate("string($subtitle)"), "$key literal subheading");
    expectSame($key === 'about' ? 'about-hero-title' : '', $page->evaluate("string($title/@class)"), "$key heading class");
    $lines = explode("\n", $heading);
    expectSame(count($lines) - 1, $page->query("$title/br")->length, "$key visible heading breaks");
    foreach ($lines as $index => $line) {
        $position = $index + 1;
        expectSame($line, $page->evaluate("normalize-space($title/text()[$position])"), "$key heading line $position");
    }
    expectSame(0, $page->query("$title/*[not(self::br)] | $subtitle/*")->length, "$key copy cannot create elements");
}

function formFields(DOMXPath $page): array
{
    $fields = [];
    $form = '//form[input[@name="action" and @value="save"]]';
    foreach ($page->query("$form//*[@name and (self::input or self::textarea)]") as $control) {
        $name = $control->getAttribute('name');
        if (preg_match('/^f\[(.+)\]$/', $name, $match)) {
            expectSame('2000', $control->getAttribute('maxlength'), "$name character limit");
            $fields['f'][$match[1]] = $control->tagName === 'textarea'
                // DOMDocument retains the first newline that a browser discards.
                ? preg_replace('/^\n/', '', $control->textContent)
                : $control->getAttribute('value');
        } else {
            $fields[$name] = $control->getAttribute('value');
        }
    }
    return $fields;
}

function accountForm(string $html, string $action): array
{
    $page = pageDom($html);
    $form = "//form[input[@name='action' and @value='$action']]";
    expectSame(1, $page->query($form)->length, "$action form is shown");
    $fields = [];
    foreach ($page->query("$form//input[@name]") as $input) {
        $fields[$input->getAttribute('name')] = $input->getAttribute('value');
    }
    return $fields;
}

function flashText(string $html, string $type = 'ok'): string
{
    return pageDom($html)->evaluate("string(//div[@class='flash $type'])");
}

function sessionCookie(array $headers): string
{
    return explode(';', $headers['set-cookie'], 2)[0];
}

function sessionCookieAttributes(array $headers): array
{
    $parts = array_map('trim', explode(';', $headers['set-cookie'] ?? ''));
    array_shift($parts);
    return $parts;
}

function installEditorMailer(string $site, string $outbox): void
{
    $vendor = "$site/email/vendor";
    mkdir($vendor, 0700, true);
    file_put_contents("$vendor/autoload.php", "<?php\nrequire __DIR__ . '/PHPMailer.php';\n");
    $record = var_export($outbox, true);
    file_put_contents("$vendor/PHPMailer.php", <<<PHP
<?php

namespace PHPMailer\\PHPMailer;

class PHPMailer
{
    public string \$CharSet = '';
    public string \$Encoding = '';
    public string \$Host = '';
    public bool \$SMTPAuth = false;
    public string \$Username = '';
    public string \$Password = '';
    public string \$SMTPSecure = '';
    public int \$Port = 0;
    public string \$Subject = '';
    public string \$Body = '';

    public function __construct(bool \$exceptions = true)
    {
    }

    public function isSMTP(): void
    {
    }

    public function setFrom(string \$address, string \$name = ''): void
    {
    }

    public function addAddress(string \$address): void
    {
    }

    public function send(): bool
    {
        file_put_contents($record, json_encode([
            'subject' => \$this->Subject,
            'body' => \$this->Body,
        ], JSON_THROW_ON_ERROR) . "\\n", FILE_APPEND | LOCK_EX);
        return true;
    }
}

PHP
    );
}

function editorMailBody(string $outbox, int $index): string
{
    $lines = file($outbox, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false || !isset($lines[$index])) {
        throw new RuntimeException('Editor account email was not sent');
    }
    $message = json_decode($lines[$index], true, 512, JSON_THROW_ON_ERROR);
    return $message['body'];
}

function editorMailText(string $outbox): string
{
    if (!is_file($outbox)) {
        return '';
    }
    return (string) file_get_contents($outbox);
}

function editorSmtpDefines(): string
{
    return <<<'PHP'
define('SMTP_HOST', 'mail.editor-fixture.test');
define('SMTP_USER', 'editor');
define('SMTP_PASS', 'editor-secret');
define('SMTP_ENCRYPTION', '');
define('SMTP_PORT', 25);
define('SMTP_FROM_EMAIL', 'editor@editor-fixture.test');
define('SMTP_FROM_NAME', "Coach's Call");

PHP;
}

/** @param callable(string, string): void $test */
function withEditorMailFixture(string $environment, callable $test): void
{
    $root = dirname(__DIR__);
    $fixture = exec('mktemp -d', $output, $status);
    if ($status !== 0 || $fixture === '') {
        throw new RuntimeException('Could not create the editor mail fixture directory');
    }
    $server = null;
    try {
        $site = "$fixture/site";
        $data = "$site/private/data";
        mkdir($data, 0700, true);
        mkdir("$site/admin", 0700, true);
        mkdir("$fixture/sessions", 0700);
        foreach ([
            'admin/index.php',
            'private/content.php',
            'private/content_fields.php',
            'private/atomic_write.php',
            'private/editor_accounts.php',
        ] as $file) {
            copy("$root/$file", "$site/$file");
        }
        file_put_contents("$site/private/environment_variables.php", $environment);
        $editor = 'editor@example.test';
        $users = [$editor => ['hash' => password_hash('fixture-password', PASSWORD_DEFAULT), 'created' => 0]];
        file_put_contents("$data/admin_users.php", '<?php return ' . var_export($users, true) . ';');
        $router = "$fixture/router.php";
        file_put_contents($router, <<<'PHP'
<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/admin' || $path === '/admin/') {
    require $_SERVER['DOCUMENT_ROOT'] . '/admin/index.php';
    return true;
}
return false;
PHP
        );
        $outbox = "$fixture/editor-mail.jsonl";
        installEditorMailer($site, $outbox);
        $server = proc_open(
            [PHP_BINARY, '-d', "session.save_path=$fixture/sessions", '-S', '127.0.0.1:0', '-t', $site, $router],
            [0 => ['file', '/dev/null', 'r'], 1 => ['file', "$fixture/server.log", 'a'], 2 => ['file', "$fixture/server.log", 'a']],
            $pipes,
            $site
        );
        if (!is_resource($server)) {
            throw new RuntimeException('Could not start the editor mail fixture server');
        }
        $match = [];
        for ($attempt = 0; $attempt < 50; $attempt++) {
            if (preg_match('/127\.0\.0\.1:(\d+)\) started/', (string) file_get_contents("$fixture/server.log"), $match)) {
                break;
            }
            usleep(100000);
        }
        if (!isset($match[1])) {
            throw new RuntimeException('Editor mail fixture server did not start: ' . file_get_contents("$fixture/server.log"));
        }
        $test("http://127.0.0.1:$match[1]/admin/", $outbox);
    } finally {
        if (is_resource($server)) {
            proc_terminate($server);
            proc_close($server);
        }
        if (is_dir($fixture)) {
            $paths = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($fixture, FilesystemIterator::SKIP_DOTS),
                RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($paths as $path) {
                $path->isDir() ? rmdir($path->getPathname()) : unlink($path->getPathname());
            }
            rmdir($fixture);
        }
    }
}

function expectPublicEditorLink(string $body, string $query): void
{
    $link = '';
    foreach (explode("\n", $body) as $line) {
        if (str_contains($line, "/admin/?$query=")) {
            $link = $line;
            break;
        }
    }
    expectSame('https', parse_url($link, PHP_URL_SCHEME), "Editor account $query link uses the public https origin");
    expectSame('editor-fixture.test', parse_url($link, PHP_URL_HOST), "Editor account $query link uses the public host");
    expectSame('/admin/', parse_url($link, PHP_URL_PATH), "Editor account $query link path");
    expectSame(null, parse_url($link, PHP_URL_PORT), "Editor account $query link omits the request port");
    $token = substr((string) parse_url($link, PHP_URL_QUERY), strlen("$query="));
    expectSame(1, preg_match('/^[0-9a-f]{64}$/', $token), "Editor account $query link token");
    expectSame(false, str_contains($body, 'http://'), "Editor account $query email does not use http");
}

$root = dirname(__DIR__);
$fixture = exec('mktemp -d', $output, $status);
if ($status !== 0 || $fixture === '') {
    throw new RuntimeException('Could not create the content editor fixture directory');
}
$server = null;

try {
    $site = "$fixture/site";
    $data = "$site/private/data";
    mkdir($data, 0700, true);
    foreach (['admin', 'partials', 'private/public-page-head', 'tests'] as $dir) {
        mkdir("$site/$dir", 0700);
    }
    mkdir("$fixture/sessions", 0700);
    $routes = ['/' => 'index.php', '/about' => 'about.php', '/work' => 'work.php', '/contact' => 'contact.php',
        '/contact-success' => 'contact-success.php', '/contact-failure' => 'contact-failure.php'];
    $phpFiles = [
        ...array_values($routes),
        'admin/index.php', 'partials/footer.php', 'partials/public-navigation.php', 'partials/public-page-crest.php',
        'partials/public-page-introduction.php',
        'private/content.php', 'private/content_fields.php', 'private/atomic_write.php', 'private/editor_accounts.php',
        'private/public-page.php', 'private/public-page-head.php', 'private/public-page-layout.php',
        'private/public-page-head/gatsby-common.php',
        'private/public-page-head/gatsby-home.php', 'private/public-page-head/gatsby-about.php',
        'private/public-page-head/gatsby-work.php', 'private/public-page-head/gatsby-contact.php',
        'private/public-page-head/gatsby-work-contact-suffix.php',
        'private/public-page-head/gatsby-contact-result.php',
        'private/public-page-head/font-tags.php', 'private/public-page-head/final-font-style.php',
        'tests/admin_account_lock_test.php',
    ];
    foreach ($phpFiles as $file) {
        copy("$root/$file", "$site/$file");
    }
    // admin/index.php include_once's this file, so later writes are not loaded.
    // SMTP is present from the first request; mail still fails until the autoload exists.
    file_put_contents("$site/private/environment_variables.php", <<<'PHP'
<?php

define('DOMAIN', 'editor-fixture.test');
define('SMTP_HOST', 'mail.editor-fixture.test');
define('SMTP_USER', 'editor');
define('SMTP_PASS', 'editor-secret');
define('SMTP_ENCRYPTION', '');
define('SMTP_PORT', 25);
define('SMTP_FROM_EMAIL', 'editor@editor-fixture.test');
define('SMTP_FROM_NAME', "Coach's Call");

PHP
    );
    $password = 'fixture-password';
    $email = 'editor@example.test';
    $users = [$email => ['hash' => password_hash($password, PASSWORD_DEFAULT), 'created' => 0]];
    file_put_contents("$data/admin_users.php", '<?php return ' . var_export($users, true) . ';');
    $guest = 'guest@example.test';
    file_put_contents("$data/invites.json", json_encode([
        hash('sha256', 'fixture-invite') => ['email' => $guest, 'expires' => time() + 3600, 'by' => $email],
    ]));
    file_put_contents("$data/reset.json", json_encode([
        hash('sha256', 'fixture-reset') => ['email' => $email, 'expires' => time() + 3600],
    ]));
    $router = "$fixture/router.php";
    file_put_contents($router, '<?php $routes = ' . var_export($routes, true) . ';' . <<<'PHP'

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (isset($routes[$path])) {
    require $_SERVER['DOCUMENT_ROOT'] . '/' . $routes[$path];
    return true;
}
return false;
PHP
    );

    $server = proc_open(
        [PHP_BINARY, '-d', "session.save_path=$fixture/sessions", '-S', '127.0.0.1:0', '-t', $site, $router],
        [0 => ['file', '/dev/null', 'r'], 1 => ['file', "$fixture/server.log", 'a'], 2 => ['file', "$fixture/server.log", 'a']],
        $pipes,
        $site
    );
    if (!is_resource($server)) {
        throw new RuntimeException('Could not start the content editor fixture server');
    }
    for ($attempt = 0; $attempt < 50; $attempt++) {
        if (preg_match('/127\.0\.0\.1:(\d+)\) started/', file_get_contents("$fixture/server.log"), $match)) {
            break;
        }
        usleep(100000);
    }
    if (!isset($match[1])) {
        throw new RuntimeException('Content editor fixture server did not start');
    }
    $url = "http://127.0.0.1:$match[1]";
    $admin = "$url/admin/";

    [$status] = request("$url/tests/admin_account_lock_test.php");
    expectSame(404, $status, 'account test cannot run over HTTP');

    [$status, $headers, $body] = request($admin);
    expectSame(200, $status, 'sign-in page');
    expectSame(true, in_array('secure', array_map('strtolower', sessionCookieAttributes($headers)), true), 'Content Editor session cookie is Secure when the request is plain HTTP');
    $cookie = sessionCookie($headers);
    $csrf = pageDom($body)->evaluate('string(//input[@name="csrf"]/@value)');
    $save = ['action' => 'save', 'csrf' => $csrf, 'f' => ['home.hero.heading' => 'Unexpected save']];
    [$status, , $body] = request($admin, $save, $cookie);
    expectSame(200, $status, 'signed-out save returns login form');
    expectSame([], formFields(pageDom($body)), 'signed-out request has no content fields');
    $contentPath = "$data/content.json";
    expectSame(false, file_exists($contentPath), 'signed-out save does not write content');

    $login = ['email' => ' EDITOR@example.test ', 'password' => $password] + accountForm($body, 'login');
    [$status, $headers] = request($admin, $login, $cookie);
    expectSame(302, $status, 'fixture editor signs in');
    expectSame('/admin/', $headers['location'], 'sign-in redirect');
    $cookie = sessionCookie($headers);
    [$status, , $body] = request($admin, null, $cookie);
    expectSame(200, $status, 'signed-in Content Editor');
    $editor = pageDom($body);
    $save = formFields($editor);
    expectSame('Deepening coach impact', $save['f']['home.hero.heading'], 'admin shows built-in wording');
    expectSame(1, $editor->query('//input[@name="f[home.hero.heading]" and @type="text"]')->length, 'hero input kind');
    expectSame(1, $editor->query('//textarea[@name="f[about.hero.heading]" and @rows="3"]')->length, 'About textarea kind');
    expectSame('— Shown on the contact page and used for the tap-to-call link.', $editor->evaluate('normalize-space(//label[input[@name="f[contact.phone]"]]//span[@class="help"])'), 'phone help');

    $defaults = [
        'home.hero.heading' => "Deepening coach impact",
        'home.hero.subhead' => "Through one-on-one mentoring, consulting, and seminars",
        'about.hero.heading' => "Game day\nis a\ncall to worship",
        'about.hero.subhead' => "John has helped over 500 athletes celebrate over 25 years",
        'work.hero.heading' => "It's how\nyou\nplay the game",
        'work.hero.subhead' => "And winning and losing do matter",
        'contact.hero.heading' => "Let's start a conversation",
        'contact.hero.subhead' => "The pursuit of God's calling in coaching",
    ];
    $introductions = ['/', '/about', '/work', '/contact'];
    $defaultTagline = 'Glorifying God and Experiencing Joy Through Sports';
    foreach (array_keys($routes) as $path) {
        $page = checkPublicTagline($url, $path, $defaultTagline);
        if (in_array($path, $introductions, true)) {
            checkIntroductionCopy($page, $path, $defaults);
        }
    }

    $phone = '555.0100" data-fixture="phone';
    $tagline = 'Fixture tagline & <sport>';
    $save['f'] = [
        'home.hero.heading' => 'A <coach> & friends',
        'home.hero.subhead' => 'Home <team> & friends',
        'about.hero.heading' => "First <line>\r\nSecond & final",
        'about.hero.subhead' => 'About <John> & his story',
        'about.bio.christ' => '3 & years | <captain> | A <story> | fourth',
        'work.hero.heading' => "Work & play\n<workshops>\nfor teams",
        'work.hero.subhead' => 'Work <plans> & goals',
        'contact.hero.heading' => 'Contact <John> & ask',
        'contact.hero.subhead' => 'Contact <details> & hours',
        'contact.phone' => $phone,
        'shared.footer.tagline' => $tagline,
    ] + $save['f'];
    [$status, $headers] = request("$admin?fixture=save", $save, $cookie);
    expectSame(302, $status, 'successful save redirect');
    expectSame('/admin/', $headers['location'], 'save redirect strips query');
    [$status, , $body] = request($url . $headers['location'], null, $cookie);
    expectSame(200, $status, 'redirected Content Editor');
    $editor = pageDom($body);
    expectSame('Saved. Your changes are now live on the site.', $editor->evaluate('string(//div[@class="flash ok"])'), 'save success flash');
    $current = formFields($editor);
    expectSame('A <coach> & friends', $current['f']['home.hero.heading'], 'saved editor heading');
    expectSame("First <line>\nSecond & final", $current['f']['about.hero.heading'], 'saved editor textarea');
    expectSame($phone, $current['f']['contact.phone'], 'saved editor phone');

    $public = [];
    foreach (array_keys($routes) as $path) {
        $public[$path] = checkPublicTagline($url, $path, $tagline);
    }
    foreach ($introductions as $path) {
        checkIntroductionCopy($public[$path], $path, $save['f']);
    }
    $about = $public['/about'];
    $bio = '//li[b[1]="3 & years"]';
    expectSame('3 & years | <captain> | A <story> | fourth', $about->evaluate("string($bio)"), 'public bio preserves spaced pipes and escaped text');
    expectSame('<captain>', $about->evaluate("string($bio/b[2])"), 'public bio bolds the second part');
    expectSame(2, $about->query("$bio/b")->length, 'public bio bolds only the first two parts');
    $dial = '//a[starts-with(@href, "tel:")]';
    expectSame('tel:' . $phone, $public['/contact']->evaluate("string($dial/@href)"), 'public Contact phone attribute');
    expectSame(true, str_ends_with($public['/contact']->evaluate("string($dial)"), $phone), 'public Contact phone text');
    expectSame(0, $public['/contact']->query("$dial/@data-fixture")->length, 'phone cannot add an HTML attribute');
    echo "PASS signed-in save, redirect, and edited copy across all six public routes\n";

    $previous = file_get_contents($contentPath);
    $invalidCsrf = ['action' => 'save', 'csrf' => 'invalid', 'f' => ['home.hero.heading' => '']];
    [$status, , $body] = request($admin, $invalidCsrf, $cookie);
    expectSame(200, $status, 'CSRF rejection redisplays form');
    $rejected = pageDom($body);
    expectSame('Your session expired. Please try again.', $rejected->evaluate('string(//div[@class="flash err"])'), 'CSRF error');
    expectSame('', formFields($rejected)['f']['home.hero.heading'], 'redisplay keeps submitted empty field');
    expectSame($phone, formFields($rejected)['f']['contact.phone'], 'redisplay uses saved value for missing field');
    expectSame($previous, file_get_contents($contentPath), 'CSRF rejection does not write content');

    unlink($contentPath);
    mkdir($contentPath);
    $overLimit = str_repeat('é', 2001);
    $failed = ['action' => 'save', 'csrf' => $current['csrf'], 'f' => [
        'home.hero.heading' => $overLimit,
        'about.hero.heading' => "\r\n  Line <one>\r\nLine & two  ",
        'contact.phone' => ['malformed'],
    ]];
    [$status, , $body] = request($admin, $failed, $cookie);
    expectSame(200, $status, 'failed replacement redisplays form');
    $error = pageDom($body);
    expectSame('Could not save changes (file permissions?).', $error->evaluate('string(//div[@class="flash err"])'), 'save error');
    $redisplayed = formFields($error)['f'];
    expectSame($overLimit, $redisplayed['home.hero.heading'], 'failed save redisplays over-limit value');
    expectSame('484.574.1444', $redisplayed['contact.phone'], 'failed save treats malformed field as missing');
    expectSame("\n  Line <one>\nLine & two  ", $redisplayed['about.hero.heading'], 'failed save normalizes CRLF and preserves the leading newline and spaces');
    expectSame('Glorifying God and Experiencing Joy Through Sports', $redisplayed['shared.footer.tagline'], 'failed save uses default for missing field');
    rmdir($contentPath);
    echo "PASS authorization, CSRF, and failed-save redisplay\n";

    file_put_contents($contentPath, $previous);
    $current['f'] = array_fill_keys(array_keys($current['f']), '');
    [$status, $headers] = request($admin, $current, $cookie);
    expectSame(302, $status, 'restoration redirects');
    [, , $body] = request($url . $headers['location'], null, $cookie);
    expectSame('Deepening coach impact', formFields(pageDom($body))['f']['home.hero.heading'], 'restored editor heading');
    $restored = [];
    foreach ($introductions as $path) {
        $restored[$path] = checkPublicTagline($url, $path, $defaultTagline);
        checkIntroductionCopy($restored[$path], $path, $defaults);
    }
    expectSame('tel:484.574.1444', $restored['/contact']->evaluate("string($dial/@href)"), 'restored Contact phone attribute');
    echo "PASS restored defaults in the Content Editor and public pages\n";

    [, , $dashboard] = request($admin, null, $cookie);
    expectSame("Signed in as $email", pageDom($dashboard)->evaluate('string(//span[@class="who"])'), 'canonical email in dashboard');
    $change = accountForm($dashboard, 'changepw');
    [, , $body] = request($admin, ['current' => 'incorrect', 'password' => 'short', 'password2' => 'different'] + $change, $cookie);
    expectSame('Current password is incorrect.', flashText($body, 'err'), 'password change validation order');
    $changedPassword = 'changed-fixture-password';
    [$status, $headers] = request($admin, ['current' => $password, 'password' => $changedPassword, 'password2' => $changedPassword] + $change, $cookie);
    expectSame(302, $status, 'password change redirects');
    expectSame('/admin/', $headers['location'], 'password change redirect target');
    [, , $dashboard] = request($admin, null, $cookie);
    expectSame('Password updated.', flashText($dashboard), 'password changed flash');

    [, $headers, $body] = request($admin);
    $checkCookie = sessionCookie($headers);
    $login = ['email' => $email] + accountForm($body, 'login');
    [$status, , $body] = request($admin, ['password' => $password] + $login, $checkCookie);
    expectSame(200, $status, 'old password returns the sign-in form after a change');
    expectSame('Incorrect email or password.', flashText($body, 'err'), 'password change rejects the old password before a reset');
    [$status] = request($admin, ['password' => $changedPassword] + $login, $checkCookie);
    expectSame(302, $status, 'changed password signs in before a reset');

    $invite = accountForm($dashboard, 'invite');
    [, , $body] = request($admin, ['invite_email' => $email] + $invite, $cookie);
    expectSame("$email is already an editor.", flashText($body, 'err'), 'existing editor cannot be invited');
    [$status] = request($admin, ['invite_email' => 'another@example.test'] + $invite, $cookie);
    expectSame(302, $status, 'invitation with unavailable mail redirects');
    [, , $body] = request($admin, null, $cookie);
    expectSame('Invite created, but the email could not be sent. Please check the email settings.', flashText($body, 'err'), 'invitation mail failure flash');

    $outbox = "$fixture/editor-mail.jsonl";
    installEditorMailer($site, $outbox);
    $linkEditor = 'link@example.test';
    [$status] = request($admin, ['invite_email' => $linkEditor] + accountForm($body, 'invite'), $cookie);
    expectSame(302, $status, 'invitation redirects once mail can be sent');
    [, , $body] = request($admin, null, $cookie);
    expectSame("Invite sent to $linkEditor.", flashText($body), 'invite email is handed to the mailer');
    expectPublicEditorLink(editorMailBody($outbox, 0), 'invite');
    $csrf = pageDom($body)->evaluate('string(//input[@name="csrf"]/@value)');
    [$status] = request($admin, ['action' => 'reset_request', 'email' => $email, 'csrf' => $csrf], $cookie);
    expectSame(302, $status, 'password-reset request redirects once mail can be sent');
    expectPublicEditorLink(editorMailBody($outbox, 1), 'reset');
    echo "PASS Content Editor session cookie and account links use the public https origin\n";

    [, $guestHeaders, $body] = request("$admin?invite=fixture-invite&reset=fixture-reset&forgot=1");
    $guestCookie = sessionCookie($guestHeaders);
    $accept = accountForm($body, 'invite_accept');
    expectSame($guest, pageDom($body)->evaluate('string(//p[@class="muted"]/strong)'), 'invitation view takes precedence and shows invited email');
    [$status, $guestHeaders] = request("$admin?invite=fixture-invite", ['password' => 'guest-password', 'password2' => 'guest-password'] + $accept, $guestCookie);
    expectSame(302, $status, 'invitation acceptance redirects');
    expectSame('/admin/', $guestHeaders['location'], 'acceptance strips query');
    $guestCookie = sessionCookie($guestHeaders);
    [, , $body] = request($admin, null, $guestCookie);
    expectSame('Welcome! Your editor account is ready.', flashText($body), 'invitation signs in the new editor');
    [, , $body] = request("$admin?invite=fixture-invite");
    accountForm($body, 'login');
    expectSame('This invite link is invalid or has expired. Ask for a new invite.', flashText($body, 'err'), 'spent invite returns sign-in with error');

    [, , $dashboard] = request($admin, null, $cookie);
    $remove = accountForm($dashboard, 'remove_editor');
    expectSame($guest, $remove['email'], 'only the other editor has a remove form');
    [, , $body] = request($admin, ['email' => $email] + $remove, $cookie);
    expectSame('You cannot remove your own account.', flashText($body, 'err'), 'self removal is rejected');
    [$status] = request($admin, $remove, $cookie);
    expectSame(302, $status, 'removal redirects');
    [, , $dashboard] = request($admin, null, $cookie);
    expectSame("$guest has been removed as an editor.", flashText($dashboard), 'removal flash');
    [, , $body] = request($admin, null, $guestCookie);
    accountForm($body, 'login');
    [$status] = request($admin, accountForm($dashboard, 'logout'), $cookie);
    expectSame(302, $status, 'sign-out redirects');
    echo "PASS signed-in password change, invitation, editor removal, and session membership\n";

    $acknowledgment = 'If that email matches an editor account, a password-reset link has been sent. Please check your inbox.';
    foreach ([$email, 'unknown@example.test'] as $address) {
        [, $headers, $body] = request("$admin?forgot=1");
        $cookie = sessionCookie($headers);
        $forgot = ['email' => $address] + accountForm($body, 'reset_request');
        [$status, $headers] = request("$admin?forgot=1", $forgot, $cookie);
        expectSame(302, $status, 'reset request redirects');
        expectSame('/admin/', $headers['location'], 'reset request strips query');
        [, , $body] = request($admin, null, $cookie);
        expectSame($acknowledgment, flashText($body), 'reset request acknowledgment is generic');
        [, , $body] = request($admin, $forgot, $cookie);
        accountForm($body, 'reset_request');
        expectSame('Please wait a moment before requesting another reset email.', flashText($body, 'err'), 'reset requests remain throttled');
    }
    [, , $body] = request("$admin?reset=fixture-reset&forgot=1", null, $cookie);
    $reset = accountForm($body, 'reset_save');
    expectSame('fixture-reset', $reset['token'], 'reset takes precedence over forgot-password view');
    [, , $body] = request("$admin?reset=fixture-reset", ['token' => 'post-token', 'password' => 'short'] + $reset, $cookie);
    expectSame('This reset link is invalid or has expired. Please request a new one.', flashText($body, 'err'), 'POST link validity precedes password rules');
    expectSame('fixture-reset', accountForm($body, 'reset_save')['token'], 'GET token takes precedence for redisplay');
    $resetPassword = 'reset-fixture-password';
    [$status, $headers] = request("$admin?reset=fixture-reset", ['password' => $resetPassword, 'password2' => $resetPassword] + $reset, $cookie);
    expectSame(302, $status, 'reset redemption redirects');
    expectSame('/admin/', $headers['location'], 'reset redemption strips query');
    [, , $body] = request($admin, null, $cookie);
    expectSame('Your password has been reset. Please sign in.', flashText($body), 'reset success flash');
    $login = accountForm($body, 'login');
    [, , $body] = request("$admin?reset=fixture-reset", null, $cookie);
    accountForm($body, 'login');
    expectSame('This reset link is invalid or has expired. Please request a new one.', flashText($body, 'err'), 'spent reset link returns sign-in with error');
    [, , $body] = request($admin, ['email' => $email, 'password' => $changedPassword] + $login, $cookie);
    expectSame('Incorrect email or password.', flashText($body, 'err'), 'password reset rejects the old password');
    [$status] = request($admin, ['email' => $email, 'password' => $resetPassword] + $login, $cookie);
    expectSame(302, $status, 'reset password signs in');
    echo "PASS reset request, throttling, link precedence, and reset redemption\n";

    $usersPath = "$data/admin_users.php";
    file_put_contents($usersPath, '<?php return [];');
    [, $headers, $body] = request($admin);
    $setupCookie = sessionCookie($headers);
    $setup = accountForm($body, 'setup');

    $competing = [
        'competing@example.test' => [
            'hash' => password_hash('competing-fixture-password', PASSWORD_DEFAULT),
            'created' => 111,
        ],
    ];
    $replacement = '<?php return ' . var_export($competing, true) . ';';
    // The route sees an empty snapshot, then setup reads the competing record under the lock.
    file_put_contents(
        $usersPath,
        '<?php atomic_write(__FILE__, ' . var_export($replacement, true) . '); return [];'
    );
    [$status, , $body] = request($admin, [
        'email' => 'another@example.test',
        'password' => 'another-fixture-password',
        'password2' => 'another-fixture-password',
    ] + $setup, $setupCookie);

    expectSame(200, $status, 'competing setup returns a form');
    accountForm($body, 'login');
    expectSame('An editor account already exists. Please sign in.', flashText($body, 'err'), 'competing setup message');
    expectSame($competing, include $usersPath, 'competing editor record is preserved');
    echo "PASS competing first-editor setup returns to sign-in\n";

    withEditorMailFixture("<?php\n" . editorSmtpDefines(), function (string $admin, string $outbox) use ($acknowledgment): void {
        [, $headers, $body] = request("$admin?forgot=1");
        $cookie = sessionCookie($headers);
        $forgot = ['email' => 'editor@example.test'] + accountForm($body, 'reset_request');
        [$status, $headers] = request($admin, $forgot, $cookie, ['Host: attacker.example']);
        expectSame(302, $status, 'reset request without DOMAIN redirects');
        expectSame('/admin/', $headers['location'], 'reset request without DOMAIN strips query');
        [, , $body] = request($admin, null, $cookie);
        expectSame($acknowledgment, flashText($body), 'reset request without DOMAIN keeps the generic acknowledgment');
        expectSame('', editorMailText($outbox), 'reset request without DOMAIN does not send email');
    });
    withEditorMailFixture("<?php\ndefine('DOMAIN', '');\n" . editorSmtpDefines(), function (string $admin, string $outbox) use ($acknowledgment): void {
        [, $headers, $body] = request("$admin?forgot=1");
        $cookie = sessionCookie($headers);
        $forgot = ['email' => 'editor@example.test'] + accountForm($body, 'reset_request');
        [$status, $headers] = request($admin, $forgot, $cookie, ['Host: attacker.example']);
        expectSame(302, $status, 'reset request with an empty DOMAIN redirects');
        expectSame('/admin/', $headers['location'], 'reset request with an empty DOMAIN strips query');
        [, , $body] = request($admin, null, $cookie);
        expectSame($acknowledgment, flashText($body), 'reset request with an empty DOMAIN keeps the generic acknowledgment');
        expectSame('', editorMailText($outbox), 'reset request with an empty DOMAIN does not send email');
    });
    withEditorMailFixture("<?php\n" . editorSmtpDefines(), function (string $admin, string $outbox): void {
        [, $headers, $body] = request($admin);
        $cookie = sessionCookie($headers);
        $login = ['email' => 'editor@example.test', 'password' => 'fixture-password'] + accountForm($body, 'login');
        [$status, $headers] = request($admin, $login, $cookie);
        expectSame(302, $status, 'editor signs in before an invitation without DOMAIN');
        $cookie = sessionCookie($headers);
        [, , $body] = request($admin, null, $cookie);
        $invite = ['invite_email' => 'guest@example.test'] + accountForm($body, 'invite');
        [$status] = request($admin, $invite, $cookie, ['Host: attacker.example']);
        expectSame(302, $status, 'invitation without DOMAIN redirects');
        [, , $body] = request($admin, null, $cookie);
        expectSame('', editorMailText($outbox), 'invitation without DOMAIN does not send email');
        expectSame(
            'Invite created, but the email could not be sent. Please check the email settings.',
            flashText($body, 'err'),
            'invitation without DOMAIN reports that the email was not sent'
        );
    });
    withEditorMailFixture("<?php\ndefine('DOMAIN', '');\n" . editorSmtpDefines(), function (string $admin, string $outbox): void {
        [, $headers, $body] = request($admin);
        $cookie = sessionCookie($headers);
        $login = ['email' => 'editor@example.test', 'password' => 'fixture-password'] + accountForm($body, 'login');
        [$status, $headers] = request($admin, $login, $cookie);
        expectSame(302, $status, 'editor signs in before an invitation with an empty DOMAIN');
        $cookie = sessionCookie($headers);
        [, , $body] = request($admin, null, $cookie);
        $invite = ['invite_email' => 'guest@example.test'] + accountForm($body, 'invite');
        [$status] = request($admin, $invite, $cookie, ['Host: attacker.example']);
        expectSame(302, $status, 'invitation with an empty DOMAIN redirects');
        [, , $body] = request($admin, null, $cookie);
        expectSame('', editorMailText($outbox), 'invitation with an empty DOMAIN does not send email');
        expectSame(
            'Invite created, but the email could not be sent. Please check the email settings.',
            flashText($body, 'err'),
            'invitation with an empty DOMAIN reports that the email was not sent'
        );
    });
    echo "PASS password-reset and invitation emails require a configured DOMAIN\n";
} finally {
    if (is_resource($server)) {
        proc_terminate($server);
        proc_close($server);
    }
    $paths = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($fixture, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($paths as $path) {
        $path->isDir() ? rmdir($path->getPathname()) : unlink($path->getPathname());
    }
    rmdir($fixture);
}
