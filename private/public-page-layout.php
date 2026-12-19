<?php

require_once __DIR__ . '/public-page-head.php';
require_once __DIR__ . '/../partials/public-navigation.php';

final class PublicPageLayout
{
    private const HOME_FONT_CLASSES = 'wf-proximanova-n7-active wf-proximanova-n6-active wf-proximanova-n4-active wf-proximanova-n3-active wf-abolition-i4-active wf-rift-n6-active wf-active';
    private const FONT_CLASSES = 'wf-abolition-i4-active wf-proximanova-n3-active wf-proximanova-n4-active wf-proximanova-n6-active wf-proximanova-n7-active wf-rift-n6-active wf-active';

    public static function render(string $page, callable $renderContent): void
    {
        [$savedOriginLength, $savedOriginPath, $announcement] = match ($page) {
            PublicPage::HOME => ['0023', '/', ''],
            PublicPage::ABOUT => ['0028', '/about', 'Navigated to Game day is a call to&nbsp;worship'],
            PublicPage::WORK => ['0027', '/work', "Navigated to It's how you play the&nbsp;game"],
            PublicPage::CONTACT => ['0030', '/contact', "Navigated to Let's start a conversation"],
            PublicPage::CONTACT_RESULT => ['0031', '/success/', ''],
            default => throw new InvalidArgumentException("Unknown public page identity: $page"),
        };
        $isHome = $page === PublicPage::HOME;
        if (!$isHome) {
            echo "<!DOCTYPE html>\n";
        }
        ?>
<!-- saved from url=(<?= $savedOriginLength ?>)https://<?= DOMAIN ?><?= $savedOriginPath ?> -->
<html class="<?= $isHome ? self::HOME_FONT_CLASSES : self::FONT_CLASSES ?>">
<?php PublicPageHead::render($page, DOMAIN); ?>
<body>
    <div id="___gatsby">
        <div style="outline:none" tabindex="-1" id="gatsby-focus-wrapper">
            <div id="outer-container">
                <?php PublicNavigation::renderHeader($page); ?>
                <main id="page-wrap">
                    <div style="margin: 0px auto;">
                        <main><?php $renderContent(); ?></main>
                        <?php PublicNavigation::renderBottomBar($page); ?>
                    </div>
                    <?php include __DIR__ . '/../partials/footer.php'; ?>
                </main>
            </div>
        </div>
        <div id="gatsby-announcer"
            style="position:absolute;top:0;width:1px;height:1px;padding:0;overflow:hidden;clip:rect(0, 0, 0, 0);white-space:nowrap;border:0"
            aria-live="assertive" aria-atomic="true"><?= $announcement ?></div>
    </div>
    <script async="" src="./assets/runtime.js"></script>
    <script>
        window.excludeGtagPaths = [/^(?:\/preview\/(?:(?!(?:\/|^)\.).)*?)$/, /^(?:\/do\-not\-track\/me\/too\/)$/];

        if (!(navigator.doNotTrack == "1" || window.doNotTrack == "1")) {
            window.dataLayer = window.dataLayer || [];
            function gtag() { window.dataLayer && window.dataLayer.push(arguments); }
            gtag('js', new Date());

            gtag('config', 'G-9FWTXPCKKJ', { "send_page_view": false });
        }
    </script>
</body>
</html>
        <?php
    }
}
