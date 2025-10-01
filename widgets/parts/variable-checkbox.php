<?php if(!defined('ABSPATH')) exit; ?>
<label><?php echo $data["title"]; ?></label>
<div class="safirMultiSelector">
	<?php
	$counter = 0;
	if(!is_array($partValue)) $partValue = [];
	global ${$data["variable"]};
	$options = ${$data["variable"]};
	foreach ($options as $option_key => $option_value) {
		$counter++;
		?>
		<div class="item">
			<label>
				<input id="<?php echo $this->get_field_name($key); ?>-<?php echo $counter; ?>" name="<?php echo $this->get_field_name($key); ?>[]" type="checkbox" value="<?php echo $option_key; ?>"<?php if(in_array($option_key, $partValue)) { echo " checked"; } ?>> 
				<?php echo $option_value; ?>
			</label>
		</div>
		<?php
	}
	?>
</div>