<?php if(!defined('ABSPATH')) exit; ?>
<?php
$variableSuffixes = [
	"",
	"1",
	"2",
];

foreach($variableSuffixes as $suffix) {
	if(!isset(${"filter$suffix"})) continue;

	if(${"offset$suffix"} == 0) ${"offset$suffix"} = 1;
	if(!isset(${"number$suffix"})) ${"number$suffix"} = 10;

	${"queryargs$suffix"} = array(
		'posts_per_page' => ${"number$suffix"},
		'post_status' => 'publish',
		'no_found_rows' => true,
		'ignore_sticky_posts' => true,
		'offset' => ${"offset$suffix"} - 1,
		'tag' => ${"tags$suffix"},
	);

	${"category$suffix"} = "";
	switch (${"categoryChoice$suffix"}) {
		case 'all':
			${"category$suffix"} = "0";
		break;
		case 'include':
			if(is_array(${"catIDs$suffix"})) {
				foreach (${"catIDs$suffix"} as $catID) {
					${"category$suffix"} .= $catID . ',';
				}
			} else {
				${"category$suffix"} = "0";
				${"catIDs$suffix"} = array();
			}
			if( isset(${"allLink$suffix"}) && count(${"catIDs$suffix"}) == 1 ) :
				${"allLinkCategory$suffix"} = get_category_link(${"catIDs$suffix"}[0]);
			endif;
		break;
		case 'exclude':
			if(is_array(${"catIDs$suffix"})) {
				foreach (${"catIDs$suffix"} as $catID) {
					${"category$suffix"} .= '-' . $catID . ',';
				}
			} else {
				${"category$suffix"} = "0";
			}
		break;
		case 'current':
			if(is_category()) {
				${"category$suffix"} = get_query_var('cat');
			}
			if(is_single()) {
				foreach(get_the_category() as $cat) {
					if( ${"category$suffix"} != "" ) { ${"category$suffix"} .= ","; }
					${"category$suffix"} .= $cat->cat_ID;
				}
				${"queryargs$suffix"}['post__not_in'] = array(get_the_ID());
			}
			if(is_attachment()) {
				global $post;
				foreach(get_the_category($post->post_parent) as $cat) {
					if( ${"category$suffix"} != "" ) { ${"category$suffix"} .= ","; }
					${"category$suffix"} .= $cat->cat_ID;
				}
				${"queryargs$suffix"}['post__not_in'] = array(array($post->post_parent));
			}
		break;
	}
	${"queryargs$suffix"}['cat'] = ${"category$suffix"};


	switch(${"timeFilter$suffix"}) {
		case 'all': break;
		case 'year':
			${"queryargs$suffix"}['year'] = date('Y');
		break;
		case 'month':
			${"queryargs$suffix"}['year'] = date('Y');
			${"queryargs$suffix"}['monthnum'] = date('n');
		break;
		case 'week':
			${"queryargs$suffix"}['year'] = date('Y');
			${"queryargs$suffix"}['w'] = date('W');
		break;
		case 'today':
			${"queryargs$suffix"}['year'] = date('Y');
			${"queryargs$suffix"}['monthnum'] = date('n');
			${"queryargs$suffix"}['day'] = date('j');
		break;
	}

	switch(${"filter$suffix"}) {
		case "hit":
			if(function_exists('the_views')) {
				$field = 'views';
			} else {
				$field = 'hit';
			}
			${"queryargs$suffix"}['meta_key'] = $field;
			${"queryargs$suffix"}['orderby'] = 'meta_value_num';
			${"queryargs$suffix"}['order'] = 'DESC';
		break;
		case "rand":
		case "date":
		case "comment_count":
			${"queryargs$suffix"}['orderby'] = ${"filter$suffix"};
		break;
	}
	
}