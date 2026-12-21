<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<div class="uk-grid-collapse uk-flex-bottom footer-grid" uk-grid>
	<div class="uk-width-1-2@m uk-background-primary">
		<div class="uk-padding-large uk-flex uk-flex-right">
			<div class="uk-width-3-5@m">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="uk-padding uk-padding-remove-horizontal" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>

				<div class="uk-child-width-1-4 uk-grid-small uk-flex-center uk-text-center" uk-grid>
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div><a href="<?php dd_url( 'link_url' ); ?>"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a></div>
					<?php endwhile; ?>
				</div>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="font-secondary uk-text-center" style="font-size:.83em;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
		</div>
	</div>

	<div class="uk-width-1-2@m">
		<div class="uk-cover-container">
			<canvas width="1200" height="850"></canvas>
			<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" uk-cover alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?>
		</div>
	</div>
</div>

<div class="uk-section-dark uk-section-xsmall uk-text-center font8 uk-position-relative" style="z-index:9999;">
	<div class="uk-container">
		
		<?php dd_text( 'text_2' ); ?>
		
	</div>
</div>

<div id="offcanvas-nav" uk-offcanvas="overlay: true">
    <div class="uk-offcanvas-bar">

        <ul class="uk-nav uk-nav-default">
            <?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
            <?php endwhile; ?>
        </ul>

    </div>
</div>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
