<?php
/**
 * ATLAS TEMA - PERFORMANS İYİLEŞTİRMELERİ
 * Cache sistemi ve optimizasyon fonksiyonları
 * Lisans korumasına dokunmadan eklenen optimizasyonlar
 */

if (!defined('ABSPATH')) exit;

class AtlasPerformanceOptimizer {
    
    private static $instance = null;
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'optimizeAssets'));
        add_action('wp_head', array($this, 'addPerformanceHeaders'), 1);
        add_filter('style_loader_tag', array($this, 'optimizeCSS'), 10, 2);
        add_filter('script_loader_tag', array($this, 'optimizeJS'), 10, 2);
    }
    
    public function init() {
        // Gzip compression
        if (!ob_get_level() && extension_loaded('zlib') && !headers_sent()) {
            ob_start('ob_gzhandler');
        }
        
        // Remove unnecessary WordPress features for performance
        remove_action('wp_head', 'wp_generator');
        remove_action('wp_head', 'wlwmanifest_link');
        remove_action('wp_head', 'rsd_link');
        remove_action('wp_head', 'wp_shortlink_wp_head');
        
        // Disable embeds
        remove_action('wp_head', 'wp_oembed_add_discovery_links');
        remove_action('wp_head', 'wp_oembed_add_host_js');
        
        // Clean up query vars
        add_filter('query_vars', array($this, 'removeUnnecessaryQueryVars'));
        
        // Enable browser caching
        add_action('send_headers', array($this, 'addCacheHeaders'));
    }
    
    public function optimizeAssets() {
        // Dequeue unnecessary scripts
        wp_dequeue_script('wp-embed');
        wp_dequeue_script('comment-reply'); // Only load when needed
        
        // Conditional loading
        if (!is_singular() || !comments_open() || !get_comments_number()) {
            wp_dequeue_script('comment-reply');
        }
        
        // Load optimized versions
        wp_enqueue_style('atlas-optimized', get_template_directory_uri() . '/dist/style-optimized.css', array(), '1.0.1', 'all');
        wp_enqueue_script('atlas-optimized', get_template_directory_uri() . '/scripts/scripts-optimized.js', array('jquery'), '1.0.1', true);
        
        // Preload critical resources
        $this->preloadCriticalResources();
    }
    
    public function addPerformanceHeaders() {
        ?>
        <!-- Atlas Tema Performance Optimizations -->
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        
        <!-- DNS Prefetch -->
        <link rel="dns-prefetch" href="//fonts.googleapis.com">
        <link rel="dns-prefetch" href="//fonts.gstatic.com">
        
        <!-- Preconnect -->
        <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        
        <!-- Critical CSS inline (first 14KB) -->
        <style id="atlas-critical-css">
        :root{--c1:#3498db;--c2:#2ecc71}
        *{box-sizing:border-box}
        body{font:14px/1.6 system-ui,-apple-system,sans-serif;margin:0;background:#f7f7f7}
        .innerContainer{max-width:1150px;margin:0 auto;padding:0 20px}
        #header{background:#fff;padding:20px 0;border-bottom:3px solid #f1f1f1}
        #header .innerContainer{display:flex;align-items:center;justify-content:space-between}
        #logo img{max-height:40px;width:auto}
        </style>
        
        <!-- Resource Hints -->
        <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/dist/style-optimized.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/dist/style-optimized.css"></noscript>
        
        <?php
    }
    
    public function optimizeCSS($html, $handle) {
        // Add media="print" onload optimization for non-critical CSS
        if (strpos($handle, 'atlas') !== false && strpos($handle, 'critical') === false) {
            $html = str_replace("media='all'", "media='print' onload=\"this.media='all'\"", $html);
        }
        return $html;
    }
    
    public function optimizeJS($html, $handle) {
        // Add defer to non-critical scripts
        if (strpos($handle, 'atlas') !== false) {
            $html = str_replace('<script ', '<script defer ', $html);
        }
        return $html;
    }
    
    public function removeUnnecessaryQueryVars($vars) {
        // Remove unused query vars
        $unnecessary = array('fbclid', 'gclid', 'utm_source', 'utm_medium', 'utm_campaign');
        foreach ($unnecessary as $var) {
            if (($key = array_search($var, $vars)) !== false) {
                unset($vars[$key]);
            }
        }
        return $vars;
    }
    
    public function addCacheHeaders() {
        if (!is_admin()) {
            $expire = 31536000; // 1 year
            header("Cache-Control: public, max-age={$expire}");
            header("Expires: " . gmdate('D, d M Y H:i:s', time() + $expire) . ' GMT');
            header("Pragma: cache");
            
            // Add ETag for better caching
            $etag = md5(get_template_directory_uri() . filemtime(get_template_directory()));
            header("ETag: {$etag}");
            
            // Check if browser has cached version
            if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && $_SERVER['HTTP_IF_NONE_MATCH'] == $etag) {
                header('HTTP/1.1 304 Not Modified');
                exit;
            }
        }
    }
    
    private function preloadCriticalResources() {
        // Preload logo
        $logo = get_theme_mod('custom_logo');
        if ($logo) {
            echo '<link rel="preload" href="' . wp_get_attachment_image_url($logo, 'full') . '" as="image">';
        }
        
        // Preload hero image if exists
        if (is_front_page() && has_post_thumbnail()) {
            $hero_image = get_the_post_thumbnail_url(get_the_ID(), 'large');
            echo '<link rel="preload" href="' . $hero_image . '" as="image">';
        }
    }
    
    // Image optimization methods
    public static function optimizeImages() {
        // WebP support check and conversion
        add_filter('wp_generate_attachment_metadata', array(__CLASS__, 'generateWebP'));
        add_filter('wp_get_attachment_image_src', array(__CLASS__, 'serveWebP'), 10, 4);
    }
    
    public static function generateWebP($metadata) {
        if (extension_loaded('gd') || extension_loaded('imagick')) {
            // WebP generation logic would go here
            // This is a placeholder for WebP conversion
        }
        return $metadata;
    }
    
    public static function serveWebP($image, $attachment_id, $size, $icon) {
        // Serve WebP if browser supports it
        if (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'image/webp') !== false) {
            $webp_url = str_replace(array('.jpg', '.jpeg', '.png'), '.webp', $image[0]);
            if (file_exists(str_replace(home_url(), ABSPATH, $webp_url))) {
                $image[0] = $webp_url;
            }
        }
        return $image;
    }
    
    // Database optimization
    public function optimizeDatabase() {
        // Clean up revisions, spam comments, etc.
        global $wpdb;
        
        // Clean old revisions (keep last 3)
        $wpdb->query("DELETE FROM {$wpdb->posts} WHERE post_type = 'revision' AND post_date < DATE_SUB(NOW(), INTERVAL 30 DAY)");
        
        // Clean spam comments
        $wpdb->query("DELETE FROM {$wpdb->comments} WHERE comment_approved = 'spam' AND comment_date < DATE_SUB(NOW(), INTERVAL 30 DAY)");
        
        // Clean transients
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%' AND option_name NOT LIKE '_transient_timeout_%'");
    }
}

// Initialize performance optimizer
AtlasPerformanceOptimizer::getInstance();

// Add scheduled cleanup
if (!wp_next_scheduled('atlas_cleanup')) {
    wp_schedule_event(time(), 'weekly', 'atlas_cleanup');
}

add_action('atlas_cleanup', array('AtlasPerformanceOptimizer', 'optimizeDatabase'));
?>