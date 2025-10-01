<?php if(!defined('ABSPATH')) exit; ?>
<label for="<?php echo $this->get_field_id($key); ?>>">
	<?php echo $data["title"] ?>
</label>
<div class="safirMultiSelector">
	<?php
	$args = array(
		'sort_order' => 'ASC',
		'sort_column' => 'post_title',
		'hierarchical' => 1,
		'exclude' => '',
		'include' => '',
		'meta_key' => '',
		'meta_value' => '',
		'authors' => '',
		'child_of' => 0,
		'parent' => -1,
		'exclude_tree' => '',
		'number' => '',
		'offset' => 0,
		'post_type' => 'page',
		'post_status' => 'publish'
	);

	$counter = 0;
	$globalPages = get_pages($args);
	foreach ($globalPages as $globalPage) {
		?>
		<div class="item">
			<label for="<?php echo $this->get_field_name($key); ?><?php echo $counter; ?>">
				<input id="<?php echo $this->get_field_name($key); ?><?php echo $counter; ?>" name="<?php echo $this->get_field_name($key); ?>[]" type="checkbox" value="<?php echo $globalPage->ID; ?>"<?php if(is_array($partValue) && in_array($globalPage->ID, $partValue)) { echo " checked"; } ?>> <?php echo $globalPage->post_title; ?>
			</label>
		</div>
		<?php
		$counter++;
	}
	?>
</div>