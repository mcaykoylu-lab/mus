<?php if(!defined('ABSPATH')) exit; ?>
<label for="<?php echo $this->get_field_id($key); ?>">
	<?php echo $data["title"] ?>
</label>
<textarea id="<?php echo $this->get_field_id($key); ?>" name="<?php echo $this->get_field_name($key); ?>" class="widefat" style="height: 110px"><?php echo esc_attr($partValue); ?></textarea>