<?php
/**
 * Section: Content 5
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-large">
	<div class="uk-container uk-container-small uk-text-center">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-margin-medium-top"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		<?php the_sub_field( 'text_2' ); ?>
		<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary" download><?php dd_link_title( 'link' ); ?></a><?php endif; ?> &nbsp; <?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></p>
	</div>
</div>
