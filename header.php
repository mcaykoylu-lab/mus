<?php if(!defined('ABSPATH')) exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> >
<head><?php wp_head(); ?></head>
<body <?php do_action("safir_body_tag") ?>>
<?php wp_body_open(); ?>

<?php include("parts/header.php") ?>
<?php include("parts/infoblock.php") ?>

<div id="mobileMenuContainer">
<?php include(get_template_directory() . "/parts/languages.php"); ?>
</div>