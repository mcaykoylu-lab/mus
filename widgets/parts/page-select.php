<?php if(!defined('ABSPATH')) exit; ?>
<label for="<?php echo $this->get_field_id($key); ?>>">
	<?php echo $data["title"]; ?>
</label>
<select style="width:100%;" id="<?php echo $this->get_field_id($key); ?>" name="<?php echo $this->get_field_name($key); ?>">
	<?php
	$sitePages = get_pages();
	foreach($sitePages as $sitePage) { ?>
		<option value="<?php echo $sitePage->ID; ?>"<?php if($sitePage->ID == esc_attr($pageID)) { echo " selected"; } ?>><?php echo $sitePage->post_title; ?></option>
	<?php } ?>
</select>