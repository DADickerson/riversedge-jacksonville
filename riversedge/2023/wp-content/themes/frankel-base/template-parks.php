<?php 
/* Template Name: Parks Page */ 

get_header('new'); ?>


<!-- Slideshow
================================================== -->
<div id="slideshow" class="slideshow uk-position-relative" uk-slideshow="min-height:550">
	<ul class="uk-slideshow-items overlay">
		<li>
			<img src="<?php echo get_template_directory_uri(); ?>/images/parks-hero.jpg" alt="riversedge" uk-cover>
			<div class="hero-overlay"></div>
			<div class="uk-position-center-left uk-width-1-2">
				<div class="uk-container uk-container-large uk-text-contrast">
					<h1 class="title">The Four<br />Unique Parks<br />of RiversEdge</h1>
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
<div class="uk-section uk-section-secondary uk-text-contrast uk-text-center">
	<div class="uk-container">
		
		<div class="uk-width-5-6@m uk-align-center">
			<h1 class="title alt uk-margin-bottom">Explore Spaces for Wonder, Play, Relaxation, and Fitness</h1>
			
			<p class="uk-text-large">At RiversEdge, our parks come alive with vibrant community activities that invite residents to engage and connect. Picture yourself participating in energizing dance classes on the lawn, enjoying after-work picnics with a sunset view, or gathering friends for cozy movie nights beneath the stars. These experiences unfold across our four beautifully designed parks, each offering unique spaces and opportunities for connection.</p>
		</div>
		
	</div>
</div>


<!-- Content
================================================== -->
<div class="uk-section-default uk-section-large uk-position-relative">
	<div class="uk-container">

		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-left" uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<p class="uk-text-primary uk-text-large">Central Park</p>
					<p>As the crown jewel of RiversEdge, Central Park brings the community together. Located directly along the riverfront, Central Park was designed in partnership with the world-renowned architectural and artistry group, THEVERYMANY. It features a pavilion/amphitheater, an open-space event lawn, an adjacent plaza area, several walking paths, shady trees, ample seating, and a dynamic, transformative sculpture that offers unique perspectives to the community around it.</p>
				</div>
			</div>
			<div class="uk-width-expand@m uk-flex-first@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="675"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/parks-photo01.jpg" uk-cover />
				</div>
			</div>
		</div>
		
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-right" uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<p class="uk-text-primary uk-text-large">Northwest Park</p>
					<p>Positioned at the top corner of the property, Northwest Park offers families a fun and leisurely experience with a combination of durable synthetic turf, swings, and bike racks. Anchoring the park is a vibrant, interactive art piece by Anaisa Franco, which offers comfort and encourages fun, healthy play.</p>
					
					<p>
						<a href="https://www.anaisafranco.com" target="_blank">Explore the artistry of Anaisa Franco</a>
					</p>

				</div>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="675"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/parks-photo02.jpg" uk-cover />
				</div>
			</div>
		</div>
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-left" uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<p class="uk-text-primary uk-text-large">Marshfront Park</p>
					<p>Take a stroll through the Discovery Path at Marshfront Park, which winds through native plants and a beautiful herbal garden. There are also many uniquely shaped landscape forms that are not only visually appealing but provide an excellent spot to sit and rest. The middle of the park consists of a synthetic lawn perfect for families and kids to gather and play. Marshfront Park offers ample shade as well as access to a trail through an adjacent wooded area.</p>
				</div>
			</div>
			<div class="uk-width-expand@m uk-flex-first@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="625"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/parks-photo03.jpg" uk-cover />
				</div>
			</div>
		</div>
		
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-right" uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<p class="uk-text-primary uk-text-large">Fitness Park</p>
					<p>The Fitness Park is all about health and fun, with two playgrounds and a separate section for working out. The Big Heart area is for kids aged 5 to 12 and includes a carousel, huge swings, and a climbing zone. The Little Heart is for those 2 to 5 years old and has kids’ swings, a peekaboo tunnel, and a Playfair structure with slides. Fitness-minded adults will have state-of-the-art equipment like an arm bike, flex wheel, sit-up bench, and climbing stairs.</p>
				</div>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="675"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/parks-photo04.jpg" uk-cover />
				</div>
			</div>
		</div>
		
		
		<div class="uk-text-center">
			<h1 class="title">Walk Along the<br />Marsh Boardwalk</h1>
			
			<p class="uk-text-large uk-text-primary uk-width-3-4@m uk-align-center">From Marshfront Park to Fitness Park is a boardwalk that stretches 1,500 feet. On their walk, visitors might spot various wildlife native to Jacksonville and stunning views of the wetlands below. If you’re looking for a scenic walk or a jog, the Marsh Boardwalk is the perfect route to enjoy our natural environment and stay active.</p>
		</div>
		
	</div>
</div>


<!-- Welcome
================================================== -->	
<div class="uk-section uk-section-large uk-section-secondary uk-text-contrast uk-text-center">
	<div class="uk-container">
		
		<h1 class="title alt">Partner with Us<br />for Events</h1>
		
		<p class="uk-text-large uk-width-3-4@m uk-align-center">Are you interested in hosting a one-time event, an annual celebration, or a regular activity at RiversEdge? We’d love to team up with you! Our parks provide the perfect backdrop for bringing communities together.</p>
		
		<p><a href="/contact/" class="uk-button uk-button-contrast">Get in Touch</a></p>
		
	</div>
</div>


<!-- Events
================================================== -->	
<div class="uk-section uk-section-large uk-section-default" hidden>
	<div class="uk-container">
		
		<div class="uk-text-center">
			<h1 class="title">See Upcoming Events</h1>
			
			<p class="font18 uk-text-secondary">November 2025</p>
		</div>
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<div class="uk-text-primary font12"><span class="font-secondary uk-text-italic">November 15</span> | 7:30PM</div>
					<p class="uk-text-primary uk-text-large uk-margin-small">Friday Night Concert</p>
					<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
					<p><a href="#" class="uk-button uk-button-secondary">Learn More</a></p>
				</div>
			</div>
			<div class="uk-width-expand@m uk-flex-first@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="800"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/event-photo01.jpg" uk-cover />
				</div>
			</div>
		</div>
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<div class="uk-text-primary font12"><span class="font-secondary uk-text-italic">November 18</span> | 5:00PM</div>
					<p class="uk-text-primary uk-text-large uk-margin-small">Monday TBA Event</p>
					<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
					<p><a href="#" class="uk-button uk-button-secondary">Learn More</a></p>
				</div>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="800"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/event-photo02.jpg" uk-cover />
				</div>
			</div>
		</div>
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<div class="uk-text-primary font12"><span class="font-secondary uk-text-italic">November 20</span> | 9:30AM</div>
					<p class="uk-text-primary uk-text-large uk-margin-small">TBA at Fitness Park</p>
					<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
					<p><a href="#" class="uk-button uk-button-secondary">Learn More</a></p>
				</div>
			</div>
			<div class="uk-width-expand@m uk-flex-first@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="800"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/event-photo03.jpg" uk-cover />
				</div>
			</div>
		</div>
		
	</div>
</div>


<?php get_footer('new'); ?>