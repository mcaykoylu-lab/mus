<?php
/**
 * The template for displaying all single posts
 *
 * @package MEFE
 * @version 1.0.0
 */

get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <?php
                while (have_posts()) :
                    the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-hero">
                                <?php the_post_thumbnail('mefe-hero', array(
                                    'alt' => the_title_attribute(array('echo' => false))
                                )); ?>
                            </div>
                        <?php endif; ?>
                        
                        <header class="entry-header">
                            <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                            
                            <div class="entry-meta">
                                <?php
                                mefe_posted_on();
                                mefe_posted_by();
                                ?>
                                
                                <?php if (has_category()) : ?>
                                    <div class="post-categories">
                                        <?php the_category(', '); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </header>
                        
                        <div class="entry-content">
                            <?php
                            the_content(sprintf(
                                wp_kses(
                                    __('Continue reading<span class="screen-reader-text"> "%s"</span>', 'mefe'),
                                    array(
                                        'span' => array(
                                            'class' => array(),
                                        ),
                                    )
                                ),
                                wp_kses_post(get_the_title())
                            ));
                            
                            wp_link_pages(array(
                                'before' => '<div class="page-links">' . esc_html__('Pages:', 'mefe'),
                                'after' => '</div>',
                            ));
                            ?>
                        </div>
                        
                        <footer class="entry-footer">
                            <?php if (has_tag()) : ?>
                                <div class="post-tags">
                                    <h4><?php esc_html_e('Tags:', 'mefe'); ?></h4>
                                    <?php the_tags('', ', ', ''); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="post-navigation">
                                <?php
                                the_post_navigation(array(
                                    'prev_text' => '<span class="nav-subtitle">' . esc_html__('Previous:', 'mefe') . '</span> <span class="nav-title">%title</span>',
                                    'next_text' => '<span class="nav-subtitle">' . esc_html__('Next:', 'mefe') . '</span> <span class="nav-title">%title</span>',
                                ));
                                ?>
                            </div>
                        </footer>
                    </article>
                    
                    <?php
                    // If comments are open or we have at least one comment
                    if (comments_open() || get_comments_number()) :
                        comments_template();
                    endif;
                    
                endwhile;
                ?>
            </div>
            
            <div class="col-lg-4">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>