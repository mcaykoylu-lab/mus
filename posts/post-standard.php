<?php if(!defined('ABSPATH')) exit; ?>
<div class="itemContainer">
	<div class="item">
		<div class="thumb">
			<a href="<?php the_permalink() ?>">
				<?php safirThumb(); ?>
				<?php if($price = get_post_meta(get_the_ID(), "fiyat", true)) : ?>
					<div class="postprice"><?php echo $price; ?></div>
				<?php endif; ?>
			</a>
		</div>
		<div class="titleContainer"><div class="title"><a href="<?php the_permalink() ?>"><?php the_title() ?></a></div></div>
		<div class="detail"><?php safirtext(20) ?></div>
	</div>
</div>