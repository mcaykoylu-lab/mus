<?php if(!defined('ABSPATH')) exit; ?>
<footer id="footer">
	<?php include("parts/whatsapp.php"); ?>

	<a class="safirTop">
		<?php themeIcon("top") ?>
	</a>
	<div class="innerContainer">
		<?php if( (wp_is_mobile() && xoption('hideMobileLogo')) == false ) : ?>
			<div class="logo">
				<?php safirLogo("footerlogo") ?>
			</div>
			<div class="copyright"><?php echo nl2br(xoption('footerYazi')); ?></div>
		<?php endif; ?>
		<?php if( (wp_is_mobile() && xoption('hideMobileFooterContact')) == false ) : ?>
			<div class="contact">
				<div class="table">
					<div class="row">
						<?php if($x = xoption('address')) : ?>
							<div class="cell address">
								<?php themeIcon("info.location") ?>
								<div class="data"><?php echo nl2br($x); ?></div>
							</div>
						<?php endif; ?>
						<?php if($x = xoption('contactphone')) : ?>
							<div class="cell phone">
								<?php themeIcon("info.cellphone") ?>
								<div class="data"><?php echo nl2br($x); ?></div>
							</div>
						<?php endif; ?>
						<?php if($x = xoption('contactmail')) : ?>
							<div class="cell email">
								<?php themeIcon("info.email") ?>
								<div class="data"><?php echo nl2br($x); ?></div>
							</div>
						<?php endif; ?>
						<div class="cell social">
							<?php include(get_template_directory() . "/lib/safirtema/social.php"); ?>
						</div>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
	<?php if( (wp_is_mobile() && xoption('hideMobileFooterMenu')) == false ) : ?>
	<div class="footerBottom">
		<div class="innerContainer">
			<nav><?php echo safir_nav_menu('footermenu'); ?></nav>
		</div>
	</div>
</footer>
<?php endif; ?>

<?php wp_footer(); ?>
<?php echo xoption('footerScript'); ?>

</body>
</html>
