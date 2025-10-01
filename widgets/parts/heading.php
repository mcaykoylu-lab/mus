<?php if(!defined('ABSPATH')) exit; ?>
<?php 
$level = $data["level"] ?? "h2";
?>
<<?php echo $level; ?>><?php echo $data["title"]; ?></<?php echo $level;?>>