<?php
/**
 * The template for displaying the footer
 *
 * @package MEFE
 * @version 1.0.0
 */
?>

    </div><!-- #content -->

    <footer id="colophon" class="site-footer">
        <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3')) : ?>
            <div class="footer-widgets">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <?php dynamic_sidebar('footer-1'); ?>
                        </div>
                        
                        <div class="col-lg-4 col-md-6">
                            <?php dynamic_sidebar('footer-2'); ?>
                        </div>
                        
                        <div class="col-lg-4 col-md-12">
                            <?php dynamic_sidebar('footer-3'); ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="site-info">
                            <p>&copy; <?php echo date('Y'); ?> 
                                <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>. 
                                <?php esc_html_e('All rights reserved.', 'mefe'); ?>
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="footer-navigation">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'footer',
                                'menu_class' => 'footer-menu',
                                'container' => false,
                                'depth' => 1,
                                'fallback_cb' => false
                            ));
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <button class="back-to-top" aria-label="<?php esc_attr_e('Back to top', 'mefe'); ?>">
            <i class="fas fa-chevron-up" aria-hidden="true"></i>
        </button>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>