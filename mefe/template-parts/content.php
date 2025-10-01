<?php
/**
 * Template part for displaying posts
 *
 * @package MEFE
 * @version 1.0.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
    <?php if (has_post_thumbnail()) : ?>
        <div class="post-thumbnail">
            <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                <?php the_post_thumbnail('mefe-featured', array(
                    'alt' => the_title_attribute(array('echo' => false))
                )); ?>
            </a>
        </div>
    <?php endif; ?>
    
    <div class="post-content">
        <header class="entry-header">
            <?php
            if (is_singular()) :
                the_title('<h1 class="entry-title">', '</h1>');
            else :
                the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
            endif;
            
            if ('post' === get_post_type()) : ?>
                <div class="entry-meta">
                    <?php
                    mefe_posted_on();
                    mefe_posted_by();
                    ?>
                </div>
            <?php endif; ?>
        </header>
        
        <div class="entry-summary">
            <?php the_excerpt(); ?>
        </div>
        
        <footer class="entry-footer">
            <div class="entry-actions">
                <a href="<?php the_permalink(); ?>" class="read-more">
                    <?php esc_html_e('Read More', 'mefe'); ?>
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
            
            <?php if (has_category() || has_tag()) : ?>
                <div class="entry-terms">
                    <?php
                    $categories_list = get_the_category_list(esc_html__(', ', 'mefe'));
                    if ($categories_list) :
                        printf('<span class="cat-links">' . esc_html__('Posted in %1$s', 'mefe') . '</span>', $categories_list);
                    endif;
                    
                    $tags_list = get_the_tag_list('', esc_html_x(', ', 'list item separator', 'mefe'));
                    if ($tags_list) :
                        printf('<span class="tags-links">' . esc_html__('Tagged %1$s', 'mefe') . '</span>', $tags_list);
                    endif;
                    ?>
                </div>
            <?php endif; ?>
        </footer>
    </div>
</article>