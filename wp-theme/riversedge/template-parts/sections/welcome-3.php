<?php
/**
 * Section: Welcome 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-secondary uk-text-contrast uk-text-center">
	<div class="uk-container">
		
		<div class="uk-width-5-6@m uk-align-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title alt uk-margin-bottom"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		</div>
		
	</div>
</div>
