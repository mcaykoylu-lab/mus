<?php if(!defined('ABSPATH')) exit; ?>
<?php
/*
	Template Name: Tam Sayfa
*/
?>
<?php get_header(); ?>
<div id="main" class="innerContainer">
	<div id="content">

		<div class="safirBox fullPage">
			<?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>
			<h1 class="singleHeading">
				<div class="title"><?php the_title(); ?></div>
			</h1>
			<div class="reading">
				<?php the_content(); ?>
			</div>
			<?php endwhile; ?>
		</div><!--fullpage-->
		<?php if(xoption("pageCommentsActive") && comments_open()) comments_template(); ?>
	</div><!--content-->
</div><!--main-->

<style>
#content { width: 100%; }
</style>

<?php get_footer(); ?>
