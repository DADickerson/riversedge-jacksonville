<!-- Before Bottom
================================================== -->
<div class="uk-grid-collapse uk-flex-bottom" uk-grid>
	<div class="uk-width-1-2@m uk-background-primary">
		<div class="uk-padding-large uk-flex uk-flex-right">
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

<!-- Site Bottom
================================================== -->
<div class="uk-section-dark uk-section-xsmall uk-text-center font8 uk-position-relative" style="z-index:9999;">
	<div class="uk-container">
		
		Website design and development by <a href="https://frankelagency.com" style="color:#fff;" target="outside">Frankel</a>
		
	</div>
</div>


<!-- Mobile Nav
================================================== -->
<div id="offcanvas-nav" uk-offcanvas="overlay: true">
    <div class="uk-offcanvas-bar">

        <ul class="uk-nav uk-nav-default">
            <?php mobile_nav(); ?>
        </ul>

    </div>
</div>

<?php wp_footer(); ?>


<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/scripts.js"></script>


</body>
</html>