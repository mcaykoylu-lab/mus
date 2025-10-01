<?php if(!defined('ABSPATH')) exit; ?>
<?php global $widgetPlace; $slogan = ""; ?>
<div class="safirCustomMenu <?php echo $widgetPlace; ?>Widget <?php echo $toggle ?>">
	<div class="safirBox">
		<?php include('widgetheading.php') ?>
		<?php 
			wp_nav_menu(array(
				'menu'=>$selectedMenu, 
				'container'=>'ul', 
				'walker' => new sfrIconMenuWalker()
			));
		?> 
	</div>
</div>
