<div id="de">
<h2>Top Estrenos</h2>
<ul class='b'>
<?php  $numerado = 1; {
query_posts('v_sortby=views&v_orderby=desc&showposts=10&ignore_sticky_posts=1'); while (have_posts()) : the_post();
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


<li>
<a href="<?php the_permalink() ?>">
<div class="im">
<img src="<?php echo $imgsrc; $imgsrc = ''; ?>" alt="<?php the_title(); ?> - <?php echo $terms = strip_tags( $terms = get_the_term_list( $post->ID, 'fecha-estreno' ));  ?>" />
<span><?php echo $numerado; ?></span>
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
<?php $values = get_post_custom_values("imdbRating"); echo $values[0]; ?>
</i>
<span>
<!-- rating -->
<span class="abc-c" style="width:65px;float: left;margin-top:2px;">
<span class="abc-r" style="width: <?php $values = get_post_custom_values("imdbRating"); echo $values[0]*10; ?>%;"></span>
</span>
<!-- end rating -->
</span>
</li>


<?php $numerado++; ?>
<?php endwhile; ?>
<?php } ?>
</ul>
</div>