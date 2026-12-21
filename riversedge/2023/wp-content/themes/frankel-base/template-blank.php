<?php 
/* Template Name: Blank Page */ 

get_header(); ?>



<!-- Header
================================================== -->
<div class="header" style="background-color:#fff; position:static;">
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


<div class="uk-position-relative" style="z-index:9999; background:var(--white);">
	
	
<!-- Content
================================================== -->	
<div class="uk-section uk-section-large uk-position-relative uk-padding" style="background: url(<?php echo get_template_directory_uri(); ?>/images/splash.png) bottom center no-repeat; background-size:100%;">
	<div class="uk-container uk-position-relative">
					
		<div class="uk-position-relative uk-text-center">
			<h1 class="title-top" style="color:#404343"><i><?php the_title(); ?></i></h1>
		</div>
		
		<div class="uk-height-small uk-visible@m"></div>
		
		<div class="uk-width-3-4@m uk-align-center">
			<?php the_content(); ?>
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