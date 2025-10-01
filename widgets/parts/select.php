<?php if(!defined('ABSPATH')) exit; ?>
<label for="<?php echo $this->get_field_id($key); ?>>">
	<?php echo $data["title"]; ?>
</label>
<select style="width:100%;" id="<?php echo $this->get_field_id($key); ?>" name="<?php echo $this->get_field_name($key); ?>">
	<?php 
	$options = $data["options"];
	foreach ($options as $option_key => $option_value) : ?>
		<option value="<?php echo $option_key ?>"<?php if($option_key == $partValue) { echo " selected"; } ?>>
			<?php echo $option_value ?>
		</option>
		<?php 
	endforeach; 
	?>
</select>