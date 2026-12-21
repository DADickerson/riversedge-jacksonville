<?php
/**
 * Section: Section
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-background-cover uk-text-contrast" style="background-image: url(<?php dd_image( 'background_image' ); ?>);">
	<div class="uk-container">
		
		<div class="font20 w500 lh8"><?php dd_text( 'text' ); ?></div>
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		
	</div>
</div>
