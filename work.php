<?php
require 'private/environment_variables.php';
require_once __DIR__ . '/private/content.php';
$pageText = new EditablePageText();
require_once __DIR__ . '/private/public-page-layout.php';
require_once __DIR__ . '/partials/public-page-crest.php';

PublicPageLayout::render(PublicPage::WORK, static function () use ($pageText): void {
?>

							<div class="introRowFirstDiv"><span><video class="mobile-hidden" autoplay="" playsinline="">
										<source src="/static/net-65pct-64fd34f01de561af7d0f06930c9336da.mp4"
											type="video/mp4">
									</video>
									<div data-gatsby-image-wrapper=""
										class="gatsby-image-wrapper gatsby-image-wrapper-constrained desktop-hidden darken intro-row-image">
										<div style="max-width: 1332px; display: block;"><img alt="" role="presentation"
												aria-hidden="true"
												src="data:image/svg+xml;charset=utf-8,%3Csvg height=&#39;750&#39; width=&#39;1332&#39; xmlns=&#39;http://www.w3.org/2000/svg&#39; version=&#39;1.1&#39;%3E%3C/svg%3E"
												style="max-width: 100%; display: block; position: static;"></div>
									</div>
								</span>
								<div class="videoBackground">
									<div class="container">
										<div class="introRow row">
											<?php PublicPageCrest::renderIntro(); ?>
											<div class="order-lg-1 introText col-lg-8">
												<h1><?= $pageText->lineBreakHtml('work.hero.heading') ?></h1>
												<p class="subhead"><?= $pageText->escapedText('work.hero.subhead') ?></p>
												<p class="intro-body"></p>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="work-container"><span><a id="seminars-and-workshops" class="anchor"></a>
									<section class="work-area">
										<h2><?= $pageText->escapedText('work.seminars.heading') ?></h2>
										<p class="subhead"><?= $pageText->escapedText('work.seminars.subhead') ?></p>
										<ul>
											<li><b>Biblically-based content</b><span> </span>that explores the
												connection of the theology of Christian life to&nbsp;sport</li>
											<li><b>Engaging dialogue</b><span> </span>to connect the transferable nature
												of Christ’s work to&nbsp;athletics</li>
											<li><b>Practical applications</b><span> </span>to use and implement into
												sport specific&nbsp;coaching</li>
										</ul><a href="https://<?php echo DOMAIN; ?>/contact"><button type="button"
												class="section-button btn btn-primary">LEARN MORE</button></a>
									</section>
								</span>
								<section class="pyramid photos-background"><a
										href="/work-assets/WorkImage1.jpg" target="_blank" rel="noopener">
										<div data-gatsby-image-wrapper=""
											class="gatsby-image-wrapper gatsby-image-wrapper-constrained work-photo">
											<div style="max-width: 956px; display: block;"><img alt=""
													role="presentation" aria-hidden="true"
													src="data:image/svg+xml;charset=utf-8,%3Csvg height=&#39;538&#39; width=&#39;956&#39; xmlns=&#39;http://www.w3.org/2000/svg&#39; version=&#39;1.1&#39;%3E%3C/svg%3E"
													style="max-width: 100%; display: block; position: static;"></div>
											<img aria-hidden="true" data-placeholder-image="" decoding="async"
												src="data:image/jpeg;base64,/9j/2wBDABALDA4MChAODQ4SERATGCgaGBYWGDEjJR0oOjM9PDkzODdASFxOQERXRTc4UG1RV19iZ2hnPk1xeXBkeFxlZ2P/2wBDARESEhgVGC8aGi9jQjhCY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2P/wgARCAALABQDASIAAhEBAxEB/8QAFgABAQEAAAAAAAAAAAAAAAAABAAB/8QAFQEBAQAAAAAAAAAAAAAAAAAAAQL/2gAMAwEAAhADEAAAAXME9msh/8QAGhAAAgMBAQAAAAAAAAAAAAAAAgMAARIiQf/aAAgBAQABBQJjFrbmpkYSFkQVx7//xAAVEQEBAAAAAAAAAAAAAAAAAAABEP/aAAgBAwEBPwEn/8QAFREBAQAAAAAAAAAAAAAAAAAAARD/2gAIAQIBAT8BZ//EABsQAAICAwEAAAAAAAAAAAAAAAABAjERMmFx/9oACAEBAAY/Aowx7wpGqG3G+iQz/8QAHRABAAIABwAAAAAAAAAAAAAAAQARITFBUaHB8f/aAAgBAQABPyFyGnPwlffPJlgJWLaAaAJbRsz/2gAMAwEAAgADAAAAEA//AP/EABYRAQEBAAAAAAAAAAAAAAAAABEAIf/aAAgBAwEBPxBOzf/EABcRAAMBAAAAAAAAAAAAAAAAAAABESH/2gAIAQIBAT8QiKGn/8QAHRABAAICAgMAAAAAAAAAAAAAAQAhEYExUWGR8P/aAAgBAQABPxB6Vdr5qdmHhAwYvQY1xxSx9wFHAMuaPLAgNAB1RP/Z"
												alt=""
												style="opacity: 0; transition: opacity 500ms linear 0s; object-fit: cover;">
											<picture>
												<source sizes="(min-width: 956px) 956px, 100vw"><img
													layout="constrained" width="956" height="538" data-main-image=""
													sizes="(min-width: 956px) 956px, 100vw" decoding="async"
													src="./work-assets/WorkImage1.jpg"
													alt="The Coaching Pyramid"
													style="object-fit: cover; opacity: 1;">
											</picture><noscript></noscript>
										</div>
									</a></section>
								<section class="joy photos-background"><a
										href="/work-assets/WorkImage2.jpg" target="_blank" rel="noopener">
										<div data-gatsby-image-wrapper=""
											class="gatsby-image-wrapper gatsby-image-wrapper-constrained work-photo joy-static-image">
											<div style="max-width: 956px; display: block;"><img alt=""
													role="presentation" aria-hidden="true"
													src="data:image/svg+xml;charset=utf-8,%3Csvg height=&#39;538&#39; width=&#39;956&#39; xmlns=&#39;http://www.w3.org/2000/svg&#39; version=&#39;1.1&#39;%3E%3C/svg%3E"
													style="max-width: 100%; display: block; position: static;"></div>
											<img aria-hidden="true" data-placeholder-image="" decoding="async"
												src="data:image/jpeg;base64,/9j/2wBDABALDA4MChAODQ4SERATGCgaGBYWGDEjJR0oOjM9PDkzODdASFxOQERXRTc4UG1RV19iZ2hnPk1xeXBkeFxlZ2P/2wBDARESEhgVGC8aGi9jQjhCY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2NjY2P/wgARCAALABQDASIAAhEBAxEB/8QAGAAAAgMAAAAAAAAAAAAAAAAAAAECBAX/xAAVAQEBAAAAAAAAAAAAAAAAAAAAAf/aAAwDAQACEAMQAAABenbCAhP/xAAbEAABBAMAAAAAAAAAAAAAAAACAQMREhAhIv/aAAgBAQABBQKxS0nFRzO//8QAFBEBAAAAAAAAAAAAAAAAAAAAEP/aAAgBAwEBPwE//8QAFBEBAAAAAAAAAAAAAAAAAAAAEP/aAAgBAgEBPwE//8QAGxAAAgEFAAAAAAAAAAAAAAAAAAECEBIhMZH/2gAIAQEABj8CaUXwV0cmlVn/xAAcEAACAQUBAAAAAAAAAAAAAAAAAREQQVFhgeH/2gAIAQEAAT8hV0LYS3oylC86suh//9oADAMBAAIAAwAAABA4/wD/xAAVEQEBAAAAAAAAAAAAAAAAAAAAEf/aAAgBAwEBPxCK/8QAFxEBAAMAAAAAAAAAAAAAAAAAAAERIf/aAAgBAgEBPxC5a//EABsQAQEAAgMBAAAAAAAAAAAAAAERACEQMZFx/9oACAEBAAE/EGahgWHswOB2DvbiDU/nnR3QA8M//9k="
												alt=""
												style="opacity: 0; transition: opacity 500ms linear 0s; object-fit: cover;">
											<picture>
												<source sizes="(min-width: 956px) 956px, 100vw"><img
													layout="constrained" width="956" height="538" data-main-image=""
													sizes="(min-width: 956px) 956px, 100vw" decoding="async"
													src="./work-assets/WorkImage2.jpg"
													alt="Joy and Performance slide"
													style="object-fit: cover; opacity: 1;">
											</picture><noscript></noscript>
										</div>
									</a></section><span><a id="mentoring" class="anchor"></a>
									<section class="work-area">
										<h2><?= $pageText->escapedText('work.consulting.heading') ?></h2>
										<p class="subhead"><?= $pageText->escapedText('work.consulting.subhead') ?></p>
										<ul>
											<li><b>Engaging coaches</b><span> </span>where they are in their journey and
												helping them develop more fully their view of what God requires of the
												call to&nbsp;coaches</li>
											<li><b>Connecting coaches</b><span> </span>in practical ways to pursue
												excellence and see the pursuit as&nbsp;worship</li>
											<li><b>Helping coaches</b><span> </span>develop strategies for culture
												building, program development, recruiting, and day to
												day&nbsp;excellence</li>
										</ul><a href="https://<?php echo DOMAIN; ?>/contact"><button type="button"
												class="section-button btn btn-primary">LEARN MORE</button></a>
									</section>
								</span>
							</div>
							<section class="grey-section quote-section undefined">
								<div class="quote-center container">
									<div class="col-lg-8"><q>I am created to glorify God by obeying His call through
											coaching and my primary responsibility is to create the 'beautiful game' as
											an act of worship to&nbsp;Him.</q><cite class="quote-section-cite">John
											Levis</cite></div>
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
											</svg>Perpetual growth is a massive part of becoming who we want to be; as
											an individual, as a team, or even as a program. Proper growth often is
											produced not by adding but by uncovering. Working with John pushes me to
											dig, to uncover where my identity truly is. Not just my identity but where I
											want the identity of my program to&nbsp;be.”</blockquote><cite>Men’s Soccer
											Coach, University of Valley&nbsp;Forge</cite>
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
