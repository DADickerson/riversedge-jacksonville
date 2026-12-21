<?php
/**
 * Section: Welcome 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-primary uk-text-contrast uk-text-center">
	<div class="uk-container">
		
		<div class="uk-width-5-6@m uk-align-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title alt uk-margin-bottom"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			
			<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-contrast" uk-scroll><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
		</div>
		
	</div>
</div>
