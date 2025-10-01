<?php if(!defined('ABSPATH')) exit; ?>
<div class="titleGroup">
	<label for="<?php echo $this->get_field_id($key); ?>">
		<?php echo $data["title"] ?>
	</label>
	<span class="createAdButton" data-editorid="<?php echo $this->get_field_id($key); ?>">REKLAM KODU OLUŞTUR</span>
</div>
<textarea style="height:100px" class="widefat" id="<?php echo $this->get_field_id($key); ?>" name="<?php echo $this->get_field_name($key); ?>"><?php echo esc_attr($partValue); ?></textarea>
