<?php
/**
 * Section: Welcome 4
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-secondary uk-text-contrast uk-text-center">
	<div class="uk-container">
		
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title alt"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large uk-width-3-4@m uk-align-center"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		
		<?php the_sub_field( 'text_2' ); ?>
		
	</div>
</div>
