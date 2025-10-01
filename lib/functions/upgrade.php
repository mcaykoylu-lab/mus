<?php if(!defined('ABSPATH')) exit; ?>
<?php
$safirpanelVersion = "2.14";

$options = get_option("safir_". SAFIR_THEME_SLUG ."_options");
if(strlen($options) < 100) {
	return;
} else {
	$options = json_decode(get_option("safir_". SAFIR_THEME_SLUG ."_options"));
}

if (!get_option("safir_atlas_v2_arrangements")) {
	update_option("safir_atlas_v2_arrangements", true);
	// Cat images
	$terms = get_terms( 'category', array(
		'hide_empty' => false,
	));
	foreach ($terms as $term) {
		$ID = $term->term_id;
		$cat_image = get_option( "category_".$ID ."_image" );
		if($cat_image == "") {
			$cat_image = get_option("category_$ID");
			if(isset($cat_image['img1'])) {
				update_option( "category_".$ID ."_image", $cat_image );
			}
		}
	}

	global $wpdb;
	$wpdb->query("DELETE FROM $wpdb->options WHERE option_name LIKE '_transient_sfr%' OR option_name LIKE '_transient_timeout_sfr%'");
}

// Update Default Panel Options
$panelOptions = get_option("safir_". SAFIR_THEME_SLUG ."_safirpanel");
foreach($panelOptions as $panelOption) {
	foreach($panelOption["data"] as $slug => $data) {
		if(!isset($options->$slug) && isset($data["default"])) {
			$value = str_replace(["{templateurl}", "{siteurl}"], [get_template_directory_uri(), home_url()], $data["default"]);
			xoption($slug, $value);
		}
	}
}