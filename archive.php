<?php if(!defined('ABSPATH')) exit; ?>
<?php get_header(); ?>
<div id="main" class="innerContainer">
	<div id="content">
		<div class="safirBox">
			<div class="pageHeading">
				<div class="inner">
					<h1><?php the_archive_title(); ?></h1>
					<?php if(xoption("breadcrumb")) safir_breadcrumb(); ?>
				</div>
			</div>
			<?php if(xoption("showTermDesc") && $x = term_description()) : ?>
				<div class="categoryDesc"><?php echo $x ?></div>
			<?php endif; ?>
			<?php get_template_part('list'); ?>
		</div>
	</div>
	<?php safir_sidebar(); ?>
</div>
<?php get_footer(); ?>