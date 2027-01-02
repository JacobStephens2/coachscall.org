<?php

require_once __DIR__ . '/../private/public-page.php';
require_once __DIR__ . '/public-page-crest.php';

final class PublicPageIntroduction
{
    public static function render(string $page, EditablePageText $pageText): void
    {
        [$video, $width] = match ($page) {
            PublicPage::HOME => ['/static/grass-e464390b7f43825f9d07d824c7f6cfa3.mp4', 1335],
            PublicPage::ABOUT => ['/static/goal-eeee281362b1b2969ef2612d7d20d822.mp4', 1333],
            PublicPage::WORK => ['/static/net-65pct-64fd34f01de561af7d0f06930c9336da.mp4', 1332],
            PublicPage::CONTACT => ['/static/lights-522c0fed2c5fc78da9b69d6ca6869315.mp4', 1338],
            default => throw new InvalidArgumentException("No introduction for public page: $page"),
        };
        $wrapMedia = $page === PublicPage::ABOUT || $page === PublicPage::WORK;
        $heading = "$page.hero.heading";
        ?>
        <div class="introRowFirstDiv">
            <?php if ($wrapMedia): ?><span><?php endif; ?>
            <video class="mobile-hidden" autoplay="" playsinline="">
                <source src="<?= $video ?>" type="video/mp4">
            </video>
            <div data-gatsby-image-wrapper=""
                class="gatsby-image-wrapper gatsby-image-wrapper-constrained desktop-hidden darken intro-row-image">
                <div style="max-width: <?= $width ?>px; display: block;">
                    <img alt="" role="presentation" aria-hidden="true"
                        src="data:image/svg+xml;charset=utf-8,%3Csvg height='750' width='<?= $width ?>' xmlns='http://www.w3.org/2000/svg' version='1.1'%3E%3C/svg%3E"
                        style="max-width: 100%; display: block; position: static;">
                </div>
            </div>
            <?php if ($wrapMedia): ?></span><?php endif; ?>
            <div class="videoBackground">
                <div class="container">
                    <div class="introRow row">
                        <?php PublicPageCrest::renderIntro(); ?>
                        <div class="order-lg-1 introText col-lg-8">
                            <?php if ($page === PublicPage::ABOUT): ?>
                                <h1 class="about-hero-title"><?= $pageText->lineBreakHtml($heading) ?></h1>
                            <?php elseif ($page === PublicPage::WORK): ?>
                                <h1><?= $pageText->lineBreakHtml($heading) ?></h1>
                            <?php else: ?>
                                <h1><?= $pageText->escapedText($heading) ?></h1>
                            <?php endif; ?>
                            <p class="subhead"><?= $pageText->escapedText("$page.hero.subhead") ?></p>
                            <p class="intro-body"></p>
                            <?php if ($page === PublicPage::CONTACT): ?>
                                <a href="mailto:john@<?= DOMAIN ?>"><button type="button"
                                    class="btn btn-primary">EMAIL JOHN</button></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php if ($page === PublicPage::HOME): ?>
            <p class="screen-reader-text">
                The intro section above has a video background which
                displays a close up panning video clip of an athletic field
            </p>
        <?php endif;
    }
}
