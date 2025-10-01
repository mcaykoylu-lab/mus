<?php
/**
 * The template for displaying comments
 *
 * @package MEFE
 * @version 1.0.0
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <h2 class="comments-title">
            <?php
            $mefe_comment_count = get_comments_number();
            if ('1' === $mefe_comment_count) {
                printf(
                    esc_html__('One thought on &ldquo;%1$s&rdquo;', 'mefe'),
                    '<span>' . wp_kses_post(get_the_title()) . '</span>'
                );
            } else {
                printf(
                    esc_html(_nx('%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $mefe_comment_count, 'comments title', 'mefe')),
                    number_format_i18n($mefe_comment_count),
                    '<span>' . wp_kses_post(get_the_title()) . '</span>'
                );
            }
            ?>
        </h2>
        
        <?php the_comments_navigation(); ?>
        
        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style' => 'ol',
                'short_ping' => true,
                'callback' => 'mefe_comment_callback'
            ));
            ?>
        </ol>
        
        <?php
        the_comments_navigation();
        
        if (!comments_open()) : ?>
            <p class="no-comments"><?php esc_html_e('Comments are closed.', 'mefe'); ?></p>
        <?php
        endif;
        
    endif;
    
    comment_form(array(
        'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title">',
        'title_reply_after' => '</h2>',
        'class_form' => 'comment-form',
        'class_submit' => 'submit btn btn-primary'
    ));
    ?>
</div>