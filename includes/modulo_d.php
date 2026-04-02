<div class="generos">
<ul class="abc">
      <?php for ($l="a";$l!="aa";$l++){?>
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>tag/letra-<?php echo $l; ?>"><?php echo strtoupper($l); ?></a></li> 
      <?php } ?>
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>tag/nun">0 - 9</a></li>
</ul>
<div class="br"></div>
<div class="br"></div>
</div>