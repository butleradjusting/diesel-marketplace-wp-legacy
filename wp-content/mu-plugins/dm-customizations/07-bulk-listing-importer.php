<?php
/**
 * Motors Bulk Listing Importer - AJAX Endpoint
 * Migrated from WPCode Snippet #95
 */
if (!defined('ABSPATH')) exit;

// Motors Bulk Listing Importer - AJAX endpoint
add_action('wp_ajax_import_motors_listing', function() {
    if (!current_user_can('manage_options')) wp_die('Unauthorized');
    
    $data = json_decode(stripslashes($_POST['listing']), true);
    if (!$data) wp_send_json_error('Invalid data');
    
    $title = trim($data['year'].' '.$data['make'].' '.$data['model'].' '.($data['trim'] ?? ''));
    
    // Check duplicate by VIN
    if (!empty($data['vin'])) {
        $existing = get_posts(['post_type'=>'listings','meta_key'=>'vin_number','meta_value'=>$data['vin'],'posts_per_page'=>1]);
        if (!empty($existing)) wp_send_json_error('Duplicate VIN: '.$data['vin']);
    }
    
    $post_id = wp_insert_post([
        'post_title' => $title,
        'post_type' => 'listings',
        'post_status' => 'publish',
        'post_content' => '',
    ]);
    
    if (is_wp_error($post_id)) wp_send_json_error($post_id->get_error_message());
    
    // Price
    $price = str_replace(',', '', $data['price'] ?? '');
    update_post_meta($post_id, 'stm_car_price', $price);
    update_post_meta($post_id, 'price', $price);
    
    // Meta fields
    update_post_meta($post_id, 'ca-year', $data['year'] ?? '');
    update_post_meta($post_id, 'mileage', str_replace(',', '', $data['mileage'] ?? ''));
    update_post_meta($post_id, 'vin_number', $data['vin'] ?? '');
    update_post_meta($post_id, 'stm_vin', $data['vin'] ?? '');
    update_post_meta($post_id, 'stock_number', $data['stock'] ?? '');
    update_post_meta($post_id, 'interior_color', $data['interior_color'] ?? '');
    update_post_meta($post_id, 'trim', $data['trim'] ?? '');
    
    // Taxonomies
    if (!empty($data['make'])) wp_set_object_terms($post_id, $data['make'], 'make');
    if (!empty($data['model'])) wp_set_object_terms($post_id, $data['model'], 'serie');
    wp_set_object_terms($post_id, 'Pickup', 'body');
    if (!empty($data['drivetrain'])) wp_set_object_terms($post_id, $data['drivetrain'], 'drive');
    if (!empty($data['fuel'])) {
        $fuel = (stripos($data['fuel'], 'diesel') !== false) ? 'Diesel' : $data['fuel'];
        wp_set_object_terms($post_id, $fuel, 'fuel');
    }
    if (!empty($data['exterior_color'])) wp_set_object_terms($post_id, $data['exterior_color'], 'exterior-color');
    wp_set_object_terms($post_id, 'Used', 'condition');
    
    // Images - sideload from URLs
    $gallery_ids = [];
    if (!empty($data['images'])) {
        require_once(ABSPATH . 'wp-admin/includes/media.php');
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        
        $first = true;
        foreach ($data['images'] as $img_url) {
            if (strpos($img_url, 'comingsoon') !== false) continue;
            $tmp = download_url($img_url);
            if (is_wp_error($tmp)) continue;
            $file_array = ['name' => sanitize_file_name($title.'-'.basename(parse_url($img_url, PHP_URL_PATH))), 'tmp_name' => $tmp];
            $att_id = media_handle_sideload($file_array, $post_id);
            if (is_wp_error($att_id)) { @unlink($tmp); continue; }
            if ($first) { set_post_thumbnail($post_id, $att_id); $first = false; }
            $gallery_ids[] = $att_id;
        }
        if (!empty($gallery_ids)) {
            update_post_meta($post_id, 'gallery', implode(',', $gallery_ids));
            update_post_meta($post_id, 'stm_gallery', implode(',', $gallery_ids));
        }
    }
    
    wp_send_json_success(['post_id' => $post_id, 'title' => $title, 'images' => count($gallery_ids)]);
});

