<?php if(!defined('ABSPATH')) exit; ?>
<label for="<?php echo $this->get_field_id($key); ?>>">
	<?php echo $data["title"]; ?>
</label>
<select style="width:100%;" id="<?php echo $this->get_field_id($key); ?>" name="<?php echo $this->get_field_name($key); ?>">
	<?php
	global ${$data["variable"]};
	$colors = ${$data["variable"]};
	foreach($colors as $key => $value) { ?>
		<option value="<?php echo $key; ?>"<?php if($key == esc_attr($partValue)) { echo " selected"; } ?>>
			<?php echo isset($data["value"]) ? $value[$data["value"]] : $value; ?>
		</option>
	<?php } ?>
</select>