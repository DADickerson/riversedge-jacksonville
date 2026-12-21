<?php
/**
 * Section: Preston Hollow
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section">
	<div class="uk-container">
		
		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-1-2@m">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" width="350" class="uk-align-center" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
			</div>
			
			<div class="uk-width-1-2@m">
				<div class="uk-card uk-card-body uk-card-default">
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-primary w500 font12"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					
					<?php the_sub_field( 'text_2' ); ?>
				</div>
			</div>
		</div>
		
	</div>
</div>
