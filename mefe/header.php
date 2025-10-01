<?php
/**
 * The header for MEFE theme
 *
 * @package MEFE
 * @version 1.0.0
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'mefe'); ?></a>

    <header id="masthead" class="site-header">
        <div class="header-top">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="contact-info">
                            <?php if (get_theme_mod('mefe_phone')) : ?>
                                <span class="phone">
                                    <i class="fas fa-phone" aria-hidden="true"></i>
                                    <?php echo esc_html(get_theme_mod('mefe_phone')); ?>
                                </span>
                            <?php endif; ?>
                            
                            <?php if (get_theme_mod('mefe_email')) : ?>
                                <span class="email">
                                    <i class="fas fa-envelope" aria-hidden="true"></i>
                                    <a href="mailto:<?php echo esc_attr(get_theme_mod('mefe_email')); ?>">
                                        <?php echo esc_html(get_theme_mod('mefe_email')); ?>
                                    </a>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="social-links text-end">
                            <?php
                            $social_links = array(
                                'facebook' => get_theme_mod('mefe_facebook'),
                                'twitter' => get_theme_mod('mefe_twitter'),
                                'linkedin' => get_theme_mod('mefe_linkedin'),
                                'instagram' => get_theme_mod('mefe_instagram')
                            );
                            
                            foreach ($social_links as $platform => $url) :
                                if ($url) : ?>
                                    <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener" class="social-link social-<?php echo esc_attr($platform); ?>">
                                        <i class="fab fa-<?php echo esc_attr($platform); ?>" aria-hidden="true"></i>
                                        <span class="screen-reader-text"><?php echo esc_html(ucfirst($platform)); ?></span>
                                    </a>
                                <?php endif;
                            endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="header-main">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-4 col-8">
                        <div class="site-branding">
                            <?php
                            if (has_custom_logo()) :
                                the_custom_logo();
                            else : ?>
                                <h1 class="site-title">
                                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                                        <?php bloginfo('name'); ?>
                                    </a>
                                </h1>
                                <?php
                                $description = get_bloginfo('description', 'display');
                                if ($description || is_customize_preview()) : ?>
                                    <p class="site-description"><?php echo $description; ?></p>
                                <?php endif;
                            endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-lg-9 col-md-8 col-4">
                        <nav id="site-navigation" class="main-navigation">
                            <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                                <span class="hamburger-line"></span>
                                <span class="hamburger-line"></span>
                                <span class="hamburger-line"></span>
                                <span class="screen-reader-text"><?php esc_html_e('Primary Menu', 'mefe'); ?></span>
                            </button>
                            
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'primary',
                                'menu_id' => 'primary-menu',
                                'container' => false,
                                'menu_class' => 'nav-menu'
                            ));
                            ?>
                        </nav>
                        
                        <div class="header-search">
                            <button class="search-toggle" aria-expanded="false">
                                <i class="fas fa-search" aria-hidden="true"></i>
                                <span class="screen-reader-text"><?php esc_html_e('Search', 'mefe'); ?></span>
                            </button>
                            
                            <div class="search-form-container">
                                <?php get_search_form(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div id="content" class="site-content">