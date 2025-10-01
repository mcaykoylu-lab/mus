<?php if(!defined('ABSPATH')) exit; ?>
<?php if(isset($data["type"]) && $data["type"] == "hidden") return; ?>

<div class="safirWidgetItem
	<?php echo isset($data["parentClass"]) ? " " . $data["parentClass"] : ""?>
	<?php if(isset($data["type"]) && $data["type"] == "checkbox") echo " checkbox"; ?>
	">
	<?php 
	$partValue = $$key ?? "";
	$includeFile = $data["type"] ?? "input";
	include(get_template_directory() . "/widgets/parts/$includeFile.php"); ?>
	<?php if(isset($data["deepnote"])) : ?>
		<div class="deepnote"><?php echo $data["deepnote"] ?></div>
	<?php endif; ?>
</div>
