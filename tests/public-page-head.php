<?php

// Run with: php tests/public-page-head.php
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

function renderPage(string $page): DOMXPath
{
    ob_start();
    try {
        require __DIR__ . "/../$page";
        $html = ob_get_contents();
    } finally {
        ob_end_clean();
    }

    $document = new DOMDocument();
    $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    return new DOMXPath($document);
}

function inlineStyleName(DOMElement $style): string
{
    $name = $style->getAttribute('id') ?: $style->getAttribute('data-identity');
    if ($name !== '') {
        return $name;
    }

    $css = $style->textContent;
    return match (true) {
        str_contains($css, '.gatsby-image-wrapper {') => 'Gatsby image wrapper',
        str_contains($css, 'google_ads_iframe') => 'icon-adjacent',
        str_contains($css, '.tk-proxima-nova {') => 'Typekit font classes',
        str_contains($css, 'font-family: tk-proxima-nova-n7;') => 'Typekit aliased faces',
        str_contains($css, 'font-family: proxima-nova;') => 'final Typekit faces',
        default => 'unrecognized',
    };
}

function headOrder(DOMXPath $dom): array
{
    $order = [];
    foreach ($dom->query('/html/head/*') as $element) {
        $order[] = match ($element->tagName) {
            'link' => 'link ' . $element->getAttribute('rel') . ' ' . $element->getAttribute('href'),
            'meta' => 'meta ' . ($element->getAttribute('http-equiv') ?: $element->getAttribute('name')),
            'script' => 'script ' . ($element->getAttribute('src') ?: $element->getAttribute('type')),
            'style' => 'style ' . inlineStyleName($element),
            default => $element->tagName,
        };
    }
    return $order;
}

$fixture = exec('mktemp -d', $output, $status);
if ($status !== 0 || $fixture === '') {
    throw new RuntimeException('Could not create the public head fixture directory');
}
$includePath = get_include_path();

// Quotes and an ampersand exercise the href attribute boundary.
$domain = 'head-fixture.test" data-fixture="quoted&domain';
try {
    mkdir("$fixture/private");
    file_put_contents(
        "$fixture/private/environment_variables.php",
        "<?php defined('DOMAIN') || define('DOMAIN', " . var_export($domain, true) . ');'
    );
    set_include_path($fixture . PATH_SEPARATOR . $includePath);

    $about = "link prefetch https://$domain/page-about.js";
    $work = "link prefetch https://$domain/page-work.js";
    $contact = "link prefetch https://$domain/page-contact.js";
    $resultPrefetches = [$contact, $about, "link prefetch https://$domain/page-index.js", $work];
    $finalFontStyle = 'style final Typekit faces';
    $iconAdjacentStyle = 'style icon-adjacent';
    $standardTail = [$finalFontStyle, $about, $work, $contact];
    $turnstile = 'script https://challenges.cloudflare.com/turnstile/v0/api.js';
    $pages = [
        'index.php' => ['Home', [$work, $about, $finalFontStyle, $contact], 0, 'content'],
        'about.php' => ['About', [...$standardTail, $iconAdjacentStyle], 1, 'content'],
        'work.php' => ['Work', [...$standardTail, $iconAdjacentStyle, $iconAdjacentStyle], 2, 'content'],
        'contact.php' => ['Contact', [...$standardTail, $iconAdjacentStyle, $iconAdjacentStyle, $iconAdjacentStyle, $turnstile], 3, 'content'],
        'contact-success.php' => ['Message Sent', [$finalFontStyle, ...$resultPrefetches], 0, 'scontent'],
        'contact-failure.php' => ['Message Sent', [$finalFontStyle, ...$resultPrefetches], 0, 'scontent'],
    ];
    $sharedOrder = [
        'link stylesheet style.css',
        'script script.js',
        'script https://analytics.stephens.page/script.js',
        'script https://analytics.stephens.page/recorder.js',
        'meta Content-Type',
        'meta x-ua-compatible',
        'meta viewport',
        'style gatsby-global-css',
        'meta generator',
        'link preconnect https://www.googletagmanager.com/',
        'link dns-prefetch https://www.googletagmanager.com/',
        'title',
        'style Gatsby image wrapper',
        'noscript',
        'script module',
        'link icon /favicon.ico?v=2',
        'link icon /favicon-32x32.png?v=2',
        'link icon /favicon-16x16.png?v=2',
        'link apple-touch-icon /apple-touch-icon.png?v=2',
        $iconAdjacentStyle,
        'link stylesheet ./assets/fonts.css',
        'script ./assets/fontawesome-kit.js',
        'style fa-v4-font-face',
        'style fa-v4-shims',
        'style fa-main',
        'style Typekit font classes',
        'style Typekit aliased faces',
    ];

    foreach ($pages as $page => [$title, $lateOrder, $lateStyleRepeats, $compatibilityAttribute]) {
        $dom = renderPage($page);
        expectSame("$title | Coach's Call", $dom->evaluate('normalize-space(/html/head/title)'), "$page title");
        expectSame([...$sharedOrder, ...$lateOrder, 'link stylesheet /assets/cc-fixes.css'], headOrder($dom), "$page head order");

        $compatibility = $dom->query('/html/head/meta[@http-equiv="x-ua-compatible"]')->item(0);
        expectSame('ie=edge', $compatibility->getAttribute($compatibilityAttribute), "$page compatibility value");
        expectSame(2, $compatibility->attributes->length, "$page compatibility attribute count");
        expectSame(0, $dom->query('/html/head/link[@rel="prefetch"][@data-fixture]')->length, "$page prefetch attribute escaping");

        $gatsby = $dom->query('/html/head/style[@data-href="/gatsby-styles.css"][@data-identity="gatsby-global-css"]')->item(0);
        expectSame(true, str_contains($gatsby->textContent, '.wide-only {'), "$page Gatsby common style");
        expectSame(1, $dom->query('/html/head/noscript/style[contains(., "[data-placeholder-image]")]')->length, "$page noscript style");
        expectSame(1, $dom->query('/html/head/style[@type="text/css"][contains(., "font-family: proxima-nova;")]')->length, "$page final Typekit style");
        expectSame(
            1 + $lateStyleRepeats,
            $dom->query('/html/head/style[contains(., "google_ads_iframe")]')->length,
            "$page icon-adjacent style count"
        );
        expectSame(
            $page === 'contact.php' ? 1 : 0,
            $dom->query('/html/head/script[@src="https://challenges.cloudflare.com/turnstile/v0/api.js"][@async][@defer]')->length,
            "$page Turnstile attributes"
        );
        echo "PASS $page\n";
    }

    $rejected = false;
    ob_start();
    try {
        PublicPageHead::render('contact-resutl', $domain);
    } catch (InvalidArgumentException) {
        $rejected = true;
    } finally {
        $markup = ob_get_clean();
    }
    expectSame(true, $rejected, 'Unknown Public page identity is rejected');
    expectSame('', $markup, 'Unknown Public page identity emits no markup');
    echo "PASS unknown public page identity\n";
} finally {
    set_include_path($includePath);
    unlink("$fixture/private/environment_variables.php");
    rmdir("$fixture/private");
    rmdir($fixture);
}
