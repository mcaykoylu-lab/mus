<?php if(!defined('ABSPATH')) exit; ?>
<div id="infoBlock">
	<div class="innerContainer">
		<div class="table">
			<div class="row">
				<?php if($x = xoption('phone')) : ?>
					<div class="cell phone">
						<?php themeIcon("info.cellphone") ?>
						<div class="data"><?php echo nl2br($x); ?></div>
					</div>
				<?php endif; ?>
				<?php if($x = xoption('email')) : ?>
					<div class="cell email">
						<?php themeIcon("info.email") ?>
						<div class="data"><?php echo nl2br($x); ?></div>
					</div>
				<?php endif; ?>
				<div class="cell social">
					<?php themeIcon("info.share") ?>
					<div class="data">
					<?php _e("Sosyal Medyada Biz", "atlas") ?>
					<?php include(get_template_directory() . "/lib/safirtema/social.php"); ?>
					</div>
				</div>
				<?php
				include(get_template_directory() . "/parts/languages.php");
				?>
			</div>
		</div>
	</div>
</div>
