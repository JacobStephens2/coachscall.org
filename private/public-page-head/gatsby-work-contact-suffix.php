<?php

return <<<'CSS'

		.introRow h1 {
			color: var(--white);
			font-size: 3rem;
			line-height: .95;
			margin-bottom: .9rem;
			margin-top: .5rem;
			text-transform: none;
			text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
			position: relative;
			z-index: 2;
		}

		@media screen and (min-width:576px) {
			.introRow h1 {
				font-size: 5rem;
				margin-bottom: 1.4rem
			}
		}

		@media screen and (min-width:768px) {
			.introRow h1 {
				font-size: 6.4rem
			}
		}

		@media screen and (min-width:992px) {
			.introRow h1 {
				font-size: 5.75rem
			}
		}

		@media screen and (min-width:1200px) {
			.introRow h1 {
				font-size: 6.9rem
			}
		}

		@media screen and (min-width:1400px) {
			.introRow h1 {
				margin-bottom: 2.2rem;
				padding-right: 2rem
			}
		}

		.introRow .subhead {
			font-family: var(--primary-font);
			font-style: var(--primary-font-style);
			font-weight: var(--primary-font-weight)
		}

		.introText {
			font-weight: 700;
			position: relative;
			z-index: 2;
		}

		/* Mobile-specific styling to ensure video background covers h1 and subhead text */
		@media screen and (max-width: 767px) {
			.introText {
				background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6));
				padding: 1rem;
				border-radius: 0.5rem;
				margin: 0.5rem;
			}
		}

		.introText h2 {
			font-size: 2.8rem
		}

		.introText h2,
		.introText p {
			color: var(--white)
		}

		@media screen and (min-width:1400px) {
			.introText {
				margin-left: 6vw;
				margin-right: 2vw;
				padding: 0;
				width: 745px
			}

			.intro-row-crest #Crest {
				height: 38vh;
				left: -3.5vw;
				position: relative
			}
		}

		.intro-row-crest #Crest {
			height: 28vh
		}

		.intro-row-crest {
			display: flex;
			justify-content: center;
			margin-top: 0;
			top: 0
		}

		@media screen and (max-width:767px) {
			.intro-row-crest {
				position: relative;
				top: -1rem
			}
		}

		@media screen and (min-width:768px) {
			.intro-row-crest {
				display: flex;
				margin-top: 0;
				top: -27px
			}
		}

		@media screen and (min-width:992px) {
			.intro-row-crest {
				position: relative;
				top: -34px
			}

			.contact-page .intro-row-crest {
				top: -51px
			}
		}

		@media screen and (min-width:1200px) {
			.about-page .intro-row-crest {
				position: relative;
				top: -48px
			}
		}

		.introText .subhead {
			font-size: 1.4rem
		}

		@media screen and (min-width:768px) {
			.introText .subhead {
				font-size: 1.8rem;
				line-height: 1.25
			}

			div.introRow {
				margin-top: 0
			}
		}

		@media screen and (min-width:992px) {
			div.introRow {
				margin-top: 13vh
			}
		}

		.introRow {
			padding-left: 1rem;
			padding-right: 1rem;
			padding-top: 0
		}

		.intro-body {
			margin-top: 1rem
		}

		@media screen and (min-width:768px) {
			.introRow {
				padding-top: 5%
			}
		}

		.videoBackground {
			position: relative;
			padding-top: 24px;
			width: 100vw;
			background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3));
			padding-bottom: 2rem;
		}

		@media screen and (min-width:768px) {
			.videoBackground {
				padding-top: 90px
			}
		}

		.coachquote-container {
			padding-bottom: 2rem;
			padding-left: .75rem;
			padding-top: 2rem
		}

		@media screen and (min-width:576px) {
			.coachquote-container {
				margin-left: 11vw;
				padding-left: 0
			}
		}

		.coachquote-column {
			display: flex;
			flex-direction: column;
			justify-content: center
		}

		@media screen and (min-width:768px) {
			.coachquote-column {
				margin-left: var(--coachquote-lg-left)
			}

			.block-position .coachquote-column {
				position: static
			}
		}

		@media screen and (min-width:1400px) {
			.coachquote-column {
				position: static
			}
		}

		.coachquote-section {
			background-color: var(--light-blue);
			color: var(--white);
			padding-bottom: 2rem;
			padding-top: 2rem
		}

		#quote-marks {
			float: left;
			height: 2.6rem;
			padding-right: .7rem
		}

		@media screen and (min-width:768px) {
			#quote-marks {
				display: inline;
				left: 3vw;
				position: absolute
			}
		}

		@media screen and (min-width:992px) {
			#quote-marks {
				left: 11vw
			}
		}

		p.subhead.tagline {
			padding-left: .8rem
		}

		.tagline {
			font-style: italic;
			letter-spacing: 5px
		}

		.subhead.tagline {
			color: var(--white);
			font-family: var(--athletic-font);
			font-size: 1.4rem;
			font-style: var(--athletic-font-style);
			font-weight: var(--athletic-font-weight);
			margin-top: 0
		}

		.contact-page .subhead.tagline {
			margin-top: 1rem
		}

		.grey-section .subhead.tagline {
			color: var(--dark-blue);
			margin-top: 3%
		}

		@media screen and (min-width:1400px) {
			.tagline-section {
				padding-left: 16vw
			}
		}

		@media screen and (min-width:768px) {
			.tagline-col {
				padding-left: 0
			}

			.tagline-container {
				margin-left: 3vw
			}
		}

		@media screen and (min-width:992px) {
			.taglineRow {
				padding-left: .7rem
			}

			p.subhead.tagline {
				padding-left: 0
			}
		}

		.privacy-policy {
			margin-top: 5rem
		}

		.privacy-section h1 {
			font-size: 3.5rem;
			margin-bottom: 1.3rem;
			text-transform: none
		}

		#mentoring .container h2 {
			max-width: 38rem
		}

		.quote-section {
			background-blend-mode: multiply;
			background-image: linear-gradient(var(--quote-background-color), var(--quote-background-color)), url(/static/AdobeStock_145127324_soccer-field-db1961f5961c570695602ea1428ae6e1.jpeg);
			background-size: cover;
			margin-top: 8px;
			padding-left: .5rem;
			padding-right: .5rem;
			text-align: center
		}

		@media screen and (min-width:992px) {
			.quote-section {
				padding-bottom: 4rem;
				padding-top: 4rem
			}
		}

		.quote-section-cite {
			display: block;
			margin-top: .7rem
		}

		.quote-section.net-background {
			background-image: linear-gradient(var(--quote-background-color), var(--quote-background-color)), url(/static/AdobeStock_431541063_prev-net-afa706eff3aaf949fe776d64603453be.jpeg)
		}

		.net-background {
			margin-bottom: 4px
		}

		#john-levis .quote-section {
			margin-bottom: 1rem
		}

		@media screen and (min-width:992px) {
			#john-levis .quote-section {
				margin-bottom: 0
			}
		}

		.quote-section.grey-section {
			background-color: hsla(231, 7%, 64%, .8)
		}

		.quote-center {
			display: flex;
			justify-content: center
		}

		.education-section p {
			margin-bottom: .25rem
		}

		.education-rule {
			margin: .5rem 0
		}

		.about-page {
			padding-bottom: 2rem
		}

		@media screen and (min-width:992px) {
			.about-page hr {
				margin: 1.2rem 0 .7rem
			}

			.about-page {
				padding-bottom: 0
			}
		}

		.john-portrait-caption {
			margin-bottom: 2rem
		}

		.about-page li {
			margin-bottom: 1.6rem
		}

		.about-photo {
			aspect-ratio: 1/1;
			box-shadow: var(--photo-shadow);
			max-height: 400 px
		}

		.about-page .text-col.about-text-col,
		.about-photo {
			margin-left: auto;
			margin-right: auto
		}

		@media screen and (min-width:992px) {
			.about-page .text-col.about-text-col {
				margin-right: .7rem
			}

			.about-photo {
				margin-left: 0
			}

			.wide-col-gap {
				margin-right: 2rem
			}
		}

		.wheaton-row {
			margin-bottom: 1.3rem
		}

		.about-photo-caption {
			max-width: 400px
		}

		@media screen and (min-width:1200px) {
			.about-main-section {
				margin-bottom: 2rem
			}
		}

		hr.about-photo-divider {
			margin-bottom: 2rem;
			margin-top: 2rem
		}

		.about-page .text-col {
			margin-bottom: 2rem;
			margin-right: 0;
			max-width: 70ch
		}

		.about-header-break-one {
			display: none
		}

		@media screen and (min-width:576px) {
			.about-header-break-one {
				display: initial
			}
		}

		.mission-vision-container {
			margin-left: .75rem;
			padding-left: 0
		}

		@media screen and (min-width:576px) {
			.mission-vision-container {
				margin-left: 11vw
			}
		}

		@media screen and (min-width:768px) {
			.about-header-break-one {
				display: none
			}

			.mission-vision-container {
				margin-left: 3vw
			}
		}

		@media screen and (min-width:576px) {
			.about-header-break-two {
				display: none
			}
		}

		@media screen and (min-width:992px) {
			.mission-vision-container {
				margin-left: 11vw
			}

			.mission-vision-row {
				margin-left: -.1rem
			}
		}

		.wheaton-col {
			padding-top: 1rem
		}

		.about-page figcaption {
			color: #fff
		}

		.photos-background figcaption.about-photo-caption {
			margin-bottom: 0
		}

		.container.contact-container {
			max-width: -webkit-fit-content;
			max-width: -moz-fit-content;
			max-width: fit-content
		}

		#email .container {
			padding-left: 0
		}

		#email .coachquote-section .container {
			padding-left: 2rem
		}

		.dark-blue-section .contact-text-container {
			padding: 0
		}

		.contact-page .dark-blue-section .contact-text-container {
			padding-left: .3rem
		}

		@media screen and (min-width:768px) {
			.dark-blue-section .contact-text-container {
				padding-left: 0
			}
		}

		.contact-page .contact-section-crest-col {
			padding-left: 0
		}

		.contact-section-crest-col #Crest {
			height: 104px;
			position: relative;
			top: -9px
		}

		@media screen and (min-width:1400px) {
			.contact-section-crest-col {
				padding-right: 5vw
			}
		}

		.tagline-container.container {
			padding-left: 0
		}

		@media screen and (min-width:992px) {
			.tagline-row.row {
				margin-left: 0
			}
		}

		.card a {
			text-decoration: none
		}

		.card {
			min-height: 266px;
			padding-top: 69px
		}

		@media screen and (min-width:992px) {
			.card {
				padding-top: 38px
			}
		}

		.row .card {
			border-radius: 0
		}

		@media screen and (min-width:1400px) {
			.card {
				padding-top: 57px
			}
		}

		#pins {
			stroke: var(--grey);
			stroke-width: 3px;
			-webkit-filter: drop-shadow(3px 6px 8px rgba(0, 0, 0, .4));
			filter: drop-shadow(3px 6px 8px rgba(0, 0, 0, .4))
		}

		.st5 {
			font-family: var(--highlight-font);
			font-style: var(--highlight-font-style);
			font-weight: var(--highlight-font-weight)
		}

		@media screen and (min-width:992px) {
			.map-text {
				padding-left: 11vw
			}
		}

		.row.home-page-main-card-row {
			margin: 0
		}

		#seminars-and-workshops li {
			padding-left: 20px;
			text-indent: -21px
		}

		@media screen and (min-width:992px) {
			#seminars-and-workshops .row {
				align-items: flex-start;
				display: flex;
				flex-direction: row
			}
		}

		.sems-and-workshops {
			padding-left: 2rem;
			padding-right: 1rem
		}

		.sems-and-workshops h2 {
			font-size: 2.6rem
		}

		@media screen and (min-width:1400px) {

			.one-col-section.sems-and-workshops,
			div.sems-and-workshops {
				margin-left: auto;
				max-width: 70ch;
				padding-top: 2.4rem
			}
		}

		#mentoring li {
			padding-left: 20px;
			text-indent: -21px
		}

		@media screen and (min-width:992px) {

			.work-photo,
			.work-photo:first-of-type {
				margin-bottom: .6rem
			}
		}

		section#mission-vision-section {
			padding-bottom: 5px
		}

		@media screen and (min-width:768px) {
			section#mission-vision-section {
				border-bottom: 4px solid #fff;
				padding-bottom: 2rem;
				padding-bottom: 0
			}

			#mission-vision-section .mission-box {
				display: flex;
				justify-content: flex-start;
				padding-left: 2rem
			}

			.vision-box {
				border-right: #fff;
				border-right-style: solid;
				border-right-width: 4px;
				padding-left: 0;
				padding-right: 2rem
			}
		}

		@media screen and (min-width:992px) {
			#mission-vision-section .mission-box {
				max-width: 498px;
				padding: 3rem 4rem
			}

			#mission-vision-section .vision-box {
				padding: 3rem 4rem 3rem 0
			}
		}

		.vision {
			font-size: var(--mision-vision-font-size);
			padding-right: 3rem
		}

		@media screen and (min-width:768px) {
			.vision {
				padding-right: 0
			}
		}

		.mission {
			font-size: var(--mision-vision-font-size)
		}

		.mission-column {
			margin-left: 0
		}

		@media screen and (min-width:768px) {
			.mission-column {
				margin-left: 1rem
			}
		}

		.work-photo {
			box-shadow: var(--photo-shadow);
			padding-left: 1rem;
			padding-right: 1rem
		}

		.work-photo+figcaption {
			margin-bottom: 1rem;
			margin-top: 0
		}

		.work-photo:first-of-type {
			margin-bottom: 1rem
		}

		.mission-vision-box {
			background-color: var(--dark-blue);
			display: flex;
			flex-direction: column;
			height: -webkit-fit-content;
			height: -moz-fit-content;
			height: fit-content;
			justify-content: center
		}

		.mission-vision-box:first-of-type {
			margin-bottom: 5px;
			padding-bottom: 0
		}

		@media screen and (min-width:1200px) {
			.mission-vision-box:first-of-type {
				border-right: 4px solid #fff;
				margin-bottom: 0
			}
		}

		@media screen and (min-width:768px) {
			.mission-vision-box:first-of-type {
				display: flex;
				flex-direction: column;
				justify-content: flex-start;
				min-height: 198px;
				padding-bottom: 2rem
			}
		}

		#mission-vision-section {
			background-color: var(--dark-blue);
			padding-top: 0
		}

		#mission-vision-section p {
			color: var(--white);
			margin-bottom: 0
		}

		#mission-vision-section h3 {
			color: var(--light-blue)
		}

		@media screen and (min-width:768px) {
			#mission-vision-section {
				margin-top: 0;
				padding-top: 0
			}
		}

		#seminars-and-workshops .photos-background {
			background-color: #fff
		}

		#seminars-and-workshops figcaption {
			color: var(--dark-blue)
		}

		.photos-background figcaption {
			margin-bottom: 1rem;
			margin-left: auto;
			margin-right: auto
		}

		@media screen and (min-width:992px) {
			.photos-background figcaption {
				margin-left: 0
			}
		}

		#seminars-and-workshops .photos-background {
			margin-bottom: 2rem
		}

		.work-container .photos-background {
			background-color: #fff
		}

		#seminars-and-workshops {
			grid-area: seminars
		}

		#mentoring,
		.work-container {
			padding-top: 2rem
		}

		#mentoring {
			grid-area: mentoring
		}

		@media screen and (min-width:1096px) {
			#mentoring {
				padding-top: 2rem
			}

			.gatsby-image-wrapper.gatsby-image-wrapper-constrained.work-photo.joy-static-image {
				margin-top: 2rem
			}
		}

		.joy {
			grid-area: joy
		}

		.pyramid {
			grid-area: pyramid
		}

		.work-container {
			display: flex;
			flex-direction: column;
			padding-bottom: 2rem
		}

		@media screen and (min-width:716px) {
			.work-container {
				display: grid;
				grid-template-areas: "seminars" "pyramid" "joy" "mentoring";
				grid-template-rows: 1fr 1fr
			}
		}

		.work-area {
			margin-left: auto;
			margin-right: auto;
			padding-left: 2rem;
			padding-right: 1rem
		}

		.work-container .photos-background {
			display: flex;
			flex-direction: column;
			justify-content: flex-start;
			margin-left: auto;
			margin-right: auto;
			padding: 0 1rem
		}

		.work-container section {
			display: flex;
			flex-direction: column;
			justify-content: center;
			margin-left: .75rem;
			max-width: 80ch;
			padding: 0 1rem 0 0
		}

		@media screen and (min-width:576px) {
			.work-container section {
				margin-left: 11vw
			}
		}

		@media screen and (min-width:1096px) {
			.work-container {
				display: grid;
				grid-template-areas: "seminars pyramid" "mentoring joy";
				grid-template-columns: 1fr 1fr;
				grid-template-rows: 1fr 1fr
			}

			.work-area {
				margin-left: auto;
				margin-right: 0
			}

			.work-container .photos-background {
				margin-left: 0
			}
		}

		.work-header-break-one,
		.work-header-break-two {
			display: none
		}

		@media screen and (min-width:396px) {
			.work-header-break-two {
				display: none
			}

			.work-header-break-one {
				display: initial
			}
		}

		section.work-area:first-of-type {
			padding-bottom: 1rem
		}

		@media screen and (min-width:576px) {
			.work-header-break-two {
				display: initial
			}

			.work-header-break-one {
				display: none
			}
		}

		@media screen and (min-width:768px) {
			section.work-area:first-of-type {
				padding-bottom: 0
			}

			.work-header-break-two {
				display: none
			}
		}

		.work-area ul {
			margin-bottom: 0
		}

CSS . "\t";
