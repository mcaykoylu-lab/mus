<?php global $widgetPlace; ?>
<div class="safirWidget referencesWidget safirOwlButtons <?php echo $grayBg . " " . $widgetPlace; ?>Widget">
	<div class="innerContainer">
		<?php include('widgetheading.php');
		$attachmentIDs = safir_get_gallery_ids($pageID);

		if(is_array($attachmentIDs)) {
			?>
			<div class="items fitImage">
				<div class="owl-carousel">
					<?php
					foreach ($attachmentIDs as $attachmentID) {
						?>
						<div class="item-container">
							<div class="item">
								<a href="<?php echo get_permalink($pageID) ?>">
									<?php
									safirthumb(array(
										"ID" => $attachmentID,
										"alt" => __('Referans', 'atlas'),
										"class" => "nobg"
									));
									?>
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
