<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

function withPublicPageFixture(string $domain, callable $check): void
{
    $fixture = exec('mktemp -d', $output, $status);
    if ($status !== 0 || $fixture === '') {
        throw new RuntimeException('Could not create the public page fixture directory');
    }
    $includePath = get_include_path();

    try {
        mkdir("$fixture/private");
        file_put_contents(
            "$fixture/private/environment_variables.php",
            "<?php defined('DOMAIN') || define('DOMAIN', " . var_export($domain, true) . ');'
        );
        set_include_path($fixture . PATH_SEPARATOR . $includePath);
        $check();
    } finally {
        set_include_path($includePath);
        unlink("$fixture/private/environment_variables.php");
        rmdir("$fixture/private");
        rmdir($fixture);
    }
}

function renderPublicPage(string $page): string
{
    ob_start();
    try {
        require __DIR__ . "/../$page";
        return ob_get_contents();
    } finally {
        ob_end_clean();
    }
}

function publicPageDom(string $html): DOMXPath
{
    $document = new DOMDocument();
    $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    return new DOMXPath($document);
}
