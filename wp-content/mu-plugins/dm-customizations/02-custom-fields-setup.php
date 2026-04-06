<?php
/**
 * Motors Plugin - Setup Custom Fields & Taxonomy Terms
 * Migrated from WPCode Snippet #23
 * Run-once script (checks dm_terms_setup_v2 option)
 */
if (!defined('ABSPATH')) exit;

// Add missing custom fields and ALL taxonomy terms
// Run once then deactivate

if ( ! get_option('dm_terms_setup_v2') ) {

    // First, fix the stm_vehicle_listing_options to include ALL 14 fields
    $existing = get_option('stm_vehicle_listing_options', array());
    
    // Check which slugs already exist
    $existing_slugs = array();
    foreach ($existing as $field) {
        if (isset($field['slug'])) {
            $existing_slugs[] = $field['slug'];
        }
    }
    
    // Add missing fields
    $missing_fields = array(
        array('single_name' => 'Drive', 'plural_name' => 'Drives', 'slug' => 'drive', 'type' => 'dropdown', 'numeric' => false, 'use_on_single_listing' => true, 'use_on_car_listing_page' => true, 'use_on_car_filter' => true),
        array('single_name' => 'Condition', 'plural_name' => 'Conditions', 'slug' => 'condition', 'type' => 'dropdown', 'numeric' => false, 'use_on_single_listing' => true, 'use_on_car_listing_page' => true, 'use_on_car_filter' => true),
        array('single_name' => 'Fuel Type', 'plural_name' => 'Fuel Types', 'slug' => 'fuel', 'type' => 'dropdown', 'numeric' => false, 'use_on_single_listing' => true, 'use_on_car_listing_page' => true, 'use_on_car_filter' => true),
        array('single_name' => 'Exterior Color', 'plural_name' => 'Exterior Colors', 'slug' => 'exterior-color', 'type' => 'color', 'numeric' => false, 'use_on_single_listing' => true),
    );
    
    foreach ($missing_fields as $field) {
        if (!in_array($field['slug'], $existing_slugs)) {
            $existing[] = $field;
        }
    }
    
    update_option('stm_vehicle_listing_options', $existing);

    // Now add ALL taxonomy terms
    $terms_data = array(
        'make' => array('Ford', 'RAM', 'Chevrolet', 'GMC', 'International', 'Freightliner', 'Peterbilt', 'Kenworth', 'Hino', 'Isuzu'),
        'engine' => array('Cummins 6.7L', 'Duramax 6.6L', 'Powerstroke 6.7L', 'Powerstroke 7.3L', 'Cummins 5.9L', 'Duramax 6.6L L5P', 'Duramax 6.6L LML', 'Duramax 6.6L LBZ', 'Detroit DD13', 'Detroit DD15', 'Navistar N13', 'Navistar A26', 'PACCAR MX-13', 'PACCAR MX-11', 'Hino J08E'),
        'transmission' => array('Allison 1000', 'Allison 2000', 'Allison 3000', 'Aisin AS69RC', 'G56 6-Speed Manual', 'NV5600 6-Speed Manual', 'ZF 6-Speed Manual', 'Ford 10R140 10-Speed', 'Ford TorqShift 6-Speed', 'Eaton Fuller 10-Speed', 'Eaton Fuller 13-Speed', 'Eaton Fuller 18-Speed'),
        'body' => array('Pickup', 'Flatbed', 'Box Truck', 'Dump Truck', 'Tow Truck / Wrecker', 'Service / Utility', 'Cab & Chassis', 'Semi Truck / Tractor', 'Cargo Van', 'Crew Van'),
        'cab-type' => array('Regular Cab', 'Extended Cab / Super Cab', 'Crew Cab / Mega Cab', 'Day Cab', 'Sleeper Cab'),
        'bed-length' => array('Short Bed (5.5 ft)', 'Standard Bed (6.5 ft)', 'Long Bed (8 ft)', 'Flatbed', 'Service Body', 'Dump Body', 'No Bed / Chassis Cab'),
        'drive' => array('4x2 (RWD)', '4x4 (4WD)', '6x4', '6x6', 'AWD'),
        'condition' => array('New', 'Used', 'Certified Pre-Owned'),
        'fuel' => array('Diesel', 'Biodiesel', 'CNG', 'Hybrid Diesel'),
    );

    $log = '';
    foreach ($terms_data as $taxonomy => $terms) {
        if (!taxonomy_exists($taxonomy)) {
            $log .= "SKIP $taxonomy - not registered\n";
            continue;
        }
        foreach ($terms as $term_name) {
            if (!term_exists($term_name, $taxonomy)) {
                $result = wp_insert_term($term_name, $taxonomy);
                if (is_wp_error($result)) {
                    $log .= "ERROR $taxonomy/$term_name: " . $result->get_error_message() . "\n";
                } else {
                    $log .= "OK $taxonomy/$term_name\n";
                }
            } else {
                $log .= "EXISTS $taxonomy/$term_name\n";
            }
        }
    }

    file_put_contents(ABSPATH . 'dm_terms_log.txt', $log);
    update_option('dm_terms_setup_v2', true);
    flush_rewrite_rules();
}

