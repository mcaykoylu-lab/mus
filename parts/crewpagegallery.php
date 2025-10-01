<?php if(!defined('ABSPATH')) exit; ?>
<div class="crewGallery">
	<?php
	$pageID = get_the_ID();
	if(is_array($attachmentIDs)) {
		foreach ( $attachmentIDs as $attachmentID ) {
			?>
			<div class="crewContainer">
				<div class="crew">
					<?php
					$item = get_post($attachmentID);
					$url = wp_get_attachment_url($attachmentID);
					?>
					<div class="thumb">
						<div class="inner">
							<?php
							safirthumb(array(
								"ID" => $attachmentID,
								"class" => "square nobg"
							));
							?>
						</div>
					</div>
					<div class="detail">
						<div class="inner">
							<div class="title"><?php echo $item->post_title ?></div>
							<div class="position"><?php echo get_post_meta($attachmentID, "position", true) ?></div>
							<div class="social">
								<?php
								$socials = array("facebook", "twitter", "instagram");
								foreach ($socials as $social) {
									if($x = get_post_meta($attachmentID, $social, true)) :
										?>
										<a rel="external" class="<?php echo $social ?>" href="<?php echo $x ?>"><?php themeIcon($social) ?></a>
										<?php
									endif;
								}
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php
		}
	}
	?>
</div>