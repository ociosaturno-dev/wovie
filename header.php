<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<?php $favicon = get_option('general-favicon'); if (!empty($favicon)) { ?>
<link rel="shortcut icon" href="<?php echo $favicon; ?>" type="image/x-icon" />
<?php } else { ?>
<link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon.png" type="image/x-icon" />
<?php } ?>
<title><?php wp_title('|', true, 'right'); ?></title>
<base href="<?php bloginfo('url'); ?>"/>
<meta name="keywords" content="<?php wp_title( '|', true, 'right' ); ?>"/>
<link rel="stylesheet" type="text/css" href="<?php bloginfo('stylesheet_url') ?>"/>
<script src="http://code.jquery.com/jquery.min.js"></script>
<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/jplugin.js?v=3.5"></script>
<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/global.js?v=3.5"></script>
<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/jquery.idTabs.min.js"></script>
<script src='http://platform.twitter.com/widgets.js' type='text/javascript'></script>
<script type="text/javascript" src="https://apis.google.com/js/plusone.js"></script>
<?php if (!function_exists('automatic_feed_links')) { ?>
<link rel="alternate" type="application/rss+xml" title="<?php bloginfo('name'); ?> RSS Feed" href="<?php bloginfo('rss2_url'); ?>" />
<link rel="alternate" type="application/atom+xml" title="<?php bloginfo('name'); ?> Atom Feed" href="<?php bloginfo('atom_url'); ?>" />
<?php } ?>
<?php wp_head(); ?>
<?php $gwebmasters = get_option('g-analytics'); if (!empty($gwebmasters)) echo stripslashes(get_option('g-analytics')); ?>
</head>
<body>
<div id="top">
<div id="men">
<ul class="a">
<A HREF="<?php bloginfo('url'); ?>/">
<li style="margin-top:6px;">
<?php $logo = get_option('general-logo');if (!empty($logo)) { ?>
<img src="<?php echo $logo; ?>" alt="<?php bloginfo('name') ?>" />
<?php } else { ?>
<img src="<?php echo get_template_directory_uri(); ?>/images/logo.png" alt="<?php bloginfo('name') ?>" />
<?php } ?>
</li>
</a>
</ul>
<div id="navigation">
<?php if (function_exists('wp_nav_menu') && has_nav_menu('header_menu' )) {
 wp_nav_menu( array( 'theme_location' => 'header_menu', 'container' => '',  'menu_class' => 'ge') );
 } else {  wp_list_pages('title_li=&depth=1' );  } ?>
</div>
<ul class="b">
<li>
<form method="get" id="searchform" action="<?php bloginfo('url'); ?>">
<input type="text" name="s" id="s" placeholder="<?php _e("Search..", "rafael"); ?>" x-webkit-speech="x-webkit-speech">
</form>
<li>
</ul>
</div>
</div>
<div id="all">
