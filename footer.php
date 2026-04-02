<?php include("includes/modulo_d.php"); ?>
<div id="blo3">	
</div>
<div id="pie">
<ul>
<li>&copy; <?php the_time('Y') ?> <strong><?php bloginfo('name'); ?></strong>, <?php _e("All rights reserved", "rafael"); ?> Hay <?php echo total_peliculas(); ?> pel&iacute;culas disponibles</li>
</ul>
<div style="float:right">
<ul class="social">
<?php 
$fburl = get_option('fbk_url');
$twurl = get_option('tw_url');
$gurl = get_option('google_url'); 
?>
<?php if (!empty($fburl)) { ?><li><A target="_blank" HREF="<?php echo $fburl; ?>"><IMG SRC="<?php echo get_template_directory_uri(); ?>/images/facebook.png" WIDTH="22" HEIGHT="22" BORDER="0" ALT="faceboook"></A></li><?php } ?>
<?php if (!empty($twurl)) { ?><li><A target="_blank" HREF="http://twitter.com/<?php echo $twurl; ?>"><IMG SRC="<?php echo get_template_directory_uri(); ?>/images/twitter.png" WIDTH="22" HEIGHT="22" BORDER="0" ALT="Twitter"></A></li><?php } ?>
<?php if (!empty($gurl)) { ?><li><A target="_blank" HREF="<?php echo $gurl; ?>" rel="author"><IMG SRC="<?php echo get_template_directory_uri(); ?>/images/google.png" WIDTH="22" HEIGHT="22" BORDER="0" ALT="Google"></A></li><?php } ?>
</ul>
</div>
</div>
<div id="br"></div>
</div>
<script type="text/javascript">
<!--
$(document).ready(function() {
 
	$('.left_c a').click(function(){
		switch_tabs($(this));
	});
 
	switch_tabs($('.active'));
 
});
 
function switch_tabs(obj)
{
	$('.tab-content').hide();
	$('.left_c a').removeClass("active");
	var id = obj.attr("rel");
 
	$('#'+id).show();
	obj.addClass("active");
}
//-->
</script>
<?php wp_footer(); ?>
</body>
</html>
