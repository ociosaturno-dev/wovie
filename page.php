<?php get_header();?>
<?php if (have_posts()) : ?>
<?php while (have_posts()) : the_post(); ?>
<div id="blo4">
<div id="iz" style="width:100%">
<div style="padding:15px">
<h2><?php the_title(); ?></h2>

<div class="post-content" style="width: 100%;">
<?php the_content(); ?>
</div>

</div>
</div>
</div>
<?php endwhile; ?>						
<?php else : ?>
	<CENTER>
		
			<h2>No hay contenido disponible</h2>
			<p>Lo sentimos no hay contenid disponible.</p>
    </CENTER>
	
<?php endif; ?>

<?php get_footer() ?>