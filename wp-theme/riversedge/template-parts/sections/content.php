<?php
/**
 * Section: Content
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section">
	<div class="uk-container uk-container-small">
					
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		</div>
		
	
		<div class="uk-grid-large uk-margin-large-top" uk-grid>
			<div class="uk-width-1-3@m contact-side">
				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="uk-text-primary"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
				<?php the_sub_field( 'text' ); ?>
				<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-secondary" download><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
			</div>
			<div class="uk-width-expand@m">
				<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="contact-form uk-grid-small" uk-grid>
<?php dd_form_fields( 'thank-you' ); ?>
					<div class="uk-width-1-2@s"><label class="uk-form-label" for="c-first">First Name</label><input id="c-first" name="first_name" class="uk-input" type="text" required></div>
					<div class="uk-width-1-2@s"><label class="uk-form-label" for="c-last">Last Name</label><input id="c-last" name="last_name" class="uk-input" type="text" required></div>
					<div class="uk-width-1-2@s"><label class="uk-form-label" for="c-email">Email</label><input id="c-email" name="email" class="uk-input" type="email" required></div>
					<div class="uk-width-1-2@s"><label class="uk-form-label" for="c-phone">Phone</label><input id="c-phone" name="phone" class="uk-input" type="tel"></div>
					<div class="uk-width-1-1">
						<label class="uk-form-label" for="c-topic">I&rsquo;m interested in</label>
						<select id="c-topic" name="topic" class="uk-select">
							<option>Living at RiversEdge</option>
							<option>Retail or restaurant space</option>
							<option>Office space</option>
							<option>The parks</option>
							<option>Something else</option>
						</select>
					</div>
					<div class="uk-width-1-1"><label class="uk-form-label" for="c-msg">Message</label><textarea id="c-msg" name="message" class="uk-textarea" rows="5"></textarea></div>
					<div class="uk-width-1-1"><button type="submit" class="uk-button uk-button-secondary">Submit</button></div>
				</form>
			</div>
		</div>

	</div>
</div>
