<?php
/**
 * The main template file
 *
 * @package MEFE
 * @version 1.0.0
 */

get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <?php if (have_posts()) : ?>
                    <header class="page-header">
                        <?php if (is_home() && !is_front_page()) : ?>
                            <h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
                        <?php endif; ?>
                    </header>

                    <div class="posts-container">
                        <?php
                        while (have_posts()) :
                            the_post();
                            get_template_part('template-parts/content', get_post_type());
                        endwhile;
                        ?>
                    </div>

                    <?php
                    the_posts_navigation(array(
                        'prev_text' => __('Older posts', 'mefe'),
                        'next_text' => __('Newer posts', 'mefe')
                    ));
                    ?>

                <?php else : ?>
                    <?php get_template_part('template-parts/content', 'none'); ?>
                <?php endif; ?>
            </div>
            
            <div class="col-lg-4">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>