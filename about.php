<?php
require 'private/environment_variables.php';
require_once __DIR__ . '/private/content.php';
$pageText = new EditablePageText();
require_once __DIR__ . '/private/public-page-layout.php';
require_once __DIR__ . '/partials/public-page-crest.php';

PublicPageLayout::render(PublicPage::ABOUT, static function () use ($pageText): void {
?>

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
											<?php PublicPageCrest::renderIntro(); ?>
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
							<?php PublicPageCrest::renderTagline($pageText); ?>
<?php
});
