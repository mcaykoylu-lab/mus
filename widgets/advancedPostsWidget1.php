<?php if(!defined('ABSPATH')) exit; ?>
<?php global $widgetPlace; ?>
<div class="safirWidget advancedPostsWidget1 safirOwlButtons <?php echo $grayBg . " " . $widgetPlace; ?>Widget">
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
								<div class="thumb">
									<a href="<?php the_permalink() ?>">
										<?php safirThumb(); ?>
										<div class="title"><span><?php the_title() ?></span></div>
										<?php if($price = get_post_meta(get_the_ID(), "fiyat", true)) : ?>
											<div class="postprice"><?php echo $price; ?></div>
										<?php endif; ?>
									</a>
								</div>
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