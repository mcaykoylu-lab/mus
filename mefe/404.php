<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package MEFE
 * @version 1.0.0
 */

get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <section class="error-404 not-found text-center">
                    <header class="page-header">
                        <div class="error-number">404</div>
                        <h1 class="page-title"><?php esc_html_e('Oops! That page can&rsquo;t be found.', 'mefe'); ?></h1>
                    </header>
                    
                    <div class="page-content">
                        <p><?php esc_html_e('It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'mefe'); ?></p>
                        
                        <div class="error-search">
                            <?php get_search_form(); ?>
                        </div>
                        
                        <div class="error-actions">
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                                <?php esc_html_e('Back to Home', 'mefe'); ?>
                            </a>
                        </div>
                        
                        <?php
                        // Recent posts widget
                        the_widget('WP_Widget_Recent_Posts', array(
                            'title' => esc_html__('Recent Posts', 'mefe'),
                            'number' => 5
                        ));
                        
                        // Archive widget
                        the_widget('WP_Widget_Archives', array(
                            'title' => esc_html__('Archives', 'mefe'),
                            'count' => 0,
                            'dropdown' => 0
                        ));
                        
                        // Tag cloud widget
                        the_widget('WP_Widget_Tag_Cloud');
                        ?>
                    </div>
                </section>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>