<?php if(!defined('ABSPATH')) exit; ?>
<?php global $widgetPlace; ?>
<div class="safirWidget crewWidget safirOwlButtons <?php echo $grayBg . " " . $widgetPlace; ?>Widget">
	<div class="innerContainer">
		<?php include('widgetheading.php');
		$attachmentIDs = safir_get_gallery_ids($pageID);

		if(is_array($attachmentIDs)) {
			?>
			<div class="items">
				<div class="<?php echo $scroll ?>">
					<?php
					foreach ($attachmentIDs as $attachmentID) {
						$attachment = get_post($attachmentID);
						?>
						<div class="item-container">
							<div class="item">
								<a href="<?php echo get_permalink($pageID) ?>">
								<?php
								$url = wp_get_attachment_url($attachmentID);
								?>
								<div class="thumb">
									<?php
									safirthumb(array(
										"ID" => $attachmentID,
										"alt" => __('Ekip', 'atlas'),
										"class" => "square"
									));
									?>
								</div>
								<div class="info">
									<div class="title"><?php echo $attachment->post_title ?></div>
									<div class="detail"><?php echo get_post_meta($attachmentID, "position", true) ?></div>
								</div>
								</a>
							</div>
						</div>
						<?php
					}
					?>
				</div>
			</div>
			<?php
		} else {
			edit_post_link( 'Bu bileşeni kullanabilmek için seçtiğiniz sayfaya bir galeri eklemelisiniz. Lütfen buraya tıklayarak sayfaya galeri ekleyiniz.', '<p class="nogallery">', '</p>', $pageID );
		}
		?>
	</div>
</div>
