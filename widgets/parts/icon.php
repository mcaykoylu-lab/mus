<?php if(!defined('ABSPATH')) exit; ?>
<label for="<?php echo $this->get_field_id($key); ?>>">
	<?php echo $data["title"] ?>
</label>
<?php safirAdminIconSelector($this->get_field_name($key), $partValue) ?>