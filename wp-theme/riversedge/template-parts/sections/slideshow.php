<?php
/**
 * Section: Slideshow
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="slideshow" class="slideshow uk-position-relative" uk-slideshow="min-height:550">
	<ul class="uk-slideshow-items overlay">
		<?php while ( have_rows( 'items' ) ) : the_row(); ?><li>
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?>
			<div class="uk-position-center-left uk-width-1-1">
				<div class="uk-container uk-container-large uk-text-contrast">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-margin-remove-bottom"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
					<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="title-hero-new uk-margin-small-top"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
					
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="w500 font15 lh9 uk-width-2-5@m"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				</div>
			</div>
			
			<div class="move uk-position-absolute uk-position-bottom-center uk-position-large uk-width-1-1 uk-text-center" uk-scrollspy="cls:uk-animation-fade; delay:500">
				<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?>
			</div>	

			<div class="uk-position-absolute uk-position-center-left uk-position-large" uk-scrollspy="cls:uk-animation-fade; delay:500" uk-parallax="target:#slideshow; start:0; end: 100%; opacity: 1,0; y:-100, -800; easing:1">
			</div>
		</li><?php endwhile; ?>
	</ul>
</div>
