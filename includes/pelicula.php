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
<div id="post-ratings-<?php the_ID(); ?>" class="post-ratings" itemscope itemtype="http://schema.org/Article" data-nonce="<?php the_ID(); ?>">
<meta itemprop="name" content="<?php the_title(); ?>" />
<meta itemprop="description" content="<?php cg_content('',TRUE,'',38) ?>" />
<meta itemprop="url" content="<?php the_permalink() ?>" />
<div style="display: none;" itemprop="aggregateRating" itemscope itemtype="http://schema.org/AggregateRating">
<meta itemprop="bestRating" content="10" />
<meta itemprop="ratingValue" content="<?php $values = get_post_custom_values("imdbRating"); echo $values[0]; ?>" />
<meta itemprop="ratingCount" content="<?php $values = get_post_custom_values("imdbVotes"); echo $values[0]; ?>" />
</div>
</div>
<div id="blo4">
<div id="iz">
<h1><i><?php echo $terms = strip_tags( $terms = get_the_term_list( $post->ID, 'fecha-estreno' ));  ?></i> <?php the_title(); ?>
<div style="float: right; font-size: 11px;">
<?php if(function_exists('the_views')) { the_views(); } ?>
</div>
</h1>
<ul class="a">
<li><i></i></li>
<li><span id="1" class="se click"><?php _e('Information', 'rafael') ?></span></li>

<?php if($values = get_post_custom_values("Trailer")) { ?>
<li><span id="2" class="click"><?php _e('Trailer', 'rafael') ?></span></li>
<?php } else { } ?>

<?php if($values = get_post_custom_values("Imagenes")) { ?>
<li><span id="4" class="click"><?php _e('Imagenes', 'rafael') ?></span> </li>
<?php } else { } ?>


<?php edit_post_link( __( 'Edit', 'rafael' ), '<li style="float: right;"><span>', '</span></li>' ); ?>
</ul>
<div class="rdsocial">
<div style="margin-right:5px;">
<a onclick="javascript:window.open(this.href,'', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600');return false;" href="https://plus.google.com/share?url=<?php the_permalink() ?>"><div class="botones" id="google"><span>Compartir</span></div></a>
<a href="javascript: void(0);" onclick="window.open ('http://www.twitter.com/share?url=<?php the_permalink() ?>', 'Twitter', 'toolbar=0, status=0, width=650, height=450');">
<div class="botones" id="twittear"><span>Twittear</span></div>
</a>
<a href="javascript: void(0);" onclick="window.open ('http://www.facebook.com/sharer.php?u=<?php the_permalink() ?>', 'Facebook', 'toolbar=0, status=0, width=650, height=450');">
<div class="botones" id="compartir"><span>Compartir</span></div>
</a>
</div>
</div>
<div id="tab_1" class="div block">
<div class="info_movie">
<img src="<?php echo $imgsrc; $imgsrc = ''; ?>" alt="<?php the_title(); ?> (<?php echo $terms = strip_tags( $terms = get_the_term_list( $post->ID, 'fecha-estreno' ));  ?>)">
<?php if($values_a = get_post_custom_values("imdbVotes")) { ?>
<p>
<i><?php _e('Rating', 'rafael') ?> IMDb</i>
<span>
<B><?php $values = get_post_custom_values("imdbRating"); echo $values[0]; ?></B>/10 - <?php echo $values_a[0]; ?> votos
<!-- rating -->
<span class="abc-c" style="width:130px;float: right;">
<span class="abc-r" style="width: <?php $values = get_post_custom_values("imdbRating"); echo $values[0]*10; ?>%;"></span>
</span>
<!-- end rating -->
</span>
</p>
<?php } else { } ?>


<?php if($noners = get_post_custom_values("Title")) { ?>
<p>
<i><?php _e('Original title', 'rafael') ?></i>
<span><A HREF="<?php $values = get_post_custom_values("Webssite"); echo $values[0]; ?>" target="_blank"><?php echo $noners[0]; ?></A></span>
</p>
<?php } else { } ?>


<?php if($values = get_post_custom_values("Runtime")) { ?>
<p>
<i><?php _e('Duration', 'rafael') ?></i>
<span><?php echo $values[0]; ?></span>
</p>
<?php } else { } ?>


<?php if(get_the_term_list($post->ID, 'fecha-estreno', '', ', ', '')) { ?>
<p><i><?php _e('Year', 'rafael') ?></i>
<span><?php echo get_the_term_list($post->ID, 'fecha-estreno', '', ', ', ''); ?> </span>
</p>
<?php } else { } ?>


<?php if($values = get_post_custom_values("Released")) { ?>
<p>
<i><?php _e('Lanzamiento', 'rafael') ?></i>
<span><?php echo $values[0]; ?> </span>
</p>
<?php } else { } ?>


<?php if($values = get_post_custom_values("Country")) { ?>
<p>
<i><?php _e('Pais', 'rafael') ?></i>
<span><?php echo $values[0]; ?></span>
</p>
<?php } else { } ?>


<?php if($values = get_post_custom_values("Language")) { ?>
<p>
<i><?php _e('Idiomas', 'rafael') ?></i>
<span>
<?php echo $values[0]; ?>
</span>
</p>
<?php } else { } ?>
<?php if(get_the_term_list($post->ID, 'calidad', '', ', ', '')) { ?>
<p><i>Calidad</i>
<span><?php echo get_the_term_list($post->ID, 'calidad', '', ', ', ''); ?> </span>
</p>
<?php } else { } ?>



<?php if(get_the_term_list($post->ID, 'director', '', ', ', '')) { ?>
<p>
<i><?php _e('Director', 'rafael') ?></i>
<span><?php echo get_the_term_list($post->ID, 'director', '', ', ', ''); ?></span>
</p>
<?php } else { } ?>


<?php  if(get_the_term_list($post->ID, 'escritor', '', ', ', '')) { ?>
<p>
<i><?php _e('Script', 'rafael') ?></i>
<span>
<?php echo get_the_term_list($post->ID, 'escritor', '', ', ', ''); ?>
</span>
</p>
<?php } else { } ?>


<?php if($values = get_post_custom_values("Musica")) { ?> 
<p>
<i><?php _e('Musica', 'rafael') ?></i>
<span>
<?php echo $values[0]; ?>
</span>
</p>
<?php } else { } ?>


<?php if($values = get_post_custom_values("Fotografia")) { ?>
<p>
<i><?php _e('Fotografia', 'rafael') ?></i>
<span>
<?php echo $values[0]; ?>
</span>
</p>
<?php } else { } ?>


<?php if($values = get_post_custom_values("Productora")) { ?>
<p>
<i><?php _e('Productora', 'rafael') ?></i>
<span>
<?php  echo $values[0]; ?>
</span>
</p>
<?php } else { } ?>


<?php if($values = get_post_custom_values("Awards")) { ?>
<p>
<i><?php _e('Premios', 'rafael') ?></i>
<span>
<?php  echo $values[0]; ?>
</span>
</p>
<?php } else { } ?>


<p>
<i><?php _e('Genre', 'rafael') ?></i>
<span>
<?php the_category(','); ?>
</span>
</p>


<?php if(get_the_term_list($post->ID, 'actor', '', ', ', '')) { ?>
<p>
<i><?php _e('Cast', 'rafael') ?></i>
<span>
 <?php echo get_the_term_list($post->ID, 'actor', '', ', ', ''); ?> 
</span>
</p>
<?php } else { } ?>


</div>
<h2 class="s"><?php if($values = get_post_custom_values("Rated")) { ?><i><?php echo $values[0]; ?></i><?php } else { } ?> <?php _e('Synopsis of', 'rafael') ?> <?php the_title(); ?> (<?php echo $terms = strip_tags( $terms = get_the_term_list( $post->ID, 'fecha-estreno' ));  ?>)</h2>
<div class="post-content">
<?php the_content(); ?>
<p><?php $values = get_post_custom_values("Sinopsis"); echo $values[0]; ?></p>
</div>
<?php $movie = get_option('activar-pelicula'); if ($movie == "true") { include("player.php"); }  ?>
<?php $movies = get_option('activar-pelicula'); if ($movies == "true") { ?>
<ul class="pver desx">
<li class="ver">
<span class="opci">Enlaces</span>
<span>Servidor</span>
<span>Idioma</span>
<span>Formato</span>
</li>
<?php if($download = get_post_custom_values("descargas_link")) { echo $download[0]; } else { ?>
<li>
<a>
<span class="op">Descarga</span>
<span>No disponible</span>
<span>No disponible</span>
<span>No disponible</span>
</a>
</li>
<?php } ?>
</ul>
<?php } ?>

<?php $activar_ads = get_option('activar-468'); if ($activar_ads == "true") { ?>
<div style="margin:10px 0;text-align:center">
<?php $ads = get_option('ads-468-60'); if (!empty($ads)) echo stripslashes(get_option('ads-468-60')); ?>
</div>
<?php }  ?>
</div>

<div id="tab_2" class="div ">
<div class="tra">
<div class="embed">
<?php if($trailer = get_post_custom_values("Trailer")) { ?> 
<?php echo $trailer[0]; ?>
<?php } else { ?>
<img src="<?php echo get_template_directory_uri(); ?>/images/no_play.jpg">
<?php } //fin del modulo ?>
</div>
</div>
</div>








<div id="tab_4" class="div ">
<div class="post-content">
<?php $values = get_post_custom_values("Imagenes"); echo $values[0];  ?>
</div>
</div>




<?php endwhile; ?>						
<?php else : ?>
	<CENTER>
		
			<h2>No hay contenido disponible</h2>
			<p>Lo sentimos no hay contenid disponible.</p>
    </CENTER>
	
<?php endif; ?>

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
</div>


<div style="float:left;width:300px;">
<?php $activar_ads = get_option('activar-300'); if ($activar_ads == "true") { ?>
<div style="margin-left: 10px;width: 298px;margin-bottom: 10px;margin-top: 0px;">
<?php $ads = get_option('ads-300-250'); if (!empty($ads)) echo stripslashes(get_option('ads-300-250')); ?>
</div>
<?php } //fin del modulo ?>

<?php if (have_posts()) : ?>
<?php while (have_posts()) : the_post(); ?>
<div id="de">
<h2><?php _e("Relacionadas", "rafael"); ?></h2>
<?php
 // Articulos Recomendados
$cat = get_the_category(); 
$cat = $cat[0]; 
$cat = $cat->cat_ID;
$post = get_the_ID();
$args = array('cat'=>$cat, 'orderby' => 'rand', 'showposts' => 10,'post__not_in' => array($post));
$related = new WP_Query($args); 
if($related->have_posts()) {
echo "<ul class='b'>";
while($related->have_posts()) : $related->the_post();
if (has_post_thumbnail()) {
$imgsrc = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID),'thumbnail');
$imgsrc = $imgsrc[0];
} elseif ($postimages = get_children("post_parent=$post->ID&post_type=attachment&post_mime_type=image&numberposts=0")) {
foreach($postimages as $postimage) {
$imgsrc = wp_get_attachment_image_src($postimage->ID, 'thumbnail');
$imgsrc = $imgsrc[0];
}
} elseif (preg_match('/<img [^>]*src=["|\']([^"|\']+)/i', get_the_content(), $match) != FALSE) {
$imgsrc = $match[1];
} else {
$filmaffinity = get_post_custom_values("Poster");
$imgsrc = $filmaffinity[0];
} ?>
<?php if($values = get_post_custom_values("imdbRating")) { ?>
<li>
<a href="<?php the_permalink() ?>">
<div class="im">
<img src="<?php echo $imgsrc; $imgsrc = ''; ?>">
</div>
<p>
<?php
$thetitle = $post->post_title;
$getlength = strlen($thetitle);
$thelength = 23;
echo substr($thetitle, 0, $thelength);
if ($getlength > $thelength) echo "..";
?>
</p></a>
<i><?php echo get_the_term_list($post->ID, 'fecha-estreno', '', ', ', ''); ?></i>
<i style="background: #3EB6FA;">
<?php echo $values[0]; ?>
</i>
<span>
<!-- rating -->
<span class="abc-c" style="width:65px;float: left;margin-top:2px;">
<span class="abc-r" style="width: <?php $values = get_post_custom_values("imdbRating"); echo $values[0]*10; ?>%;"></span>
</span>
<!-- end rating -->
</span>
</li>
<?php } else { } ?>
<?php endwhile; ?>
</ul>
<?php } wp_reset_query(); ?>
</div>
<?php endwhile; ?>						
<?php else : ?>
<?php endif; ?>

<div id="de">
<h2>Lo mas visto</h2>
<ul class="actores">
<?php  $numerado = 1; {
query_posts('v_sortby=views&v_orderby=desc&showposts=10&ignore_sticky_posts=1'); while (have_posts()) : the_post(); ?>
<li><i><?php echo $numerado; ?></i><A HREF="<?php the_permalink() ?>">
<?php
$thetitle = $post->post_title;
$getlength = strlen($thetitle);
$thelength = 32;
echo substr($thetitle, 0, $thelength);
if ($getlength > $thelength) echo "..";
?>
</A>
<span style="width:30px; float: right;">
<?php echo get_the_term_list($post->ID, 'fecha-estreno', '', ', ', ''); ?>
</span>
</li>
<?php $numerado++; ?>
<?php endwhile; ?>
<?php } ?>
</ul>
</div>
<?php $activar_ads = get_option('activar-300'); if ($activar_ads == "true") { ?>
<div style="margin-left: 10px;width: 298px;margin-bottom: 10px;margin-top: 0px;">
<?php $ads = get_option('ads-300-250'); if (!empty($ads)) echo stripslashes(get_option('ads-300-250')); ?>
</div>
<?php } //fin del modulo ?>

</div>
</div>