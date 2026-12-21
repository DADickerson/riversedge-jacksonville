<?php
/**
 * Section: Project Highlights
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-background-cover uk-text-contrast" style="background-image: url(<?php dd_image( 'background_image' ); ?>);">
	<div class="uk-container">
		
		<div class="uk-text-center uk-margin-large-bottom"><?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?></div>
		
		<div class="uk-text-center uk-child-width-1-3@m uk-child-width-1-2 uk-flex-center uk-grid-large" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-margin-remove"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
			
			<?php endwhile; ?>
		</div>
		
	</div>
</div>
