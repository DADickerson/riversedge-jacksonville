<?php 
/* Template Name: Homepage */ 

get_header('new'); ?>


<!-- Slideshow
================================================== -->
<div id="slideshow" class="slideshow uk-position-relative" uk-slideshow="min-height:550">
	<ul class="uk-slideshow-items overlay">
		<li>
			<img src="<?php echo get_template_directory_uri(); ?>/images/RE_View.jpg" alt="riversedge" uk-cover>
			<div class="uk-position-center-left uk-width-1-1">
				<div class="uk-container uk-container-large uk-text-contrast">
					<h1 class="uk-margin-remove-bottom"><i>Reimagining...</i></h1>
					<h3 class="title-hero-new uk-margin-small-top">Life on the St. Johns</h3>
					
					<p class="w500 font15 lh9 uk-width-2-5@m">This is RiversEdge, the new heart and soul of downtown Jacksonville. And it’s turning the Southbank’s blank canvas into a stunning masterpiece.</p>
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
<div class="uk-position-relative" style="z-index:9999; background:var(--white);">
	
	
<!-- Welcome
================================================== -->	
<div class="uk-section uk-section-large uk-position-relative" style="background: url(<?php echo get_template_directory_uri(); ?>/images/splash.png) bottom center no-repeat; background-size:100%;">
	<div class="uk-container">
		
		<div class="uk-grid-collapse" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-text-center">
					<h1 class="title">Welcome</h1>
					<p class="uk-text-large uk-text-primary">to RiversEdge</p>
					
					<img src="<?php echo get_template_directory_uri(); ?>/images/welcome-temp.jpg" class="uk-position-relative" style="z-index:3;" />
				</div>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-card uk-card-body uk-card-default uk-card-large">
					<p>RiversEdge is transforming the Southbank of the St. Johns River into a waterfront destination where shoppers, restaurant goers, boaters, residents, hotel guests, and the Jacksonville community can come together. It is where four public parks filled with interactive sculptures and landmark works of art seamlessly blend with luxury apartments, townhomes, condominiums, retail and office space, and one of the largest marinas on the St. Johns. No matter how many times you visit, RiversEdge delivers new and surprising experiences. It’s the place the people of Jacksonville have been longing for.</p> 
					
					<p class="font12"><strong>Take a deeper dive into Jacksonville’s most exciting new development by downloading our Vision Book.</strong></p>
					<?php echo do_shortcode('[gravityform id="1" title="false" description="false" ajax="true"]'); ?>
				</div>
			</div>
		</div>
		
	</div>
</div>


<!-- Project Highlights
================================================== -->	
<div class="uk-section uk-background-cover uk-text-contrast" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/bg-highlights.jpg);">
	<div class="uk-container">
		
		<div class="uk-text-center uk-margin-large-bottom"><h1 class="title">Project Highlights</h1></div>
		
		<div class="uk-text-center uk-child-width-1-3@m uk-child-width-1-2 uk-flex-center uk-grid-large" uk-grid>
			<div>
				<h2 class="uk-margin-remove">34+</h2>
				<p class="uk-text-large">total acreage</p>
			</div>
			
			<div>
				<h2 class="uk-margin-remove">200,000</h2>
				<p class="uk-text-large">sqft of developable office space</p>
			</div>
			
			<div>
				<h2 class="uk-margin-remove">120,000+</h2>
				<p class="uk-text-large">sqft of developable retail space</p>
			</div>
			
			<div>
				<h2 class="uk-margin-remove">750+</h2>
				<p class="uk-text-large">class a multi-family units</p>
			</div>
			
			<div>
				<h2 class="uk-margin-remove">200</h2>
				<p class="uk-text-large">boutique hotel rooms</p>
			</div>
			
			<div>
				<h2 class="uk-margin-remove">200</h2>
				<p class="uk-text-large">luxury condo units</p>
			</div>
			
			<div>
				<h2 class="uk-margin-remove">125</h2>
				<p class="uk-text-large">slip marina</p>
			</div>
			
			<div>
				<h2 class="uk-margin-remove">1+</h2>
				<p class="uk-text-large">mile of riverwalk & trails</p>
			</div>
			
			<div>
				<h2 class="uk-margin-remove">4</h2>
				<p class="uk-text-large">public parks<br />(3.5 acres)</p>
			</div>
		</div>
		
	</div>
</div>

<!-- Section
================================================== -->
<div class="uk-section uk-section-large uk-background-cover uk-text-contrast" style="background-image: url(<?php echo get_template_directory_uri(); ?>/images/landing-banner.jpg);">
	<div class="uk-container">
		
		<div class="font20 w500 lh8">So Much to See, Do And</div>
		<h1 class="title">Experience</h1>
		
	</div>
</div>


<!-- The Parks
================================================== -->
<div class="uk-section">
	<div class="uk-container">
		
		<div class="uk-text-center">
			<h1 class="title">The Parks</h1>
			<p class="uk-text-large uk-text-primary uk-width-1-2@m uk-align-center w600">RiversEdge is bringing four world-class parks to the Southbank, inviting people from every generation to relax, play, exercise, and find wonder.</p>
		</div>
	</div>
	
	<div uk-slider="center: true">
		<div class="uk-position-relative">
			
			<div class="uk-flex uk-flex-center uk-margin">
				<style>
					.uk-slidenav-large:hover { color: #057; opacity: 0.7;  transition: opacity 0.3s ease; }
					.dot-nav-center { display: flex; align-items: center; margin: 0; }
					.uk-dotnav > li.uk-active > a { background-color: #476B42; }
					.boxshadow { box-shadow: 10px 20px 15px rgba(0, 0, 0, 0.2); margin: 30px; padding-bottom: 0px; }
				</style>
				
				<a class="uk-slidenav-large uk-slidenav-previous" href="#" uk-slider-item="previous"><i class="fa-sharp fa-solid fa-play fa-rotate-180 fa-2x"></i></a>
				<ul class="uk-slider-nav uk-dotnav uk-margin-left uk-margin-right dot-nav-center"></ul>
				<a class="uk-slidenav-large uk-slidenav-next" href="#" uk-slider-item="next"><i class="fa-sharp fa-solid fa-play fa-2x"></i></a>
			</div>
	
			<ul class="uk-slider-items uk-grid" uk-height-match="target: .uk-card-body">
				<li class="uk-width-3-5@m">
					<div class="boxshadow">
						<div class="uk-card uk-card-default">
							<div class="uk-card-media-top">
								<div class="uk-cover-container">
									<canvas width="1200" height="600"></canvas>
									<img src="<?php echo get_template_directory_uri(); ?>/images/the-parks1.jpg" uk-cover />
								</div>
							</div>
							<div class="uk-card-body">
								<div class="uk-grid-small uk-child-width-expand@s" uk-grid>
									<div>
										<div class="callout-title">Fitness Park</div>
									</div>
									<div>
										<p>Get active at Fitness Park, a dynamic space with state-of-the-art workout equipment and playgrounds for kids of all ages.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</li>
				<li class="uk-width-3-5@m">
					<div class="boxshadow">
						<div class="uk-card uk-card-default">
							<div class="uk-card-media-top">
								<div class="uk-cover-container">
									<canvas width="1200" height="600"></canvas>
									<img src="<?php echo get_template_directory_uri(); ?>/images/the-parks2.jpg" uk-cover />
								</div>
							</div>
							<div class="uk-card-body">
								<div class="uk-grid-small uk-child-width-expand@s" uk-grid>
									<div>
										<div class="callout-title">Northwest Park</div>
									</div>
									<div>
										<p>Fun for all ages, Northwest Park features play spaces designed for the whole family and interactive art pieces to look upon.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</li>
				<li class="uk-width-3-5@m">
					<div class="boxshadow">
						<div class="uk-card uk-card-default">
							<div class="uk-card-media-top">
								<div class="uk-cover-container">
									<canvas width="1200" height="600"></canvas>
									<img src="<?php echo get_template_directory_uri(); ?>/images/the-parks3.jpg" uk-cover />
								</div>
							</div>
							<div class="uk-card-body">
								<div class="uk-grid-small uk-child-width-expand@s" uk-grid>
									<div>
										<div class="callout-title">Central Park</div>
									</div>
									<div>
										<p>A riverside gathering place for artistic flair, Central Park is home to stunning sculptures and open spaces that bring the community together.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</li>
				<li class="uk-width-3-5@m">
					<div class="boxshadow">
						<div class="uk-card uk-card-default">
							<div class="uk-card-media-top">
								<div class="uk-cover-container">
									<canvas width="1200" height="600"></canvas>
									<img src="<?php echo get_template_directory_uri(); ?>/images/the-parks4.jpg" uk-cover />
								</div>
							</div>
							<div class="uk-card-body">
								<div class="uk-grid-small uk-child-width-expand@s" uk-grid>
									<div>
										<div class="callout-title">Marshfront Park</div>
									</div>
									<div>
										<p>Take a stroll through nature at Marshfront Park, where lush landscapes and walking paths make it the perfect spot to enjoy a picnic.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</li>
			</ul>
		</div>
		
		<div class="uk-text-center uk-margin-large-top"><a href="/parks/" class="uk-button uk-button-secondary" style="font-style: normal;" uk-scroll>Learn More</a></div>
	</div>
</div>


<!-- Section
================================================== -->
<div style="height:500px;"></div>

<!-- Itinerary
================================================== -->
<div class="uk-section-xsmall uk-position-relative" style="background: url(<?php echo get_template_directory_uri(); ?>/images/bg-rsvp-living.jpg) center no-repeat; background-size:cover; z-index:99999;">
	<div class="uk-container uk-position-relative" style="top:-500px; margin-bottom: -400px;">
		
		<div class="uk-text-center">
			<h1 class="title">Living at the Edge</h1>
			<p class="uk-text-primary uk-text-large">Live where the excitement happens. The Toll Brothers at RiversEdge offer a community of luxury townhomes with truly spacious home designs, riverfront views, rooftop terraces, 2-car garages, and doorstep access to the Southbank Riverwalk Extension.</p>
			<p><a href="/live/" class="uk-button uk-button-secondary">Learn More</a></p>
		</div>
		
		<br />
		
		<div class="uk-grid-small uk-flex uk-flex-center" uk-grid>
			<div class="uk-width-auto">
				<div class="uk-grid-small" uk-grid>
					<div class="uk-width-2-5@m uk-width-1-2">
						<div class="uk-cover-container">
							<canvas width="300" height="260"></canvas>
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
							<canvas width="300" height="280"></canvas>
							<img src="<?php echo get_template_directory_uri(); ?>/images/photo-body2.jpg" uk-cover />
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="uk-child-width-1-3@m uk-flex-center uk-text-contrast uk-text-center uk-margin-large-top" uk-grid uk-scrollspy="target:> div; cls: uk-animation-fade; delay: 250">
			<div>
				<h3 class="uk-margin-remove">Shop</h3>
				<p class="font8 lh8 uk-margin-small-top uk-width-2-3@m uk-align-center">Retailers have over 120,000 square feet of space to build their business along the popular Jacksonville Riverwalk.</p>
			</div>
			<div>
				<h3 class="uk-margin-remove">Dine</h3>
				<p class="font8 lh8 uk-margin-small-top uk-width-2-3@m uk-align-center">Restaurants will provide their guests some of the best views of downtown Jacksonville.</p>
			</div>
			<div>
				<h3 class="uk-margin-remove">Work</h3>
				<p class="font8 lh8 uk-margin-small-top uk-width-2-3@m uk-align-center">Over 200,000 square feet of office space allows companies to give their employees a vibrant, inspiring place to work.</p>
			</div>
			
		</div>

	</div>
</div>
<!-- Jacksonville
================================================== -->
<div class="uk-section-default uk-section-large uk-position-relative" style="background: url(<?php echo get_template_directory_uri(); ?>/images/background-splash.png) top left no-repeat; background-size:80%; background-position:-45% 85%;">
	<div class="uk-container">
		
		<div class="uk-flex-middle uk-flex-center" uk-grid>
			<div class="uk-width-auto@m">
				<p class="uk-text-primary uk-text-large w600">Created in Partnership with the City of</p>
			</div>
			<div class="uk-width-auto@m">
				<h1 class="title">Jacksonville</h1>
			</div>
		</div>
		
		<div class="uk-flex-middle uk-grid-collapse" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<p>Bringing a development of this size and scope to life is only possible through tremendous collaboration between the City of Jacksonville Downtown Investment Authority (DIA) and Preston Hollow Community Capital, owner and developer of RiversEdge. This partnership ensures the city’s vision to extend the Southbank Riverwalk project into a bustling hub for the people of Jacksonville.</p>
					<p><a href="/contact" class="uk-button uk-button-secondary">Contact</a></p>
				</div>
				<div class="uk-height-xsmall uk-visible@m"></div>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-height-xsmall uk-visible@m"></div>
				<img src="<?php echo get_template_directory_uri(); ?>/images/jacksonville.jpg" class="uk-position-relative" style="z-index:3;" />
			</div>
		</div>
		
	</div>
</div>


<!-- PRESTON HOLLOW
================================================== -->
<div class="uk-section">
	<div class="uk-container">
		
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<img src="<?php echo get_template_directory_uri(); ?>/images/PrestonHollow-LogoSuite.png" width="350" class="uk-align-center" />
			</div>
			
			<div class="uk-width-1-2@m">
				<div class="uk-card uk-card-body uk-card-default">
					<p class="uk-text-primary w500 font12">Preston Hollow Community Capital</p>
					
					<p>As the owner and developer of RiversEdge, Preston Hollow Community Capital continues its mission to finance solutions that have significant community impact. They have invested in projects all over the country with the goal of making a social and economic difference. Preston Hollow Community Capital is proud to collaborate with the City of Jacksonville on RiversEdge.</p>
					<p><a href="/contact/" class="uk-button uk-button-secondary">Contact</a></p>
				</div>
			</div>
		</div>
		
	</div>
</div>


<?php get_footer('new'); ?>