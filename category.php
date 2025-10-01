<?php if(!defined('ABSPATH')) exit; ?>
<?php get_header(); ?>
<div id="main" class="innerContainer">
	<div id="content">
		<div class="safirBox">
			<div class="pageHeading">
				<div class="inner">
					<h1><?php single_cat_title() ?></h1>
					<?php if(xoption("breadcrumb")) safir_breadcrumb(); ?>
				</div>
			</div>

			<?php if(xoption("showTermDesc") && $x = term_description()) : ?>
				<div class="categoryDesc"><?php echo $x ?></div>
			<?php endif; ?>
			<?php 
			if(xoption('subCategories')) :
				$categories = get_categories(array(
					'parent'		=>	get_query_var('cat'),
					'hierarchical'	=>	0,
					'hide_empty'	=>	0
				));
				if($categories) :
					?>
					<div class="listing standard">
						<?php
						foreach ($categories as $category) {
							$ID = $category->term_id;
							?>
							<div class="itemContainer">
								<div class="item">
									<div class="thumb">
										<a href="<?php echo get_category_link($ID) ?>">
										<?php 
											safirthumb(array(
												"ID" => get_option("category_".$ID."_image"),
												"ratio" => xoption("catThumbRatio"),
												"type" => "cat",
												"class" => "cat",
												"alt" => $category->name
											)); ?>								
										</a>
									</div>
									<div class="titleContainer"><div class="title"><a href="<?php echo get_category_link($ID) ?>"><?php echo $category->name ?></a></div></div>
								</div>
							</div>
							<?php
						}
						?>
					</div>
				<?php
				else : 
					get_template_part('list');
					get_template_part('navi'); 
				endif;
			else : 
				get_template_part('list');
				get_template_part('navi'); 
			endif;
			?>
		</div>		
	</div>
	<?php
	if(xoption('productCategory') && (is_category(xoption('productCategory')) || safir_top_category(get_query_var('cat')) == xoption('productCategory'))):
		safir_sidebar('product');
	else: 
		safir_sidebar('category');
	endif;
	?>
</div>
<?php get_footer(); ?>