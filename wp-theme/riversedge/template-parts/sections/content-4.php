<?php
/**
 * Section: Content 4
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section-default uk-section-large uk-position-relative">
	<div class="uk-container">

		
		<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div class="<?php dd_attr( 'css_class' ); ?>" uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-primary uk-text-large"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					<?php the_sub_field( 'text_2' ); ?>
				</div>
			</div>
			<div class="<?php dd_attr( 'css_class_2' ); ?>">
				<div class="uk-cover-container">
					<canvas width="1200" height="675"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-cover alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				</div>
			</div>
		</div>
		
		
		<?php endwhile; ?>
		
		<?php while ( have_rows( 'cards_2' ) ) : the_row(); ?>
<div class="<?php dd_attr( 'css_class' ); ?>" uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-primary uk-text-large"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					<?php the_sub_field( 'text_2' ); ?>
				</div>
			</div>
			<div class="<?php dd_attr( 'css_class_2' ); ?>">
				<div class="uk-cover-container">
					<canvas width="1200" height="<?php dd_attr( 'height' ); ?>"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-cover alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				</div>
			</div>
		</div>
		
		
		<?php endwhile; ?>
		
		
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large uk-text-primary uk-width-3-4@m uk-align-center"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		</div>
		
	</div>
</div>
