<?php if(!defined('ABSPATH')) exit; ?>
<?php get_header(); ?>
<div id="main" class="innerContainer">
	<div id="content">
		<div class="safirBox">
			<div class="pageHeading">
				<div class="inner">
					<h1><?php _e("Sayfa Bulunamadı", "atlas"); ?></h1>
					<?php if(xoption("breadcrumb")) safir_breadcrumb(); ?>
				</div>
			</div>
			<p><?php _e('Aradığınız sayfa bulunamadı. Sayfa yayından kaldırılmış veya adresi yanlış yazmış olabilirsiniz. Lütfen arama fonksiyonunu kullanın', 'atlas'); ?>.</p>
		</div>
	</div>
	<?php safir_sidebar(); ?>
</div>
<?php get_footer(); ?>
