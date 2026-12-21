<?php
/**
 * Section: Jacksonville
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section-default uk-section-large uk-position-relative" style="background: url(<?php dd_image( 'background_image' ); ?>) top left no-repeat; background-size:80%; background-position:-45% 85%;">
	<div class="uk-container">
		
		<div class="uk-flex-middle uk-flex-center" uk-grid>
			<div class="uk-width-auto@m">
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-primary uk-text-large w600"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
			<div class="uk-width-auto@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			</div>
		</div>
		
		<div class="uk-flex-middle uk-grid-collapse" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<?php the_sub_field( 'text_2' ); ?>
				</div>
				<div class="uk-height-xsmall uk-visible@m"></div>
			</div>
			<div class="uk-width-expand@m">
				<div class="uk-height-xsmall uk-visible@m"></div>
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="uk-position-relative" style="z-index:3;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
			</div>
		</div>
		
	</div>
</div>
