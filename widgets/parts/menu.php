<?php if(!defined('ABSPATH')) exit; ?>
<label><?php echo $data["title"] ?></label>
<select style="width:100%;" id="<?php echo $this->get_field_id($key); ?>" name="<?php echo $this->get_field_name($key); ?>">
<?php
	$systemMenus = get_terms('nav_menu');
	foreach($systemMenus as $systemMenu){
		?><option value="<?php echo $systemMenu->term_id; ?>"<?php if(esc_html($partValue) == $systemMenu->term_id) { echo " selected"; } ?>><?php echo $systemMenu->name; ?></option><?php
	} ?>
?>
</select>