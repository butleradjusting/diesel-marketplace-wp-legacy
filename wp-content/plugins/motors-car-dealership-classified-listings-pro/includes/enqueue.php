<?php
function motors_vl_pro_enqueue() {

	wp_enqueue_style( 'mvl-base', STM_LISTINGS_PRO_URL . '/assets/css/base.css', null, STM_LISTINGS_PRO_V, 'all' );
	wp_enqueue_script( 'mvl-base', STM_LISTINGS_PRO_URL . '/assets/js/base.js', array( 'jquery' ), STM_LISTINGS_PRO_V, true );

	wp_localize_script(
		'mvl-base',
		'motors_vl_config',
		array(
			'enable_friendly_urls' => apply_filters( 'motors_vl_get_nuxy_mod', false, 'friendly_url' ),
		)
	);

	$selected_inventory_skin = apply_filters( 'motors_vl_get_nuxy_mod', 'default', 'inventory_skin' );
	if ( 'default' !== $selected_inventory_skin ) {
		if ( file_exists( STM_LISTINGS_PRO_PATH . '/assets/css/inventory/' . $selected_inventory_skin . '.css' ) ) {
			wp_register_style( $selected_inventory_skin, STM_LISTINGS_PRO_URL . '/assets/css/inventory/' . $selected_inventory_skin . '.css', null, STM_LISTINGS_PRO_V, 'all' );
		}

		if ( file_exists( STM_LISTINGS_PRO_PATH . '/assets/js/inventory/' . $selected_inventory_skin . '.js' ) ) {
			wp_register_script( $selected_inventory_skin, STM_LISTINGS_PRO_URL . '/assets/js/inventory/' . $selected_inventory_skin . '.js', array( 'jquery' ), STM_LISTINGS_PRO_V, true );
		}
	}

	$user = wp_get_current_user();

	if ( ! is_null( $user ) && in_array( 'stm_dealer', $user->roles, true ) ) {
		wp_enqueue_style( 'mvl-dealer-private', STM_LISTINGS_PRO_URL . '/assets/css/dealer-private-settings.css', null, STM_LISTINGS_PRO_V, 'all' );
	}

	wp_register_script( 'google-maps-api', 'https://maps.googleapis.com/maps/api/js?key=' . apply_filters( 'motors_vl_get_nuxy_mod', false, 'google_api_key' ), array(), STM_LISTINGS_PRO_V, true );
	wp_register_script( 'mvl-single-listing-location', STM_LISTINGS_PRO_URL . '/assets/js/single-listing/location.js', array( 'jquery' ), STM_LISTINGS_PRO_V, true );

	// Register Google reCAPTCHA script (will be enqueued conditionally in forms).
	wp_register_script( 'google-recaptcha', 'https://www.google.com/recaptcha/api.js', array(), STM_LISTINGS_PRO_V, false );

	$listing_types = (array) apply_filters( 'stm_get_multilisting_types', array( 'listings' ) );
	if ( is_single() && in_array( get_post_type(), $listing_types, true ) && 'motors' === apply_filters( 'motors_vl_get_nuxy_mod', false, 'listing_template_type' ) ) {
		wp_enqueue_style( 'mvl-single-listing-css', STM_LISTINGS_PRO_URL . '/assets/css/single-listing/single-listing.css', array(), STM_LISTINGS_PRO_V );
	}

	$skins = array(
		'skin_1',
		'skin_2',
		'skin_3',
		'skin_4',
	);

	foreach ( $skins as $skin ) {
		foreach ( array( 'grid', 'list' ) as $skin_type ) {
			if ( file_exists( STM_LISTINGS_PRO_PATH . '/assets/css/listing-card/' . $skin_type . '/' . $skin . '.css' ) ) {
				wp_register_style( 'motors-listing-' . $skin_type . '-' . $skin, STM_LISTINGS_PRO_URL . '/assets/css/listing-card/' . $skin_type . '/' . $skin . '.css', null, STM_LISTINGS_PRO_V, 'all' );

				if ( class_exists( '\Elementor\Plugin' ) && ( ( \Elementor\Plugin::$instance->editor->is_edit_mode() || \Elementor\Plugin::$instance->preview->is_preview_mode() ) ) ) {
					wp_enqueue_style( 'motors-listing-' . $skin_type . '-' . $skin );
				}
			}
		}
	}

	wp_register_style( 'motors-listing-card-action-buttons_grid', '/assets/css/listing-card/grid/actions-buttons.css', null, STM_LISTINGS_PRO_V, 'all' );
	wp_register_style( 'motors-listing-card-action-buttons_list', '/assets/css/listing-card/list/actions-buttons.css', null, STM_LISTINGS_PRO_V, 'all' );
	wp_register_style( 'motors-listing-card-action-buttons-popup', '/assets/css/listing-card/actions-popup.css', null, STM_LISTINGS_PRO_V, 'all' );
	wp_register_style( 'motors-listing-card-special_label', '/assets/css/listing-card/special-label.css', null, STM_LISTINGS_PRO_V, 'all' );
	wp_register_style( 'motors-listing-card-certificates', '/assets/css/listing-card/certificates.css', null, STM_LISTINGS_PRO_V, 'all' );
	wp_register_style( 'motors-listing-card-label', '/assets/css/listing-card/label.css', null, STM_LISTINGS_PRO_V, 'all' );
}

add_action( 'wp_enqueue_scripts', 'motors_vl_pro_enqueue', 100 );

function motors_vl_pro_enqueue_admin() {
	wp_enqueue_script( 'mvl-base-admin', STM_LISTINGS_PRO_URL . '/assets/js/admin/admin-base.js', array( 'jquery' ), STM_LISTINGS_PRO_V, true );

	wp_localize_script(
		'mvl-base-admin',
		'motors_vl_admin_config',
		array(
			'mvl_pro_install_base' => wp_create_nonce( 'mvl_pro_install_base' ),
		)
	);
}

add_action( 'admin_enqueue_scripts', 'motors_vl_pro_enqueue_admin' );

if ( ! function_exists( 'mvl_pro_enqueue_header_scripts_styles' ) ) {
	function mvl_pro_enqueue_header_scripts_styles( $file_name, $path = '' ) {
		if ( empty( $path ) ) {
			if ( is_array( $file_name ) ) {
				foreach ( $file_name as $id ) {
					if ( ! wp_style_is( $id, 'enqueued' ) ) {
						wp_enqueue_style( $id );
					}

					if ( ! wp_script_is( $id, 'enqueued' ) ) {
						wp_enqueue_script( $id );
					}
				}
			} else {
				if ( ! wp_style_is( $file_name, 'enqueued' ) ) {
					wp_enqueue_style( $file_name );
				}

				if ( ! wp_script_is( $file_name, 'enqueued' ) ) {
					wp_enqueue_script( $file_name );
				}
			}

			return;
		}

		if ( is_array( $file_name ) ) {
			foreach ( $file_name as $id ) {
				$css_file = STM_LISTINGS_PRO_PATH . '/assets/css/' . $path . '/' . $id . '.css';
				$js_file  = STM_LISTINGS_PRO_PATH . '/assets/js/' . $path . '/' . $id . '.js';

				if ( ! wp_style_is( $id, 'enqueued' ) && file_exists( $css_file ) ) {
					wp_enqueue_style( $id, STM_LISTINGS_PRO_URL . '/assets/css/' . $path . '/' . $id . '.css', null, STM_LISTINGS_PRO_V, 'all' );
				}

				if ( ! wp_script_is( $id, 'enqueued' ) && file_exists( $js_file ) ) {
					wp_enqueue_script( $id, STM_LISTINGS_PRO_URL . '/assets/js/' . $path . '/' . $id . '.js', array( 'jquery' ), STM_LISTINGS_PRO_V, true );
				}
			}
		} else {
			$css_file = STM_LISTINGS_PRO_PATH . '/assets/css/' . $path . '/' . $file_name . '.css';
			$js_file  = STM_LISTINGS_PRO_PATH . '/assets/js/' . $path . '/' . $file_name . '.js';

			if ( ! wp_style_is( $file_name, 'enqueued' ) && file_exists( $css_file ) ) {
				wp_enqueue_style( $file_name, STM_LISTINGS_PRO_URL . '/assets/css/' . $path . '/' . $file_name . '.css', null, STM_LISTINGS_PRO_V, 'all' );
			}

			if ( ! wp_script_is( $file_name, 'enqueued' ) && file_exists( $js_file ) ) {
				wp_enqueue_script( $file_name, STM_LISTINGS_PRO_URL . '/assets/js/' . $path . '/' . $file_name . '.js', array( 'jquery' ), STM_LISTINGS_PRO_V, true );
			}
		}
	}
}

if ( ! function_exists( 'motors_vl_enqueue_assets' ) ) {
	function motors_vl_enqueue_assets( $files ) {
		if ( ! is_array( $files ) || empty( $files ) ) {
			return;
		}

		foreach ( $files as $file ) {
			if ( strpos( $file, '.css' ) !== false ) {
				wp_enqueue_style(
					$file,
					STM_LISTINGS_PRO_URL . '/assets/css/' . $file,
					array(),
					STM_LISTINGS_PRO_V,
					'all'
				);
			} elseif ( strpos( $file, '.js' ) !== false ) {
				wp_enqueue_script(
					$file,
					STM_LISTINGS_PRO_URL . '/assets/js/' . $file,
					array( 'jquery' ),
					STM_LISTINGS_PRO_V,
					true
				);
			}
		}
	}
}
