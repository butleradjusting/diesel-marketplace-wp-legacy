<?php
add_action( 'wp_ajax_wpcfto_save_settings', 'mvl_pro_save_settings', 9, 1 );

function mvl_pro_save_settings() {
	check_ajax_referer( 'wpcfto_save_settings', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		die;
	}

	if ( empty( $_REQUEST['name'] ) ) {
		die;
	}

	$request_body = file_get_contents( 'php://input' );
	if ( ! empty( $request_body ) ) {
		$request_body = json_decode( $request_body, true );

		if ( ! empty( $request_body['search_settings']['fields']['inventory_skin'] ) ) {
			$selected_skin = $request_body['search_settings']['fields']['inventory_skin']['value'];

			if ( ! get_option( 'mvl_inventory_skin_page', false ) && 'default' !== $selected_skin ) {
				$old_page_id = apply_filters( 'motors_vl_get_nuxy_mod', '', 'listing_archive' );

				if ( empty( $old_page_id ) || ! empty( get_post_meta( $old_page_id, '_elementor_data', true ) ) || get_post_meta( $old_page_id, '_wpb_vc_js_status', true ) ) {
					if ( $old_page_id ) {
						wp_update_post(
							array(
								'ID'        => $old_page_id,
								'post_name' => 'inventory-old',
							)
						);
					}

					$new_page_id = wp_insert_post(
						array(
							'post_author'  => 1,
							'post_title'   => ucwords( 'Inventory' ),
							'post_content' => '[motors_listing_inventory]',
							'post_status'  => 'publish',
							'post_type'    => 'page',
							'post_name'    => 'inventory',
						)
					);

					$settings_name               = \MotorsVehiclesListing\Plugin\MVL_Const::MVL_PLUGIN_OPT_NAME;
					$settings                    = get_option( $settings_name, array() );
					$settings['listing_archive'] = $new_page_id;

					update_option( $settings_name, $settings );
					update_option( 'mvl_inventory_skin_page', $new_page_id );

					if ( $old_page_id && $new_page_id ) {
						$menu_items = get_posts(
							array(
								'post_type'    => 'nav_menu_item',
								'numberposts'  => -1,
								'meta_key'     => '_menu_item_object_id',
								'meta_value'   => $old_page_id,
								'meta_compare' => '=',
							)
						);

						foreach ( $menu_items as $menu_item ) {
							update_post_meta( $menu_item->ID, '_menu_item_object_id', $new_page_id );
						}
					}
				}
			}
		}
	}
}
