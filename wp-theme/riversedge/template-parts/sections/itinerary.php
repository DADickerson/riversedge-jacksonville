<?php
/**
 * Section: Itinerary
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section-xsmall uk-position-relative" style="background: url(<?php dd_image( 'background_image' ); ?>) center no-repeat; background-size:cover; z-index:99999;">
	<div class="uk-container uk-position-relative" style="top:-500px; margin-bottom: -400px;">
		
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-primary uk-text-large"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			<?php the_sub_field( 'text_2' ); ?>
		</div>
		
		<br />
		
		<div class="uk-grid-small uk-flex uk-flex-center" uk-grid>
			<div class="uk-width-auto">
				<div class="uk-grid-small" uk-grid>
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="<?php dd_attr( 'css_class' ); ?>">
						<div class="uk-cover-container">
							<canvas width="300" height="260"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-cover alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
						</div>
					</div>

					<?php endwhile; ?>

					<div class="uk-width-1-1">
						<div class="uk-cover-container">
							<canvas width="300" height="280"></canvas>
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-cover alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="uk-child-width-1-3@m uk-flex-center uk-text-contrast uk-text-center uk-margin-large-top" uk-grid uk-scrollspy="target:> div; cls: uk-animation-fade; delay: 250">
			<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="font8 lh8 uk-margin-small-top uk-width-2-3@m uk-align-center"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
			<?php endwhile; ?>
			
		</div>

	</div>
</div>
