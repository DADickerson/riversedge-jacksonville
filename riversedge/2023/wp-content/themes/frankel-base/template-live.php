<?php 
/* Template Name: Live Page */ 

get_header('new'); ?>


<!-- Slideshow
================================================== -->
<div id="slideshow" class="slideshow uk-position-relative" uk-slideshow="min-height:550">
	<ul class="uk-slideshow-items overlay">
		<li>
			<img src="<?php echo get_template_directory_uri(); ?>/images/live-hero.jpg" alt="riversedge" uk-cover>
			<div class="hero-overlay"></div>
			<div class="uk-position-center-left uk-width-1-1">
				<div class="uk-container uk-container-large uk-text-contrast">
					<h1 class="title">Live at<br />RiversEdge</h1>
				</div>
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
<div class="uk-position-relative" style="z-index:9999; background:var(--white); overflow-x:hidden;">
	
	
<!-- Welcome
================================================== -->	
<div class="uk-section uk-section-large uk-section-primary uk-text-contrast uk-text-center">
	<div class="uk-container">
		
		<div class="uk-width-5-6@m uk-align-center">
			<h1 class="title alt uk-margin-bottom">Luxury Townhomes in Jacksonville, FL</h1>
			
			<p class="uk-text-large">Explore the possibilities with Toll Brothers at RiversEdge. Toll Brothers luxury townhomes have the space and first-rate views you’ll want to see every day. On the banks of the St. Johns River, find 3-story floor plans with wonderful personalization options, 2-car garages, optional elevators, rooftop terraces—all within walking distance to the scenic Southbank Riverwalk. Experience your dream lifestyle with convenient access to walking paths, trending restaurants, shopping districts, and outdoor recreation.</p>
			
			<p><a href="#modals" class="uk-button uk-button-contrast" uk-scroll>View Models</a></p>
		</div>
		
	</div>
</div>


<div uk-scrollspy="cls: uk-animation-fade; repeat: false">
	<video id="lazy-video" src="<?php echo get_template_directory_uri(); ?>/images/riversedge-toll-brothers.mp4" width="1920" height="780" controls playsinline muted uk-video></video>
</div>

<script>
	document.addEventListener('DOMContentLoaded', () => {
		const video = document.getElementById('lazy-video');
		UIkit.util.on(video.parentElement, 'inview', () => {
			if (video.paused) {
				video.play();
			}
		});
	});
</script>


<!-- Content
================================================== -->
<div class="uk-section-default uk-section-large uk-position-relative" id="modals">
	<div class="uk-container">
		
		<div class="uk-text-center uk-margin-large-bottom">
			<h1 class="title">This Is<br />Life on the St. Johns</h1>
		</div>
		<p class="uk-text-center uk-text-primary uk-width-3-5@m uk-align-center w600">Discover the luxury and elegance waiting for you at RiversEdge, with stunning townhomes by Toll Brothers. Contact us today to explore these beautifully crafted residences and find your perfect home in this vibrant riverfront community where you can enjoy Life on the St. Johns.</p>
		<p class="uk-text-center uk-text-primary uk-width-3-5@m uk-align-center w600">
			Email us at <a href="mailto:FLOnlineSales@TolBrothers.com">FLOnlineSales@TolBrothers.com</a> 
			or give us a call at <a href="tel:8448717466">844-871-7466</a>.
		</p>
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-left" uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<p class="uk-text-primary uk-text-large">Luxury Residences</p>
					<p>From 1,800+ square feet to all-access rooftop terraces on every townhome, luxury lives at RiversEdge. You get the best of both worlds—indoor-outdoor living, all while being close to everything downtown Jacksonville has to offer.</p>
				</div>
			</div>
			<div class="uk-width-expand@m uk-flex-first@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="425"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/live-photo01.jpg" uk-cover />
				</div>
			</div>
		</div>
		
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-right" uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<p class="uk-text-primary uk-text-large">Waterfront Views</p>
					<p>What could be better than waking up to the St. Johns River every morning? The ability to take relaxing walks along the river’s edge at any time of day.</p>
				</div>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="425"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/live-photo02.jpg" uk-cover />
				</div>
			</div>
		</div>
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-left" uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<p class="uk-text-primary uk-text-large">Walkability</p>
					<p>Stroll from the Southbank Riverwalk Extension to anywhere you like—the kayak launch, marina,  restaurants, shops, and parks.</p>
				</div>
			</div>
			<div class="uk-width-expand@m uk-flex-first@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="425"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/live-photo03.jpg" uk-cover />
				</div>
			</div>
		</div>
		
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-right" uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<p class="uk-text-primary uk-text-large">Community</p>
					<p>Community is all around you. The neighbors you pass on your walks, the vibrant community events happening in Jacksonville, and the lively atmosphere make RiversEdge an exciting place to live.</p>
				</div>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="425"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/live-photo04.jpg" uk-cover />
				</div>
			</div>
		</div>
		
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-left" uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<p class="uk-text-primary uk-text-large">Low-Maintenance Living</p>
					<p>Spend less time on upkeep and more time enjoying your lifestyle. With exterior maintenance handled for you, seamless open-concept floor plans, optional elevators, and private 2-car garages, you can truly focus on what matters most.</p>
				</div>
			</div>
			<div class="uk-width-expand@m uk-flex-first@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="425"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/live-photo05.jpg" uk-cover />
				</div>
			</div>
		</div>
		
		<p class="uk-text-center"><a href="/contact/" class="uk-button uk-button-secondary">Learn More</a></p>
		
	</div>
</div>


<?php get_footer('new'); ?>