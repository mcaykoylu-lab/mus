<?php if(!defined('ABSPATH')) exit; ?>
<?php global $widgetPlace; ?>
<div class="safirWidget aboutWidget <?php echo $menuNewLine . " " . $menuColumn . " " . $grayBg . " " . $nonClickable . " " . $widgetPlace; ?>Widget">
	<div class="innerContainer">
		<?php if($description) : ?>
		<div class="infoBlock">
			<div class="description">
				<?php echo apply_filters('the_content', $description); ?>
			</div>
		</div>
		<?php endif; ?>
		<?php if($selectedMenu != "0") : ?>
		<div class="menuBlock">
			<?php 
				wp_nav_menu(array(
					'menu' => $selectedMenu, 
					'container' => 'ul', 
					'walker' => new sfrIconMenuWalker()
				));
			?> 
		</div>
		<?php endif; ?>
	</div>
</div>