<?php if(!defined('ABSPATH')) exit; ?>
<label for="<?php echo $this->get_field_id($key); ?>>">
	<?php echo $data["title"] ?>
</label>
<?php
wp_dropdown_pages([
	"name" => $this->get_field_name($key),
	"class" => "widefat",
	'child_of' => 0,
	"selected" => $partValue,
	'sort_order' => 'ASC',
	'sort_column' => 'post_title',
	'hierarchical' => 1,
	'post_type' => 'page',
]);		