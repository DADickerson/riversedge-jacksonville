<?php 
/* Template Name: RSVP page */ 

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
				<a href="https://riversedgejax.com" class="button">DISCOVER</a>
				<a href="#rsvp" class="button" uk-scroll>CONTACT</a>
			</div>
		</div>

	</div><!-- container -->
</div>

<!-- Slideshow
================================================== -->
<div id="slideshow" class="slideshow uk-position-relative" uk-slideshow="min-height:500">
	<ul class="uk-slideshow-items">
		<li>
			<img src="<?php echo get_field('hero')['url']; ?>" alt="riversedge" uk-cover>
			
			<div class="uk-position-absolute uk-position-center uk-position-large uk-width-1-1 uk-text-center" uk-scrollspy="cls:uk-animation-fade; delay:500">
				<div class="slideshow-text uk-text-light">
					
					<div><img src="<?php echo get_template_directory_uri(); ?>/images/RiversEdge-Logo.png" style="max-width:700px; width:100%;" /></div>
					
					<a href="#rsvp" class="button3 uk-padding uk-text-uppercase" uk-scroll>Unveiling Event</a>
					<p style="color: #fff;">RSVP BELOW</p>
					<img src="<?php echo get_template_directory_uri(); ?>/images/arrow.png">
				</div>
			</div>	

			<div class="uk-position-absolute uk-position-center-left uk-position-large" uk-scrollspy="cls:uk-animation-fade; delay:500" uk-parallax="target:#slideshow; start:0; end: 100%; opacity: 1,0; y:-100, -800; easing:1">
			</div>
		</li>
	</ul>
</div>


</div>

<div class="uk-position-relative" style="z-index:9999; background:var(--white);">
	
<!-- Section
================================================== -->
<div class="uk-section uk-section-default">
	<div uk-grid>
		<div class="uk-width-2-5@m">
			<div class="uk-cover-container">
				<canvas width="800" height="500"></canvas>
				<img src="<?php echo get_field('intro')['image']['url']; ?>" uk-cover />
			</div>
		</div>
		
		<div class="uk-width-1-2@m">
			<div class="uk-card uk-card-default uk-card-body uk-card-large uk-text-center intro-pull">
				<h4 style="color:#005b71; margin:20px 0 0;"><?php echo get_field('intro')['sup_title']; ?></h4>
				<h1 class="title4 uk-margin-small-top uk-margin-remove-bottom"><i><?php echo get_field('intro')['title']; ?></i></h1>
				<h4 style="color:#005b71; margin:20px 0 0; "><?php echo get_field('intro')['sub_title']; ?></h4>
				
				<img src="<?php echo get_template_directory_uri(); ?>/images/riversedge-logo.png" class="logo-intro">
			</div>
		</div>
	</div>
</div>



<!-- Body
================================================== -->
<div class="uk-section-default uk-section-xlarge uk-section-default uk-position-relative" style="background: url(<?php echo get_template_directory_uri(); ?>/images/splash.png) bottom center no-repeat; background-size:100%;">
	<div class="uk-container uk-position-relative">
		<div class="uk-width-1-2@m uk-position-relative uk-text-uppercase uk-text-center">
			<h1 class="title2" style="color:#404343"><i><?php echo get_field('body')['title']; ?></i></h1>
			<h4 class="uk-margin-remove-top" style="color:#005B72"><?php echo get_field('body')['sub_title']; ?></h4>
		</div>
		<div uk-grid>
			<div class="uk-width-1-2@m">
				<div class="skewed-box">
					<?php echo get_field('body')['text']; ?>
				</div>
			</div>
			<div class="uk-width-1-2@m uk-flex-first">
				<img src="<?php echo get_field('body')['image']['url']; ?>" class="uk-position-relative" style="z-index:3;" />
			</div>
		</div>
	</div>
</div>


<!-- Section
================================================== -->
<div class="content uk-section uk-position-relative"></div>

<!-- Itinerary
================================================== -->
<div class="uk-section-xsmall" style="background: url(<?php echo get_template_directory_uri(); ?>/images/event-background.png) center no-repeat; background-size:cover;">
	
	<div class="uk-container uk-position-relative" style="top:-240px; margin-bottom:-200px;">

		<h1 class="uk-text-center title3 uk-position-relative"  style="color:#404343; z-index:3;"><i>Event Itinerary</i></h1>
			
		<div class="uk-grid-small uk-visible@m" uk-grid>
			<div class="uk-width-expand">
				<div class="uk-grid-small" uk-grid>
					<div class="uk-width-1-4">
						<div class="uk-cover-container">
							<canvas width="300" height="280"></canvas>
							<img src="<?php echo get_field('itinerary')['images'][0]['url']; ?>" uk-cover />
						</div>
					</div>

					<div class="uk-width-expand">
						<div class="uk-cover-container">
							<canvas width="300" height="200"></canvas>
							<img src="<?php echo get_field('itinerary')['images'][1]['url']; ?>" uk-cover />
						</div>
					</div>

					<div class="uk-width-1-1">
						<div class="uk-cover-container">
							<canvas width="300" height="200"></canvas>
							<img src="<?php echo get_field('itinerary')['images'][2]['url']; ?>" uk-cover />
						</div>
					</div>
				</div>
			</div>
			<div class="uk-width-1-4">
				<div class="uk-cover-container">
					<canvas width="280" height="415"></canvas>
					<img src="<?php echo get_field('itinerary')['images'][3]['url']; ?>" uk-cover />
				</div>
			</div>
		</div>
		
		<div class="uk-child-width-1-4@m" uk-grid uk-scrollspy="target: > div; cls: uk-animation-fade; delay: 250">
			<div class="reverse-skew">
				<div class="uk-text-center uk-text-uppercase" style="color:#057;">November</div>
				<div class="date uk-text-center"><h1 style="font-family:var(--primary-font)"><i>8th</i></h1></div>
			</div>
			
			<?php if(get_field('itinerary')['events']): foreach(get_field('itinerary')['events'] as $event): ?>
			<div>
				<div class="event-time"><?php echo $event['time']; ?></div>
				<h3 class="uk-margin-remove-top" style="font-family:var(--primary-font); font-style:italic;"><?php echo $event['title']; ?></h3>
				<p class="uk-text-light font-secondary font8 lh8 uk-margin-remove-top"><?php echo $event['text']; ?></p>
			</div>
			<?php endforeach; endif; ?>
		</div>
		
		
				<div class="uk-grid-small uk-child-width-1-1 uk-hidden@m" uk-grid>
			<div>
				<div class="uk-cover-container">
					<canvas width="300" height="280"></canvas>
					<img src="<?php echo get_field('itinerary')['images'][0]['url']; ?>" uk-cover />
				</div>
			</div>
		
			<div>
				<div class="uk-cover-container">
					<canvas width="300" height="200"></canvas>
					<img src="<?php echo get_field('itinerary')['images'][1]['url']; ?>" uk-cover />
				</div>
			</div>
		
			<div>
				<div class="uk-cover-container">
					<canvas width="300" height="200"></canvas>
					<img src="<?php echo get_field('itinerary')['images'][2]['url']; ?>" uk-cover />
				</div>
			</div>
		
			<div>
				<div class="uk-cover-container">
					<canvas width="280" height="415"></canvas>
					<img src="<?php echo get_field('itinerary')['images'][3]['url']; ?>" uk-cover />
				</div>
			</div>
		</div>

	</div>
</div>


<!-- Form
================================================== -->
<div class="uk-section" id="rsvp">
	<div class="uk-container uk-container-small form-pull">

		<h1 class="uk-text-center title3"  style="color:#404343;"><i>Join the Celebration</i></h1>
		<h4 class="uk-text-center" style="color:#005B72">on the St. Johns</h4>
		
		<div class="uk-width-1-1@m uk-card uk-card-default uk-card-body uk-position-relative" style="z-index:3;">
			<?php $shortcode = get_field('footer')['form_shortcode']; echo do_shortcode($shortcode); ?>
		</div>
		
	</div>
</div>

<!-- Before Bottom
================================================== -->
<div class="uk-grid-collapse uk-flex-bottom" style="background-color:#057;" uk-grid>
	<div class="uk-width-1-2@m">
		<div class="uk-padding-large uk-flex uk-flex-right">
			<div class="uk-width-3-5@m">
				<img src="<?php echo get_field('footer')['logo']['url']; ?>" class="uk-padding uk-padding-remove-horizontal" />

				<p style="color:#ffffff; font-family:var(--secondary-font)"><?php echo get_field('footer')['text']; ?></p>
				<p class="font-tertiary" style="font-size:1.200em;"><a href="mailto:<?php echo get_field('footer')['email']; ?>" style="color: #fff;"><?php echo get_field('footer')['email']; ?></a></p>
			</div>
		</div>
	</div>

	<div class="uk-width-1-2@m">
		<img src="<?php echo get_field('footer')['map']['url']; ?>" class="uk-width-1-1@m" />
	</div>
</div>

</div>

<?php get_footer(); ?>