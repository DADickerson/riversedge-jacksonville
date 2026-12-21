<?php 
/* Template Name: Temp Thankyou NEW 2 */ 

get_header(); ?>


<div uk-sticky="media:@m">

<!-- Header
================================================== -->
<div class="header" style="background-color:#fff;">
	<div class="uk-container-alt">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-expand">
				<a href="<?php echo home_url(); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/rivers-logo-head.png" class="logo" /></a>
			</div>
			<div class="uk-width-auto">
				<a href="#contact" class="button" uk-scroll>CONTACT</a>
			</div>
		</div>

	</div><!-- container -->
</div>

<!-- Slideshow
================================================== -->
<div id="slideshow" class="slideshow uk-position-relative uk-visible@m" uk-slideshow="max-height:450">
	<ul class="uk-slideshow-items overlay">
		<li>
			<img src="<?php echo get_template_directory_uri(); ?>/images/RE_View_01_Final.jpg" alt="riversedge" uk-cover>
			<div class="hero uk-position-absolute uk-position-top-left uk-position-large uk-width-1-2@m uk-text-left above" style="z-index:9999;">
				<h1 class="title-hero2" style="color:#ffffff; font-size:6.50em; margin-bottom:0;"><i>Thank You</i></h1>
				<h3 class="" style="font-size:2.750em; color:#ffffff; margin:-55px 0 0 30%;"></h3>
				
				<p style="font-weight:600; font-size:1.5em; line-height:1.5em; width:85%; color:#fff;"></p>
			</div>
			
		</li>
	</ul>
</div>

<!-- Slideshow Mobile-->
<div id="slideshow" class="slideshow uk-position-relative uk-hidden@m" uk-slideshow="min-height:550">
	<ul class="uk-slideshow-items">
		<li style="margin-top:50px;">
			<img src="<?php echo get_template_directory_uri(); ?>/images/hero-landing-temp.jpg" alt="riversedge" uk-cover>
			<div class="hero uk-position-absolute uk-position-top-left uk-position-large uk-width-1-1 uk-text-left">
				<h1 style="color:#ffffff;"><i>Thank You</i></h1>
				<h3 class="title-hero" style="color:#ffffff; margin-left: 23%; margin-top:-10px;"></h3>
				
				<p style="font-weight:600; font-size:1.2em; line-height:1.5em; color:#fff;"></p>
			</div>
			
		</li>
	</ul>
</div>


</div>
<div class="uk-position-relative" style="z-index:9999; background:var(--white);">
	
	
<!-- Welcome
================================================== -->	
<div class="uk-section">
	<div class="uk-container">
		<h4 class="uk-margin-remove uk-text-left font15">We appreciate your interest in RiversEdge. A member of our team will review your submission and contact you shortly.</h4>
		
		<div class="uk-flex uk-flex-left uk-text-left uk-margin-bottom uk-padding uk-padding-remove-left">
			<a href="#" class="button" style="font-style: normal;" uk-scroll>Home</a>
			<a href="#" class="button" style="font-style: normal; margin-left: 10px;" uk-scroll>Contact</a>
		</div>
	</div>
</div>

<!-- Before Bottom
================================================== -->
<div class="uk-grid-collapse uk-flex-bottom" uk-grid>
	<div class="uk-width-1-2@m">

		<div class="uk-padding-large uk-flex uk-flex-right" style="background-color:#057;">
			<div class="uk-width-3-5@m">
				<img src="<?php echo get_template_directory_uri(); ?>/images/river-logo-bottom.png" class="uk-padding uk-padding-remove-horizontal" />

				<div class="uk-child-width-1-4 uk-grid-small uk-flex-center uk-text-center" uk-grid>
					<div><a href="https://www.instagram.com/riversedgejax/"><img src="<?php echo get_template_directory_uri(); ?>/images/insta-logo.png" class="" /></a></div>
					<div><a href="https://twitter.com/riversedgejax"><img src="<?php echo get_template_directory_uri(); ?>/images/twitter-logo.png" class="" /></a></div>
					<div><a href=" https://www.linkedin.com/company/riversedgejax/"><img src="<?php echo get_template_directory_uri(); ?>/images/linkedin-logo.png" class="" /></a></div>
					<div><a href="https://www.facebook.com/riversedgejax"><img src="<?php echo get_template_directory_uri(); ?>/images/facebook-logo.png" class="" /></a></div>
				</div>
				<p class="font-secondary uk-text-center" style="font-size:.83em;"><a href="mailto:riversedge@phccap.com" style="color: #fff;">riversedge@phccap.com</a> | <a href="tel:214-389-0810" style="color: #fff;">214-389-0810</a></p>
			</div>
		</div>
	</div>

	<div class="uk-width-1-2@m">
		<div class="uk-cover-container">
			<canvas width="1200" height="850"></canvas>
			<img src="<?php echo get_template_directory_uri(); ?>/images/map.png" uk-cover />
		</div>
	</div>
</div>

</div>

<?php get_footer(); ?>