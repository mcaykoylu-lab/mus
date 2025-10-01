<?php if(!defined('ABSPATH')) exit; ?>
<?php
/*
	Template Name: Referanslar
*/
?>
<?php get_header(); ?>
<div id="main" class="innerContainer">
	<div id="content">
		<div class="safirBox">
			<?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>
			<div class="pageHeading">
				<div class="inner">
					<h1><?php the_title(); ?></h1>
					<?php if(xoption("breadcrumb")) safir_breadcrumb(); ?>
				</div>
			</div>
			<div id="referencesPage">
				<div class="reading">
					<?php the_content(); ?>
				</div>
			</div>
			<?php endwhile; ?>
		</div>
		<?php if(xoption("pageCommentsActive") && comments_open()) comments_template(); ?>
	</div>
	<?php safir_sidebar('page'); ?>
</div>
<?php get_footer(); ?>
