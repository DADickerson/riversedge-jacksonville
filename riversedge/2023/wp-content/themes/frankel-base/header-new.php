<!DOCTYPE html>
<!--[if lt IE 7 ]><html class="ie ie6" lang="en"> <![endif]-->
<!--[if IE 7 ]><html class="ie ie7" lang="en"> <![endif]-->
<!--[if IE 8 ]><html class="ie ie8" lang="en"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html lang="en"> <!--<![endif]-->
<head>
	
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-MPMLG6P');</script>
	<!-- End Google Tag Manager -->

	<!-- Basic Page Needs
  	================================================== -->
	<meta charset="utf-8">
	<title><?php wp_title(''); ?><?php if(wp_title('', false)) { echo ' '; } ?> <?php bloginfo('name'); ?></title>

	<!-- Mobile Specific Metas
  	================================================== -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Favicons
	================================================== -->
	<link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon.png">

	<!-- CSS & Scripts
  	================================================== -->
  	<link rel="stylesheet" href="https://use.typekit.net/lbh8idx.css">
  	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.13.0/css/all.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/uikit.min.css" /> 
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/layout-new.css" />
	<!-- font awesome arrow home -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
	<!-- font awesome arrow home -->
		
	<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/jquery.js"></script>
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit.min.js"></script>
    <script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/uikit-icons.min.js"></script>
	

	<?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>
	
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MPMLG6P"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<div uk-sticky="media:@m">

<!-- Header
================================================== -->
<div class="header" style="background-color:#fff;">
	<div class="uk-container-alt">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-expand">
				<a href="<?php echo home_url(); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/rivers-logo-head.png" class="logo" /></a>
			</div>
			<div class="uk-width-auto">
				<div class="uk-child-width-auto uk-flex-middle" uk-grid>
					<div><a href="/live/" class="uk-text-primary">Live</a></div>
					<div><a href="/parks/" class="uk-text-primary">Parks</a></div>
					<div><a href="/contact/" class="uk-button uk-button-secondary">Contact</a></div>
				</div>
			</div>
		</div>

	</div><!-- container -->
</div>