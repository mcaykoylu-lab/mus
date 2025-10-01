<?php if(!defined('ABSPATH')) exit; ?>
<div class="item-container">
	<div class="item">
		<div class="thumb">
			<a href="<?php the_permalink() ?>">
				<?php safirThumb(); ?>
				<div class="title"><span><?php the_title() ?></span></div>
				<?php if($price = get_post_meta(get_the_ID(), "fiyat", true)) : ?>
					<div class="postprice"><?php echo $price; ?></div>
				<?php endif; ?>
			</a>
		</div>
	</div>
</div>
