<?php
/**
 * Section: Welcome
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-position-relative" style="background: url(<?php dd_image( 'background_image' ); ?>) bottom center no-repeat; background-size:100%;">
	<div class="uk-container">
		
		<div class="uk-grid-collapse" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-text-center">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large uk-text-primary"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="uk-position-relative" style="z-index:3;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				</div>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-card uk-card-body uk-card-default uk-card-large">
					<?php the_sub_field( 'text_2' ); ?> 
					
					<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="font12"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
					<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary" download><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
				</div>
			</div>
		</div>
		
	</div>
</div>
