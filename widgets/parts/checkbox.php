<?php if(!defined('ABSPATH')) exit; ?>
<label>
	<?php $yesValue = $data["yesValue"] ?? "yes"; ?>
	<input type="checkbox" id="<?php echo $this->get_field_id($key); ?>" value="<?php echo $yesValue ?>" name="<?php echo $this->get_field_name($key); ?>"
	<?php if(esc_attr( $partValue ) == $yesValue) echo "checked"; ?> />
	<?php echo $data["title"] ?>
</label>
