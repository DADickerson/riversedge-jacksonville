<?php
/**
 * Section: Content 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section-default uk-section-large uk-position-relative" id="modals">
	<div class="uk-container">
		
		<div class="uk-text-center uk-margin-large-bottom">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		</div>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center uk-text-primary uk-width-3-5@m uk-align-center w600"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-center uk-text-primary uk-width-3-5@m uk-align-center w600">
			<?php dd_text( 'text_2' ); ?>
		</p><?php endif; ?>
		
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
					<canvas width="1200" height="425"></canvas>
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
					<canvas width="1200" height="425"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-cover alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				</div>
			</div>
		</div>
		
		
		<?php endwhile; ?>
		
		
		<div class="uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-left" uk-grid>
			<div class="uk-width-1-3@m">
				<div class="uk-card uk-card-body uk-card-large uk-card-default">
					<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="uk-text-primary uk-text-large"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
					<?php the_sub_field( 'text_4' ); ?>
				</div>
			</div>
			<div class="uk-width-expand@m uk-flex-first@m">
				<div class="uk-cover-container">
					<canvas width="1200" height="425"></canvas>
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-cover alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				</div>
			</div>
		</div>
		
		<p class="uk-text-center"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
		
	</div>
</div>
