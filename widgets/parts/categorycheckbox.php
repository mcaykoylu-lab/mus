<?php if(!defined('ABSPATH')) exit; ?>
<label for="<?php echo $this->get_field_id($key); ?>>">
	<?php echo $data["title"] ?>
</label>
<select class="categorySelect" style="width:100%;" id="<?php echo $this->get_field_id($key); ?>" name="<?php echo $this->get_field_name($key); ?>">
	<option value="include"<?php if('include' == esc_attr($partValue)) { echo " selected"; } ?>>Sadece aşağıdakiler</option>
	<option value="exclude"<?php if('exclude' == esc_attr($partValue)) { echo " selected"; } ?>>Aşağıdakiler hariç hepsi</option>
	<?php if(!isset($data["disableCurrent"])) : ?>
	<option value="current"<?php if('current' == esc_attr($partValue)) { echo " selected"; } ?>>Aktif kategori</option>
	<?php endif; ?>
	<option value="all"<?php if('all' == esc_attr($partValue)) { echo " selected"; } ?>>Tüm kategoriler</option>
</select>
<div class="safirMultiSelector" <?php if(in_array($partValue, ["all", "current"])) echo 'style="display:none"'; ?>>
	<?php
	$catList = wp_terms_checklist(0, [
		'echo' => false,
		'checked_ontop' => false,
		'selected_cats' => ${$data["idsVariable"]},
	]);
	echo str_replace('name="post_category', 'name="'.$this->get_field_name($data["idsVariable"]), $catList);
	?>
</div>