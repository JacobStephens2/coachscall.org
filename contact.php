<?php
require 'private/environment_variables.php';
require_once __DIR__ . '/private/content.php';
$pageText = new EditablePageText();
require_once __DIR__ . '/private/public-page-head.php';
require_once __DIR__ . '/partials/public-navigation.php';

$publicPage = PublicPage::CONTACT;
?>
<!DOCTYPE html>
<!-- saved from url=(0030)https://<?php echo DOMAIN; ?>/contact -->
<html
	class="wf-abolition-i4-active wf-proximanova-n3-active wf-proximanova-n4-active wf-proximanova-n6-active wf-proximanova-n7-active wf-rift-n6-active wf-active"
>

<?php PublicPageHead::render($publicPage, DOMAIN); ?>

<body>
	<div id="___gatsby">
		<div style="outline:none" tabindex="-1" id="gatsby-focus-wrapper">
			<div id="outer-container">
				<?php PublicNavigation::renderHeader($publicPage); ?>
				<main id="page-wrap">
					<div style="margin: 0px auto;">
						<main><span class="contact-page">
								<div class="introRowFirstDiv"><video class="mobile-hidden" autoplay="" playsinline="">
										<source src="/static/lights-522c0fed2c5fc78da9b69d6ca6869315.mp4"
											type="video/mp4">
									</video>
									<div data-gatsby-image-wrapper=""
										class="gatsby-image-wrapper gatsby-image-wrapper-constrained desktop-hidden darken intro-row-image">
										<div style="max-width: 1338px; display: block;"><img alt="" role="presentation"
												aria-hidden="true"
												src="data:image/svg+xml;charset=utf-8,%3Csvg height=&#39;750&#39; width=&#39;1338&#39; xmlns=&#39;http://www.w3.org/2000/svg&#39; version=&#39;1.1&#39;%3E%3C/svg%3E"
												style="max-width: 100%; display: block; position: static;"></div>
									</div>
									<div class="videoBackground">
										<div class="container">
											<div class="introRow row">
												<div class="order-lg-2 intro-row-crest col-xl-3 col-lg-4 col-md-12"><svg
														id="Crest" viewBox="0 0 199.77 257.3">
														<defs>
															<style>
																.cls-1 {
																	fill: none;
																	clip-rule: evenodd;
																}

																.cls-10,
																.cls-2,
																.cls-4,
																.cls-7 {
																	fill: #fff;
																}

																.cls-2,
																.cls-5,
																.cls-6,
																.cls-9 {
																	fill-rule: evenodd;
																}

																.cls-3,
																.cls-6,
																.cls-9 {
																	fill: #002856;
																}

																.cls-10,
																.cls-4 {
																	stroke: #002856;
																}

																.cls-10,
																.cls-4,
																.cls-6 {
																	stroke-miterlimit: 10;
																}

																.cls-4 {
																	stroke-width: 1.37px;
																}

																.cls-5 {
																	fill: #00a7e1;
																}

																.cls-6 {
																	stroke: #fff;
																	stroke-width: 2.74px;
																}

																.cls-8 {
																	clip-path: url(#clip-path);
																}

																.cls-10 {
																	stroke-width: 1.37px;
																}
															</style>
															<clippath id="clip-path"
																transform="translate(-52.09 -31.11)">
																<path class="cls-1"
																	d="M232.3,87.89H70.62c-2.3,13.9-5.79,43.21-1.3,74.83,7.84,55.17,35.47,92,82.14,109.52,46.67-17.52,74.3-54.35,82.14-109.52C238.09,131.1,234.6,101.79,232.3,87.89Z">
																</path>
															</clippath>
														</defs>
														<path class="cls-2"
															d="M152.14,283.85C280.26,239.2,241.88,76.92,241.88,76.92H62.06S23.68,239.2,151.8,283.85Z"
															transform="translate(-52.09 -31.11)"></path>
														<path class="cls-3"
															d="M152.91,288.41H151l-.73-.25C96.19,269.3,63,226.46,54.36,164.27c-6.46-46.46,2.86-86.71,3.26-88.4l.83-3.52h187l.83,3.52c.4,1.69,9.72,41.94,3.26,88.4-8.65,62.19-41.83,105-95.94,123.89ZM65.77,81.48c-2.08,10.74-7.54,44.64-2.33,81.79C71.68,222,101.47,261,152,279.07,202.55,261,232.34,221.91,240.54,163c5.16-37.1-.29-70.82-2.37-81.53Z"
															transform="translate(-52.09 -31.11)"></path>
														<polygon class="cls-4"
															points="52.44 2.22 56.61 15.06 70.11 15.06 59.19 23 63.36 35.84 52.44 27.9 41.51 35.84 45.69 23 34.76 15.06 48.27 15.06 52.44 2.22">
														</polygon>
														<polygon class="cls-4"
															points="99.39 2.22 103.56 15.06 117.06 15.06 106.14 23 110.31 35.84 99.39 27.9 88.46 35.84 92.64 23 81.71 15.06 95.21 15.06 99.39 2.22">
														</polygon>
														<polygon class="cls-4"
															points="145.31 2.22 149.49 15.06 162.99 15.06 152.06 23 156.24 35.84 145.31 27.9 134.39 35.84 138.56 23 127.64 15.06 141.14 15.06 145.31 2.22">
														</polygon>
														<path class="cls-5"
															d="M232.3,87.89H70.62c-2.3,13.9-5.79,43.21-1.3,74.83,7.84,55.17,35.47,92,82.14,109.52,46.67-17.52,74.3-54.35,82.14-109.52C238.09,131.1,234.6,101.79,232.3,87.89Z"
															transform="translate(-52.09 -31.11)"></path>
														<path class="cls-6"
															d="M103.57,114.58c-1.87,8.07-4.14,17.84-7.6,32.75h47l-3.71,16H84.39c-4.87,0-7.78-4.59-6.48-10.21l10.27-44.25c1.31-5.62,6.35-10.21,11.23-10.21H154.3l-3.7,16Z"
															transform="translate(-52.09 -31.11)"></path>
														<path class="cls-6"
															d="M174,114.58c-1.87,8.07-4.14,17.84-7.6,32.75h47l-3.71,16H154.78c-4.88,0-7.79-4.59-6.49-10.21l10.27-44.25c1.31-5.62,6.35-10.21,11.23-10.21h54.89l-3.7,16Z"
															transform="translate(-52.09 -31.11)"></path>
														<rect class="cls-7" x="16.32" y="141.34" width="166.77"
															height="11.84"></rect>
														<g class="cls-8">
															<polygon class="cls-9"
																points="33.2 153.48 10.75 245.84 24.49 245.86 46.94 153.5 33.2 153.48">
															</polygon>
															<polygon class="cls-9"
																points="57.7 153.48 35.25 245.84 48.98 245.86 71.43 153.5 57.7 153.48">
															</polygon>
															<polygon class="cls-9"
																points="82.19 153.48 59.74 245.84 73.48 245.86 95.92 153.5 82.19 153.48">
															</polygon>
															<polygon class="cls-9"
																points="106.68 153.48 84.24 245.84 97.97 245.86 120.42 153.5 106.68 153.48">
															</polygon>
															<polygon class="cls-9"
																points="131.18 153.48 108.73 245.84 122.47 245.86 144.91 153.5 131.18 153.48">
															</polygon>
															<polygon class="cls-9"
																points="155.67 153.48 133.23 245.84 146.96 245.86 169.41 153.5 155.67 153.48">
															</polygon>
														</g>
														<polygon class="cls-10"
															points="99.58 165.68 105.44 183.72 124.41 183.72 109.06 194.87 114.92 212.91 99.58 201.76 84.23 212.91 90.09 194.87 74.75 183.72 93.72 183.72 99.58 165.68">
														</polygon>
													</svg></div>
												<div class="order-lg-1 introText col-lg-8">
													<h1><?= $pageText->escapedText('contact.hero.heading') ?></h1>
													<p class="subhead"><?= $pageText->escapedText('contact.hero.subhead') ?></p>
													<p class="intro-body"></p><a
														href="mailto:john@<?php echo DOMAIN; ?>"><button type="button"
															class="btn btn-primary">EMAIL JOHN</button></a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="contact-container container"><a id="contact-form" class="anchor"></a>
									<form action="https://<?php echo DOMAIN; ?>/email/send_email" method="POST">
										<h2 style="margin-bottom: 16px;"><?= $pageText->escapedText('contact.contactjohn.heading') ?></h2>
										<div class="form-field"><label for="email"
												style="display: block; margin-bottom: 4px;">Your Email</label><input
												name="email" id="email" type="email" required="">
											<div data-lastpass-icon-root="true"
												style="position: relative !important; height: 0px !important; width: 0px !important; float: left !important;">
												<template shadowrootmode="open"><svg width="24" height="24"
														viewBox="0 0 24 24" fill="none"
														xmlns="http://www.w3.org/2000/svg" data-lastpass-icon="true"
														style="position: absolute; cursor: pointer; height: 22px; max-height: 22px; width: 22px; max-width: 22px; top: 6.59766px; left: 720.812px; z-index: auto; color: rgb(215, 64, 58);">
														<rect x="0.680176" y="0.763062" width="22.6392" height="22.4737"
															rx="4" fill="currentColor"></rect>
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M19.7935 7.9516C19.7935 7.64414 20.0427 7.3949 20.3502 7.3949C20.6576 7.3949 20.9069 7.64414 20.9069 7.9516V16.0487C20.9069 16.3562 20.6576 16.6054 20.3502 16.6054C20.0427 16.6054 19.7935 16.3562 19.7935 16.0487V7.9516Z"
															fill="white"></path>
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M4.76288 13.6577C5.68525 13.6577 6.43298 12.9154 6.43298 11.9998C6.43298 11.0842 5.68525 10.3419 4.76288 10.3419C3.8405 10.3419 3.09277 11.0842 3.09277 11.9998C3.09277 12.9154 3.8405 13.6577 4.76288 13.6577Z"
															fill="white"></path>
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M10.3298 13.6577C11.2521 13.6577 11.9999 12.9154 11.9999 11.9998C11.9999 11.0842 11.2521 10.3419 10.3298 10.3419C9.4074 10.3419 8.65967 11.0842 8.65967 11.9998C8.65967 12.9154 9.4074 13.6577 10.3298 13.6577Z"
															fill="white"></path>
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M15.8964 13.6577C16.8188 13.6577 17.5665 12.9154 17.5665 11.9998C17.5665 11.0842 16.8188 10.3419 15.8964 10.3419C14.974 10.3419 14.2263 11.0842 14.2263 11.9998C14.2263 12.9154 14.974 13.6577 15.8964 13.6577Z"
															fill="white"></path>
													</svg></template></div>
										</div>
										<div class="form-field"><label for="interest"
												style="display: block; margin-bottom: 4px;">What aspect of Coach's Call
												are you most interested in?</label><input name="interest" id="interest"
												type="text"></div>
										<div class="form-field"><label for="name"
												style="display: block; margin-bottom: 4px;">Your Name</label><input
												name="name" id="name" type="text"></div>
										<div class="form-field"><label for="organization"
												style="display: block; margin-bottom: 4px;">Organization / College or
												University</label><input name="organization" id="organization"
												type="text"></div>
										<div class="form-field"><label for="role"
												style="display: block; margin-bottom: 4px;">Role</label><input
												name="role" id="role" type="text"></div>
										<div style="margin-bottom: 24px;"><label for="message"
												style="display: block; margin-bottom: 4px;">Message</label><textarea
												name="message" id="message" type="text" rows="10" cols="30"></textarea>
										</div>
										<div class="cf-turnstile" data-sitekey="0x4AAAAAACv2_fAa_jiGc8Fw" style="margin-bottom: 16px;"></div>
										<div><button>SEND MESSAGE</button></div>
									</form>
								</div>
								<section class="grey-section quote-section undefined">
									<div class="quote-center container">
										<div class="col-lg-8"><q>For this reason, since the day we heard about you, we
												have not stopped praying for you. We continually ask God to fill you
												with the knowledge of His will through all wisdom and understanding that
												the Spirit gives, so that you may live a life worthy of the Lord and
												please Him in every way: bearing fruit in every good&nbsp;work.</q><cite
												class="quote-section-cite">Colossians 1:9-10</cite></div>
									</div>
								</section>
								<section class="coachquote-section one-col-section">
									<div class="coachquote-container container">
										<div class="coachquote-column col-xl-7 col-lg-8 col-md-10 col-sm-12">
											<blockquote><svg version="1.1" id="quote-marks" x="0px" y="0px"
													viewBox="0 0 127.1 100.52" xml:space="preserve">
													<style type="text/css">
														.quote-mark-white {
															fill: #FFFFFF;
														}
													</style>
													<g>
														<path class="quote-mark-white" d="M54.31,14.63c-12.32,7.32-25.42,23.11-27.73,36.2c0.77-0.38,3.85-0.77,6.54-0.77
		c12.71,0,22.72,10.01,22.72,24.26s-11.55,26.19-26.19,26.19C13.86,100.52,0,87.81,0,65.47C0,38.9,14.63,15.02,35.82,0L54.31,14.63z
		 M125.56,14.63c-12.32,7.32-25.42,23.11-27.73,36.2c0.77-0.38,3.86-0.77,6.55-0.77c12.71,0,22.72,10.01,22.72,24.26
		s-11.55,26.19-26.19,26.19c-15.79,0-29.66-12.71-29.66-35.05c0-26.57,14.63-50.45,35.82-65.47L125.56,14.63z"></path>
													</g>
												</svg>Perpetual growth is a massive part of becoming who we want to be;
												as an individual, as a team, or even as a program. Proper growth often
												is produced not by adding but by uncovering. Working with John pushes me
												to dig, to uncover where my identity truly is. Not just my identity but
												where I want the identity of my program to&nbsp;be.”</blockquote>
											<cite>Men’s Soccer Coach, University of Valley&nbsp;Forge</cite>
										</div>
									</div>
								</section><span id="call"></span>
								<section class="one-col-section">
									<div class="lets-connect container">
										<h2><?= $pageText->escapedText('contact.connect.heading') ?></h2>
										<p><?= $pageText->escapedText('contact.connect.quote') ?> <cite class="connect-cite"><?= $pageText->escapedText('contact.connect.cite') ?></cite></p>
										<div class="col"><span class="contact-text">
												<p><a href="tel:<?= $pageText->escapedText('contact.phone') ?>"><i class="fas fa-phone-alt"
															aria-hidden="true"></i>  <?= $pageText->escapedText('contact.phone') ?></a></p>
												<p><a href="mailto:john@<?php echo DOMAIN; ?>"><i class="far fa-envelope"
															aria-hidden="true"></i>  john@<?php echo DOMAIN; ?></a></p>
											</span></div><a aria-current="page" class=""
											href="https://<?php echo DOMAIN; ?>/contact"><button type="button"
												class="btn btn-primary">CONTACT JOHN</button></a>
									</div>
								</section>
								<section class="dark-blue-section one-col-section tagline-section">
									<div class="tagline-container container">
										<div class="tagline-row row">
											<div class="tagline-col col-xxl-7 col-md-9 col-sm-9 col-8">
												<p class="subhead tagline"><?= $pageText->escapedText('shared.footer.tagline') ?></p>
											</div>
											<div
												class="justify-end contact-section-crest-col col-xxl-5 col-md-2 col-sm-3 col-4">
												<svg id="Crest" viewBox="0 0 199.77 257.3">
													<defs>
														<style>
															.cls-1 {
																fill: none;
																clip-rule: evenodd;
															}

															.cls-10,
															.cls-2,
															.cls-4,
															.cls-7 {
																fill: #fff;
															}

															.cls-2,
															.cls-5,
															.cls-6,
															.cls-9 {
																fill-rule: evenodd;
															}

															.cls-3,
															.cls-6,
															.cls-9 {
																fill: #002856;
															}

															.cls-10,
															.cls-4 {
																stroke: #002856;
															}

															.cls-10,
															.cls-4,
															.cls-6 {
																stroke-miterlimit: 10;
															}

															.cls-4 {
																stroke-width: 1.37px;
															}

															.cls-5 {
																fill: #00a7e1;
															}

															.cls-6 {
																stroke: #fff;
																stroke-width: 2.74px;
															}

															.cls-8 {
																clip-path: url(#clip-path);
															}

															.cls-10 {
																stroke-width: 1.37px;
															}
														</style>
														<clippath id="clip-path" transform="translate(-52.09 -31.11)">
															<path class="cls-1"
																d="M232.3,87.89H70.62c-2.3,13.9-5.79,43.21-1.3,74.83,7.84,55.17,35.47,92,82.14,109.52,46.67-17.52,74.3-54.35,82.14-109.52C238.09,131.1,234.6,101.79,232.3,87.89Z">
															</path>
														</clippath>
													</defs>
													<path class="cls-2"
														d="M152.14,283.85C280.26,239.2,241.88,76.92,241.88,76.92H62.06S23.68,239.2,151.8,283.85Z"
														transform="translate(-52.09 -31.11)"></path>
													<path class="cls-3"
														d="M152.91,288.41H151l-.73-.25C96.19,269.3,63,226.46,54.36,164.27c-6.46-46.46,2.86-86.71,3.26-88.4l.83-3.52h187l.83,3.52c.4,1.69,9.72,41.94,3.26,88.4-8.65,62.19-41.83,105-95.94,123.89ZM65.77,81.48c-2.08,10.74-7.54,44.64-2.33,81.79C71.68,222,101.47,261,152,279.07,202.55,261,232.34,221.91,240.54,163c5.16-37.1-.29-70.82-2.37-81.53Z"
														transform="translate(-52.09 -31.11)"></path>
													<polygon class="cls-4"
														points="52.44 2.22 56.61 15.06 70.11 15.06 59.19 23 63.36 35.84 52.44 27.9 41.51 35.84 45.69 23 34.76 15.06 48.27 15.06 52.44 2.22">
													</polygon>
													<polygon class="cls-4"
														points="99.39 2.22 103.56 15.06 117.06 15.06 106.14 23 110.31 35.84 99.39 27.9 88.46 35.84 92.64 23 81.71 15.06 95.21 15.06 99.39 2.22">
													</polygon>
													<polygon class="cls-4"
														points="145.31 2.22 149.49 15.06 162.99 15.06 152.06 23 156.24 35.84 145.31 27.9 134.39 35.84 138.56 23 127.64 15.06 141.14 15.06 145.31 2.22">
													</polygon>
													<path class="cls-5"
														d="M232.3,87.89H70.62c-2.3,13.9-5.79,43.21-1.3,74.83,7.84,55.17,35.47,92,82.14,109.52,46.67-17.52,74.3-54.35,82.14-109.52C238.09,131.1,234.6,101.79,232.3,87.89Z"
														transform="translate(-52.09 -31.11)"></path>
													<path class="cls-6"
														d="M103.57,114.58c-1.87,8.07-4.14,17.84-7.6,32.75h47l-3.71,16H84.39c-4.87,0-7.78-4.59-6.48-10.21l10.27-44.25c1.31-5.62,6.35-10.21,11.23-10.21H154.3l-3.7,16Z"
														transform="translate(-52.09 -31.11)"></path>
													<path class="cls-6"
														d="M174,114.58c-1.87,8.07-4.14,17.84-7.6,32.75h47l-3.71,16H154.78c-4.88,0-7.79-4.59-6.49-10.21l10.27-44.25c1.31-5.62,6.35-10.21,11.23-10.21h54.89l-3.7,16Z"
														transform="translate(-52.09 -31.11)"></path>
													<rect class="cls-7" x="16.32" y="141.34" width="166.77"
														height="11.84"></rect>
													<g class="cls-8">
														<polygon class="cls-9"
															points="33.2 153.48 10.75 245.84 24.49 245.86 46.94 153.5 33.2 153.48">
														</polygon>
														<polygon class="cls-9"
															points="57.7 153.48 35.25 245.84 48.98 245.86 71.43 153.5 57.7 153.48">
														</polygon>
														<polygon class="cls-9"
															points="82.19 153.48 59.74 245.84 73.48 245.86 95.92 153.5 82.19 153.48">
														</polygon>
														<polygon class="cls-9"
															points="106.68 153.48 84.24 245.84 97.97 245.86 120.42 153.5 106.68 153.48">
														</polygon>
														<polygon class="cls-9"
															points="131.18 153.48 108.73 245.84 122.47 245.86 144.91 153.5 131.18 153.48">
														</polygon>
														<polygon class="cls-9"
															points="155.67 153.48 133.23 245.84 146.96 245.86 169.41 153.5 155.67 153.48">
														</polygon>
													</g>
													<polygon class="cls-10"
														points="99.58 165.68 105.44 183.72 124.41 183.72 109.06 194.87 114.92 212.91 99.58 201.76 84.23 212.91 90.09 194.87 74.75 183.72 93.72 183.72 99.58 165.68">
													</polygon>
												</svg></div>
										</div>
									</div>
								</section>
							</span></main>
						<?php PublicNavigation::renderBottomBar($publicPage); ?>
					</div>
					<?php include __DIR__ . "/partials/footer.php"; ?>
				</main>
			</div>
		</div>
		<div id="gatsby-announcer"
			style="position:absolute;top:0;width:1px;height:1px;padding:0;overflow:hidden;clip:rect(0, 0, 0, 0);white-space:nowrap;border:0"
			aria-live="assertive" aria-atomic="true">Navigated to Let's start a conversation</div>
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
