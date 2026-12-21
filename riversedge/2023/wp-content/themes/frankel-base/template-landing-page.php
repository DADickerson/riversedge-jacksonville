<?php 
/* Template Name: Landing Page page */ 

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
<div id="slideshow" class="slideshow uk-position-relative uk-visible@m" uk-slideshow="min-height:550">
	<ul class="uk-slideshow-items">
		<li>
			<img src="<?php echo get_field('hero', 125)['image']['url'];?>" alt="riversedge" uk-cover>
			<div class="hero uk-position-absolute uk-position-top-left uk-position-large uk-width-1-2@m uk-text-left">
				<h1 style="color:#ffffff; font-size:6.50em; margin-bottom:0;"><i><?php echo get_field('hero')['title'];?></i></h1>
				<h3 class="title-hero" style="font-size:2.750em; color:#ffffff; margin:-55px 0 0 30%;"><?php echo get_field('hero')['sub_title'];?></h3>
				
				<p style="font-weight:600; font-size:1.5em; line-height:1.5em; width:85%; color:#fff;"><?php echo get_field('hero')['text'];?></p>
			</div>
			
			<div class="move uk-position-absolute uk-position-bottom-center uk-position-large uk-width-1-1 uk-text-center" uk-scrollspy="cls:uk-animation-fade; delay:500">
				<img src="<?php echo get_template_directory_uri(); ?>/images/arrow-landing.png">
			</div>	

			<div class="uk-position-absolute uk-position-center-left uk-position-large" uk-scrollspy="cls:uk-animation-fade; delay:500" uk-parallax="target:#slideshow; start:0; end: 100%; opacity: 1,0; y:-100, -800; easing:1">
			</div>
		</li>
	</ul>
</div>

<!-- Slideshow Mobile-->
<div id="slideshow" class="slideshow uk-position-relative uk-hidden@m" uk-slideshow="min-height:550">
	<ul class="uk-slideshow-items">
		<li style="margin-top:50px;">
			<img src="<?php echo get_field('hero')['image']['url'];?>" alt="riversedge" uk-cover>
			<div class="hero uk-position-absolute uk-position-top-left uk-position-large uk-width-1-1 uk-text-left">
				<h1 style="color:#ffffff;"><i><?php echo get_field('hero')['title'];?></i></h1>
				<h3 class="title-hero" style="color:#ffffff; margin-left: 23%; margin-top:-10px;"><?php echo get_field('hero')['sub_title'];?></h3>
				
				<p style="font-weight:600; font-size:1.2em; line-height:1.5em; color:#fff;"><?php echo get_field('hero')['text'];?></p>
			</div>
			
			<div class="move uk-position-absolute uk-position-bottom-center uk-position-large uk-width-1-1 uk-text-center" uk-scrollspy="cls:uk-animation-fade; delay:500">
				<img src="<?php echo get_template_directory_uri(); ?>/images/arrow-landing.png">
			</div>	

			<div class="uk-position-absolute uk-position-center-left uk-position-large" uk-scrollspy="cls:uk-animation-fade; delay:500" uk-parallax="target:#slideshow; start:0; end: 100%; opacity: 1,0; y:-100, -800; easing:1">
			</div>
		</li>
	</ul>
</div>


</div>
<div class="uk-position-relative" style="z-index:9999; background:var(--white);">
	
<!-- Welcome
================================================== -->	
<div class="uk-section uk-section-large uk-position-relative uk-padding" style="background: url(<?php echo get_template_directory_uri(); ?>/images/splash.png) bottom center no-repeat; background-size:100%;">
	<div class="uk-container-expand uk-position-relative">
		
		<div hidden>
		
			<h1 class="title-top uk-text-center" style="font-style:italic;">A Bold Vision Realized</h1>
			<p class="uk-text-center uk-container uk-container-small" style="color:#005b72;">Take a glimpse into the future of RiversEdge and how it will transform the Southbank into a vibrant destination for the community.</p>
			
			<div class="uk-container uk-padding uk-padding-remove-top"><img src="<?php echo get_template_directory_uri(); ?>/images/video-placeholder.png"/> <!--<video src="" width="1800" height="1200" loop muted playsinline uk-video="autoplay: inview"></video>--></div>

		</div>
		
					
		<div class="uk-position-relative uk-text-center">
			<h1 class="title-top" style="color:#404343"><i><?php echo get_field('welcome')['title'];?> <?php echo get_field('welcome')['sub_title'];?></i></h1>
		</div>
		
		<div class="uk-height-small uk-visible@m"></div>
		
		<div uk-grid>
			<div class="uk-width-1-2@m">
				<div class="skewed-box4" style="color:#000;">
					<p class="uk-text-left" style="color: #000;"><?php echo get_field('welcome')['text'];?></p>
					
					<?php echo do_shortcode('[contact-form-7 id="168" title="Landing Page Download Form"]'); ?>
				</div>
			</div>
			<div class="uk-width-1-2@m uk-flex-first">
				<img src="<?php echo get_field('welcome')['image']['url'];?>" class="uk-position-relative" style="z-index:3;" />
			</div>
		</div>
	</div>
</div>


<!-- Project Highlights
================================================== -->	
<div class="uk-section-xsmall" style="background: url(<?php echo get_template_directory_uri(); ?>/images/bg-highlights.jpg) center no-repeat; background-size:cover;">
	
	<div class="uk-container uk-position-relative uk-padding-large">
		
	<h1 class="title6 uk-text-center" style="color:#ffffff; font-style:italic"><?php echo get_field('stats')['title'];?></h1>
		
		<?php if(get_field('stats')['items']): ?>
		<div class="uk-text-center uk-child-width-1-3@m uk-grid-large" uk-grid>
		<?php foreach(get_field('stats')['items'] as $item): ?>
			<div class="uk-margin-top"><strong><h2 style="font-size: 65px; font-family:var(--primary-font); color:#ffffff; margin-bottom:15px;"><i><?php echo $item['stat']; ?></i></h2></strong><h3 class="font-skinny" style="margin-top:0; margin-bottom:25px;"><?php echo $item['text']; ?></h3></div>
		<?php endforeach; ?>
		</div>
		<?php endif; ?>
		
	</div>
</div>


<!-- Jacksonville
================================================== -->
<div class="uk-section-default uk-section-large uk-position-relative" style="background: url(<?php echo get_template_directory_uri(); ?>/images/background-splash.png) top left no-repeat; background-size:80%; background-position:-45% 85%;">
	<div class="uk-container-expand uk-position-relative">
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<h4 class="uk-margin-remove uk-text-right@m uk-text-center"><?php echo get_field('location')['sup_title'];?></h4>
				<h1 class="title2 uk-text-right@m uk-text-center" style="color:#404343; margin-top:0; margin-bottom:15px;"><i><?php echo get_field('location')['title'];?></i></h1>
				<div class="skewed-box3">
					<p class="uk-text-left" style="color: #000;"><?php echo get_field('location')['text'];?></p>
					<div><a href="#contact" class="button" style="font-style: normal;" uk-scroll>CONTACT US</a></div>
				</div>
			</div>
			<div class="uk-width-1-2@m uk-position-relative">
				<img src="<?php echo get_field('location')['image']['url'];?>" class="uk-position-relative" style="z-index:3;" />
			</div>
		</div>

	</div>
</div>


<!-- Section
================================================== -->
<div class="uk-section uk-background-cover" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/landing-banner.jpg);">
	<div class="uk-container">
		<h3 class="uk-text-left uk-visible@m" style="color:#ffffff; font-size:2.0em;">So Much to See, Do &</h3>
		<h3 class="uk-text-center uk-hidden@m" style="color:#ffffff; font-size:1.5em;">So Much to See, Do &</h3>
		<h1 class="title5 uk-visible@m" style="color:#ffffff; margin-left:30px; margin-top:-20px;"><i>Experience</i></h1>
		<h1 class="title5 uk-hidden@m" style="color:#ffffff; margin-left:90px; margin-top:-20px;"><i>Experience</i></h1>
	</div>
</div>


<!-- The Parks
================================================== -->
<div class="uk-section">
	<div class="uk-container uk-container-small uk-padding">
		<h1 class="uk-text-center title-top small"  style=" color:#404343;"><i><?php echo get_field('parks')['title'];?></i></h1>
		<p class="uk-text-center uk-width-1-2@m uk-align-center" style="color:#005b72;"><?php echo get_field('parks')['text'];?></p>
	</div>

	<?php if(get_field('parks')['parks']): $i=1; ?>
	<div class="uk-container-expand" >
		<?php foreach(get_field('parks')['parks'] as $park): ?>
		<div class="uk-card uk-card-default uk-grid-collapse uk-child-width-1-3@m uk-margin-large <?php if($i%2 == 1): ?> margin-shift-right <?php else: ?> margin-shift-left <?php endif; ?>" style="" uk-grid>
			<div class="<?php if($i%2 == 1): ?> uk-card-media-left <?php else: ?> uk-flex-last@m uk-card-media-right<?php endif; ?> uk-cover-container uk-width-2-3@m">
				<img src="<?php echo $park['image']['url']; ?>" alt="" uk-cover>
				<canvas width="600" height="400"></canvas>
			</div>
			<div>
				<div class="uk-card-body">
					<h4 class="uk-card-title"  style=" color:#005b72;"><?php echo $park['title']; ?></h4>
					<p><?php echo $park['text']; ?></p>
				</div>
			</div>
		</div>
		<?php $i++; endforeach; ?>
	</div>
	<?php endif; ?>
</div>

<!-- Art is Everywhere 
================================================== -->
<div class="uk-section uk-margin-large">
	<h1 class="title-top uk-text-center uk-container" style="font-style:italic"><?php echo get_field('art')['title'];?></h1>
	<div class="uk-container-expand uk-visible@m" style="margin-top:125px;">
		
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-2-5@m">
				<div class="skewed-box" style="z-index:4;">
					<h4 style="font-style: normal; font-size:1.25em;"><?php echo get_field('art')['block_01']['title'];?></h4>
					<p class="uk-text-left"><?php echo get_field('art')['block_01']['text'];?></p>
					<p><b><?php echo get_field('art')['block_01']['sub_title'];?></b></p>
					
					<div class="uk-position-absolute" style="width:45%; z-index:4; right:25px;"><img src="<?php echo get_template_directory_uri(); ?>/images/riversedge-logo.png"></div>	
				</div>
			</div>
	
			<div class="uk-width-expand@m uk-flex-first">
				<div class="uk-cover-container">
					<canvas width="1200" height="700"></canvas>
					<img src="<?php echo get_field('art')['block_01']['image']['url'];?>" uk-cover />
				</div>
			</div>
		</div>

		<div style="margin-top: 200px;" class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="skewed-box2" style="top:0;">
					<h4 style="font-style: normal; font-size:1.25em;"><?php echo get_field('art')['block_02']['title'];?></h4>
					<p class="uk-text-left"><?php echo get_field('art')['block_02']['text'];?></p>
				</div>
			</div>
			<div class="uk-width-expand@m">
				<img src="<?php echo get_field('art')['block_02']['image']['url'];?>" class="uk-position-relative" style="z-index:3; width:100%; margin-top:0px;" />
			</div>
		</div>
	</div>
	
	<!-- Art is Everywhere Mobile -->	
	<div class="uk-container-expand uk-hidden@m" style="margin:75px 0 150px;">
		<img src="<?php echo get_field('art')['block_01']['image']['url'];?>" class="uk-position-relative" style="z-index:3; width:99%; margin-top:0px;" />
		
		<div class="uk-card uk-card-body uk-card-default">
			<h4 style="font-style: normal; font-size:1.25em;"><?php echo get_field('art')['block_01']['title'];?></h4>
			<p class="uk-text-left"><?php echo get_field('art')['block_01']['text'];?></p>
			<p><b><?php echo get_field('art')['block_01']['sub_title'];?></b></p>
		</div>
					
		<img src="<?php echo get_template_directory_uri(); ?>/images/heartofthepark-comingsoon1.jpg" class="uk-margin-large-top" />
		<div class="uk-card uk-card-body uk-card-default">
			<h4 style="font-style: normal; font-size:1.25em;"><?php echo get_field('art')['block_02']['title'];?></h4>
			<p class="uk-text-left"><?php echo get_field('art')['block_02']['text'];?></p>
		</div>
	</div>
</div>


<!-- Section
================================================== -->
<div class="content uk-section uk-section-large uk-position-relative"></div>


<!-- Itinerary
================================================== -->
<div class="uk-section-xsmall" style="background: url(<?php echo get_template_directory_uri(); ?>/images/bg-rsvp-living.jpg) center no-repeat; background-size:cover;">
	
	<div class="uk-container uk-position-relative" style="top:-320px; margin-bottom: -250px;">

		<h1 class="title-top uk-text-center" style="font-style:italic"><?php echo get_field('living')['title'];?></h1>
		<p class="uk-text-center" style="color:#005b72;"><?php echo get_field('living')['text'];?></p>
		
		<div class="uk-grid-small uk-visible@m" uk-grid>
			<div class="uk-width-expand">
				<div class="uk-grid-small" uk-grid>
					<div class="uk-width-1-4">
						<div class="uk-cover-container">
							<canvas width="300" height="365"></canvas>
							<img src="<?php echo get_field('living')['photos'][0]['url']; ?>" uk-cover />
						</div>
					</div>

					<div class="uk-width-expand">
						<div class="uk-cover-container">
							<canvas width="300" height="260"></canvas>
							<img src="<?php echo get_field('living')['photos'][1]['url']; ?>" uk-cover />
						</div>
					</div>

					<div class="uk-width-1-1">
						<div class="uk-cover-container">
							<canvas width="300" height="260"></canvas>
							<img src="<?php echo get_field('living')['photos'][2]['url']; ?>" uk-cover />
						</div>
					</div>
				</div>
			</div>
			<div class="uk-width-1-4">
				<div class="uk-cover-container">
					<canvas width="280" height="535"></canvas>
					<img src="<?php echo get_field('living')['photos'][3]['url']; ?>" uk-cover />
				</div>
			</div>
		</div>
		<!-- Mobile Images -->
		<div class="uk-grid-small uk-child-width-1-1 uk-hidden@m" uk-grid>
			<div>
				<div class="uk-cover-container">
					<canvas width="300" height="280"></canvas>
					<img src="<?php echo get_field('living')['photos'][0]['url']; ?>" uk-cover />
				</div>
			</div>
		
			<div>
				<div class="uk-cover-container">
					<canvas width="300" height="200"></canvas>
					<img src="<?php echo get_field('living')['photos'][1]['url']; ?>" uk-cover />
				</div>
			</div>
		
			<div>
				<div class="uk-cover-container">
					<canvas width="300" height="200"></canvas>
					<img src="<?php echo get_field('living')['photos'][2]['url']; ?>" uk-cover />
				</div>
			</div>
		
			<div>
				<div class="uk-cover-container">
					<canvas width="280" height="415"></canvas>
					<img src="<?php echo get_field('living')['photos'][3]['url']; ?>" uk-cover />
				</div>
			</div>
		</div>
		
		<!-- End Mobile Images -->
			
		<?php if(get_field('living')['items']): ?>
		<div class="uk-child-width-1-3@m uk-padding-large" style="margin-top:-10px;" uk-grid uk-scrollspy="target:> div; cls: uk-animation-fade; delay: 250">
			<?php foreach(get_field('living')['items'] as $item): ?>
			<div>
				<?php /*<div class="event-time">11:30 am - 12:30 pm</div>*/ ?>
				<h3 class="uk-margin-remove-top" style="font-family:var(--primary-font); font-style:italic"><?php echo $item['title']; ?></h3>
				<p class="uk-text-light font-secondary font8 lh8 uk-margin-remove-top"><?php echo $item['text']; ?></p>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
		<div class="uk-text-center"><a href="#contact" class="button" style="font-style: normal;" uk-scroll>Learn More</a></div>

	</div>
</div>


<!-- PRESTON HOLLOW
================================================== -->
<div class="uk-container uk-visible\@m" style="margin-top: 170px;">
	<div class="uk-flex-middle" uk-grid>
		<div class="uk-width-1-2@m">
			<div class="skewed-box">
				<h4 style="font-style: normal; font-size:1.25em;"><?php echo get_field('partner')['title'];?></h4>
				<p class="uk-text-left" style="color: #000;"><?php echo get_field('partner')['text'];?></p>
				<div><a href="#contact" class="button" style="font-style: normal;" uk-scroll>Contact</a></div>
			</div>
		</div>
		<div class="uk-width-1-2@m uk-flex-first uk-visible@m">
			<img src="<?php echo get_field('partner')['logo']['url']; ?>" class="uk-position-relative" style="z-index:3; width:70%; margin-top:-12%;" />
		</div>
		<div class="uk-width-1-2@m uk-flex-first uk-hidden@m">
			<img src="<?php echo get_field('partner')['logo']['url']; ?>" class="uk-position-relative" style="z-index:3; width:70%; margin-left:55px; margin-top:-30%;" />
		</div>
	</div>
</div>


<!-- Form
================================================== -->
<div class="uk-section uk-padding-remove-top" id="contact">
	<div class="uk-container uk-container-small uk-visible@m" style="margin-bottom: -150px;">

		<h1 class="uk-text-center title3"  style=" color:#404343;"><i><?php echo get_field('contact')['title'];?></i></h1>
		<div class="uk-width-1-1@m uk-card uk-card-default uk-card-body uk-position-relative" style="z-index:3;">
			<div>
				<?php echo do_shortcode(get_field('contact')['form_shortcode']); ?>
			</div>
			
		</div>
	</div>
	
	<!-- Mobile Form -->
	<div class="uk-container uk-container-small uk-hidden@m" style="margin-bottom: 70px; margin-top: -20px;">
	
		<h1 class="uk-text-center title3"  style=" color:#404343;"><i><?php echo get_field('contact')['title'];?></i></h1>
		<div class="uk-width-1-1@m uk-card uk-card-default uk-card-body uk-position-relative" style="z-index:3;">
			<div>
				<?php echo do_shortcode(get_field('contact')['form_shortcode']); ?>
			</div>
			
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