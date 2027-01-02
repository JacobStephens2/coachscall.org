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

function checkIntroMedia(DOMXPath $dom, DOMElement $intro, string $page): void
{
    [$source, $width] = match ($page) {
        'index.php' => ['/static/grass-e464390b7f43825f9d07d824c7f6cfa3.mp4', 1335],
        'about.php' => ['/static/goal-eeee281362b1b2969ef2612d7d20d822.mp4', 1333],
        'work.php' => ['/static/net-65pct-64fd34f01de561af7d0f06930c9336da.mp4', 1332],
        'contact.php' => ['/static/lights-522c0fed2c5fc78da9b69d6ca6869315.mp4', 1338],
    };
    $wrapped = in_array($page, ['about.php', 'work.php'], true);
    $media = $wrapped ? './*[1][self::span]' : '.';
    $video = "$media/*[1][self::video and @class='mobile-hidden' and @autoplay='' and @playsinline='']";
    expectSame(1, $dom->query("$video/source[@type='video/mp4' and @src='$source']", $intro)->length, "$page background video");

    $classes = 'gatsby-image-wrapper gatsby-image-wrapper-constrained desktop-hidden darken intro-row-image';
    $wrapper = "$media/*[2][self::div and @data-gatsby-image-wrapper='' and @class='$classes']";
    $image = "$wrapper/div[@style='max-width: {$width}px; display: block;']/img";
    expectSame(1, $dom->query("{$image}[@alt='' and @role='presentation' and @aria-hidden='true']", $intro)->length, "$page decorative image");
    expectSame('max-width: 100%; display: block; position: static;', $dom->evaluate("string($image/@style)", $intro), "$page image style");
    $svg = "data:image/svg+xml;charset=utf-8,%3Csvg height='750' width='$width' xmlns='http://www.w3.org/2000/svg' version='1.1'%3E%3C/svg%3E";
    expectSame($svg, $dom->evaluate("string($image/@src)", $intro), "$page mobile placeholder");
    expectSame($wrapped ? 2 : 3, $dom->query('./*', $intro)->length, "$page media followed by grid");
}

function checkIntroduction(DOMXPath $dom, string $container, string $page): void
{
    $intro = $dom->query("$container/*[1][self::div and @class='introRowFirstDiv']")->item(0);
    expectSame(true, $intro instanceof DOMElement, "$page starts with the introduction");
    checkIntroMedia($dom, $intro, $page);

    $row = "./*[last()][@class='videoBackground']/div[@class='container']/div[@class='introRow row']";
    $crest = "$row/*[1][@class='order-lg-2 intro-row-crest col-xl-3 col-lg-4 col-md-12']";
    $text = "$row/*[2][@class='order-lg-1 introText col-lg-8']";
    expectSame(1, $dom->query("$crest/svg[@id='Crest']", $intro)->length, "$page intro crest before text");
    expectSame(1, $dom->query("$text/*[1][self::h1]", $intro)->length, "$page heading first");
    expectSame(1, $dom->query("$text/*[2][self::p and @class='subhead']", $intro)->length, "$page subheading second");
    $body = "$text/*[3][self::p and @class='intro-body' and not(*) and not(normalize-space())]";
    expectSame(1, $dom->query($body, $intro)->length, "$page empty body third");

    if ($page === 'index.php') {
        $description = "following-sibling::*[1][self::p and @class='screen-reader-text']";
        expectSame('The intro section above has a video background which displays a close up panning video clip of an athletic field',
            $dom->evaluate("normalize-space($description)", $intro), 'Home video description');
        expectSame(1, $dom->query("$description/following-sibling::*[1][@class='home-page-main-card-row row']", $intro)->length, 'Home cards follow description');
    }
    if ($page === 'contact.php') {
        $email = "$body/following-sibling::*[1][self::a and @href='mailto:john@" . DOMAIN . "']";
        $button = "$email/button[@type='button' and @class='btn btn-primary']";
        expectSame('EMAIL JOHN', $dom->evaluate("normalize-space($button)", $intro), 'Contact email after intro body');
    }

    $anchors = match ($page) {
        'index.php' => ['aboutCard', 'workCard', 'contactCard'],
        'about.php' => ['john-levis', 'mission-vision'],
        'work.php' => ['seminars-and-workshops', 'mentoring'],
        'contact.php' => ['contact-form', 'call'],
    };
    foreach ($anchors as $id) {
        expectSame(1, $dom->query("following-sibling::*/descendant-or-self::*[@id='$id']", $intro)->length, "$page subsequent #$id");
    }
}

function checkPageContent(DOMXPath $dom, string $content, string $page): void
{
    $container = match ($page) {
        'index.php' => "$content/span[@id='homepage']",
        'contact.php' => "$content/span[@class='contact-page']",
        default => $content,
    };
    $messages = [
        'contact-success.php' => 'Your message was sent',
        'contact-failure.php' => 'Your message was not sent.',
    ];
    $isResult = isset($messages[$page]);
    expectSame($isResult ? 0 : 1, $dom->query("//*[@class='introRowFirstDiv']")->length, "$page introduction count");
    expectSame($isResult ? 0 : 1, $dom->query("//div[@class='introRow row']")->length, "$page introduction grid count");
    expectSame($page === 'index.php' ? 1 : 0, $dom->query("//p[@class='screen-reader-text']")->length, "$page description count");
    expectSame($page === 'contact.php' ? 1 : 0, $dom->query("//button[normalize-space()='EMAIL JOHN']")->length, "$page email action count");
    if ($isResult) {
        expectSame(true, str_starts_with($dom->evaluate("string($content//h1)"), $messages[$page]), "$page result message");
    } else {
        checkIntroduction($dom, $container, $page);
    }

    $section = "$container/*[last()][self::section and @class='dark-blue-section one-col-section tagline-section']";
    $row = "$section/div[@class='tagline-container container']/div[@class='tagline-row row']";
    $copy = "$row/*[1][@class='tagline-col col-xxl-7 col-md-9 col-sm-9 col-8']";
    $crest = "$row/*[2][@class='justify-end contact-section-crest-col col-xxl-5 col-md-2 col-sm-3 col-4']";
    expectSame(1, $dom->query("//section[contains(@class, 'tagline-section')]")->length, "$page one tagline section");
    expectSame(1, $dom->query("$copy/p[@class='subhead tagline']")->length, "$page ends with tagline text");
    expectSame(1, $dom->query("$crest/svg[@id='Crest']")->length, "$page crest beside tagline");

    $crests = $dom->query("$content//svg[@id='Crest']");
    expectSame($isResult ? 1 : 2, $crests->length, "$page content crest count");
    foreach ($crests as $svg) {
        expectSame('0 0 199.77 257.3', $svg->getAttribute('viewbox'), "$page crest view box");
        expectSame(1, $dom->query("defs/clippath[@id='clip-path']/path", $svg)->length, "$page crest clip path");
        $style = preg_replace('/\s+/', '', $dom->evaluate('string(defs/style)', $svg));
        expectSame(true, str_contains($style, '.cls-8{clip-path:url(#clip-path);'), "$page crest clipping rule");
        expectSame(5, $dom->query("path[@d]", $svg)->length, "$page shield and lettering");
        expectSame(3, $dom->query("polygon[@class='cls-4']", $svg)->length, "$page stars above shield");
        expectSame(6, $dom->query("g[@class='cls-8']/polygon", $svg)->length, "$page clipped stripes");
        expectSame(1, $dom->query("polygon[@class='cls-10']", $svg)->length, "$page crest star");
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
        checkPageContent($dom, $content, $page);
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

    $pageText = new EditablePageText();
    foreach ([PublicPage::CONTACT_RESULT, 'unknown'] as $identity) {
        ob_start();
        try {
            PublicPageIntroduction::render($identity, $pageText);
            throw new RuntimeException("Expected rejection of $identity");
        } catch (InvalidArgumentException $exception) {
            expectSame('', ob_get_contents(), "$identity rejected before output");
        } finally {
            ob_end_clean();
        }
    }

    echo "PASS Public page layout on all six routes\n";
});
