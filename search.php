<?php get_header();?>
<?php include("includes/modulo_a.php"); ?>
<div id="blo2">
<div id="iz">
<div class="a" style="width: 700px;">
<div class="a" style="20px 0px 20px 47px!important;">
<form method="get" id="searchform" action="<?php bloginfo('url'); ?>">
<INPUT class="s-box" TYPE="text" placeholder="Buscar.." name="s" id="s" x-webkit-speech="x-webkit-speech" value="<?php printf( __( '%s', 'rafael' ), get_search_query() ); ?>">
</div>
<span style="float:right;margin-right: 9px;color: #AFAFAF;">
Hay <b><?php  $allsearch = &new WP_Query("s=$s&showposts=-1"); $key = wp_specialchars($s, 1); $count = $allsearch->post_count; _e(''); _e('');  _e(''); echo $count . ' '; _e(''); wp_reset_query(); ?></b> Resultados entre  <?php echo total_peliculas(); ?> pel&iacute;culas disponibles
</span>
</div>
<ul class="a" style="margin:20px 0px 20px 20px!important;">
<?php if (have_posts()) : ?>
<?php while (have_posts()) : the_post(); ?>
<?php   if (has_post_thumbnail()) {
$imgsrc = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID),'medim');
$imgsrc = $imgsrc[0];
} elseif ($postimages = get_children("post_parent=$post->ID&post_type=attachment&post_mime_type=image&numberposts=0")) {
foreach($postimages as $postimage) {
$imgsrc = wp_get_attachment_image_src($postimage->ID, 'medium');
$imgsrc = $imgsrc[0];
}
} elseif (preg_match('/<img [^>]*src=["|\']([^"|\']+)/i', get_the_content(), $match) != FALSE) {
$imgsrc = $match[1];
} else {
$filmaffinity = get_post_custom_values("Poster");
$imgsrc = $filmaffinity[0];
} ?>
<li class="s-item">
<div class="s-img">
<img class="imx" style="margin-top:0px;" src="<?php echo $imgsrc; $imgsrc = ''; ?>" alt="<?php the_title(); ?>">
<span></span>
</div>
<div class="s-box">
<?php if($values_a = get_post_custom_values("imdbVotes")) { ?>
<!-- rating -->
<span class="abc-c" style="width:65px;float: right;">
<span class="abc-r" style="width: <?php $values = get_post_custom_values("imdbRating"); echo $values[0]*10; ?>%;"></span>
</span>
<!-- end rating -->
<?php } else { } ?>
<h3><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h3>
<span class="year"><?php echo $terms = strip_tags( $terms = get_the_term_list( $post->ID, 'fecha-estreno' ));  ?></span>
<p><?php $values = get_post_custom_values("Sinopsis"); echo $values[0]; cg_content('',TRUE,'',50) ?></p>
<span class="datos">
<?php if($values = get_post_custom_values("Rated")) { ?><i class="d"><?php echo $values[0]; ?></i><?php } else { } ?>
<i class="b"><?php $category = get_the_category(); echo $category[0]->cat_name; ?></i> 
<?php if($values = get_post_custom_values("Runtime")) { ?><i class="c"><?php echo $values[0]; ?></i> <?php } else { } ?>
</span>
</div>
</li>
<?php endwhile; ?>						
<?php else : ?>
<div class="no_resultados"></div>
<?php endif; ?>
</ul>
<div class="paginacion">
<?php pagination($additional_loop->max_num_pages);?>
</div>
</div>
<div id="de">
<?php $activar_ads = get_option('activar-160'); if ($activar_ads == "true") { ?>
<br>
<CENTER><?php $ads = get_option('ads-160-600'); if (!empty($ads)) echo stripslashes(get_option('ads-160-600')); ?></CENTER>
<br>
<?php }  ?>
</div>
</div>
<?php get_footer() ?>