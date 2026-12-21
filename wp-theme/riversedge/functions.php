<?php
/**
 * RiversEdge Jacksonville theme.
 */

defined( 'ABSPATH' ) || exit;

/** Stylesheets and scripts, in the order the design needs them. Local files live in assets/. */
function dd_theme_files() {
	return array(
		'styles' => array(
			'https://use.typekit.net/lbh8idx.css',
			'https://pro.fontawesome.com/releases/v5.13.0/css/all.css',
			'css/uikit.min.css',
			'css/layout-new.css',
			'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css',
		),
		'head_scripts' => array(
			'js/jquery.js',
			'js/uikit.min.js',
			'js/uikit-icons.min.js',
		),
		'footer_scripts' => array(
			'js/scripts.js',
		),
	);
}

/** Extra content types, all built from the same sections as pages. */
function dd_post_types() {
	return array();
}

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/fields.php';
require get_template_directory() . '/inc/acf.php';
require get_template_directory() . '/inc/forms.php';
require get_template_directory() . '/inc/import.php';
require get_template_directory() . '/inc/meta-description.php';
