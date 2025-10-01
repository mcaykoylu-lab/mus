<?php if(!defined('ABSPATH')) exit; ?>
<label for="<?php echo $this->get_field_id($key); ?>>">
	<?php echo $data["title"]; ?>
</label>
<select style="width:100%;" id="<?php echo $this->get_field_id($key); ?>" name="<?php echo $this->get_field_name($key); ?>">
	<option value="default"<?php if('default' == esc_attr($partValue)) { echo " selected"; } ?>>Site rengi ile aynı olsun</option>
	<?php
	global ${$data["colorVariable"]};
	$colors = ${$data["colorVariable"]};
	foreach($colors as $key => $value) { ?>
		<option value="<?php echo $key; ?>"<?php if($key == esc_attr($partValue)) { echo " selected"; } ?>><?php echo $value; ?></option>
	<?php } ?>
</select>