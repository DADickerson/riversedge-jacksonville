<?php
/**
 * Section: The Parks
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section">
	<div class="uk-container">
		
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-large uk-text-primary uk-width-1-2@m uk-align-center w600"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		</div>
	</div>
	
	<div uk-slider="center: true">
		<div class="uk-position-relative">
			
			<div class="uk-flex uk-flex-center uk-margin">
				<style>
					.uk-slidenav-large:hover { color: #057; opacity: 0.7;  transition: opacity 0.3s ease; }
					.dot-nav-center { display: flex; align-items: center; margin: 0; }
					.uk-dotnav > li.uk-active > a { background-color: #476B42; }
					.boxshadow { box-shadow: 10px 20px 15px rgba(0, 0, 0, 0.2); margin: 30px; padding-bottom: 0px; }
				</style>
				
				<a class="uk-slidenav-large uk-slidenav-previous" href="<?php dd_url( 'link_url' ); ?>" uk-slider-item="previous"><i class="fa-sharp fa-solid fa-play fa-rotate-180 fa-2x"></i></a>
				<ul class="uk-slider-nav uk-dotnav uk-margin-left uk-margin-right dot-nav-center"></ul>
				<a class="uk-slidenav-large uk-slidenav-next" href="<?php dd_url( 'link_url_2' ); ?>" uk-slider-item="next"><i class="fa-sharp fa-solid fa-play fa-2x"></i></a>
			</div>
	
			<ul class="uk-slider-items uk-grid" uk-height-match="target: .uk-card-body">
				<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<li class="uk-width-3-5@m">
					<div class="boxshadow">
						<div class="uk-card uk-card-default">
							<div class="uk-card-media-top">
								<div class="uk-cover-container">
									<canvas width="1200" height="600"></canvas>
									<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" uk-cover alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
								</div>
							</div>
							<div class="uk-card-body">
								<div class="uk-grid-small uk-child-width-expand@s" uk-grid>
									<div>
										<div class="callout-title"><?php dd_text( 'text' ); ?></div>
									</div>
									<div>
										<?php the_sub_field( 'text_2' ); ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</li>
				<?php endwhile; ?>
			</ul>
		</div>
		
		<div class="uk-text-center uk-margin-large-top"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary" style="font-style: normal;" uk-scroll><?php dd_link_title( 'link' ); ?></a><?php endif; ?></div>
	</div>
</div>
