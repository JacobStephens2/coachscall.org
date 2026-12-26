<?php
require 'private/environment_variables.php';
require_once __DIR__ . '/private/content.php';
$pageText = new EditablePageText();
require_once __DIR__ . '/private/public-page-layout.php';
require_once __DIR__ . '/partials/public-page-crest.php';

PublicPageLayout::render(PublicPage::CONTACT_RESULT, static function () use ($pageText): void {
?>

							<div class="container" style="max-width: fit-content;"><br><br><br><br>
								<h1 style="margin: 25vh 0px 30vh; text-transform: unset;">Your message was not sent. Please send an contact John by email at john@coachscall.org.</h1>
							</div>
							<?php PublicPageCrest::renderTagline($pageText); ?>
<?php
});
