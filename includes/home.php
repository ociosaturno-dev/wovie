<div id="blo4">
<div id="iz">

<div class="bb_titulo">Ultimos estrenos</div>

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
<div class="img">
<img src="<?php echo $imgsrc; $imgsrc = ''; ?>" alt="<?php the_title(); ?> (<?php echo get_post_meta($post->ID, 'fecha-estreno', true); ?>)" />
<span class="player"></span>
<span class="year"><?php echo $terms = strip_tags( $terms = get_the_term_list( $post->ID, 'fecha-estreno' ));  ?></span>
<?php if($coo = $terms = strip_tags( $terms = get_the_term_list( $post->ID, 'calidad' ))) {  ?>
<span class="calidad"><?php echo $coo; ?></span>
<?php } else { ?>
<span class="calidad">SD</span>
<?php } ?>
</div>
<p>
<?php if($values_a = get_post_custom_values("imdbVotes")) { ?>
<!-- rating -->
<span class="abc-c" style="width:65px;">
<span class="abc-r" style="width: <?php $values = get_post_custom_values("imdbRating"); echo $values[0]*10; ?>%;"></span>
</span>
<!-- end rating -->
<?php } else { echo "<span class='pox'>proximamente</span><br>"; } ?>
<?php the_title(); ?></p>
</a>
</div>
<?php endwhile; ?>						
<?php else : ?>
<div class="no_contenido"></div>
<?php endif; ?>
</div>

<div class="bb_titulo">Noticias</div>

<!-- Noticias -->
<div class="noti-home">
<?php $args = array( 'post_type' => 'noticias', 'showposts' => '5','orderby' => 'modified');$my_query = new WP_Query($args); ?>
<?php while ($my_query->have_posts()) : $my_query->the_post(); $do_not_duplicate = $post->ID; $IDPost = get_the_ID(); 
if (has_post_thumbnail()) {
$imgsrc = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID),'noticias');
$imgsrc = $imgsrc[0];
} elseif ($postimages = get_children("post_parent=$post->ID&post_type=attachment&post_mime_type=image&numberposts=0")) {
foreach($postimages as $postimage) {
$imgsrc = wp_get_attachment_image_src($postimage->ID, 'noticias');
$imgsrc = $imgsrc[0];
}
} elseif (preg_match('/<img [^>]*src=["|\']([^"|\']+)/i', get_the_content(), $match) != FALSE) {
$imgsrc = $match[1];
} else {
$imgsrc = get_template_directory_uri() . '/images/nada.png';
} ?>
<div class="items-p">
		<div class="imagen-p"><a href="<?php the_permalink() ?>"><img src="<?php echo $imgsrc; $imgsrc = ''; ?>" alt="<?php the_title(); ?>" /></a></div>
		<div class="info-p">
			<h2><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h2>
			<span class="pos-t"><?php _e('ago','rafael'); ?> <?php echo human_time_diff(get_the_time('U'), current_time('timestamp')); ?></span>
	    </div>
		<div class="share">
		<a href="javascript: void(0);" onclick="window.open ('http://www.facebook.com/sharer.php?u=<?php the_permalink() ?>', 'Facebook', 'toolbar=0, status=0, width=650, height=450');"><div class="facebook"></div></a>
		<a href="javascript: void(0);" onclick="window.open ('http://www.twitter.com/share?url=<?php the_permalink() ?>', 'Twitter', 'toolbar=0, status=0, width=650, height=450');"><div class="twitter"></div></a>
		</div>
</div>

<?php endwhile; ?>
</div>
<!-- Fin noticias -->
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
<?php include("loop_top_10.php"); ?>
<?php $activar_ads = get_option('activar-300'); if ($activar_ads == "true") { ?>
<div style="margin-left: 10px;width: 298px;margin-bottom: 10px;margin-top: 0px;">
<?php $ads = get_option('ads-300-250'); if (!empty($ads)) echo stripslashes(get_option('ads-300-250')); ?>
</div>
<?php } //fin del modulo ?>
</div>
</div>