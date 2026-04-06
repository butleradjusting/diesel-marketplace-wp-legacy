<?php
/*
Plugin Name: Diesel Marketplace - Dealer Feed Importer
Description: Auto-sync dealership inventory feeds (XML/CSV/JSON) to Motors plugin listings
Version: 1.0
Author: Diesel Marketplace
*/

// ============================================================
// TEMP: Image relay endpoint - browser fetches CDN images, posts to WP
// ============================================================
add_action('wp_ajax_dm_img_relay', function() {
    if (!current_user_can('manage_options')) wp_die('no');
    $post_id = intval($_POST['post_id']);
    $img_data = $_POST['img_b64'];
    $filename = sanitize_file_name($_POST['filename']);
    $img_binary = base64_decode($img_data);
    if (!$img_binary) wp_send_json_error('decode failed');
    $tmp = wp_tempnam($filename);
    file_put_contents($tmp, $img_binary);
    $file_array = array('name' => $filename, 'tmp_name' => $tmp);
    require_once(ABSPATH . 'wp-admin/includes/media.php');
    require_once(ABSPATH . 'wp-admin/includes/file.php');
    require_once(ABSPATH . 'wp-admin/includes/image.php');
    $attach_id = media_handle_sideload($file_array, $post_id);
    if (is_wp_error($attach_id)) { @unlink($tmp); wp_send_json_error($attach_id->get_error_message()); }
    if (!get_post_thumbnail_id($post_id)) set_post_thumbnail($post_id, $attach_id);
    $gallery = get_post_meta($post_id, 'gallery', true);
    if (!is_array($gallery)) $gallery = array();
    $gallery[] = $attach_id;
    update_post_meta($post_id, 'gallery', $gallery);
    wp_send_json_success(array('attach_id' => $attach_id, 'url' => wp_get_attachment_url($attach_id)));
});

// ============================================================
// Diesel Marketplace — Dealer Feed Importer & Auto-Sync
// Deploy as WPCode PHP Snippet (Run Everywhere)
// ============================================================

// =========================
// 1. ADMIN MENU PAGE
// =========================
add_action('admin_menu', function() {
    add_menu_page(
        'Dealer Feed Sync',
        'Dealer Feeds',
        'manage_options',
        'dm-dealer-feeds',
        'dm_dealer_feeds_page',
        'dashicons-update',
        58
    );
});

// =========================
// 2. ADMIN PAGE RENDER
// =========================
function dm_dealer_feeds_page() {
    // Handle form submissions
    if (isset($_POST['dm_feed_action']) && wp_verify_nonce($_POST['dm_feed_nonce'], 'dm_feed_manage')) {
        $action = sanitize_text_field($_POST['dm_feed_action']);

        if ($action === 'add_dealer') {
            $dealers = get_option('dm_dealer_feeds', array());
            $new = array(
                'id'          => uniqid('dealer_'),
                'name'        => sanitize_text_field($_POST['dealer_name']),
                'feed_url'    => esc_url_raw($_POST['feed_url']),
                'feed_type'   => sanitize_text_field($_POST['feed_type']),
                'status'      => 'active',
                'last_sync'   => '',
                'listings'    => 0,
                'added'       => current_time('mysql'),
            );
            $dealers[] = $new;
            update_option('dm_dealer_feeds', $dealers);
            echo '<div class="notice notice-success"><p>Dealer added successfully!</p></div>';
        }

        if ($action === 'remove_dealer') {
            $dealers = get_option('dm_dealer_feeds', array());
            $remove_id = sanitize_text_field($_POST['dealer_id']);
            $dealers = array_filter($dealers, function($d) use ($remove_id) {
                return $d['id'] !== $remove_id;
            });
            update_option('dm_dealer_feeds', array_values($dealers));
            echo '<div class="notice notice-success"><p>Dealer removed.</p></div>';
        }

        if ($action === 'sync_dealer') {
            $dealer_id = sanitize_text_field($_POST['dealer_id']);
            $result = dm_sync_single_dealer($dealer_id);
            if (is_wp_error($result)) {
                echo '<div class="notice notice-error"><p>Sync error: ' . esc_html($result->get_error_message()) . '</p></div>';
            } else {
                echo '<div class="notice notice-success"><p>Sync complete! ' . esc_html($result) . '</p></div>';
            }
        }

        if ($action === 'sync_all') {
            $results = dm_sync_all_dealers();
            echo '<div class="notice notice-success"><p>Synced all dealers. ' . esc_html($results) . '</p></div>';
        }

        if ($action === 'save_settings') {
            update_option('dm_feed_sync_interval', sanitize_text_field($_POST['sync_interval']));
            update_option('dm_feed_stale_action', sanitize_text_field($_POST['stale_action']));
            dm_schedule_feed_sync();
            echo '<div class="notice notice-success"><p>Settings saved.</p></div>';
        }
    }

    $dealers = get_option('dm_dealer_feeds', array());
    $sync_interval = get_option('dm_feed_sync_interval', 'twicedaily');
    $stale_action = get_option('dm_feed_stale_action', 'draft');
    $next_sync = wp_next_scheduled('dm_feed_sync_cron');
    ?>
    <div class="wrap">
        <h1>🚛 Dealer Feed Sync</h1>
        <p>Connect dealership inventory feeds (XML/CSV from CarsForSale.com or any DMS) to automatically import and sync vehicle listings.</p>

        <!-- SETTINGS -->
        <div style="background:#fff;padding:20px;margin:20px 0;border:1px solid #ccd0d4;border-radius:4px;">
            <h2>Sync Settings</h2>
            <form method="post">
                <?php wp_nonce_field('dm_feed_manage', 'dm_feed_nonce'); ?>
                <input type="hidden" name="dm_feed_action" value="save_settings">
                <table class="form-table">
                    <tr>
                        <th>Auto-Sync Interval</th>
                        <td>
                            <select name="sync_interval">
                                <option value="hourly" <?php selected($sync_interval, 'hourly'); ?>>Every Hour</option>
                                <option value="twicedaily" <?php selected($sync_interval, 'twicedaily'); ?>>Twice Daily</option>
                                <option value="daily" <?php selected($sync_interval, 'daily'); ?>>Daily</option>
                                <option value="disabled" <?php selected($sync_interval, 'disabled'); ?>>Disabled (Manual Only)</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th>When Vehicle Removed From Feed</th>
                        <td>
                            <select name="stale_action">
                                <option value="draft" <?php selected($stale_action, 'draft'); ?>>Move to Draft</option>
                                <option value="trash" <?php selected($stale_action, 'trash'); ?>>Move to Trash</option>
                                <option value="nothing" <?php selected($stale_action, 'nothing'); ?>>Do Nothing</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th>Next Scheduled Sync</th>
                        <td><?php echo $next_sync ? date('M j, Y g:i A', $next_sync + (get_option('gmt_offset') * 3600)) : '<em>Not scheduled</em>'; ?></td>
                    </tr>
                </table>
                <p><input type="submit" class="button button-primary" value="Save Settings"></p>
            </form>

            <form method="post" style="display:inline;">
                <?php wp_nonce_field('dm_feed_manage', 'dm_feed_nonce'); ?>
                <input type="hidden" name="dm_feed_action" value="sync_all">
                <input type="submit" class="button button-secondary" value="⟳ Sync All Dealers Now" onclick="return confirm('Sync all dealer feeds now?');">
            </form>
        </div>

        <!-- ADD DEALER -->
        <div style="background:#fff;padding:20px;margin:20px 0;border:1px solid #ccd0d4;border-radius:4px;">
            <h2>Add Dealer Feed</h2>
            <form method="post">
                <?php wp_nonce_field('dm_feed_manage', 'dm_feed_nonce'); ?>
                <input type="hidden" name="dm_feed_action" value="add_dealer">
                <table class="form-table">
                    <tr>
                        <th>Dealership Name</th>
                        <td><input type="text" name="dealer_name" class="regular-text" required placeholder="e.g. Diesel Trucks of NC"></td>
                    </tr>
                    <tr>
                        <th>Feed URL</th>
                        <td>
                            <input type="url" name="feed_url" class="large-text" required placeholder="https://example.com/inventory-feed.xml">
                            <p class="description">XML or CSV feed URL from CarsForSale.com, DMS, or any inventory provider</p>
                        </td>
                    </tr>
                    <tr>
                        <th>Feed Format</th>
                        <td>
                            <select name="feed_type">
                                <option value="xml">XML</option>
                                <option value="csv">CSV</option>
                                <option value="json">JSON</option>
                            </select>
                        </td>
                    </tr>
                </table>
                <p><input type="submit" class="button button-primary" value="+ Add Dealer"></p>
            </form>
        </div>

        <!-- CONNECTED DEALERS -->
        <div style="background:#fff;padding:20px;margin:20px 0;border:1px solid #ccd0d4;border-radius:4px;">
            <h2>Connected Dealers (<?php echo count($dealers); ?>)</h2>
            <?php if (empty($dealers)) : ?>
                <p><em>No dealers connected yet. Add one above.</em></p>
            <?php else : ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Dealership</th>
                            <th>Feed URL</th>
                            <th>Format</th>
                            <th>Last Sync</th>
                            <th>Listings</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dealers as $dealer) : ?>
                        <tr>
                            <td><strong><?php echo esc_html($dealer['name']); ?></strong></td>
                            <td><code style="font-size:11px;word-break:break-all;"><?php echo esc_html($dealer['feed_url']); ?></code></td>
                            <td><?php echo strtoupper(esc_html($dealer['feed_type'])); ?></td>
                            <td><?php echo $dealer['last_sync'] ? esc_html($dealer['last_sync']) : '<em>Never</em>'; ?></td>
                            <td><?php echo intval($dealer['listings']); ?></td>
                            <td>
                                <form method="post" style="display:inline;">
                                    <?php wp_nonce_field('dm_feed_manage', 'dm_feed_nonce'); ?>
                                    <input type="hidden" name="dm_feed_action" value="sync_dealer">
                                    <input type="hidden" name="dealer_id" value="<?php echo esc_attr($dealer['id']); ?>">
                                    <button type="submit" class="button button-small">Sync Now</button>
                                </form>
                                <form method="post" style="display:inline;">
                                    <?php wp_nonce_field('dm_feed_manage', 'dm_feed_nonce'); ?>
                                    <input type="hidden" name="dm_feed_action" value="remove_dealer">
                                    <input type="hidden" name="dealer_id" value="<?php echo esc_attr($dealer['id']); ?>">
                                    <button type="submit" class="button button-small button-link-delete" onclick="return confirm('Remove this dealer?');">Remove</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- SYNC LOG -->
        <div style="background:#fff;padding:20px;margin:20px 0;border:1px solid #ccd0d4;border-radius:4px;">
            <h2>Recent Sync Log</h2>
            <?php
            $log = get_option('dm_feed_sync_log', array());
            if (empty($log)) {
                echo '<p><em>No sync activity yet.</em></p>';
            } else {
                echo '<div style="max-height:300px;overflow-y:auto;background:#f6f7f7;padding:10px;font-family:monospace;font-size:12px;">';
                foreach (array_reverse(array_slice($log, -50)) as $entry) {
                    echo esc_html($entry) . '<br>';
                }
                echo '</div>';
            }
            ?>
        </div>
    </div>
    <?php
}

// =========================
// 3. FEED PARSER (XML/CSV/JSON)
// =========================
function dm_parse_feed($url, $type) {
    $response = wp_remote_get($url, array('timeout' => 60, 'sslverify' => false));
    if (is_wp_error($response)) {
        return $response;
    }

    $body = wp_remote_retrieve_body($response);
    $code = wp_remote_retrieve_response_code($response);
    if ($code !== 200 || empty($body)) {
        return new WP_Error('feed_error', 'Feed returned HTTP ' . $code . ' or empty body');
    }

    $vehicles = array();

    if ($type === 'xml') {
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($body);
        if (!$xml) {
            return new WP_Error('xml_error', 'Failed to parse XML feed');
        }
        // Try common XML structures
        $items = null;
        // Pattern 1: <vehicles><vehicle>...</vehicle></vehicles>
        if (isset($xml->vehicle)) $items = $xml->vehicle;
        // Pattern 2: <inventory><listing>...</listing></inventory>
        elseif (isset($xml->listing)) $items = $xml->listing;
        // Pattern 3: <data><row>...</row></data>
        elseif (isset($xml->row)) $items = $xml->row;
        // Pattern 4: <items><item>...</item></items>
        elseif (isset($xml->item)) $items = $xml->item;
        // Pattern 5: direct children
        else {
            $children = $xml->children();
            if (count($children) > 0) $items = $children;
        }

        if ($items) {
            foreach ($items as $item) {
                $vehicles[] = dm_normalize_vehicle((array) $item);
            }
        }
    }

    elseif ($type === 'csv') {
        $lines = explode("\n", $body);
        if (count($lines) < 2) return new WP_Error('csv_error', 'CSV has no data rows');
        $headers = str_getcsv(array_shift($lines));
        $headers = array_map('trim', $headers);
        $headers = array_map('strtolower', $headers);
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            $row = str_getcsv($line);
            if (count($row) !== count($headers)) continue;
            $assoc = array_combine($headers, $row);
            $vehicles[] = dm_normalize_vehicle($assoc);
        }
    }

    elseif ($type === 'json') {
        $data = json_decode($body, true);
        if (!$data) return new WP_Error('json_error', 'Failed to parse JSON feed');
        // Handle nested structures
        if (isset($data['vehicles'])) $data = $data['vehicles'];
        elseif (isset($data['inventory'])) $data = $data['inventory'];
        elseif (isset($data['listings'])) $data = $data['listings'];
        elseif (isset($data['data'])) $data = $data['data'];

        if (is_array($data)) {
            foreach ($data as $item) {
                if (is_array($item)) {
                    $vehicles[] = dm_normalize_vehicle($item);
                }
            }
        }
    }

    return $vehicles;
}

// =========================
// 4. FIELD NORMALIZER
// =========================
function dm_normalize_vehicle($raw) {
    // Flatten nested arrays
    $flat = array();
    foreach ($raw as $k => $v) {
        $key = strtolower(trim($k));
        $key = str_replace(array(' ', '-', '/'), '_', $key);
        $flat[$key] = is_array($v) ? implode(', ', $v) : trim((string) $v);
    }

    // Map common field name variations to our standard keys
    $map = array(
        'year'       => array('year', 'ca_year', 'model_year', 'vehicleyear', 'yr'),
        'make'       => array('make', 'manufacturer', 'brand', 'vehiclemake'),
        'model'      => array('model', 'serie', 'vehiclemodel', 'model_name'),
        'trim'       => array('trim', 'trim_level', 'trimlevel', 'series'),
        'price'      => array('price', 'asking_price', 'selling_price', 'listprice', 'saleprice', 'retail_price', 'internetprice', 'msrp'),
        'mileage'    => array('mileage', 'miles', 'odometer', 'odo', 'mileagevalue'),
        'vin'        => array('vin', 'vin_number', 'vinnumber', 'vehicle_vin'),
        'stock'      => array('stock', 'stock_number', 'stocknumber', 'stock_no', 'stk'),
        'condition'  => array('condition', 'type', 'new_used', 'newused', 'vehicle_condition'),
        'body'       => array('body', 'body_style', 'bodystyle', 'body_type', 'bodytype', 'style'),
        'engine'     => array('engine', 'engine_description', 'enginedescription', 'engine_type'),
        'transmission' => array('transmission', 'trans', 'transmission_type', 'transmissiontype'),
        'drive'      => array('drive', 'drivetrain', 'drive_type', 'drivetype', 'drive_train'),
        'fuel'       => array('fuel', 'fuel_type', 'fueltype', 'fuel_economy'),
        'ext_color'  => array('exterior_color', 'exteriorcolor', 'ext_color', 'color', 'exterior'),
        'int_color'  => array('interior_color', 'interiorcolor', 'int_color', 'interior'),
        'doors'      => array('doors', 'door_count', 'doorcount'),
        'cab_type'   => array('cab_type', 'cabtype', 'cab', 'cab_style'),
        'bed_length' => array('bed_length', 'bedlength', 'bed_size', 'bed'),
        'city_mpg'   => array('city_mpg', 'citympg', 'mpg_city'),
        'hwy_mpg'    => array('highway_mpg', 'hwy_mpg', 'hwympg', 'mpg_highway'),
        'description'=> array('description', 'comments', 'notes', 'seller_notes', 'vehicle_description', 'sellercomments'),
        'images'     => array('images', 'photos', 'photo_urls', 'imagelist', 'image_urls', 'photo', 'image', 'photourl', 'imageurl'),
        'dealer'     => array('dealer', 'dealer_name', 'dealername', 'seller', 'seller_name'),
        'location'   => array('location', 'city', 'dealer_city'),
        'state'      => array('state', 'dealer_state'),
        'title'      => array('title', 'vehicle_title', 'listing_title'),
    );

    $normalized = array();
    foreach ($map as $standard => $aliases) {
        foreach ($aliases as $alias) {
            if (isset($flat[$alias]) && !empty($flat[$alias])) {
                $normalized[$standard] = $flat[$alias];
                break;
            }
        }
    }

    // Build title if not explicitly provided
    if (empty($normalized['title'])) {
        $parts = array_filter(array(
            isset($normalized['year']) ? $normalized['year'] : '',
            isset($normalized['make']) ? $normalized['make'] : '',
            isset($normalized['model']) ? $normalized['model'] : '',
            isset($normalized['trim']) ? $normalized['trim'] : '',
        ));
        $normalized['title'] = implode(' ', $parts);
    }

    // Store raw data for debugging
    $normalized['_raw'] = $flat;

    return $normalized;
}

// =========================
// 5. SYNC ENGINE
// =========================
function dm_sync_single_dealer($dealer_id) {
    $dealers = get_option('dm_dealer_feeds', array());
    $dealer = null;
    $dealer_index = null;

    foreach ($dealers as $i => $d) {
        if ($d['id'] === $dealer_id) {
            $dealer = $d;
            $dealer_index = $i;
            break;
        }
    }

    if (!$dealer) return new WP_Error('not_found', 'Dealer not found');

    dm_log("Starting sync for: {$dealer['name']}");

    // Parse feed
    $vehicles = dm_parse_feed($dealer['feed_url'], $dealer['feed_type']);
    if (is_wp_error($vehicles)) {
        dm_log("ERROR: {$vehicles->get_error_message()}");
        return $vehicles;
    }

    if (empty($vehicles)) {
        dm_log("WARNING: Feed returned 0 vehicles");
        return new WP_Error('empty_feed', 'Feed returned 0 vehicles. Check the URL and format.');
    }

    dm_log("Parsed " . count($vehicles) . " vehicles from feed");

    $created = 0;
    $updated = 0;
    $skipped = 0;
    $synced_vins = array();
    $synced_stocks = array();

    foreach ($vehicles as $vehicle) {
        $result = dm_import_vehicle($vehicle, $dealer);
        if ($result === 'created') $created++;
        elseif ($result === 'updated') $updated++;
        else $skipped++;

        // Track synced identifiers
        if (!empty($vehicle['vin'])) $synced_vins[] = $vehicle['vin'];
        if (!empty($vehicle['stock'])) $synced_stocks[] = $vehicle['stock'];
    }

    // Handle stale listings (in feed before but not anymore)
    $stale_action = get_option('dm_feed_stale_action', 'draft');
    if ($stale_action !== 'nothing') {
        $stale_count = dm_handle_stale_listings($dealer_id, $synced_vins, $synced_stocks, $stale_action);
        dm_log("Stale listings handled: $stale_count moved to $stale_action");
    }

    // Update dealer record
    $dealers[$dealer_index]['last_sync'] = current_time('M j, Y g:i A');
    $dealers[$dealer_index]['listings'] = count($vehicles);
    update_option('dm_dealer_feeds', $dealers);

    $summary = "Created: $created | Updated: $updated | Skipped: $skipped | Total: " . count($vehicles);
    dm_log("Sync complete for {$dealer['name']}: $summary");

    return $summary;
}

function dm_sync_all_dealers() {
    $dealers = get_option('dm_dealer_feeds', array());
    $results = array();
    foreach ($dealers as $dealer) {
        if ($dealer['status'] === 'active') {
            $r = dm_sync_single_dealer($dealer['id']);
            $results[] = $dealer['name'] . ': ' . (is_wp_error($r) ? $r->get_error_message() : $r);
        }
    }
    return implode(' | ', $results);
}

// =========================
// 6. VEHICLE IMPORTER
// =========================
function dm_import_vehicle($vehicle, $dealer) {
    // Find existing listing by VIN or stock number
    $existing_id = null;

    if (!empty($vehicle['vin'])) {
        $existing = get_posts(array(
            'post_type'   => 'listings',
            'meta_key'    => 'vin_number',
            'meta_value'  => $vehicle['vin'],
            'post_status' => array('publish', 'draft', 'pending'),
            'numberposts' => 1,
            'fields'      => 'ids',
        ));
        if (!empty($existing)) $existing_id = $existing[0];
    }

    if (!$existing_id && !empty($vehicle['stock'])) {
        $existing = get_posts(array(
            'post_type'   => 'listings',
            'meta_key'    => 'stock_number',
            'meta_value'  => $vehicle['stock'],
            'post_status' => array('publish', 'draft', 'pending'),
            'numberposts' => 1,
            'fields'      => 'ids',
        ));
        if (!empty($existing)) $existing_id = $existing[0];
    }

    // Prepare post data
    $title = !empty($vehicle['title']) ? $vehicle['title'] : 'Untitled Vehicle';
    $content = !empty($vehicle['description']) ? $vehicle['description'] : '';

    $post_data = array(
        'post_type'    => 'listings',
        'post_title'   => sanitize_text_field($title),
        'post_content' => wp_kses_post($content),
        'post_status'  => 'publish',
    );

    if ($existing_id) {
        $post_data['ID'] = $existing_id;
        wp_update_post($post_data);
        $post_id = $existing_id;
        $action = 'updated';
    } else {
        $post_id = wp_insert_post($post_data);
        if (is_wp_error($post_id)) return 'skipped';
        $action = 'created';
    }

    // Set Motors plugin meta fields
    if (!empty($vehicle['price'])) {
        $price = preg_replace('/[^0-9.]/', '', $vehicle['price']);
        update_post_meta($post_id, 'price', $price);
        update_post_meta($post_id, 'stm_genuine_price', $price);
    }
    if (!empty($vehicle['year'])) {
        update_post_meta($post_id, 'ca-year', sanitize_text_field($vehicle['year']));
    }
    if (!empty($vehicle['mileage'])) {
        $mileage = preg_replace('/[^0-9]/', '', $vehicle['mileage']);
        update_post_meta($post_id, 'mileage', $mileage);
    }
    if (!empty($vehicle['vin'])) {
        update_post_meta($post_id, 'vin_number', sanitize_text_field($vehicle['vin']));
    }
    if (!empty($vehicle['stock'])) {
        update_post_meta($post_id, 'stock_number', sanitize_text_field($vehicle['stock']));
    }
    if (!empty($vehicle['city_mpg'])) {
        update_post_meta($post_id, 'city_mpg', sanitize_text_field($vehicle['city_mpg']));
    }
    if (!empty($vehicle['hwy_mpg'])) {
        update_post_meta($post_id, 'highway_mpg', sanitize_text_field($vehicle['hwy_mpg']));
    }

    // Set taxonomy-based fields (Motors uses custom taxonomies)
    $tax_fields = array(
        'make'         => 'make',
        'model'        => 'serie',
        'body'         => 'body',
        'engine'       => 'engine',
        'transmission' => 'transmission',
        'drive'        => 'drive',
        'fuel'         => 'fuel',
        'ext_color'    => 'exterior-color',
        'condition'    => 'condition',
        'cab_type'     => 'cab-type',
        'bed_length'   => 'bed-length',
    );

    foreach ($tax_fields as $vehicle_key => $meta_key) {
        if (!empty($vehicle[$vehicle_key])) {
            $value = sanitize_text_field($vehicle[$vehicle_key]);
            update_post_meta($post_id, $meta_key, $value);

            // Also set as taxonomy term if taxonomy exists
            // Motors plugin uses bare taxonomy names (make, serie, body, etc.)
            $tax_name = $meta_key;
            if (taxonomy_exists($tax_name)) {
                // Create term if it doesn't exist
                $term = term_exists($value, $tax_name);
                if (!$term) {
                    $term = wp_insert_term($value, $tax_name);
                }
                if (!is_wp_error($term)) {
                    $term_id = is_array($term) ? $term['term_id'] : $term;
                    wp_set_object_terms($post_id, intval($term_id), $tax_name);
                }
            }
        }
    }

    // Track which dealer this listing belongs to
    update_post_meta($post_id, '_dm_dealer_id', $dealer['id']);
    update_post_meta($post_id, '_dm_dealer_name', $dealer['name']);
    update_post_meta($post_id, '_dm_last_sync', current_time('mysql'));

    // Handle images
    if (!empty($vehicle['images'])) {
        dm_import_vehicle_images($post_id, $vehicle['images']);
    }

    // Set the listing author
    update_post_meta($post_id, 'stm_car_user', get_current_user_id());

    return $action;
}

// =========================
// 7. IMAGE IMPORTER
// =========================
function dm_import_vehicle_images($post_id, $images_data) {
    require_once(ABSPATH . 'wp-admin/includes/media.php');
    require_once(ABSPATH . 'wp-admin/includes/file.php');
    require_once(ABSPATH . 'wp-admin/includes/image.php');

    // Parse image URLs (can be comma-separated, pipe-separated, or space-separated)
    if (is_string($images_data)) {
        $urls = preg_split('/[,|;\s]+/', $images_data);
    } elseif (is_array($images_data)) {
        $urls = $images_data;
    } else {
        return;
    }

    $urls = array_filter(array_map('trim', $urls));
    if (empty($urls)) return;

    // Check if images already imported (by checking existing attachments)
    $existing = get_post_meta($post_id, '_dm_imported_images', true);
    $existing_hash = md5(implode(',', $urls));
    if ($existing === $existing_hash) return; // Same images, skip

    $gallery_ids = array();
    $first = true;

    foreach (array_slice($urls, 0, 20) as $url) { // Max 20 images per vehicle
        $url = esc_url_raw($url);
        if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) continue;

        // Download and attach
        $tmp = download_url($url, 30);
        if (is_wp_error($tmp)) continue;

        $filename = basename(parse_url($url, PHP_URL_PATH));
        if (empty($filename) || $filename === '/') {
            $filename = 'vehicle-' . $post_id . '-' . count($gallery_ids) . '.jpg';
        }

        $file_array = array(
            'name'     => sanitize_file_name($filename),
            'tmp_name' => $tmp,
        );

        $attach_id = media_handle_sideload($file_array, $post_id);
        if (is_wp_error($attach_id)) {
            @unlink($tmp);
            continue;
        }

        $gallery_ids[] = $attach_id;

        // Set first image as featured image
        if ($first) {
            set_post_thumbnail($post_id, $attach_id);
            $first = false;
        }
    }

    // Store gallery IDs for Motors plugin
    if (!empty($gallery_ids)) {
        update_post_meta($post_id, 'gallery', implode(',', $gallery_ids));
        update_post_meta($post_id, '_dm_imported_images', $existing_hash);
    }
}

// =========================
// 8. STALE LISTING HANDLER
// =========================
function dm_handle_stale_listings($dealer_id, $synced_vins, $synced_stocks, $action) {
    // Find all listings from this dealer
    $dealer_listings = get_posts(array(
        'post_type'   => 'listings',
        'meta_key'    => '_dm_dealer_id',
        'meta_value'  => $dealer_id,
        'post_status' => 'publish',
        'numberposts' => -1,
        'fields'      => 'ids',
    ));

    $stale_count = 0;
    foreach ($dealer_listings as $listing_id) {
        $vin = get_post_meta($listing_id, 'vin_number', true);
        $stock = get_post_meta($listing_id, 'stock_number', true);

        // Check if this listing is still in the feed
        $in_feed = false;
        if (!empty($vin) && in_array($vin, $synced_vins)) $in_feed = true;
        if (!empty($stock) && in_array($stock, $synced_stocks)) $in_feed = true;

        if (!$in_feed) {
            $new_status = ($action === 'trash') ? 'trash' : 'draft';
            wp_update_post(array('ID' => $listing_id, 'post_status' => $new_status));
            $stale_count++;
        }
    }

    return $stale_count;
}

// =========================
// 9. WP CRON SCHEDULING
// =========================
function dm_schedule_feed_sync() {
    $timestamp = wp_next_scheduled('dm_feed_sync_cron');
    if ($timestamp) wp_unschedule_event($timestamp, 'dm_feed_sync_cron');

    $interval = get_option('dm_feed_sync_interval', 'twicedaily');
    if ($interval !== 'disabled') {
        wp_schedule_event(time() + 300, $interval, 'dm_feed_sync_cron');
    }
}

add_action('dm_feed_sync_cron', function() {
    dm_log('=== AUTO-SYNC STARTED ===');
    dm_sync_all_dealers();
    dm_log('=== AUTO-SYNC COMPLETE ===');
});

// Schedule on first run if not already scheduled
if (!wp_next_scheduled('dm_feed_sync_cron')) {
    $interval = get_option('dm_feed_sync_interval', 'twicedaily');
    if ($interval !== 'disabled') {
        wp_schedule_event(time() + 300, $interval, 'dm_feed_sync_cron');
    }
}

// =========================
// 10. LOGGING
// =========================
function dm_log($message) {
    $log = get_option('dm_feed_sync_log', array());
    $log[] = '[' . current_time('Y-m-d H:i:s') . '] ' . $message;
    // Keep last 200 entries
    if (count($log) > 200) $log = array_slice($log, -200);
    update_option('dm_feed_sync_log', $log);
}


// ============================================
// DIESEL MARKETPLACE: Custom Single Listing Template Override
// ============================================
// PREMIUM DARK THEME: Use Motors component partials with custom dark styling
add_filter('template_include', function($template) {
    if (is_singular('listings')) {
        $custom = get_stylesheet_directory() . '/single-listings.php';
        if (file_exists($custom)) {
            return $custom;
        }
    }
    return $template;
}, 9999);


// ============================================================
// DM-OPTIMIZATIONS: Performance & SEO
// ============================================================

// Override Cloudways noindex header
add_action('send_headers', function() {
    header('X-Robots-Tag: index, follow', true);
}, 999);

// Remove unnecessary assets from frontend
add_action('wp_enqueue_scripts', function() {
    if (!is_admin()) {
        wp_deregister_script('jquery-migrate');
    }
    if (is_front_page()) {
        wp_dequeue_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
        wp_dequeue_style('wc-blocks-style');
        wp_dequeue_style('global-styles');
    }
}, 999);

// Add defer to non-critical JS
add_filter('script_loader_tag', function($tag, $handle) {
    $no_defer = array('jquery-core', 'jquery', 'wp-polyfill');
    if (is_admin() || in_array($handle, $no_defer)) return $tag;
    if (strpos($tag, 'defer') !== false || strpos($tag, 'async') !== false) return $tag;
    return str_replace(' src=', ' defer src=', $tag);
}, 10, 2);

// Preload critical resources
add_action('wp_head', function() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}, 1);

// Add image lazy loading
add_filter('wp_get_attachment_image_attributes', function($attr) {
    if (!isset($attr['loading'])) $attr['loading'] = 'lazy';
    return $attr;
});

// Disable emojis
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Remove head junk
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('wp_head', 'rest_output_link_wp_head');
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_head', 'wp_oembed_add_host_js');


// ============================================================
// DM-HOMEPAGE-BYPASS: Serve homepage HTML directly, bypassing Elementor
// ============================================================
add_action('template_redirect', function() {
    if (!is_page(29)) return;
    
    $elementor_data = get_post_meta(29, '_elementor_data', true);
    if (!$elementor_data) return;
    
    if (is_string($elementor_data)) {
        $data = json_decode($elementor_data, true);
    } else {
        $data = $elementor_data;
    }
    
    if (!isset($data[0]['elements'][0]['settings']['html'])) return;
    
    $html = $data[0]['elements'][0]['settings']['html'];
    
    echo '<!DOCTYPE html>';
    echo '<html ' . get_language_attributes() . '>';
    echo '<head>';
    echo '<meta charset="' . get_bloginfo('charset') . '">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">';
    wp_head();
    echo '</head>';
    echo '<body class="' . implode(' ', get_body_class()) . '">';
    wp_body_open();
    echo $html;
    wp_footer();
    echo '</body>';
    echo '</html>';
    exit;
}, 1);
