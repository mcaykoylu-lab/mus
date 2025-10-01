<?php if(!defined('ABSPATH')) exit; ?>
<?php global $widgetPlace; ?>
<div class="safirWidget advancedPostsWidget1 advancedPages safirOwlButtons <?php echo $grayBg . " " . $widgetPlace; ?>Widget">
	<div class="innerContainer">
		<?php include('widgetheading.php') ?>
		<div class="items">
			<div class="<?php echo $scroll ?>">
				<?php
				$args = array(
					'posts_per_page' => 100,
					'post_status' => 'publish',
					'no_found_rows' => true,
					'ignore_sticky_posts' => true,
					'post_type' => 'page',
					'post__in' => $pageIDs
				);

				if(function_exists('the_views')) {
					$field = 'views';
				} else {
					$field = 'hit';
				}
				switch($filter) {
					case "hit":
						$args['meta_key'] = $field;
						$args['orderby'] = 'meta_value_num';
						$args['order'] = 'DESC';
					break;
					case "rand":
					case "date":
					case "comment_count":
						$args['orderby'] = $filter;
					break;
				}
				
				$results = new WP_Query($args);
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