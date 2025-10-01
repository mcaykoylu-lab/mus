<?php if(!defined('ABSPATH')) exit; ?>
<?php global $widgetPlace; ?>
<div class="safirWidget textWidget <?php echo $grayBg . " " . $widgetPlace; ?>Widget">
	<div class="innerContainer">
		<?php include('widgetheading.php'); ?>
		<div class="description">
			<?php echo do_shortcode(nl2br($description)); ?>
		</div>
	</div>
</div>
