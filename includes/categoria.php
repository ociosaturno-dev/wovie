<div id="blo4">
<div id="iz">
<h1><?php _e("Movies", "rafael"); ?> <?php single_cat_title(); ?></h1>
<div class="estre">
<?php if (have_posts()) : ?>
<?php while (have_posts()) : the_post(); ?>
<?php   if (has_post_thumbnail()) {
$imgsrc = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID),'medium');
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
<div class="item">
<a href="<?php the_permalink() ?>" title="<?php the_title(); ?> (<?php echo $terms = strip_tags( $terms = get_the_term_list( $post->ID, 'fecha-estreno' ));  ?>)">
<div class="img"><img src="<?php echo $imgsrc; $imgsrc = ''; ?>" alt="<?php the_title(); ?> (<?php echo get_post_meta($post->ID, 'fecha-estreno', true); ?>)" title="<?php the_title(); ?> (<?php echo $terms = strip_tags( $terms = get_the_term_list( $post->ID, 'fecha-estreno' ));  ?>)">
<span class="player"></span>
<span class="year"><?php echo $terms = strip_tags( $terms = get_the_term_list( $post->ID, 'fecha-estreno' ));  ?></span>
<?php if($coo = $terms = strip_tags( $terms = get_the_term_list( $post->ID, 'calidad' ))) {  ?>
<span class="calidad"><?php echo $coo; ?></span>
<?php } else { ?>
<span class="calidad">SD</span>
<?php } ?>
</div>
<p>
<!-- rating -->
<span class="abc-c" style="width:65px;">
<span class="abc-r" style="width: <?php $values = get_post_custom_values("imdbRating"); echo $values[0]*10; ?>%;"></span>
</span>
<!-- end rating -->
<?php the_title(); ?></p>
</a>
</div>
<?php endwhile; ?>						
<?php else : ?>
<div class="no_contenido"></div>
<?php endif; ?>
</div>
<div class="paginacion">
<?php pagination($additional_loop->max_num_pages);?>
</div>
</div>
<div style="float:left;width:300px;">
<?php $activar_ads = get_option('activar-300'); if ($activar_ads == "true") { ?>
<div style="margin-left: 10px;width: 298px;margin-bottom: 10px;margin-top: 0px;">
<?php $ads = get_option('ads-300-250'); if (!empty($ads)) echo stripslashes(get_option('ads-300-250')); ?>
</div>
<?php } //fin del modulo ?>
<?php include("loop_mas_peliculas.php"); ?>
<?php $activar_ads = get_option('activar-300'); if ($activar_ads == "true") { ?>
<div style="margin-left: 10px;width: 298px;margin-bottom: 10px;margin-top: 0px;">
<?php $ads = get_option('ads-300-250'); if (!empty($ads)) echo stripslashes(get_option('ads-300-250')); ?>
</div>
<?php } //fin del modulo ?>
<?php include("loop_top_10.php"); ?>
</div>
</div>