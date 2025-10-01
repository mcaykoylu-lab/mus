<?php
/**
 * MEFE Theme Functions
 * Modern WordPress theme with enterprise-grade features
 *
 * @package MEFE
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme constants
define('MEFE_VERSION', '1.0.0');
define('MEFE_THEME_DIR', get_template_directory());
define('MEFE_THEME_URI', get_template_directory_uri());
define('MEFE_ASSETS_URI', MEFE_THEME_URI . '/assets');

/**
 * MEFE Theme Setup
 */
class MEFE_Theme_Setup {
    
    public function __construct() {
        add_action('after_setup_theme', array($this, 'setup'));
        add_action('wp_enqueue_scripts', array($this, 'scripts_and_styles'));
        add_action('widgets_init', array($this, 'widgets_init'));
        add_action('init', array($this, 'init'));
    }
    
    /**
     * Theme setup
     */
    public function setup() {
        // Add theme support for various features
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption'
        ));
        add_theme_support('custom-logo', array(
            'height' => 60,
            'width' => 200,
            'flex-height' => true,
            'flex-width' => true
        ));
        add_theme_support('customize-selective-refresh-widgets');
        add_theme_support('responsive-embeds');
        
        // Add image sizes
        add_image_size('mefe-hero', 1920, 800, true);
        add_image_size('mefe-featured', 800, 450, true);
        add_image_size('mefe-thumbnail', 400, 300, true);
        add_image_size('mefe-square', 400, 400, true);
        
        // Register navigation menus
        register_nav_menus(array(
            'primary' => esc_html__('Primary Menu', 'mefe'),
            'footer' => esc_html__('Footer Menu', 'mefe'),
            'mobile' => esc_html__('Mobile Menu', 'mefe')
        ));
        
        // Load text domain for translation
        load_theme_textdomain('mefe', MEFE_THEME_DIR . '/languages');
    }
    
    /**
     * Enqueue scripts and styles
     */
    public function scripts_and_styles() {
        // Styles
        wp_enqueue_style('mefe-main', MEFE_ASSETS_URI . '/css/main.css', array(), MEFE_VERSION);
        
        // Scripts
        wp_enqueue_script('mefe-main', MEFE_ASSETS_URI . '/js/main.js', array('jquery'), MEFE_VERSION, true);
        
        // Localize script for AJAX
        wp_localize_script('mefe-main', 'mefe_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('mefe_nonce')
        ));
        
        // Conditional loading
        if (is_singular() && comments_open() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }
    }
    
    /**
     * Register widget areas
     */
    public function widgets_init() {
        register_sidebar(array(
            'name' => esc_html__('Primary Sidebar', 'mefe'),
            'id' => 'sidebar-1',
            'description' => esc_html__('Add widgets here.', 'mefe'),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget' => '</section>',
            'before_title' => '<h3 class="widget-title">',
            'after_title' => '</h3>'
        ));
        
        register_sidebar(array(
            'name' => esc_html__('Footer Area 1', 'mefe'),
            'id' => 'footer-1',
            'description' => esc_html__('Footer widget area 1', 'mefe'),
            'before_widget' => '<div class="footer-widget">',
            'after_widget' => '</div>',
            'before_title' => '<h4 class="footer-widget-title">',
            'after_title' => '</h4>'
        ));
        
        register_sidebar(array(
            'name' => esc_html__('Footer Area 2', 'mefe'),
            'id' => 'footer-2',
            'description' => esc_html__('Footer widget area 2', 'mefe'),
            'before_widget' => '<div class="footer-widget">',
            'after_widget' => '</div>',
            'before_title' => '<h4 class="footer-widget-title">',
            'after_title' => '</h4>'
        ));
        
        register_sidebar(array(
            'name' => esc_html__('Footer Area 3', 'mefe'),
            'id' => 'footer-3',
            'description' => esc_html__('Footer widget area 3', 'mefe'),
            'before_widget' => '<div class="footer-widget">',
            'after_widget' => '</div>',
            'before_title' => '<h4 class="footer-widget-title">',
            'after_title' => '</h4>'
        ));
    }
    
    /**
     * Theme initialization
     */
    public function init() {
        // Add excerpt support to pages
        add_post_type_support('page', 'excerpt');
        
        // Remove unnecessary WordPress features
        remove_action('wp_head', 'wp_generator');
        remove_action('wp_head', 'wlwmanifest_link');
        remove_action('wp_head', 'rsd_link');
    }
}

// Initialize theme
new MEFE_Theme_Setup();

// Include additional theme files
require_once MEFE_THEME_DIR . '/inc/customizer.php';
require_once MEFE_THEME_DIR . '/inc/template-functions.php';
require_once MEFE_THEME_DIR . '/inc/performance.php';
require_once MEFE_THEME_DIR . '/inc/security.php';

/**
 * Custom template tags and functions
 */
if (!function_exists('mefe_posted_on')) {
    function mefe_posted_on() {
        $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
        
        $time_string = sprintf($time_string,
            esc_attr(get_the_date(DATE_W3C)),
            esc_html(get_the_date())
        );
        
        $posted_on = sprintf(
            esc_html_x('Posted on %s', 'post date', 'mefe'),
            '<a href="' . esc_url(get_permalink()) . '" rel="bookmark">' . $time_string . '</a>'
        );
        
        echo '<span class="posted-on">' . $posted_on . '</span>';
    }
}

if (!function_exists('mefe_posted_by')) {
    function mefe_posted_by() {
        $byline = sprintf(
            esc_html_x('by %s', 'post author', 'mefe'),
            '<span class="author vcard"><a class="url fn n" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a></span>'
        );
        
        echo '<span class="byline"> ' . $byline . '</span>';
    }
}

/**
 * Custom excerpt length
 */
function mefe_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'mefe_excerpt_length', 999);

/**
 * Custom excerpt more
 */
function mefe_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'mefe_excerpt_more');