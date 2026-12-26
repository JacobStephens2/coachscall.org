<?php
require 'private/environment_variables.php';
require_once __DIR__ . '/private/content.php';
$pageText = new EditablePageText();
require_once __DIR__ . '/private/public-page-layout.php';
require_once __DIR__ . '/partials/public-page-crest.php';

PublicPageLayout::render(PublicPage::CONTACT, static function () use ($pageText): void {
?><span class="contact-page">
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
												<?php PublicPageCrest::renderIntro(); ?>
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
								<?php PublicPageCrest::renderTagline($pageText); ?>
							</span><?php
});
