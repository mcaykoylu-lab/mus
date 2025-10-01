<?php if(!defined('ABSPATH')) exit; ?>
<label for="<?php echo $this->get_field_id( $key ); ?>">
	<?php echo $data["title"]; ?>
</label>
<input type="text" id="<?php echo $this->get_field_id( $key ); ?>" name="<?php echo $this->get_field_name( $key ); ?>" value="<?php echo esc_attr( $partValue ); ?>" class="widefat color-picker" />
