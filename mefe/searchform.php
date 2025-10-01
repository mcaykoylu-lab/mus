<?php
/**
 * Template for displaying search forms
 *
 * @package MEFE
 * @version 1.0.0
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label for="search-field-<?php echo uniqid(); ?>">
        <span class="screen-reader-text"><?php echo esc_html_x('Search for:', 'label', 'mefe'); ?></span>
    </label>
    
    <div class="search-input-group">
        <input type="search" 
               id="search-field-<?php echo uniqid(); ?>"
               class="search-field" 
               placeholder="<?php echo esc_attr_x('Search...', 'placeholder', 'mefe'); ?>" 
               value="<?php echo get_search_query(); ?>" 
               name="s" />
        
        <button type="submit" class="search-submit">
            <i class="fas fa-search" aria-hidden="true"></i>
            <span class="screen-reader-text"><?php echo esc_html_x('Search', 'submit button', 'mefe'); ?></span>
        </button>
    </div>
</form>