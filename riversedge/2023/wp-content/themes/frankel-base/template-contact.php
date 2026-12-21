<?php 
/* Template Name: Contact Page */ 

get_header('new'); ?>

<div class="uk-height-small"></div>

</div>

<div class="uk-position-relative" style="z-index:9999; background:var(--white);">
	
	
<!-- Content
================================================== -->	
<div class="uk-section">
	<div class="uk-container uk-container-small">
					
		<div class="uk-text-center">
			<h1 class="title"><?php the_title(); ?></h1>
		</div>
		
	
		<?php the_content(); ?>

	</div>
</div>



<?php get_footer('new'); ?>