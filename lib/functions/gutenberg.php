<?php if(!defined('ABSPATH')) exit; ?>
<?php
// Gutenberg
include(get_template_directory() . '/lib/safirtema/gutenberg/shortcodes.php');

function safir_gutenberg_blocks() {
	global $safirIcons;
	wp_register_script( 'safirGutenberg', get_template_directory_uri() . "/lib/safirtema/gutenberg/gutenberg.js", array( 'wp-blocks', 'wp-editor', 'wp-element' ), filemtime(get_template_directory() . "/lib/safirtema/gutenberg/gutenberg.js"), true );

	wp_localize_script( 'safirGutenberg', 'safirIcons', $safirIcons );

	safir_enqueue_style('safirgutenberg', 'lib/safirtema/gutenberg/gutenberg.css');

	register_block_type( 'safirtema/sorucevap', array(
        'editor_script' => 'safirGutenberg',
    ) );
    register_block_type( 'safirtema/mainheading', array(
        'editor_script' => 'safirGutenberg',
    ) );
    register_block_type( 'safirtema/bgtext', array(
        'editor_script' => 'safirGutenberg',
    ) );
    register_block_type( 'safirtema/safirbutton', array(
        'editor_script' => 'safirGutenberg',
    ) );
}
if(function_exists("register_block_type")) add_action( 'init', 'safir_gutenberg_blocks' );

add_action('admin_head', 'safir_admin_gutenberg_styles');
function safir_admin_gutenberg_styles() {
	global $safirIcons;
	?>
	<style>
	body .editor-styles-wrapper {
		font-family: <?php echo xoption("contentFont") ?> !important;
	}

	.safirButton, .safir-faq .icon, .safirButton.alt:hover {
		background: <?php echo xoption("siteColor1") ?>
	}

	.safirButton:hover, .safirButton.alt {
		background: <?php echo xoption("siteColor2") ?>
	}

	.block-editor__typewriter h1, .block-editor__typewriter h2, .block-editor__typewriter h3, .block-editor__typewriter h4, .block-editor__typewriter h5, .block-editor__typewriter h6, .singleHeading {
		color: <?php echo xoption("headColor") ?> !important;
		font-family: <?php echo xoption("headFont") ?> !important;
	}

	.singleHeading:after {
		background: -moz-linear-gradient(left, <?php echo xoption("siteColor1") ?> 0%, <?php echo xoption("siteColor1") ?> 80px, #f1f1f1 80px, #f1f1f1 100%);
		background: -webkit-linear-gradient(left, <?php echo xoption("siteColor1") ?> 0%,<?php echo xoption("siteColor1") ?> 80px, #f1f1f1 80px,#f1f1f1 100%);
		background: linear-gradient(to right, <?php echo xoption("siteColor1") ?> 0%, <?php echo xoption("siteColor1") ?> 80px,#f1f1f1 80px,#f1f1f1 100%);
	}
	
	.singleHeading .icon {
		color: <?php echo xoption("siteColor1") ?>;
	}

	</style>
	<?php
}

