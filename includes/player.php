<!-- ********************************* -->
<div id="usual1" class="usual"> 
  <ul> 
    <?php if($player1 = get_post_custom_values("embed_pelicula")) { ?><li><a href="#tab1" class="selected"><?php if($values = get_post_custom_values("titulo_repro1")) { echo $values[0]; } else { echo 'opci&oacute;n 1'; } ?></a></li><?php } ?>
	<?php if($player2 = get_post_custom_values("embed_pelicula2")) { ?><li><a href="#tab2"><?php if($values = get_post_custom_values("titulo_repro2")) { echo $values[0]; } else { echo 'opci&oacute;n 2'; } ?></a></li><?php }  ?>
    <?php if($player3 = get_post_custom_values("embed_pelicula3")) { ?><li><a href="#tab3"><?php if($values = get_post_custom_values("titulo_repro3")) { echo $values[0]; } else { echo 'opci&oacute;n 3'; } ?></a></li><?php } ?> 
    <?php if($player4 = get_post_custom_values("embed_pelicula4")) { ?><li><a href="#tab4"><?php if($values = get_post_custom_values("titulo_repro4")) { echo $values[0]; } else { echo 'opci&oacute;n 4'; } ?></a></li><?php } ?>
	<?php if($player5 = get_post_custom_values("embed_pelicula5")) { ?><li><a href="#tab5"><?php if($values = get_post_custom_values("titulo_repro5")) { echo $values[0]; } else { echo 'opci&oacute;n 5'; } ?></a></li><?php } ?>
	<?php if($player6 = get_post_custom_values("embed_pelicula6")) { ?><li><a href="#tab6"><?php if($values = get_post_custom_values("titulo_repro6")) { echo $values[0]; } else { echo 'opci&oacute;n 6'; } ?></a></li><?php } ?>
	<?php if($player7 = get_post_custom_values("embed_pelicula7")) { ?><li><a href="#tab7"><?php if($values = get_post_custom_values("titulo_repro7")) { echo $values[0]; } else { echo 'opci&oacute;n 7'; } ?></a></li><?php } ?>
	<?php if($player8 = get_post_custom_values("embed_pelicula8")) { ?><li><a href="#tab8"><?php if($values = get_post_custom_values("titulo_repro8")) { echo $values[0]; } else { echo 'opci&oacute;n 8'; } ?></a></li><?php } ?>
	
  </ul> 
<?php if($player1 = get_post_custom_values("embed_pelicula")) { ?> 
<div id="tab1"> 
<?php echo $player1[0]; ?>
</div>
 <?php } else { echo "<img src='".get_template_directory_uri()."/images/no_play.png'>"; }  ?> 
<?php if($player2 = get_post_custom_values("embed_pelicula2")) { ?> 

  <div id="tab2">
 <?php echo $player2[0]; ?>
  </div> 
  <?php } else { echo ""; }  ?> 

<?php if($player3 = get_post_custom_values("embed_pelicula3")) { ?> 
  <div id="tab3">
  <?php echo $player3[0]; ?>
  </div> <?php } else { echo ""; }  ?> 

<?php if($player4 = get_post_custom_values("embed_pelicula4")) { ?> 
  <div id="tab4">
  <?php echo $player4[0]; ?>
  </div> <?php } else { echo ""; }  ?> 

<?php if($player5 = get_post_custom_values("embed_pelicula5")) { ?> 
  <div id="tab5">
  <?php echo $player5[0]; ?>
  </div> <?php } else { echo ""; }  ?> 

<?php if($player6 = get_post_custom_values("embed_pelicula6")) { ?> 
  <div id="tab6">
  <?php echo $player6[0]; ?>
  </div> <?php } else { echo ""; }  ?> 

<?php if($player7 = get_post_custom_values("embed_pelicula7")) { ?> 
  <div id="tab7">
  <?php echo $player7[0]; ?>
  </div> <?php } else { echo ""; }  ?> 

<?php if($player8 = get_post_custom_values("embed_pelicula8")) { ?> 
  <div id="tab8">
  <?php echo $player8[0]; ?>
  </div> <?php } else { echo ""; }  ?> 
</div> 
 
<script type="text/javascript"> 
  $("#usual1 ul").idTabs(); 
</script>