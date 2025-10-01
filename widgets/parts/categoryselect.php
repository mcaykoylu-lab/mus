<?php if(!defined('ABSPATH')) exit; ?>
<label for="<?php echo $this->get_field_id($key); ?>>">
	<?php echo $data["title"] ?>
</label>
<?php
wp_dropdown_categories([
	"name" => $this->get_field_name($key),
	"order" => "name",
	"class" => "widefat",
	"hierarchical" => true,
	"selected" => $partValue,
	"hide_empty" => false,
	'show_option_none' => $data["option_none"] ?? "---Hiçbiri---",
	'option_none_value' => "0" 
]);