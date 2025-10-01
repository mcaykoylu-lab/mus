<?php if(!defined('ABSPATH')) exit; ?>
<?php get_header(); ?>
<?php the_post(); ?>

<?php
$singleType = "single";
$relatedTitle = __("BENZER KONULAR", "atlas");
if(xoption('productCategory')) {
	foreach(get_the_category() as $category) {
		if($category->term_id == xoption('productCategory') || safir_top_category($category->term_id) == xoption('productCategory')) {
			$singleType = 'product';	
			$relatedTitle = __("BENZER ÜRÜNLER", "atlas");
		}
	}
}
?>
<div id="main" class="innerContainer">
	<div id="content">
		<div id="single" class="<?php echo $singleType ?>">

			<div class="safirBox">

				<?php $price = get_post_meta(get_the_ID(), "fiyat", true); ?>

				<div class="pageHeading<?php if($price) echo " withPrice"; ?>">
					<div class="inner">
						<h1><?php the_title(); ?></h1>
						<?php if(xoption("breadcrumb")) safir_breadcrumb(); ?>
					</div>
					<?php if($price) : ?>
						<div class="price"><?php echo $price; ?></div>
					<?php endif; ?>
				</div>

				<?php get_template_part('lib/safirtema/metabox'); ?>

				<?php
				$singleBlock = xoption('singleBlock');

				$noThumbCats = xoption('noThumbCats');
				if(is_array($noThumbCats)) :
					foreach(get_the_category() as $category) {
						if(in_array($category->cat_ID, $noThumbCats)) {
							$singleBlock = "none";
						}
					}
				endif;

				switch ($singleBlock) {
					case 'type1':
						?>
							<div id="singleBlock" class="type1">
								<div class="thumb">
									<?php safirthumb(); ?>
								</div>
							</div>
						<?php
						break;

					case 'type2':
						?>
							<div id="singleBlock" class="type2">
								<div class="thumb">
									<?php safirthumb(); ?>
								</div>
							</div>
						<?php
						break;
				}
				?>

				<div class="reading">
					<?php the_content(); ?>
				</div>

				<div id="page-links">	
					<?php wp_link_pages(array('link_before'=>'<span>', 'link_after'=>'</span>', 'before'=>'')); ?>
				</div>

				<?php get_template_part('lib/safirtema/tagshare'); ?>

			</div>

				<?php
				// BENZER YAZILAR:
				if(xoption('relatedCount') != 0) : 
					$catIDs = "";
					foreach(get_the_category() as $category) {
						if( $catIDs != "" ) { $catIDs .= ","; }
						$catIDs .= $category->cat_ID;
					}
					$query = new wp_query(array('cat'=>$catIDs, 'posts_per_page'=>xoption('relatedCount'), 'orderby' => 'rand', 'post__not_in' => array($post->ID))); 
					if($query->have_posts()) : ?>
						<div class="safirBox nopadding">
						<div id="related" class="safirOwlButtons">
							<div class="mainHeading">
								<?php safirIcon("liste") ?>
								<div class="title"><?php echo $relatedTitle ?></div>
							</div>		
							<div class="items">
								<div class="owl-carousel">
									<?php
									while ($query->have_posts()) : $query->the_post();
										get_template_part('posts/post-related');
									endwhile;
									?>
								</div>
							</div>
						</div>
						</div>
						<?php
					endif;
				endif;
				wp_reset_postdata();
				?>
			
			<?php if(xoption("singleCommentsActive") && comments_open()) comments_template(); ?>

		</div><!--single-->
	</div>
	<?php safir_sidebar($singleType); ?>
</div>
<?php get_footer(); ?>