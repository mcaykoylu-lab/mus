<?php
/**
 * ATLAS TEMA - RESİM OPTİMİZASYON SİSTEMİ
 * Modern resim formatları ve lazy loading desteği
 */

if (!defined('ABSPATH')) exit;

class AtlasImageOptimizer {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_filter('wp_get_attachment_image_attributes', array($this, 'addLazyLoading'), 10, 3);
        add_filter('the_content', array($this, 'processContentImages'));
        add_action('wp_head', array($this, 'addImageOptimizationCSS'));
    }
    
    public function init() {
        // WebP support
        if ($this->supportsWebP()) {
            add_filter('wp_generate_attachment_metadata', array($this, 'generateWebPVersions'));
        }
        
        // Add responsive image sizes
        add_image_size('atlas-thumb', 400, 225, true);
        add_image_size('atlas-medium', 800, 450, true);
        add_image_size('atlas-large', 1200, 675, true);
        add_image_size('atlas-hero', 1920, 1080, true);
        
        // Add image sizes to media library
        add_filter('image_size_names_choose', array($this, 'addImageSizeNames'));
    }
    
    public function supportsWebP() {
        return extension_loaded('gd') && function_exists('imagewebp');
    }
    
    public function generateWebPVersions($metadata) {
        if (!$this->supportsWebP()) {
            return $metadata;
        }
        
        $upload_dir = wp_upload_dir();
        $file_path = $upload_dir['basedir'] . '/' . $metadata['file'];
        
        if (!file_exists($file_path)) {
            return $metadata;
        }
        
        // Generate WebP for original
        $this->createWebPVersion($file_path);
        
        // Generate WebP for all sizes
        if (isset($metadata['sizes'])) {
            foreach ($metadata['sizes'] as $size) {
                $size_path = $upload_dir['basedir'] . '/' . dirname($metadata['file']) . '/' . $size['file'];
                $this->createWebPVersion($size_path);
            }
        }
        
        return $metadata;
    }
    
    private function createWebPVersion($image_path) {
        $webp_path = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $image_path);
        
        if (file_exists($webp_path)) {
            return;
        }
        
        $image_info = getimagesize($image_path);
        if (!$image_info) {
            return;
        }
        
        $mime_type = $image_info['mime'];
        
        switch ($mime_type) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($image_path);
                break;
            case 'image/png':
                $image = imagecreatefrompng($image_path);
                break;
            default:
                return;
        }
        
        if ($image && imagewebp($image, $webp_path, 85)) {
            imagedestroy($image);
        }
    }
    
    public function addLazyLoading($attr, $attachment, $size) {
        // Skip if it's in admin or feed
        if (is_admin() || is_feed()) {
            return $attr;
        }
        
        // Add lazy loading attributes
        $attr['loading'] = 'lazy';
        $attr['decoding'] = 'async';
        
        // Add data attributes for custom lazy loading
        if (isset($attr['src'])) {
            $attr['data-src'] = $attr['src'];
            $attr['src'] = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . 
                          ($attr['width'] ?? 400) . ' ' . ($attr['height'] ?? 300) . '"%3E%3C/svg%3E';
            $attr['class'] = (isset($attr['class']) ? $attr['class'] . ' ' : '') . 'lazy';
        }
        
        return $attr;
    }
    
    public function processContentImages($content) {
        // Add lazy loading to content images
        $content = preg_replace_callback('/<img([^>]+)>/i', array($this, 'processImageTag'), $content);
        
        return $content;
    }
    
    private function processImageTag($matches) {
        $img_tag = $matches[0];
        
        // Skip if already has lazy loading
        if (strpos($img_tag, 'loading=') !== false || strpos($img_tag, 'data-src=') !== false) {
            return $img_tag;
        }
        
        // Add loading="lazy" and decoding="async"
        $img_tag = str_replace('<img', '<img loading="lazy" decoding="async"', $img_tag);
        
        return $img_tag;
    }
    
    public function addImageSizeNames($sizes) {
        return array_merge($sizes, array(
            'atlas-thumb' => __('Atlas Küçük', 'atlas'),
            'atlas-medium' => __('Atlas Orta', 'atlas'),
            'atlas-large' => __('Atlas Büyük', 'atlas'),
            'atlas-hero' => __('Atlas Hero', 'atlas'),
        ));
    }
    
    public function addImageOptimizationCSS() {
        ?>
        <style id="atlas-image-optimization">
        /* Lazy loading placeholders */
        img.lazy {
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }
        img.lazy.loaded,
        img.lazy[src]:not([src=""]) {
            opacity: 1;
        }
        
        /* Responsive images */
        img {
            height: auto;
            max-width: 100%;
        }
        
        /* WebP support detection */
        .webp .atlas-image {
            background-image: url('image.webp');
        }
        .no-webp .atlas-image {
            background-image: url('image.jpg');
        }
        
        /* Image aspect ratios */
        .atlas-thumb-container {
            aspect-ratio: 16/9;
            overflow: hidden;
        }
        .atlas-thumb-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Performance optimizations */
        .atlas-hero-image {
            content-visibility: auto;
            contain-intrinsic-size: 1920px 1080px;
        }
        </style>
        
        <script>
        // WebP support detection
        (function() {
            function supportsWebP(callback) {
                var webP = new Image();
                webP.onload = webP.onerror = function () {
                    callback(webP.height === 2);
                };
                webP.src = "data:image/webp;base64,UklGRjoAAABXRUJQVlA4IC4AAACyAgCdASoCAAIALmk0mk0iIiIiIgBoSygABc6WWgAA/veff/0PP8bA//LwYAAA";
            }
            
            supportsWebP(function(supported) {
                document.documentElement.className += supported ? ' webp' : ' no-webp';
            });
        })();
        
        // Enhanced lazy loading
        if ('IntersectionObserver' in window) {
            const lazyImages = document.querySelectorAll('img.lazy');
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            }, {
                rootMargin: '50px 0px',
                threshold: 0.01
            });
            
            lazyImages.forEach(img => imageObserver.observe(img));
        }
        </script>
        <?php
    }
    
    // Utility method to get optimized image URL
    public static function getOptimizedImageUrl($attachment_id, $size = 'medium') {
        $image_url = wp_get_attachment_image_url($attachment_id, $size);
        
        // Check if WebP version exists
        if (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'image/webp') !== false) {
            $webp_url = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $image_url);
            $webp_path = str_replace(home_url(), ABSPATH, $webp_url);
            
            if (file_exists($webp_path)) {
                return $webp_url;
            }
        }
        
        return $image_url;
    }
    
    // Cleanup old WebP files
    public function cleanupOldWebP() {
        $upload_dir = wp_upload_dir();
        $webp_files = glob($upload_dir['basedir'] . '/**/*.webp');
        
        foreach ($webp_files as $webp_file) {
            $original_file = preg_replace('/\.webp$/', '', $webp_file);
            $possible_extensions = ['.jpg', '.jpeg', '.png'];
            
            $original_exists = false;
            foreach ($possible_extensions as $ext) {
                if (file_exists($original_file . $ext)) {
                    $original_exists = true;
                    break;
                }
            }
            
            // Delete WebP if original doesn't exist
            if (!$original_exists) {
                unlink($webp_file);
            }
        }
    }
}

// Initialize image optimizer
new AtlasImageOptimizer();

// Utility functions
if (!function_exists('atlas_get_optimized_image')) {
    function atlas_get_optimized_image($attachment_id, $size = 'medium', $attr = array()) {
        $attr['class'] = (isset($attr['class']) ? $attr['class'] . ' ' : '') . 'atlas-optimized';
        return wp_get_attachment_image($attachment_id, $size, false, $attr);
    }
}

if (!function_exists('atlas_get_responsive_image')) {
    function atlas_get_responsive_image($attachment_id, $sizes = array('atlas-thumb', 'atlas-medium', 'atlas-large')) {
        $srcset = array();
        
        foreach ($sizes as $size) {
            $url = AtlasImageOptimizer::getOptimizedImageUrl($attachment_id, $size);
            $meta = wp_get_attachment_image_src($attachment_id, $size);
            if ($url && $meta) {
                $srcset[] = $url . ' ' . $meta[1] . 'w';
            }
        }
        
        return implode(', ', $srcset);
    }
}
?>