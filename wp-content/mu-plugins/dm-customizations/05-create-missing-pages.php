<?php
/**
 * Create Missing Pages (Run Once)
 * Migrated from WPCode Snippet #45
 * Checks dm_pages_created_v1 option before running
 */
if (!defined('ABSPATH')) exit;

// Create missing pages - run once then deactivate
if (!get_option('dm_pages_created_v1')) {
    $pages = array(
        array('title' => 'Sell Your Truck', 'slug' => 'sell-your-truck', 'template' => 'elementor_canvas'),
        array('title' => 'For Dealers', 'slug' => 'for-dealers', 'template' => 'elementor_canvas'),
        array('title' => 'About', 'slug' => 'about', 'template' => 'elementor_canvas'),
        array('title' => 'Contact', 'slug' => 'contact', 'template' => 'elementor_canvas'),
        array('title' => 'Blog', 'slug' => 'blog', 'template' => ''),
    );
    $created = array();
    foreach ($pages as $p) {
        $existing = get_page_by_path($p['slug']);
        if ($existing) {
            $created[] = $p['slug'] . '=' . $existing->ID . ' (exists)';
            continue;
        }
        $id = wp_insert_post(array(
            'post_title' => $p['title'],
            'post_name' => $p['slug'],
            'post_status' => 'publish',
            'post_type' => 'page',
            'post_content' => '<h1>' . $p['title'] . '</h1><p>Page content coming soon.</p>',
        ));
        if ($id && !is_wp_error($id)) {
            if ($p['template']) {
                update_post_meta($id, '_wp_page_template', $p['template']);
                delete_post_meta($id, '_elementor_edit_mode');
            }
            $created[] = $p['slug'] . '=' . $id;
        }
    }
    update_option('dm_pages_created_v1', implode(', ', $created));
}
// Log result
$result = get_option('dm_pages_created_v1', 'not run yet');
error_log('DM Pages: ' . $result);

