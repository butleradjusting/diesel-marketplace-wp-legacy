<?php
/**
 * Disable wpautop on Custom Pages
 * Migrated from WPCode Snippet #34
 */
if (!defined('ABSPATH')) exit;

// Custom pages that use raw HTML in post_content
function dm_get_custom_page_ids() {
    return array(29, 40, 41, 42, 44); // Home, For Dealers, About, Sell Your Truck, Contact
}

function dm_fix_page_content($content) {
    $custom_pages = dm_get_custom_page_ids();
    $current_page = get_the_ID();
    
    if (!in_array($current_page, $custom_pages)) return $content;
    
    // If content starts with CSS (orphaned from stripped <style> tags), re-wrap it
    if (strpos($content, '/* ====') === 0 || strpos(trim($content), '/*') === 0) {
        $html_start = strpos($content, '<div');
        if ($html_start === false) $html_start = strpos($content, '<!--');
        if ($html_start === false) $html_start = strpos($content, '<header');
        if ($html_start === false) $html_start = strpos($content, '<section');
        if ($html_start !== false) {
            $css = substr($content, 0, $html_start);
            $html = substr($content, $html_start);
            $content = '<style>' . $css . '</style>' . $html;
        }
    }
    return $content;
}
add_filter('the_content', 'dm_fix_page_content', 1);

function dm_disable_wpautop_custom_pages() {
    $custom_pages = dm_get_custom_page_ids();
    if (is_page($custom_pages)) {
        remove_filter('the_content', 'wpautop');
        remove_filter('the_content', 'wptexturize');
    }
}
add_action('wp', 'dm_disable_wpautop_custom_pages');

