<!-- Site Bottom
================================================== -->
<div class="uk-section-dark uk-section-xsmall uk-text-center font8 font-secondary uk-position-relative" style="z-index:9999;">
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