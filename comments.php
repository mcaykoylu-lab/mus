<?php if(!defined('ABSPATH')) exit; ?>
<div id="comments" class="<?php echo xoption('iconColor') ?><?php if(is_user_logged_in()) : echo ' logged-in'; endif;?>">

	<div class="safirBox safirForm nopadding">

		<?php if ( post_password_required() ) : ?>
			<p><?php _e('Bu yazı şifre korumalıdır!', 'atlas') ?></p>
		<?php return; endif; ?>


		<?php if ( have_comments() ) : ?>
			<div class="mainHeading <?php echo xoption('iconColor') ?>">
				<?php safirIcon("yorum") ?>
				<div class="title"><?php _e('ZİYARETÇİ YORUMLARI', 'atlas') ?> - <?php printf( _n( '%s YORUM', '%s YORUM',  get_comments_number(), 'atlas' ), number_format_i18n( get_comments_number() ) ); ?></div>
			</div>		

			<ol class="commentlist">
			<?php wp_list_comments('type=comment&reply_text=' . __("CEVAPLA", "atlas") . '&avatar_size=70&style=ol'); ?>
			</ol>
		<?php else : ?>
			<div class="mainHeading <?php echo xoption('iconColor') ?>">
				<?php safirIcon("yorum") ?>
				<div class="title"><?php _e('ZİYARETÇİ YORUMLARI', 'atlas'); ?></div>
			</div>		
			<p class="nocomments"><?php _e('Henüz yorum yapılmamış. İlk yorumu aşağıdaki form aracılığıyla siz yapabilirsiniz', 'atlas'); ?>.</p>
		<?php endif; ?>

		<?php
		$fields =  array(
		'author' => '<div class="inputs"><p class="item"><span data-name="adsoyad"><input placeholder="' . __('İsminiz', 'atlas') . '" type="text" id="author" name="author" size="80" value="' . esc_attr( $commenter['comment_author']) . '" /></span></p>',
		'email' => '<p class="item"><span data-name="email"><input placeholder="' . __('Mail adresiniz', 'atlas') . '" type="text" id="email" name="email" size="80" value="' . esc_attr( $commenter['comment_author_email']) . '" /></span></p></div>',
		);
		$comments_args = array(
		'fields'=>$fields,
		// change the title of send button 
		'title_reply'=>'',
		// remove "Text or HTML to be displayed after the set of comment fields"
		'comment_notes_after' => '',
		// redefine your own textarea (the comment body)
		'comment_field' => '<p><span data-name="yorum"><textarea name="comment" id="comment" cols="60" rows="10" placeholder="'. __("Yorumunuz", "atlas") . '"></textarea></span></p>',
		'comment_notes_before' => '',
		'title_reply_to' => __('Yorumu Cevapla', 'atlas'),
		'cancel_reply_link' => '[ ' . __('Yoruma cevap yazmaktan vazgeç', 'atlas') . ' ]',
		'label_submit' => __('GÖNDER', 'atlas')
		);

		?>
	</div>	

	<div class="safirBox safirForm nopadding">
		<div class="mainHeading <?php echo xoption('iconColor') ?>">
			<?php safirIcon("yorumyaz") ?>
			<div class="title"><?php _e("BİR YORUM YAZIN", "atlas"); ?></div>
		</div>		
		<?php comment_form($comments_args); ?>
	</div>
	
</div>

