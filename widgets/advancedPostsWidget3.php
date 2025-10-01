<?php if(!defined('ABSPATH')) exit; ?>
<?php global $widgetPlace; ?>
<div class="safirWidget advancedPostsWidget3 safirOwlButtons <?php echo $grayBg . " " . $widgetPlace; ?>Widget">
	<div class="innerContainer">
		<?php include('widgetheading.php') ?>
		<div class="items">
			<div class="<?php echo $scroll ?>">
				<?php
				$results = new WP_Query($queryargs);
				$counter = 0;
				if( $results->have_posts() ) {
					while( $results->have_posts() )	{
						$results->the_post();
						$counter++;
						?>
						<div class="item-container">
							<div class="item">
								<a href="<?php the_permalink() ?>">
									<div class="catthumb">
										<?php safirThumb(); ?>
									</div>
									<div class="titleContainer">
										<div class="inner">
											<div class="title">
												<?php the_title() ?>
											</div>
										</div>
									</div>
									<?php if($price = get_post_meta(get_the_ID(), "fiyat", true)) : ?>
										<div class="postprice"><?php echo $price; ?></div>
									<?php endif; ?>
								</a>
							</div>
						</div>
						<?php
					}
					wp_reset_postdata();
				}
				?>
			</div>
		</div>
	</div>
</div>