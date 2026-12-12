<?php

require_once __DIR__ . '/public-page.php';

final class PublicPageHead
{
    private const STANDARD_PREFETCHES = ['/page-about.js', '/page-work.js', '/page-contact.js'];

    private const PAGES = [
        PublicPage::HOME => [
            'title' => 'Home',
            // Home prefetches Work and About before the final Typekit style.
            'earlyPrefetches' => ['/page-work.js', '/page-about.js'],
            'prefetches' => ['/page-contact.js'],
            'lateStyleRepeats' => 0,
        ],
        PublicPage::ABOUT => [
            'title' => 'About',
            'prefetches' => self::STANDARD_PREFETCHES,
            'lateStyleRepeats' => 1,
        ],
        PublicPage::WORK => [
            'title' => 'Work',
            'prefetches' => self::STANDARD_PREFETCHES,
            'lateStyleRepeats' => 2,
        ],
        PublicPage::CONTACT => [
            'title' => 'Contact',
            'prefetches' => self::STANDARD_PREFETCHES,
            'lateStyleRepeats' => 3,
        ],
        PublicPage::CONTACT_RESULT => [
            'title' => 'Message Sent',
            'prefetches' => ['/page-contact.js', '/page-about.js', '/page-index.js', '/page-work.js'],
            'lateStyleRepeats' => 0,
        ],
    ];

    public static function render(string $page, string $domain): void
    {
        $settings = self::PAGES[$page] ?? throw new InvalidArgumentException("Unknown public page identity: $page");
        [$gatsbyBefore, $gatsbyAfter] = require __DIR__ . "/public-page-head/gatsby-$page.php";
        // Preserve the compatibility meta attribute used by both result routes.
        $compatibilityAttribute = $page === PublicPage::CONTACT_RESULT ? 'scontent' : 'content';
        ?>
<head>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
    <!-- Umami (self-hosted) -->
    <script defer src="https://analytics.stephens.page/script.js" data-website-id="94cae314-d147-4cfb-a95e-832e1032d754" data-domains="coachscall.org,www.coachscall.org"></script>
    <script defer src="https://analytics.stephens.page/recorder.js" data-website-id="94cae314-d147-4cfb-a95e-832e1032d754"></script>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="x-ua-compatible" <?= $compatibilityAttribute ?>="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <style data-href="/gatsby-styles.css" data-identity="gatsby-global-css"><?= $gatsbyBefore ?><?= require __DIR__ . '/public-page-head/gatsby-common.php' ?><?= $gatsbyAfter ?></style>
    <meta name="generator" content="Gatsby 3.14.0">
    <link rel="preconnect" href="https://www.googletagmanager.com/">
    <link rel="dns-prefetch" href="https://www.googletagmanager.com/">
    <title><?= $settings['title'] ?> | Coach's Call</title>
    <style>
        .gatsby-image-wrapper {
            position: relative;
            overflow: hidden
        }

        .gatsby-image-wrapper img {
            bottom: 0;
            height: 100%;
            left: 0;
            margin: 0;
            max-width: none;
            padding: 0;
            position: absolute;
            right: 0;
            top: 0;
            width: 100%;
            object-fit: cover
        }

        .gatsby-image-wrapper [data-main-image] {
            opacity: 0;
            transform: translateZ(0);
            transition: opacity .25s linear;
            will-change: opacity
        }

        .gatsby-image-wrapper-constrained {
            display: inline-block;
            vertical-align: top
        }
    </style>
    <noscript>
        <style>
            .gatsby-image-wrapper noscript [data-main-image] {
                opacity: 1 !important
            }

            .gatsby-image-wrapper [data-placeholder-image] {
                opacity: 0 !important
            }
        </style>
    </noscript>
    <script type="module">const e = "undefined" != typeof HTMLImageElement && "loading" in HTMLImageElement.prototype; e && document.body.addEventListener("load", (function (e) { if (void 0 === e.target.dataset.mainImage) return; if (void 0 === e.target.dataset.gatsbyImageSsr) return; const t = e.target; let a = null, n = t; for (; null === a && n;)void 0 !== n.parentNode.dataset.gatsbyImageWrapper && (a = n.parentNode), n = n.parentNode; const o = a.querySelector("[data-placeholder-image]"), r = new Image; r.src = t.currentSrc, r.decode().catch((() => { })).then((() => { t.style.opacity = 1, o && (o.style.opacity = 0, o.style.transition = "opacity 500ms linear") })) }), !0);</script>
    <link rel="icon" href="/favicon.ico?v=2" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?v=2">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=2">
    <?php self::renderIconAdjacentStyle(); ?>
    <?php echo require __DIR__ . '/public-page-head/font-tags.php'; ?>
    <?php self::renderPrefetches($domain, $settings['earlyPrefetches'] ?? []); ?>
    <?php echo require __DIR__ . '/public-page-head/final-font-style.php'; ?>
    <?php self::renderPrefetches($domain, $settings['prefetches']); ?>
    <?php for ($i = 0; $i < $settings['lateStyleRepeats']; $i++): ?>
        <?php self::renderIconAdjacentStyle(); ?>
    <?php endfor; ?>
    <?php if ($page === PublicPage::CONTACT): ?>
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <?php endif; ?>
    <link rel="stylesheet" href="/assets/cc-fixes.css">
</head>
        <?php
    }

    private static function renderPrefetches(string $domain, array $paths): void
    {
        foreach ($paths as $path) {
            $href = htmlspecialchars('https://' . $domain . $path, ENT_QUOTES, 'UTF-8');
            ?>
    <link rel="prefetch" href="<?= $href ?>">
            <?php
        }
    }

    private static function renderIconAdjacentStyle(): void
    {
        ?>
    <style>
        [id*='google_ads_iframe'],
        [id*='taboola-'],
        .taboolaHeight,
        .taboola-placeholder,
        #credential_picker_container,
        #credentials-picker-container,
        #credential_picker_iframe,
        [id*='google-one-tap-iframe'],
        #google-one-tap-popup-container,
        .google-one-tap-modal-div,
        #amp_floatingAdDiv,
        #ez-content-blocker-container,
        #notify-adblock {
            display: none !important;
            min-height: 0 !important;
            height: 0 !important;
        }
    </style>
        <?php
    }
}
