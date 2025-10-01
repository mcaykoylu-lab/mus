<?php if(!defined('ABSPATH')) exit; ?>
<label for="<?php echo $this->get_field_id($key); ?>">
	<?php echo $data["title"]; ?>
</label>
<input type="number" id="<?php echo $this->get_field_id($key); ?>" name="<?php echo $this->get_field_name($key); ?>" value="<?php echo $partValue; ?>" min="<?php echo $data["range"]["min"]; ?>" max="<?php echo $data["range"]["max"]; ?>" step="<?php echo $data["range"]["step"]; ?>" class="widefat" />
