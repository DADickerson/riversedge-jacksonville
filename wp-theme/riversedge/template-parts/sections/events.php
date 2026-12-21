<?php
/**
 * Section: Events
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large uk-section-default" hidden>
	<div class="uk-container">
		
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="font18 uk-text-secondary"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		</div>
		
		<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<div class="uk-text-primary font12"><?php dd_text( 'text' ); ?></div>
					<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-primary uk-text-large uk-margin-small"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
					<?php the_sub_field( 'text_3' ); ?>
				</div>
			</div>
			<div class="<?php dd_attr( 'css_class' ); ?>">
				<div class="uk-cover-container">
					<canvas width="1200" height="800"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-cover alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				</div>
			</div>
		</div>
		
		<?php endwhile; ?>
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom" uk-grid>
			<div class="uk-width-1-2@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<div class="uk-text-primary font12"><?php dd_text( 'text_2' ); ?></div>
					<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="uk-text-primary uk-text-large uk-margin-small"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
					<?php the_sub_field( 'text_4' ); ?>
				</div>
			</div>
			<div class="uk-width-expand@m uk-flex-first@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="800"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-cover alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				</div>
			</div>
		</div>
		
	</div>
</div>
