<?php 
/* Template Name: Temp page */ 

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
	<ul class="uk-slideshow-items overlay">
		<li>
			<img src="<?php echo get_template_directory_uri(); ?>/images/RE_View_01_Final.jpg" alt="riversedge" uk-cover>
			<div class="hero uk-position-absolute uk-position-top-left uk-position-large uk-width-1-2@m uk-text-left above" style="z-index:9999;">
				<h1 style="color:#ffffff; font-size:6.50em; margin-bottom:0;"><i>Reimagining<br />Life</i></h1>
				<h3 class="title-hero" style="font-size:2.750em; color:#ffffff; margin:-55px 0 0 30%;">on the St. Johns</h3>
				
				<p style="font-weight:600; font-size:1.5em; line-height:1.5em; width:85%; color:#fff;">Welcome to RiversEdge, the new heart and soul of downtown Jacksonville that is turning the Southbank's blank canvas into a stunning masterpiece.</p>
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
			<img src="<?php echo get_template_directory_uri(); ?>/images/hero-landing-temp.jpg" alt="riversedge" uk-cover>
			<div class="hero uk-position-absolute uk-position-top-left uk-position-large uk-width-1-1 uk-text-left">
				<h1 style="color:#ffffff;"><i>Reimagining Life</i></h1>
				<h3 class="title-hero" style="color:#ffffff; margin-left: 23%; margin-top:-10px;">on the St. Johns</h3>
				
				<p style="font-weight:600; font-size:1.2em; line-height:1.5em; color:#fff;">Welcome to RiversEdge, the new heart and soul of downtown Jacksonville that is turning the Southbank's blank canvas into a stunning masterpiece.</p>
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
			<h1 class="title-top" style="color:#404343"><i>Welcome to RiversEdge</i></h1>
		</div>
		
		<div class="uk-height-small uk-visible@m"></div>
		
		<div uk-grid>
			<div class="uk-width-1-2@m">
				<div class="skewed-box4" style="color:#000;">
					<p class="uk-text-left" style="color: #000;">RiversEdge is the most exciting new development in Jacksonville. In partnership with the City of Jacksonville, Preston Hollow Community Capital maintains a mission to transform the Southbank of the St. Johns into a world-class destination for shoppers, diners, boaters, young professionals and the community at large.</p>
					
					<p><b>Take a deeper dive into Jacksonville’s most exciting new development by requesting our Vision Book.</b></p>
					
					<?php echo do_shortcode('[contact-form-7 id="168" title="Landing Page Download Form"]'); ?>
				</div>
			</div>
			<div class="uk-width-1-2@m uk-flex-first">
				<img src="<?php echo get_template_directory_uri(); ?>/images/welcome-temp.jpg" class="uk-position-relative" style="z-index:3;" />
			</div>
		</div>
	</div>
</div>


<!-- Project Highlights
================================================== -->	
<div class="uk-section-xsmall" style="background: url(<?php echo get_template_directory_uri(); ?>/images/bg-highlights.jpg) center no-repeat; background-size:cover;">
	
	<div class="uk-container uk-position-relative uk-padding-large">
		
	<h1 class="title6 uk-text-center" style="color:#ffffff; font-style:italic">Project Highlights</h1>
		
		<div class="uk-text-center uk-child-width-1-3@m uk-margin-top uk-margin-small-bottom" uk-grid>
			<div class="uk-margin-top"><strong><h2 style="font-size: 65px; font-family:var(--primary-font); color:#ffffff;"><i>34+</i></h2></strong><h3 class="font-skinny">total acreage</h3></div>
			<div class="uk-margin-top"><strong><h2 style="font-size: 65px; font-family:var(--primary-font); color:#ffffff;"><i>200,000</i></h2></strong><h3 class="font-skinny">sq ft of developable<br  /> office space</h3></div>
			<div class="uk-margin-top"><strong><h2 style="font-size: 65px; font-family:var(--primary-font); color:#ffffff;"><i>120,000+</i></h2></strong><h3 class="font-skinny">sq ft of developable<br  /> retail space</h3></div>
		</div>
		
		<div class="uk-text-center uk-child-width-1-3@m uk-margin-top uk-margin-small-bottom" uk-grid>
			<div class="uk-margin-top"><strong><h2 style="font-size: 65px; font-family:var(--primary-font); color:#ffffff;"><i>750+</i></h2></strong><h3 class="font-skinny">class a<br  /> multi-family units</h3></div>
			<div class="uk-margin-top"><strong><h2 style="font-size: 65px; font-family:var(--primary-font); color:#ffffff;"><i>200</i></h2></strong><h3 class="font-skinny">boutique hotel<br  /> rooms</h3></div>
			<div class="uk-margin-top"><strong><h2 style="font-size: 65px; font-family:var(--primary-font); color:#ffffff;"><i>200</i></h2></strong><h3 class="font-skinny">luxury condo<br  /> units</h3></div>
		</div>
		
		<div class="uk-text-center uk-child-width-1-3@m uk-margin-top uk-margin-small-bottom" uk-grid>
			<div class="uk-margin-top"><strong><h2 style="font-size: 65px; font-family:var(--primary-font); color:#ffffff;"><i>125</i></h2></strong><h3 class="font-skinny">slip marina</h3></div>
			<div class="uk-margin-top"><strong><h2 style="font-size: 65px; font-family:var(--primary-font); color:#ffffff;"><i>1+</i></h2></strong><h3 class="font-skinny">mile of riverwalk & trails</h3></div>
			<div class="uk-margin-top"><strong><h2 style="font-size: 65px; font-family:var(--primary-font); color:#ffffff;"><i>4</i></h2></strong><h3 class="font-skinny">public parks<br  /> (3.5 acres)</h3></div>
		</div>
		
	</div>
</div>


<!-- Jacksonville
================================================== -->
<div class="uk-section-default uk-section-large uk-position-relative" style="background: url(<?php echo get_template_directory_uri(); ?>/images/background-splash.png) top left no-repeat; background-size:80%; background-position:-45% 85%;">
	<div class="uk-container-expand uk-position-relative">
		<div class="uk-width-1-2 uk-position-relative uk-text-uppercase uk-text-center">
		
		</div>
		<div class="uk-visible@m" uk-grid>
			<div class="uk-width-1-2@m">
				<h4 class="uk-margin-remove-top uk-text-right">Created in Partnership with the City of</h4>
				<div class="skewed-box3">
					<p class="uk-text-left" style="color: #000;">Bringing a development of this size and scope to life is only possible through tremendous collaboration between the City of Jacksonville Downtown Investment Authority (DIA) and Preston Hollow Community Capital, owner and developer of RiversEdge. This partnership ensures the city’s vision to extend the Southbank Riverwalk project into a bustling hub for the people of Jacksonville.</p>
					<div><a href="#contact" class="button" style="font-style: normal;" uk-scroll>CONTACT US</a></div>
				</div>
			</div>
			<div class="uk-width-1-2@m uk-position-relative" style="margin-top:-80px;">
				<h1 class="title2 uk-padding" style="color:#404343; margin-bottom:50px"><i>Jacksonville</i></h1>
				<img src="<?php echo get_template_directory_uri(); ?>/images/jacksonville.jpg" class="uk-position-relative" style="z-index:3;" />
			</div>
		</div>
		
		<div class="uk-hidden@m">
			<h4 class="uk-margin-remove uk-text-center font8">Created in Partnership with the City of</h4>
			<h1 class="title2 uk-margin-remove-top uk-text-center" style="color:#404343;"><i>Jacksonville</i></h1>
			
			<img src="<?php echo get_template_directory_uri(); ?>/images/jacksonville.jpg" class="uk-position-relative" style="z-index:3;" />
			
			<div class="skewed-box3">
				<p class="uk-text-left" style="color: #000;">Bringing a development of this size and scope to life is only possible through tremendous collaboration between the City of Jacksonville Downtown Investment Authority (DIA) and Preston Hollow Community Capital, owner and developer of RiversEdge. This partnership ensures the city’s vision to extend the Southbank Riverwalk project into a bustling hub for the people of Jacksonville. </p>
				<div><a href="#contact" class="button" style="font-style: normal;" uk-scroll>CONTACT US</a></div>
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
		<h1 class="uk-text-center title-top small"  style=" color:#404343;"><i>The Parks</i></h1>
		<p class="uk-text-center uk-width-1-2@m uk-align-center" style="color:#005b72;">There are four spots at RiversEdge to relax, play, exercise, hear music and find wonder.</p>
	</div>

	<div class="uk-container-expand" >
		<div class="uk-card uk-card-default uk-grid-collapse uk-child-width-1-3@m uk-margin-large margin-shift-right" style="" uk-grid>
			<div class="uk-card-media-left uk-cover-container uk-width-2-3@m">
				<img src="<?php echo get_template_directory_uri(); ?>/images/photo-central-park.jpg" alt="" uk-cover>
				<canvas width="600" height="400"></canvas>
			</div>
			<div>
				<div class="uk-card-body">
					<h4 class="uk-card-title"  style=" color:#005b72;">Central Park</h4>
					<p>As the crown jewel of RiversEdge, Central Park brings the community together. Located directly along the riverfront, Central Park was designed in partnership with world-renowned architectural and artistry group, THEVERYMANY. It features a pavilion/amphitheater, open-space event lawn, adjacent plaza area, several walking paths, shady trees, ample seating and a dynamic, transformative sculpture that offers unique perspectives to the community around it. </p>
				</div>
			</div>
		</div>
		
		<div class="uk-card uk-card-default uk-grid-collapse uk-child-width-1-3@m uk-margin-large margin-shift-left" style="" uk-grid>
			<div class="uk-flex-last@m uk-card-media-right uk-cover-container uk-width-2-3@m">
				<img src="<?php echo get_template_directory_uri(); ?>/images/northwest-park2.jpg" alt="" uk-cover>
				<canvas width="600" height="400"></canvas>
			</div>
			<div>
				<div class="uk-card-body">
					<h4 class="uk-card-title" style=" color:#005b72;">Northwest Park</h4>
					<p>Positioned at the top corner of the property, the Northwest Park offers families a fun and leisurely experience with a combination of durable synthetic turf, swings and bike racks. Anchoring the park is a vibrant, interactive art piece by Anaisa Franco, which offers comfort and encourages fun, healthy play.</p>
				</div>
			</div>
		</div>
		<div class="uk-card uk-card-default uk-grid-collapse uk-child-width-1-3@m uk-margin-large margin-shift-right" style="" uk-grid>
			<div class="uk-card-media-left uk-cover-container uk-width-2-3@m">
				<img src="<?php echo get_template_directory_uri(); ?>/images/marshfront-park.jpg" alt="" uk-cover>
				<canvas width="600" height="400"></canvas>
			</div>
			<div>
				<div class="uk-card-body">
					<h4 class="uk-card-title" style=" color:#005b72;">Marshfront Park</h4>
					<p>Take a stroll through the Discovery Path at Marshfront Park, which winds through native plants and a beautiful herbal garden. There are also many uniquely shaped landscape forms that are not only visually appealing, but provide an excellent spot to sit and rest. The middle of the park consists of a
						synthetic lawn perfect for families and kids to gather and play. Marshfront Park offers ample shade as well as access to a trail through an adjacent wooded area.</p>
				</div>
			</div>
		</div>
		
		<div class="uk-card uk-card-default uk-grid-collapse uk-child-width-1-3@m margin-shift-left" style="" uk-grid>
			<div class="uk-flex-last@s uk-card-media-right uk-cover-container uk-width-2-3@m">
				<img src="<?php echo get_template_directory_uri(); ?>/images/landing-img6.jpg" alt="" uk-cover>
				<canvas width="600" height="400"></canvas>
			</div>
			<div>
				<div class="uk-card-body">
					<h4 class="uk-card-title" style=" color:#005b72;">Fitness Park</h4>
					<p>The Fitness Park is all about health and fun, with two playgrounds and a separate section for working out. The Big Heart area is for kids aged 5 to 12 and includes a carousel, huge swings and a climbing zone. The Little Heart is for those 2 to 5 years old and has kids’ swings, a peekaboo tunnel and a playfair structure with slides. Fitness-minded adults will have state-of-the-art equipment like an arm bike, flex wheel, sit up bench and climbing stairs.</p>
				</div>
			</div>
		</div>
	</div>
</div>


<!-- Art is Everywhere 
================================================== -->
<div class="uk-section uk-margin-large">
	<h1 class="title-top uk-text-center uk-container" style="font-style:italic">Art is Everywhere</h1>
	<div class="uk-container-expand uk-visible@m" style="margin-top:125px;">
		<div uk-grid>
			<div class="uk-width-2-5@m">
				<div class="skewed-box" style="z-index:4;">
					<h4 style="font-style: normal; font-size:1.25em;">The Pearl</h4>
					<p class="uk-text-left">Jacksonville’s skyline is about to receive a bold new addition. This dynamic sculpture is the main art installation at RiversEdge and encourages moments of discovery and invites people to view it again and again.</p>
					<p><b>Even if you only see it once, you’ll see it forever.</b></p>
					
					<div class="uk-position-absolute" style="width:45%; z-index:4; right:25px;"><img src="<?php echo get_template_directory_uri(); ?>/images/riversedge-logo.png"></div>	
				</div>
			</div>
			<div class="uk-width-expand@m uk-flex-first">
				<div class="uk-cover-container">
					<canvas width="1200" height="700"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/pearl.jpg" uk-cover />
				</div>
			</div>
		</div>

		<div style="margin-top: 200px;" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="skewed-box2" style="top:0;">
					<h4 style="font-style: normal; font-size:1.25em;">Heart of the Park</h4>
					<p class="uk-text-left">Artistry, energy and interactivity converge in the Northwest Park in the Heart of the Park, a dynamic piece from Anaisa Franco. The installation explores health and the human heart with several hand sensors placed throughout. When visitors touch the sensors the installation responds with a light show coordinated to the pulse of their heartbeats. It’s a playful, yet connective moment for the spectators.</p>
				</div>
			</div>
			<div class="uk-width-expand@m">
				<img src="<?php echo get_template_directory_uri(); ?>/images/heart-of-the-park.jpg" class="uk-position-relative" style="z-index:3; width:100%; margin-top:0px;" />
			</div>
		</div>
	</div>
	
	<!-- Art is Everywhere Mobile -->	
	<div class="uk-container-expand uk-hidden@m" style="margin:75px 0 150px;">
		<img src="<?php echo get_template_directory_uri(); ?>/images/pearl.jpg" class="uk-position-relative" style="z-index:3; width:99%; margin-top:0px;" />
		
		<div class="uk-card uk-card-body uk-card-default">
			<h4 style="font-style: normal; font-size:1.25em;">The Pearl</h4>
			<p class="uk-text-left">Jacksonville’s skyline is about to receive a bold new addition. This 50-foot high sphere with intriguing patterns that illuminate at night is the main art installation at RiversEdge. It encourages moments of discovery and invites people to view it again and again.</p>
			<p><b>Even if you only see it once, you’ll see it forever.</b></p>
		</div>
					
		<img src="<?php echo get_template_directory_uri(); ?>/images/heart-of-the-park.jpg" class="uk-margin-large-top" />
		<div class="uk-card uk-card-body uk-card-default">
			<h4 style="font-style: normal; font-size:1.25em;">Heart of the Park</h4>
			<p class="uk-text-left">Located in Northwest Park, the Heart of the Park combines artistry, energy, health and interactivity. Its unique shape encourages<br  /> visitors to sit down and place their hands on sensors that transform their heartbeats into rhythms of light that pulse with every beat.</p>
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

		<h1 class="title-top uk-text-center" style="font-style:italic">This is… Life on the St. Johns</h1>
		<p class="uk-text-center" style="color:#005b72;">With hundreds of residences, from luxury apartments to condos to<br  />townhomes, RiversEdge provides excitement right outside your front door.</p>
		
		<div class="uk-grid-small uk-visible@m" uk-grid>
			<div class="uk-width-expand">
				<div class="uk-grid-small" uk-grid>
					<div class="uk-width-1-4">
						<div class="uk-cover-container">
							<canvas width="300" height="365"></canvas>
							<img src="<?php echo get_template_directory_uri(); ?>/images/landing-grid1.jpg" uk-cover />
						</div>
					</div>

					<div class="uk-width-expand">
						<div class="uk-cover-container">
							<canvas width="300" height="260"></canvas>
							<img src="<?php echo get_template_directory_uri(); ?>/images/gallery03.jpg" uk-cover />
						</div>
					</div>

					<div class="uk-width-1-1">
						<div class="uk-cover-container">
							<canvas width="300" height="260"></canvas>
							<img src="<?php echo get_template_directory_uri(); ?>/images/photo-body2.jpg" uk-cover />
						</div>
					</div>
				</div>
			</div>
			<div class="uk-width-1-4">
				<div class="uk-cover-container">
					<canvas width="280" height="535"></canvas>
					<img src="http://216.194.168.4/~prestholl/2023/wp-content/uploads/2023/05/9_townhomes-2-no-people.jpg" uk-cover />
				</div>
			</div>
		</div>
		<div class="uk-grid-small uk-child-width-1-1 uk-hidden@m" uk-grid>
			<div>
				<div class="uk-cover-container">
					<canvas width="300" height="280"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/landing-grid1.jpg" uk-cover />
				</div>
			</div>
		
			<div>
				<div class="uk-cover-container">
					<canvas width="300" height="200"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/gallery03.jpg" uk-cover />
				</div>
			</div>
		
			<div>
				<div class="uk-cover-container">
					<canvas width="300" height="200"></canvas>
					<img src="<?php echo get_template_directory_uri(); ?>/images/photo-body2.jpg" uk-cover />
				</div>
			</div>
		
			<div>
				<div class="uk-cover-container">
					<canvas width="280" height="415"></canvas>
					<img src="http://216.194.168.4/~prestholl/2023/wp-content/uploads/2023/05/9_townhomes-2-no-people.jpg" uk-cover />
				</div>
			</div>
		</div>
		<div class="uk-child-width-1-3@m uk-padding-large" style="margin-top:-10px;" uk-grid uk-scrollspy="target:> div; cls: uk-animation-fade; delay: 250">
			<div>
				<?php /*<div class="event-time">11:30 am - 12:30 pm</div>*/ ?>
				<h3 class="uk-margin-remove-top" style="font-family:var(--primary-font); font-style:italic">Shop</h3>
				<p class="uk-text-light font-secondary font8 lh8 uk-margin-remove-top">Retailers have over 120,000 square feet of space to build their business along the popular Jacksonville Riverwalk.</p>
			</div>
			<div>
				<h3 class="uk-margin-remove-top" style="font-family:var(--primary-font); font-style:italic">Dine</h3>
				<p class="uk-text-light font-secondary font8 lh8 uk-margin-remove-top">Restaurants will provide their guests some of the best views of downtown Jacksonville.</p>
			</div>
			<div>
				<h3 class="uk-margin-remove-top" style="font-family:var(--primary-font); font-style:italic">Work</h3>
				<p class="uk-text-light font-secondary font8 lh8 uk-margin-remove-top">Over 200,000 square feet of office space allows companies to give their employees a vibrant, inspiring place to work.</p>
			</div>
			
		</div>
		<div class="uk-text-center"><a href="#contact" class="button" style="font-style: normal;" uk-scroll>Learn More</a></div>

	</div>
</div>


<!-- PRESTON HOLLOW
================================================== -->
<div class="uk-container uk-visible\@m" style="margin-top: 170px;">
	<div uk-grid>
		<div class="uk-width-1-2@m">
			<div class="skewed-box">
				<h4 style="font-style: normal; font-size:1.25em;">Preston Hollow Community Capital</h4>
				<p class="uk-text-left" style="color: #000;">As the owner and developer of RiversEdge, Preston Hollow Community Capital continues its mission to finance solutions that have significant community impact. They have invested in projects all over the country with the goal of making a social and economic difference. Preston Hollow Community Capital is proud to collaborate with the City of Jacksonville on RiversEdge.</p>
				<div><a href="#contact" class="button" style="font-style: normal;" uk-scroll>Contact</a></div>
			</div>
		</div>
		<div class="uk-width-1-2@m uk-flex-first uk-visible@m">
			<img src="<?php echo get_template_directory_uri(); ?>/images/phcc-logo.png" class="uk-position-relative" style="z-index:3; width:70%; margin-top:-12%;" />
		</div>
		<div class="uk-width-1-2@m uk-flex-first uk-hidden@m">
			<img src="<?php echo get_template_directory_uri(); ?>/images/phcc-logo.png" class="uk-position-relative" style="z-index:3; width:70%; margin-left:55px; margin-top:-30%;" />
		</div>
	</div>
</div>


<!-- Form
================================================== -->
<div class="uk-section uk-padding-remove-top" id="contact">
	<div class="uk-container uk-container-small uk-visible@m" style="margin-bottom: -150px;">

		<h1 class="uk-text-center title3"  style=" color:#404343;"><i>Want to Learn More?</i></h1>
		<div class="uk-width-1-1@m uk-card uk-card-default uk-card-body uk-position-relative" style="z-index:3;">
			<div>
				<?php echo do_shortcode('[contact-form-7 id="167" title="Landing Page Contact Form"]'); ?>
			</div>
			
		</div>
	</div>
	
	<!-- Mobile Form -->
	<div class="uk-container uk-container-small uk-hidden@m" style="margin-bottom: 70px; margin-top: -20px;">
	
		<h1 class="uk-text-center title3"  style=" color:#404343;"><i>Want to Learn More?</i></h1>
		<div class="uk-width-1-1@m uk-card uk-card-default uk-card-body uk-position-relative" style="z-index:3;">
			<div>
				<?php echo do_shortcode('[contact-form-7 id="167" title="Landing Page Contact Form"]'); ?>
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