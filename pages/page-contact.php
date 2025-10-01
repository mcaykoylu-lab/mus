<?php if(!defined('ABSPATH')) exit; ?>
<?php
/*
	Template Name: İletişim
*/
?>
<?php get_header(); ?>
<div id="main" class="innerContainer">
	<div id="content">
		<div id="contactPage">
			<div class="safirBox">
				<?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>

				<div id="formmap">

					<div class="form">
						<h1 class="singleHeading">
							<?php safirIcon("iletisim") ?>
							<div class="title"><?php the_title(); ?></div>
						</h1>
						<div class="reading"><?php the_content(); ?></div>
						<?php echo do_shortcode(xoption('contactformshortcode'));?>
					</div>

					<div class="map">
						<div id="googleMap">
							<?php echo xoption("mapIframe"); ?>
						</div>
					</div>

				</div>

				<div class="infoBlock">

					<div class="table">
						<?php
						$items = array(
							'address'		=> __('ADRES', 'atlas'),
							'contactmail'	=> __('EMAIL', 'atlas'),
							'contactphone'	=> __('TELEFON', 'atlas'),
						);
						foreach ($items as $item => $value) {
							if($x = xoption($item)) {
								?>
								<div class="item <?php echo $item ?>">
									<div class="data">
										<span><?php echo $value ?></span>
										<?php echo nl2br($x) ?>
									</div>
								</div>
								<?php
							}
						}
						?>
					</div>

				</div>


				<?php endwhile; ?>
			</div>
		</div>
		<?php if(xoption("pageCommentsActive") && comments_open()) comments_template(); ?>
	</div><!--content-->
</div><!--main-->
<style>
#content { width: 100%; }
</style>
<?php get_footer(); ?>
