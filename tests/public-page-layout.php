<?php

// Run with: php tests/public-page-layout.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/public-page-fixture.php';

function expectSame($expected, $actual, string $context): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(
            "$context\nExpected: " . var_export($expected, true) . "\nActual: " . var_export($actual, true)
        );
    }
}

$pages = [
    'index.php' => [false, '(0023)https://layout-fixture.test/', ''],
    'about.php' => [true, '(0028)https://layout-fixture.test/about', "Navigated to Game day is a call to\u{00A0}worship"],
    'work.php' => [true, '(0027)https://layout-fixture.test/work', "Navigated to It's how you play the\u{00A0}game"],
    'contact.php' => [true, '(0030)https://layout-fixture.test/contact', "Navigated to Let's start a conversation"],
    'contact-success.php' => [true, '(0031)https://layout-fixture.test/success/', ''],
    'contact-failure.php' => [true, '(0031)https://layout-fixture.test/success/', ''],
];
$analytics = <<<'JS'
window.excludeGtagPaths = [/^(?:\/preview\/(?:(?!(?:\/|^)\.).)*?)$/, /^(?:\/do\-not\-track\/me\/too\/)$/];

if (!(navigator.doNotTrack == "1" || window.doNotTrack == "1")) {
window.dataLayer = window.dataLayer || [];
function gtag() { window.dataLayer && window.dataLayer.push(arguments); }
gtag('js', new Date());

gtag('config', 'G-9FWTXPCKKJ', { "send_page_view": false });
}
JS;

withPublicPageFixture('layout-fixture.test', static function () use ($pages, $analytics): void {
    foreach ($pages as $page => [$hasDoctype, $savedOrigin, $announcement]) {
        $html = renderPublicPage($page);
        // Inspect the raw preamble because DOMDocument can synthesize a doctype.
        preg_match('/\A(?:\xEF\xBB\xBF)?\s*(?:(?><!--.*?-->)\s*)*<!doctype\b([^>]*)>/is', $html, $doctype);
        expectSame($hasDoctype ? 'html' : null, isset($doctype[1]) ? strtolower(trim($doctype[1])) : null, "$page document mode");
        expectSame(true, str_contains($html, "<!-- saved from url=$savedOrigin -->"), "$page saved-origin comment");

        $dom = publicPageDom($html);
        $classes = $page === 'index.php'
            ? 'wf-proximanova-n7-active wf-proximanova-n6-active wf-proximanova-n4-active wf-proximanova-n3-active wf-abolition-i4-active wf-rift-n6-active wf-active'
            : 'wf-abolition-i4-active wf-proximanova-n3-active wf-proximanova-n4-active wf-proximanova-n6-active wf-proximanova-n7-active wf-rift-n6-active wf-active';
        expectSame($classes, $dom->evaluate('string(/html/@class)'), "$page document font classes");

        $gatsby = '/html/body/*[1][self::div and @id="___gatsby"]';
        $focus = "$gatsby/*[1][self::div and @id='gatsby-focus-wrapper' and @tabindex='-1' and @style='outline:none']";
        $outer = "$focus/div[@id='outer-container']";
        $wrap = "$outer/header[1]/following-sibling::*[1][self::main and @id='page-wrap']";
        $centered = "$wrap/*[1][self::div and @style='margin: 0px auto;']";
        $content = "$centered/*[1][self::main]";
        expectSame(1, $dom->query("$content//h1")->length, "$page content inside the centered Gatsby layout");
        expectSame(1, $dom->query("$content/following-sibling::*[1][@id='animated-example']")->length, "$page bottom bar immediately follows content");
        expectSame(1, $dom->query("$centered/following-sibling::*[1][self::section and @class='one-col-section footer-section']/footer[@class='footer']")->length, "$page footer after the centered container inside page-wrap");

        $announcer = "$focus/following-sibling::*[1][self::div and @id='gatsby-announcer']";
        expectSame(1, $dom->query($announcer)->length, "$page announcer after the focus wrapper");
        expectSame('assertive', $dom->evaluate("string($announcer/@aria-live)"), "$page announcer aria-live");
        expectSame('true', $dom->evaluate("string($announcer/@aria-atomic)"), "$page announcer aria-atomic");
        expectSame('position:absolute;top:0;width:1px;height:1px;padding:0;overflow:hidden;clip:rect(0, 0, 0, 0);white-space:nowrap;border:0', $dom->evaluate("string($announcer/@style)"), "$page announcer style");
        expectSame($announcement, trim($dom->evaluate("string($announcer)")), "$page announcer text");

        $runtime = "$gatsby/following-sibling::*[1][self::script and @src='./assets/runtime.js' and @async='']";
        $bootstrap = "$runtime/following-sibling::*[1][self::script and not(@src)]";
        expectSame(1, $dom->query($runtime)->length, "$page async runtime after Gatsby");
        expectSame(2, $dom->query('/html/body/script')->length, "$page direct body script count");
        $script = $dom->evaluate("string($bootstrap)");
        expectSame($analytics, preg_replace('/^[\t ]+/m', '', trim($script)), "$page Analytics bootstrap after the runtime");
    }

    echo "PASS Public page layout on all six routes\n";
});
