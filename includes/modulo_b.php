<div class="generos">
<div class="br"></div>
<!-- categorias -->
<?php if (function_exists('wp_nav_menu') && has_nav_menu('cat_1' )) {
 wp_nav_menu( array( 'theme_location' => 'cat_1', 'container' => '',  'menu_class' => 'ge') );
 } else {  wp_list_pages('title_li=&depth=1' );  } ?>
<?php if (function_exists('wp_nav_menu') && has_nav_menu('cat_2' )) {
 wp_nav_menu( array( 'theme_location' => 'cat_2', 'container' => '', 'menu_class' => 'ge') );
 } else {  wp_list_pages('title_li=&depth=1' );  } ?>
<?php if (function_exists('wp_nav_menu') && has_nav_menu('cat_3' )) {
 wp_nav_menu( array( 'theme_location' => 'cat_3', 'container' => '',  'menu_class' => 'ge') );
 } else {  wp_list_pages('title_li=&depth=1' );  } ?>
<?php if (function_exists('wp_nav_menu') && has_nav_menu('cat_4' )) {
 wp_nav_menu( array( 'theme_location' => 'cat_4', 'container' => '', 'menu_class' => 'ge') );
 } else {  wp_list_pages('title_li=&depth=1' );  } ?>
<?php if (function_exists('wp_nav_menu') && has_nav_menu('cat_5' )) {
 wp_nav_menu( array( 'theme_location' => 'cat_5', 'container' => '',  'menu_class' => 'ge') );
 } else {  wp_list_pages('title_li=&depth=1' );  } ?>
<?php if (function_exists('wp_nav_menu') && has_nav_menu('cat_6' )) {
 wp_nav_menu( array( 'theme_location' => 'cat_6', 'container' => '',  'menu_class' => 'ge') );
 } else {  wp_list_pages('title_li=&depth=1' );  } ?>
<!-- end categorias -->
<div class="br"></div>
<div class="br"></div>
</div>