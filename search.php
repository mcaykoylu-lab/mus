<?php if(!defined('ABSPATH')) exit; ?>
<?php get_header(); ?>
<div id="main" class="innerContainer">
	<div id="content">
		<div class="safirBox">
			<div class="pageHeading">
				<div class="inner">
					<h1><?php _e("Arama Sonuçları", "atlas"); ?></h1>
					<?php if(xoption("breadcrumb")) safir_breadcrumb(); ?>
				</div>
			</div>
			<?php get_template_part('list'); ?>
		</div>		
	</div>		
	<?php safir_sidebar(); ?>
</div>		
<?php get_footer(); ?>
