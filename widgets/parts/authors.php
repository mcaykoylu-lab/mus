<?php if(!defined('ABSPATH')) exit; ?>
<label><?php echo $data["title"]; ?></label>
<div class="safirMultiSelector">
	<?php 
	if(is_array(xoption("userRoles"))) {
		$userRoles = xoption("userRoles");
	} else {
		$userRoles = ["author", "administrator"];
	}
	$args = array(
		'role__in'         => $userRoles,
	);
	$users = get_users( $args );
	$counter = 0;
	if(!is_array($partValue)) $partValue = [];
	foreach ($users as $user) {
		$counter++;
		?>
		<div class="item">
			<label><input id="<?php echo $this->get_field_name($key); ?>-<?php echo $counter; ?>" name="<?php echo $this->get_field_name($key); ?>[]" type="checkbox" value="<?php echo $user->ID; ?>"<?php if(in_array($user->ID, $partValue)) { echo " checked"; } ?>> <?php echo $user->display_name;?></label>
		</div>
		<?php
	}
	?>
</div>