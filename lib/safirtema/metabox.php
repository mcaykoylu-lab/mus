<?php if( is_array(xoption('meta')) ) : ?>
<div class="metaBox">
	<?php
	foreach(xoption('meta') as $meta) {
		switch ($meta) {
			case 'category':
			?>
				<div class="meta category"><?php themeIcon($meta) ?><?php the_category(', '); ?></div>
			<?php
			break;
			case 'date':
			?>
				<div class="meta date"><?php themeIcon($meta) ?><?php the_time('d.m.Y'); ?></div>
			<?php
			break;
			case 'hit':
			?>
				<div class="meta hit"><?php themeIcon($meta) ?>
					<?php
					if(function_exists('the_views')) {
						$postHit = get_post_meta(get_the_ID(), 'views', true);
					} else {
						$postHit = get_post_meta(get_the_ID(), 'hit', true);
					}
					echo number_format($postHit, 0, ',', '.') . " <span class='hide'>";
					_e("görüntülenme", "atlas");
					echo "</span>";
					?>
				</div>
			<?php
			break;
			case 'comment':
			?>
				<div class="meta comment">
					<?php themeIcon($meta) ?>
					<a href="<?php the_permalink(); ?>#comments" rel="nofollow">
					<?php comments_number(__('Yorum yok',"atlas"), __('1 yorum',"atlas"), __('% yorum', "atlas")); ?></a>
				</div>
			<?php
			break;
		}
	}
	?>
	<?php if(xoption('showShareButtons')) : ?>
		<ul class="share safirSocial">
			<li class="facebook">
				<a rel="external" href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" title="<?php _e("Konuyu Facebook'ta Paylaş", "atlas"); ?>"><?php themeIcon("facebook") ?></a>
			</li>
			<li class="twitter">
				<a rel="external" href="https://www.twitter.com/intent/tweet?text=<?php the_title();?> <?php the_permalink(); ?>" title="<?php _e("Konuyu Twitter'da Paylaş", "atlas"); ?>"><?php themeIcon("twitter") ?></a>
			</li>
			<li class="whatsapp">
				<a rel="external" href="whatsapp://send?text=<?php the_title() ?> - <?php the_permalink() ?>" title="<?php _e("Konuyu Whatsapp'ta Paylaş", "atlas"); ?>"><?php themeIcon("whatsapp") ?></a>
			</li>
		</ul>
	<?php endif; ?>
</div>
<?php endif; ?>
