<?php get_header();?>
<?php include("includes/modulo_a.php"); ?>

<div id="blo4">
<div id="iz">
<?php if (have_posts()) : ?>
<?php while (have_posts()) : the_post(); ?>


<div class="blog_post boxed">
<h1><?php the_title(); ?></h1>

<div class="post-content">
<div class="data">
Escrito por <B><?php the_author(); ?></B>, <?php the_time('l j M Y') ?>
</div>
<?php the_content(); ?>
<?php $post_tags = wp_get_post_tags($post->ID);
if(!empty($post_tags)) { ?>
<div class="tags"><?php the_tags('<span class="nolink">TAGS</span>', ''); ?></div>
<?php } ?>  
</div>





<div class="c">
<?php
//comentarios modulador	
$comentarios = get_option('activar-comfacebook'); if ($comentarios == "true") { ?>
<div class="fb-comments" data-href="<?php the_permalink() ?>" data-width="628" data-numposts="5" data-colorscheme="light"></div>
<?php } else { ?>

<!-- comentarios -->
<?php comments_template(); ?>
<!-- end comentarios -->

<?php } 
// fin de comentarios
?>
</div>


<!-- Noticias -->
<div class="noti-home">
<?php $args = array( 'post_type' => 'noticias', 'showposts' => '10','orderby' => 'modified');$my_query = new WP_Query($args); ?>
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
</div>
<?php endwhile; ?>						
<?php else : ?>

<?php endif; ?>


</div>
<div style="float:left;width:300px;">
<?php $activar_ads = get_option('activar-300'); if ($activar_ads == "true") { ?>
<div style="margin-left: 10px;width: 298px;margin-bottom: 10px;margin-top: 0px;">
<?php $ads = get_option('ads-300-250'); if (!empty($ads)) echo stripslashes(get_option('ads-300-250')); ?>
</div>
<?php } //fin del modulo ?>
<?php include("includes/loop_top_10.php"); ?>
<?php $activar_ads = get_option('activar-300'); if ($activar_ads == "true") { ?>
<div style="margin-left: 10px;width: 298px;margin-bottom: 10px;margin-top: 0px;">
<?php $ads = get_option('ads-300-250'); if (!empty($ads)) echo stripslashes(get_option('ads-300-250')); ?>
</div>
<?php } //fin del modulo ?>
</div>	
</div>
<?php get_footer() ?>