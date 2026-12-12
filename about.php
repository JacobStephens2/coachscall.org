<?php
require 'private/environment_variables.php';
require_once __DIR__ . '/private/content.php';
$pageText = new EditablePageText();
require_once __DIR__ . '/private/public-page-head.php';
require_once __DIR__ . '/partials/public-navigation.php';

$publicPage = PublicPage::ABOUT;
?>
<!DOCTYPE html>
<!-- saved from url=(0028)https://<?php echo DOMAIN; ?>/about -->
<html
	class="wf-abolition-i4-active wf-proximanova-n3-active wf-proximanova-n4-active wf-proximanova-n6-active wf-proximanova-n7-active wf-rift-n6-active wf-active">

<?php PublicPageHead::render($publicPage, DOMAIN); ?>

<body>
	<div id="___gatsby">
		<div style="outline:none" tabindex="-1" id="gatsby-focus-wrapper">
			<div id="outer-container">
				<?php PublicNavigation::renderHeader($publicPage); ?>
				<main id="page-wrap">
					<div style="margin: 0px auto;">
						<main>
							<div class="introRowFirstDiv">
								<span>
									<video class="mobile-hidden" autoplay="" playsinline="">
										<source src="/static/goal-eeee281362b1b2969ef2612d7d20d822.mp4"
											type="video/mp4">
									</video>
									<div data-gatsby-image-wrapper=""
										class="gatsby-image-wrapper gatsby-image-wrapper-constrained desktop-hidden darken intro-row-image">
										<div style="max-width: 1333px; display: block;"><img alt="" role="presentation"
											aria-hidden="true"
											src="data:image/svg+xml;charset=utf-8,%3Csvg height=&#39;750&#39; width=&#39;1333&#39; xmlns=&#39;http://www.w3.org/2000/svg&#39; version=&#39;1.1&#39;%3E%3C/svg%3E"
											style="max-width: 100%; display: block; position: static;">
										</div>
									</div>
								</span>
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
											<div class="order-lg-1 introText col-lg-8">
												<h1 class="about-hero-title"><?= $pageText->lineBreakHtml('about.hero.heading') ?></h1>
												<p class="subhead"><?= $pageText->escapedText('about.hero.subhead') ?></p>
												<p class="intro-body"></p>
											</div>
										</div>
									</div>
								</div>
							</div><a id="john-levis" class="anchor"></a>
							<section class="about-page">
								<div class="flex-start about-main-section row">
									<div class="col-lg-6 col-sm-12">
										<div class="text-col about-text-col container">
											<h2><?= $pageText->escapedText('about.founder.heading') ?></h2>
											<p class="subhead bold"><?= $pageText->escapedText('about.founder.subhead') ?></p>
											<ul>
												<li class="education-section"><b>Education</b>
													<div class="row">
														<div class="col">
															<div data-gatsby-image-wrapper=""
																class="gatsby-image-wrapper gatsby-image-wrapper-constrained">
																<div style="max-width: 415px; display: block;"><img
																		alt="" role="presentation" aria-hidden="true"
																		src="data:image/svg+xml;charset=utf-8,%3Csvg height=&#39;99.99999999999999&#39; width=&#39;415&#39; xmlns=&#39;http://www.w3.org/2000/svg&#39; version=&#39;1.1&#39;%3E%3C/svg%3E"
																		style="max-width: 100%; display: block; position: static;">
																</div><img aria-hidden="true" data-placeholder-image=""
																	decoding="async"
																	src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAAAFCAYAAABFA8wzAAAACXBIWXMAAAsTAAALEwEAmpwYAAABmklEQVQY02PolLBxXxtf0bs+qXrKZB3fuHYhc40eWUfLbhkHrm4ZB9luGQeebhkHjW4ZB8VuGQeHbhkH624ZB9NuGQfDbhkHvW4ZB7tuGQflbhkH224ZByGGXmmHqfsbpvzfktX0f45FxKkWflO3HlnHynY1N5ZuGYeybhkH124Zh7RuGYeAHml75x5pew8oXdwjbW/eLeMwp0fa3qVH2j6sW8ahgmFKS4/X0YOH/y9ftOz/isXL29oZJDV75Z1T+sRtLfrEbZ16pO2zeyXtHHsl7Ey75BytumQdnXol7UAuS+mSdXTtkbLP7pZxCO1QdNbokbL3YWBgYGCZPW/BrclTp/+fvWqFVriLn0RRWJJqbmiCeUp6tn6JR6RQbmiCbnJmjnxWVLJ2gX+sRHpiunOxV5RUbliicVpKhkh+UJxcQWCcRlRVqRRDQkYWQ1ZWnkNpaWV2bXsHQ2pWrlJiTq5iQm6ebGpqpmlMWTFnYm6eVEpalmRyZrZyfH4+X0p6lkFYYyV7UlaOZkp6lnhcYQFPbEkRT3piujgAC3GI9aDr7KkAAAAASUVORK5CYII="
																	alt=""
																	style="opacity: 0; transition: opacity 500ms linear 0s; object-fit: cover;">
																<picture>
																	<source
																		sizes="(min-width: 415px) 415px, 100vw"><img
																		width="415" height="99.99999999999999"
																		data-main-image=""
																		sizes="(min-width: 415px) 415px, 100vw"
																		decoding="async" loading="eager"
																		src="./about-assets/EasternUniversityLogo.png"
																		alt="Eastern University logo"
																		style="object-fit: cover; opacity: 1;">
																</picture><noscript></noscript>
															</div>
														</div>
														<div class="col">
															<p><em><?= $pageText->escapedText('about.edu.degree1') ?></em></p>
															<p><?= $pageText->escapedText('about.edu.school1') ?></p>
														</div>
													</div>
													<hr class="education-rule">
													<div class="wheaton-row row">
														<div class="wheaton-col col">
															<div data-gatsby-image-wrapper=""
																class="gatsby-image-wrapper gatsby-image-wrapper-constrained">
																<div style="max-width: 301px; display: block;"><img
																		alt="" role="presentation" aria-hidden="true"
																		src="data:image/svg+xml;charset=utf-8,%3Csvg height=&#39;100&#39; width=&#39;301&#39; xmlns=&#39;http://www.w3.org/2000/svg&#39; version=&#39;1.1&#39;%3E%3C/svg%3E"
																		style="max-width: 100%; display: block; position: static;">
																</div><img aria-hidden="true" data-placeholder-image=""
																	decoding="async"
																	src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABQAAAAHCAYAAAAIy204AAAACXBIWXMAAAsSAAALEgHS3X78AAABzklEQVQoz1VRzWsTcRAdbRVBFGr7G7eaNjZpm43ZmbQqAbUWQ5VApUqT32sJOWiI4MlD24M9FCwtiBoJiHhT8AsvnryoSD2oRA968D8JFGuxpl3ZuCIehpk3X7yZRxQ5Nzg+eSU9U8Rl2jPidqRssvPwJHd5BWIFsdjQ44/XECvI6L+aafVZCoIf7sjFjeq9Z5vZwsyq8fJ+9/D0cpdX6GRFnBW9rEgYRa8R67JikBW7jdgDRpBkRYoVBzmIxSZobuGuPztf9Z+//LB5/cb95q3aQz9XWlii9uGIMzR1jRVjrJgwaseN2GkWO8GKNCuKrDjCijwrjrPiLKstUzRT2spXFpsfP39rLtce/UydrvjRTOnmyfNXaX96asAIOljRY9Q6rAjwQMj8ECtiRrCPBf1GbDcrHNrek1tfqj3dajQazff1L+uRo0V/b+LCfGW22mbECguUFRlWeKw2asRGWXCCFcdYEGNFjhVtf/9K5Iw9WLzz2F9b+77x5l3dT5wqr5Jzpi9r53YETIzYPlZEA3ah9YcM42HeZcHOQDwjdhsRUfuTF29vv1r59Ov1Sv2rl60MJUcvkTta3hUOBKclQnFirUUCt/U/sfH/VQb9BgpnmFZ5gA73AAAAAElFTkSuQmCC"
																	alt=""
																	style="opacity: 0; transition: opacity 500ms linear 0s; object-fit: cover;">
																<picture>
																	<source sizes="(min-width: 301px) 301px, 100vw">
																	<img width="301" height="100" data-main-image=""
																		sizes="(min-width: 301px) 301px, 100vw"
																		decoding="async" loading="eager"
																		src="./about-assets/WheatonCollegeLogo.png"
																		alt="Eastern University logo"
																		style="object-fit: cover; opacity: 1;">
																</picture><noscript></noscript>
															</div>
														</div>
														<div class="col">
															<p><em><?= $pageText->escapedText('about.edu.degree2') ?></em></p>
															<p><?= $pageText->escapedText('about.edu.school2') ?></p>
														</div>
													</div>
												</li>
												<li><?= $pageText->bioHtml('about.bio.christ') ?></li>
												<li><?= $pageText->bioHtml('about.bio.family') ?></li>
												<li><?= $pageText->bioHtml('about.bio.coach') ?></li>
												<li><?= $pageText->bioHtml('about.bio.athlete') ?></li>
												<li><?= $pageText->bioHtml('about.bio.younglife') ?></li>
												<li><?= $pageText->bioHtml('about.bio.corporate') ?></li>
												<li><?= $pageText->bioHtml('about.bio.admin') ?></li>
											</ul><a href="https://<?php echo DOMAIN; ?>/contact"><button type="button"
													class="btn btn-primary">LEARN MORE</button></a>
										</div>
									</div>
									<div class="col-lg-6 col-sm-12">
										<div class="photos-background">
											<div data-gatsby-image-wrapper=""
												class="gatsby-image-wrapper gatsby-image-wrapper-constrained about-photo">
												<div style="max-width: 400px; display: block;"><img alt=""
														role="presentation" aria-hidden="true"
														src="data:image/svg+xml;charset=utf-8,%3Csvg height=&#39;400&#39; width=&#39;400&#39; xmlns=&#39;http://www.w3.org/2000/svg&#39; version=&#39;1.1&#39;%3E%3C/svg%3E"
														style="max-width: 100%; display: block; position: static;">
												</div><img aria-hidden="true" data-placeholder-image="" decoding="async"
													src="data:image/jpeg;base64,/9j/2wBDABALDA4MChAODQ4SERATGCgaGBYWGDEjJR0oOjM9PDkzODdASFxOQERXRTc4UG1RV19iZ2hnPk1xeXBkeFxlZ2P/2wBDARESEhgVGC8aGi9jQjhCY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2P/wgARCAAUABQDASIAAhEBAxEB/8QAFwABAQEBAAAAAAAAAAAAAAAAAAQDBf/EABgBAAMBAQAAAAAAAAAAAAAAAAABAgME/9oADAMBAAIQAxAAAAGTbOua5agKLY6Mpwj/xAAcEAACAgIDAAAAAAAAAAAAAAABAgASERMhIiP/2gAIAQEAAQUCr104QryzBVv5GCWISf/EABYRAAMAAAAAAAAAAAAAAAAAAAERIP/aAAgBAwEBPwEKP//EABQRAQAAAAAAAAAAAAAAAAAAACD/2gAIAQIBAT8BH//EABsQAAEEAwAAAAAAAAAAAAAAAAEAEBEhAhJh/9oACAEBAAY/AlO8t1E3bnGaLf/EABoQAQADAQEBAAAAAAAAAAAAAAEAEUEhMRD/2gAIAQEAAT8h4aeytOzSvkrusgblIAtjZO+sDBbEtPGf/9oADAMBAAIAAwAAABB3EH//xAAWEQEBAQAAAAAAAAAAAAAAAAABESD/2gAIAQMBAT8QoNx//8QAGBEBAQADAAAAAAAAAAAAAAAAAQAQETH/2gAIAQIBAT8QRwctX//EABsQAQADAQADAAAAAAAAAAAAAAEAESExcZGh/9oACAEBAAE/ELZKlDXLioo9X2lKyPnSGB+xjwItTKaLlTScTZ00XVYGchrmRYiHhn//2Q=="
													alt=""
													style="opacity: 0; transition: opacity 500ms linear 0s; object-fit: cover;">
												<picture>
													<source sizes="(min-width: 400px) 400px, 100vw"><img width="400"
														height="400" data-main-image=""
														sizes="(min-width: 400px) 400px, 100vw" decoding="async"
														loading="eager"
														src="./about-assets/john-levis-headshot-sep-2021-edited.jpg"
														alt="Portrait photo of John Levis"
														style="object-fit: cover; opacity: 1;">
												</picture><noscript></noscript>
											</div>
											<figcaption class="john-portrait-caption">John Levis</figcaption>
											<div data-gatsby-image-wrapper=""
												class="gatsby-image-wrapper gatsby-image-wrapper-constrained about-photo">
												<div style="max-width: 400px; display: block;"><img alt=""
														role="presentation" aria-hidden="true"
														src="data:image/svg+xml;charset=utf-8,%3Csvg height=&#39;400&#39; width=&#39;400&#39; xmlns=&#39;http://www.w3.org/2000/svg&#39; version=&#39;1.1&#39;%3E%3C/svg%3E"
														style="max-width: 100%; display: block; position: static;">
												</div><img aria-hidden="true" data-placeholder-image="" decoding="async"
													src="data:image/jpeg;base64,/9j/2wBDABALDA4MChAODQ4SERATGCgaGBYWGDEjJR0oOjM9PDkzODdASFxOQERXRTc4UG1RV19iZ2hnPk1xeXBkeFxlZ2P/2wBDARESEhgVGC8aGi9jQjhCY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2P/wgARCAAUABQDASIAAhEBAxEB/8QAGAABAQEBAQAAAAAAAAAAAAAAAAMEAgX/xAAWAQEBAQAAAAAAAAAAAAAAAAACAAH/2gAMAwEAAhADEAAAAfQwxmjNvVzIVYHf/8QAGxAAAgIDAQAAAAAAAAAAAAAAAQIAAwQRMSL/2gAIAQEAAQUCa5VluSYWjbUV+oNaUAxOLz//xAAYEQACAwAAAAAAAAAAAAAAAAAAEBIhQf/aAAgBAwEBPwGiRi//xAAZEQACAwEAAAAAAAAAAAAAAAAAARESEzH/2gAIAQIBAT8Bq2Yi6Sf/xAAcEAACAgIDAAAAAAAAAAAAAAAAAQIRECExQaH/2gAIAQEABj8C02XH1YSslZwiVrrP/8QAGxABAAMAAwEAAAAAAAAAAAAAAQARITFBYZH/2gAIAQEAAT8hA0eVOAuwe7e9h0Eq2bJ2jU6nwjIBqwwhYOdYo//aAAwDAQACAAMAAAAQ4/A+/8QAGhEBAQACAwAAAAAAAAAAAAAAAQARITFBUf/aAAgBAwEBPxB9lr1PKQzf/8QAGREAAgMBAAAAAAAAAAAAAAAAABEBITFR/9oACAECAQE/EISsSbZiN0//xAAeEAEAAgICAwEAAAAAAAAAAAABABEhMUGRUWFxof/aAAgBAQABPxC67UoXPPMogl9EAEw/rSmiu41kgI85L/YFzQR6d31DThfEphCjY5lQgko5ZlFGFn//2Q=="
													alt=""
													style="opacity: 0; transition: opacity 500ms linear 0s; object-fit: cover;">
												<picture>
													<source
														sizes="(min-width: 400px) 400px, 100vw"><img width="400"
														height="400" data-main-image=""
														sizes="(min-width: 400px) 400px, 100vw" decoding="async"
														loading="eager"
														src="./about-assets/john-levis-family-photo-sep-2021-edited-cropped.jpg"
														alt="John Levis with their family"
														style="object-fit: cover; opacity: 1;">
												</picture><noscript></noscript>
											</div>
											<figcaption class="about-photo-caption">The Levis Family (from left) Alison,
												Kristen, John, Matthew, and&nbsp;Cole</figcaption>
										</div>
									</div>
								</div>
							</section>
							<section class="grey-section quote-section net-background">
								<div class="quote-center container">
									<div class="col-lg-8"><q>The level of my growth in grace is revealed by the way I
											look at obedience. We should have a much higher view of the word obedience,
											rescuing it from the mire of the&nbsp;world.</q><cite
											class="quote-section-cite">Oswald Chambers</cite></div>
								</div>
							</section>
							<section id="mission-vision-section"><a id="mission-vision" class="anchor"></a>
								<div class="mission-vision-container container">
									<div class="mission-vision-row row">
										<div class="bigger-column vision-box mission-vision-box col-md-5">
											<h3><strong>VISION</strong></h3>
											<p class="vision">Partnering with athletic departments and coaches to
												worship God through&nbsp;sports</p>
										</div>
										<div class="bigger-column mission-box mission-vision-box col-md-7">
											<h3><strong>MISSION</strong></h3>
											<p class="mission">For coaches to see the act of coaching, the pursuit of
												success, and the mentoring of athletes as acts of worship to the
												Creator. The joy in this work is that of a composer creating
												masterpieces as unto the&nbsp;Lord.</p>
										</div>
									</div>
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
											</svg>John is an effective coach who clearly understands the hearts of
											students and how to apply the hope of Jesus through sport to them. He is
											insightful and thought provoking, helping you to think deeply about your
											philosophy, vision, and mission as a coach. He helps put language to your
											values and passion. He is someone you want on your&nbsp;team.”</blockquote>
										<cite>Boys’ Soccer Coach, Second Baptist School</cite>
									</div>
								</div>
							</section>
							<section class="one-col-section">
								<div class="lets-connect container">
									<h2>Let’s Connect</h2>
									<p>“As iron sharpens iron, so one person sharpens another.” <cite
											class="connect-cite">Proverbs 27:1</cite></p>
									<div class="col"><span class="contact-text">
											<p><a href="tel:484.574.1444"><i class="fas fa-phone-alt"
														aria-hidden="true"></i>  484.574.1444</a></p>
											<p><a href="mailto:john@<?php echo DOMAIN; ?>"><i class="far fa-envelope"
														aria-hidden="true"></i>  john@<?php echo DOMAIN; ?></a></p>
										</span></div><a href="https://<?php echo DOMAIN; ?>/contact"><button type="button"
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
												<rect class="cls-7" x="16.32" y="141.34" width="166.77" height="11.84">
												</rect>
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
						</main>
						<?php PublicNavigation::renderBottomBar($publicPage); ?>
					</div>
					<?php include __DIR__ . "/partials/footer.php"; ?>
				</main>
			</div>
		</div>
		<div id="gatsby-announcer"
			style="position:absolute;top:0;width:1px;height:1px;padding:0;overflow:hidden;clip:rect(0, 0, 0, 0);white-space:nowrap;border:0"
			aria-live="assertive" aria-atomic="true">Navigated to Game day is a call to&nbsp;worship
		</div>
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
