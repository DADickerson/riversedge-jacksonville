<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'slideshow' => array( 'label' => 'Slideshow', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'textarea', 'heading', 'Heading', 'Reimagining...' ),
				dd_f( 'text', 'heading_2', 'Heading 2', 'Life on the St. Johns' ),
				dd_f( 'textarea', 'text', 'Text', 'This is RiversEdge, the new heart and soul of dow…' ),
				dd_f( 'image', 'image_2', 'Image 2' ),
			) ),
		) ),
		'welcome' => array( 'label' => 'Welcome', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Welcome' ),
			dd_f( 'text', 'text', 'Text', 'to RiversEdge' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'Take a deeper dive into Jacksonville’s most excit…' ),
			dd_f( 'link', 'link', 'Link', 'Download the Vision Book' ),
		) ),
		'project_highlights' => array( 'label' => 'Project Highlights', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Project Highlights' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'heading', 'Heading', '34+' ),
				dd_f( 'textarea', 'text', 'Text', 'total acreage' ),
			) ),
		) ),
		'section' => array( 'label' => 'Section', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'text', 'Text', 'So Much to See, Do And' ),
			dd_f( 'text', 'heading', 'Heading', 'Experience' ),
		) ),
		'the_parks' => array( 'label' => 'The Parks', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'The Parks' ),
			dd_f( 'textarea', 'text', 'Text', 'RiversEdge is bringing four world-class parks to …' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Fitness Park' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'link', 'link', 'Link', 'Learn More' ),
		) ),
		'section_2' => array( 'label' => 'Section 2', 'fields' => array(
		) ),
		'itinerary' => array( 'label' => 'Itinerary', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Living at the Edge' ),
			dd_f( 'textarea', 'text', 'Text', 'Live where the excitement happens. The Toll Broth…' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-width-2-5@m uk-width-1-2' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'heading', 'Heading', 'Shop' ),
				dd_f( 'textarea', 'text', 'Text', 'Retailers have over 120,000 square feet of space …' ),
			) ),
		) ),
		'jacksonville' => array( 'label' => 'Jacksonville', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'text', 'Text', 'Created in Partnership with the City of' ),
			dd_f( 'text', 'heading', 'Heading', 'Jacksonville' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'preston_hollow' => array( 'label' => 'Preston Hollow', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'text', 'Text', 'Preston Hollow Community Capital' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
		'container' => array( 'label' => 'Container', 'fields' => array(
		) ),
		'content' => array( 'label' => 'Content', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Contact' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'Get in Touch' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'link', 'link', 'Link', 'Download the Vision Book' ),
		) ),
		'slideshow_2' => array( 'label' => 'Slideshow 2', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-position-center-left uk-width-1-1' ),
				dd_f( 'textarea', 'heading', 'Heading', 'Live atRiversEdge' ),
				dd_f( 'image', 'image_2', 'Image 2' ),
			) ),
		) ),
		'welcome_2' => array( 'label' => 'Welcome 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Luxury Townhomes in Jacksonville, FL' ),
			dd_f( 'textarea', 'text', 'Text', 'Explore the possibilities with Toll Brothers at R…' ),
			dd_f( 'link', 'link', 'Link', 'View Models' ),
		) ),
		'content_2' => array( 'label' => 'Content 2', 'fields' => array(
			dd_f( 'text', 'video_url', 'Video Url' ),
		) ),
		'content_3' => array( 'label' => 'Content 3', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'This IsLife on the St. Johns' ),
			dd_f( 'textarea', 'text', 'Text', 'Discover the luxury and elegance waiting for you …' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Email us at FLOnlineSales@TolBrothers.com or give…' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-left' ),
				dd_f( 'text', 'text', 'Text', 'Luxury Residences' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
				dd_f( 'attr', 'css_class_2', 'Css Class 2', 'uk-width-expand@m uk-flex-first@m' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'repeater', 'cards_2', 'Cards 2', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-left' ),
				dd_f( 'text', 'text', 'Text', 'Walkability' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
				dd_f( 'attr', 'css_class_2', 'Css Class 2', 'uk-width-expand@m uk-flex-first@m' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'text', 'text_3', 'Text 3', 'Low-Maintenance Living' ),
			dd_f( 'wysiwyg', 'text_4', 'Text 4' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'link', 'link', 'Link', 'Learn More' ),
		) ),
		'welcome_3' => array( 'label' => 'Welcome 3', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Explore Spaces for Wonder, Play, Relaxation, and …' ),
			dd_f( 'textarea', 'text', 'Text', 'At RiversEdge, our parks come alive with vibrant …' ),
		) ),
		'content_4' => array( 'label' => 'Content 4', 'fields' => array(
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-left' ),
				dd_f( 'text', 'text', 'Text', 'Central Park' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
				dd_f( 'attr', 'css_class_2', 'Css Class 2', 'uk-width-expand@m uk-flex-first@m' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'repeater', 'cards_2', 'Cards 2', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-flex-middle uk-grid-collapse uk-margin-large-bottom pull-left' ),
				dd_f( 'text', 'text', 'Text', 'Marshfront Park' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
				dd_f( 'attr', 'css_class_2', 'Css Class 2', 'uk-width-expand@m uk-flex-first@m' ),
				dd_f( 'attr', 'height', 'Height', '625' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'textarea', 'heading', 'Heading', 'Walk Along theMarsh Boardwalk' ),
			dd_f( 'textarea', 'text', 'Text', 'From Marshfront Park to Fitness Park is a boardwa…' ),
		) ),
		'welcome_4' => array( 'label' => 'Welcome 4', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'Partner with Usfor Events' ),
			dd_f( 'textarea', 'text', 'Text', 'Are you interested in hosting a one-time event, a…' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		) ),
		'events' => array( 'label' => 'Events', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'See Upcoming Events' ),
			dd_f( 'text', 'text', 'Text', 'November 2025' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'textarea', 'text', 'Text', 'November 15 | 7:30PM' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Friday Night Concert' ),
				dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-width-expand@m uk-flex-first@m' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'November 20 | 9:30AM' ),
			dd_f( 'text', 'text_3', 'Text 3', 'TBA at Fitness Park' ),
			dd_f( 'wysiwyg', 'text_4', 'Text 4' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'content_5' => array( 'label' => 'Content 5', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Thank You' ),
			dd_f( 'text', 'text', 'Text', 'Thanks for reaching out! A member of the RiversEd…' ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'link', 'link', 'Link', 'Download the Vision Book' ),
			dd_f( 'link', 'link_2', 'Link 2', 'Back to Home' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Live' ),
			dd_f( 'attr', 'css_class', 'Css Class', 'uk-text-primary' ),
		) ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		dd_f( 'textarea', 'text', 'Text', 'riversedge@phccap.com | 214-389-0810' ),
		dd_f( 'image', 'image_2', 'Image 2' ),
		dd_f( 'textarea', 'text_2', 'Text 2', 'Website design and development by Frankel' ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'link', 'link', 'Link', 'Home' ),
		) ),
	);
}
