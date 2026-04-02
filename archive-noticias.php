<?php get_header();?>

<?php include("includes/modulo_a.php"); ?>

<div id="blo4">
<div id="iz">

<div class="news-p">
<?php  if (have_posts()) : ?>
<?php query_posts($query_string.'&posts_per_page=5'); while (have_posts()) : the_post(); ?> 
<?php  if (has_post_thumbnail()) {
$imgsrc = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID),'noticias');
$imgsrc = $imgsrc[0];
} elseif ($postimages = get_children("post_parent=$post->ID&post_type=attachment&post_mime_type=image&numberposts=0")) {
foreach($postimages as $postimage) {
$imgsrc = wp_get_attachment_image_src($postimage->ID, 'noticias');
$imgsrc = $imgsrc[0];}
} elseif (preg_match('/<img [^>]*src=["|\']([^"|\']+)/i', get_the_content(), $match) != FALSE) {
$imgsrc = $match[1];
} else {
$imgsrc = get_template_directory_uri() . '/images/nada.png';
}
?>

	<div class="items-p">
		<div class="imagen-p"><a href="<?php the_permalink() ?>"><img src="<?php echo $imgsrc; $imgsrc = ''; ?>" alt="<?php the_title(); ?>" /><span class="categoria-p">Noticias</span></a></div>
		<div class="info-p">
			<h2><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h2>
			<span class="pos-t"><?php _e('ago','rafael'); ?> <?php echo human_time_diff(get_the_time('U'), current_time('timestamp')); ?></span>
			<p><?php cg_content('',TRUE,'',30); ?></p>
		</div>
	</div>

<?php endwhile; ?>						
<?php else : ?>
<h2><?php _e("No content available", "minimal"); ?></h2>
<p><?php _e("Sorry, there are no available content", "minimal"); ?></p>
<?php endif; ?>

</div>

<div class="paginacion">
<?php pagination($additional_loop->max_num_pages);?>
</div>
</div>
<div style="float:left;width:300px;">
<?php include("includes/loop_top_10.php"); ?>
<?php include("includes/loop_mas_peliculas.php"); ?>
</div>	
</div>
<?php get_footer() ?>