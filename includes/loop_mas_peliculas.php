<div id="de">
<h2><?php _e("More movies", "rafael"); ?></h2>
<ul class="actores">
<?php  $rand_posts = get_posts('numberposts=10&orderby=rand'); foreach( $rand_posts as $post ) : ?>
<li><i><?php echo $terms = strip_tags( $terms = get_the_term_list( $post->ID, 'fecha-estreno' ));  ?></i><A HREF="<?php the_permalink() ?>">
<?php
$thetitle = $post->post_title;
$getlength = strlen($thetitle);
$thelength = 23;
echo substr($thetitle, 0, $thelength);
if ($getlength > $thelength) echo "..";
?>
</A>
<span class="abc-c" style="width:65px; float: right;">
<span class="abc-r" style="width: <?php $values = get_post_custom_values("imdbRating"); echo $values[0]*10; ?>%;"></span>
</span>
</li>
<?php endforeach; ?>
</ul>
</div>