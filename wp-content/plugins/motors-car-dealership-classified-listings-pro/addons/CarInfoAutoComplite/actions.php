<?php
/**
 * Car Info Auto Complete Actions.
 *
 * @package Motors_Car_Dealership_Classified_Listings_Pro
 */

use Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\YMMASearchProvider;
use Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\VinSearchProvider;

add_action( 'wp_enqueue_scripts', 'car_info_auto_complete_enqueue_scripts' );
add_action( 'admin_enqueue_scripts', 'car_info_auto_complete_enqueue_scripts' );

/**
 * Enqueue scripts and styles for Car Info Auto Complete addon.
 *
 * @return void
 */
function car_info_auto_complete_enqueue_scripts() {
	if ( apply_filters( 'mvl_is_addon_enabled', false, 'car_info_auto_complete' ) ) {
		wp_enqueue_style(
			'car-info-auto-complete',
			CAR_INFO_AUTO_COMPLETE_URL . 'assets/css/car-info-auto-complete.css',
			array(),
			'1.0.0'
		);
		wp_enqueue_style(
			'car-info-auto-complete-add-car-modal',
			CAR_INFO_AUTO_COMPLETE_URL . 'assets/css/add-car-modal.css',
			array(),
			'1.0.0'
		);
		wp_enqueue_style(
			'mvl-tooltip',
			STM_LISTINGS_URL . '/assets/css/tooltip.css',
			array(),
			'1.0.0'
		);
		wp_enqueue_script(
			'mvl_tooltip',
			STM_LISTINGS_URL . '/assets/js/listing-manager/libs/tooltip.js',
			array( 'jquery' ),
			'1.0.0',
			true
		);
		wp_enqueue_script(
			'car-info-auto-complete',
			CAR_INFO_AUTO_COMPLETE_URL . 'assets/js/car-info-auto-complete.js',
			array( 'jquery' ),
			'1.0.0',
			true
		);

		wp_localize_script(
			'car-info-auto-complete',
			'car_info_auto_complete_vars',
			array(
				'ajaxurl'        => admin_url( 'admin-ajax.php' ),
				'nonce'          => wp_create_nonce( 'mvl_listing_manager' ),
				'select_colors'  => __( 'Select Colors', 'motors-car-dealership-classified-listings-pro' ),
				'back_to_trims'  => __( 'Back to Trims', 'motors-car-dealership-classified-listings-pro' ),
				'exterior_color' => __( 'Exterior Color', 'motors-car-dealership-classified-listings-pro' ),
				'interior_color' => __( 'Interior Color', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}
}

add_action( 'wp_ajax_car_info_auto_complete_modal_content', 'car_info_auto_complete_modal_content' );
add_action( 'wp_ajax_nopriv_car_info_auto_complete_modal_content', 'car_info_auto_complete_modal_content' );

add_action( 'wp_ajax_get_ymma_makes', 'get_ymma_makes_ajax' );
add_action( 'wp_ajax_nopriv_get_ymma_makes', 'get_ymma_makes_ajax' );

add_action( 'wp_ajax_get_ymma_models', 'get_ymma_models_ajax' );
add_action( 'wp_ajax_nopriv_get_ymma_models', 'get_ymma_models_ajax' );

add_action( 'wp_ajax_get_ymma_years', 'get_ymma_years_ajax' );
add_action( 'wp_ajax_nopriv_get_ymma_years', 'get_ymma_years_ajax' );

add_action( 'wp_ajax_get_ymma_vehicle', 'get_ymma_vehicle_ajax' );
add_action( 'wp_ajax_nopriv_get_ymma_vehicle', 'get_ymma_vehicle_ajax' );

add_action( 'wp_ajax_get_vin_search_auto_complete_vehicle', 'get_vin_search_auto_complete_vehicle_ajax' );
add_action( 'wp_ajax_nopriv_get_vin_search_auto_complete_vehicle', 'get_vin_search_auto_complete_vehicle_ajax' );

add_action( 'wp_ajax_get_vin_provider_fields', 'get_vin_provider_fields_ajax' );
add_action( 'wp_ajax_nopriv_get_vin_provider_fields', 'get_vin_provider_fields_ajax' );

add_action( 'wp_ajax_apply_fields_to_listing', 'apply_fields_to_listing' );
add_action( 'wp_ajax_nopriv_apply_fields_to_listing', 'apply_fields_to_listing' );

add_action( 'wp_ajax_update_options_fields_after_terms', 'update_options_fields_after_terms' );
add_action( 'wp_ajax_nopriv_update_options_fields_after_terms', 'update_options_fields_after_terms' );

add_action( 'wp_ajax_get_ymma_vehicle_by_trim_id', 'get_ymma_vehicle_by_trim_id' );
add_action( 'wp_ajax_nopriv_get_ymma_vehicle_by_trim_id', 'get_ymma_vehicle_by_trim_id' );

add_action( 'wp_ajax_apply_fields_to_add_car_form', 'apply_fields_to_listing' );
add_action( 'wp_ajax_nopriv_apply_fields_to_add_car_form', 'apply_fields_to_listing' );

/**
 * AJAX handler for returning modal content for Car Info Auto Complete.
 *
 * @return void
 */
function car_info_auto_complete_modal_content() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mvl_listing_manager' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid nonce.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	if ( isset( $_POST['listing_id'] ) ) {
		$listing_id = $_POST['listing_id'];
	} else {
		$listing_id = apply_filters( 'mvl_listing_manager_item_id', 0 );
	}

	$title   = __( 'Car Details Autocomplete', 'motors-car-dealership-classified-listings-pro' );
	$buttons = array(
		'save'           => array(
			'text'  => __( 'Apply & Fill', 'motors-car-dealership-classified-listings-pro' ),
			'icon'  => '',
			'class' => 'mvl-listing-manager-modal-btn mvl-primary-btn disabled',
		),
		'mvl-cancel-btn' => array(
			'text'      => __( 'Cancel', 'motors-car-dealership-classified-listings-pro' ),
			'icon'      => '',
			'class'     => 'mvl-listing-manager-modal-btn mvl-secondary-btn',
			'data_attr' => array(
				'confirmation-title'           => __( 'Are you sure you want to cancel?', 'motors-car-dealership-classified-listings-pro' ),
				'confirmation-message'         => __( 'This action cannot be undone.', 'motors-car-dealership-classified-listings-pro' ),
				'confirmation-accept'          => __( 'Cancel', 'motors-car-dealership-classified-listings-pro' ),
				'confirmation-cancel'          => __( 'Discard', 'motors-car-dealership-classified-listings-pro' ),
				'confirmation-delete-btn-icon' => '',
				'confirmation-slug'            => $listing_id,
			),
		),
	);

	ob_start();
	do_action(
		'stm_listings_load_template',
		'listing-manager/parts/modal',
		array(
			'title'      => $title,
			'modal_name' => 'car-info-auto-complete',
			'template'   => 'addons/CarInfoAutoComplite/listing-manager-modal',
			'option'     => '',
			'buttons'    => $buttons,
			'listing_id' => $listing_id,
		)
	);

	$html = ob_get_clean();

	wp_send_json_success(
		array(
			'html' => $html,
		)
	);
}

/**
 * AJAX handler for getting makes from provider.
 *
 * @return void
 */
function get_ymma_makes_ajax() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mvl_listing_manager' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid nonce.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$makes = YMMASearchProvider::get_makes_from_provider();

	if ( false === $makes ) {
		wp_send_json_error(
			array(
				'message' => __( 'Failed to get makes from provider.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	wp_send_json_success(
		array(
			'makes' => $makes,
		)
	);
}

/**
 * AJAX handler for getting models from provider.
 *
 * @return void
 */
function get_ymma_models_ajax() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mvl_listing_manager' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid nonce.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	if ( ! isset( $_POST['make'] ) || empty( $_POST['make'] ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Make is required.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$make   = sanitize_text_field( $_POST['make'] );
	$models = YMMASearchProvider::get_models_from_provider( $make );

	if ( false === $models ) {
		wp_send_json_error(
			array(
				'message' => __( 'Failed to get models from provider.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	wp_send_json_success(
		array(
			'models' => $models,
		)
	);
}

/**
 * AJAX handler for getting years from provider.
 *
 * @return void
 */
function get_ymma_years_ajax() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mvl_listing_manager' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid nonce.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	if ( ! isset( $_POST['make'] ) || empty( $_POST['make'] ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Make is required.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	if ( ! isset( $_POST['model'] ) || empty( $_POST['model'] ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Model is required.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$make  = sanitize_text_field( $_POST['make'] );
	$model = sanitize_text_field( $_POST['model'] );
	$years = YMMASearchProvider::get_years_from_provider( $make, $model );

	if ( false === $years ) {
		wp_send_json_error(
			array(
				'message' => __( 'Failed to get years from provider.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	wp_send_json_success(
		array(
			'years' => array_map( 'intval', $years ),
		)
	);
}

/**
 * AJAX handler for getting vehicle data from provider.
 *
 * @return void
 */
function get_ymma_vehicle_ajax() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mvl_listing_manager' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid nonce.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	if ( ! isset( $_POST['make'] ) || empty( $_POST['make'] ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Make is required.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	if ( ! isset( $_POST['model'] ) || empty( $_POST['model'] ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Model is required.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	if ( ! isset( $_POST['year'] ) || empty( $_POST['year'] ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Year is required.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$make    = sanitize_text_field( $_POST['make'] );
	$model   = sanitize_text_field( $_POST['model'] );
	$year    = intval( $_POST['year'] );
	$year    = (string) $year;
	$vehicle = YMMASearchProvider::get_vehicle_by_ymm_from_provider( $make, $model, $year );

	if ( false === $vehicle ) {
		wp_send_json_error(
			array(
				'message' => __( 'Failed to get vehicle data from provider.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	wp_send_json_success(
		array(
			'vehicle' => $vehicle,
		)
	);
}

function get_ymma_vehicle_by_trim_id() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mvl_listing_manager' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid nonce.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	if ( ! isset( $_POST['trim_id'] ) || empty( $_POST['trim_id'] ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Trim ID is required.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$trim_id  = intval( $_POST['trim_id'] );
	$provider = YMMASearchProvider::get_current_provider();
	if ( $provider && method_exists( $provider, 'get_provider_slug' ) && 'carapi' === $provider->get_provider_slug() && $trim_id > 0 && method_exists( $provider, 'get_full_data_by_trim' ) ) {
		$full = $provider->get_full_data_by_trim( $trim_id );
	}

	if ( false === $full ) {
		wp_send_json_error(
			array(
				'message' => __( 'Failed to get vehicle data from provider.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	wp_send_json_success(
		array(
			'vehicle' => $full,
		)
	);
}

/**
 * AJAX handler for getting vehicle data by VIN from provider.
 *
 * @return void
 */
function get_vin_search_auto_complete_vehicle_ajax() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mvl_listing_manager' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid nonce.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	if ( ! isset( $_POST['vin'] ) || empty( $_POST['vin'] ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'VIN is required.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$vin = sanitize_text_field( $_POST['vin'] );

	$vehicle = VinSearchProvider::get_vehicle_by_vin_from_provider( $vin );

	if ( false === $vehicle ) {
		wp_send_json_error(
			array(
				'message' => __( 'Failed to get vehicle data from provider.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	wp_send_json_success(
		array(
			'vehicle' => $vehicle,
		)
	);
}

/**
 * AJAX handler for getting VIN provider fields.
 *
 * @return void
 */
function get_vin_provider_fields_ajax() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mvl_listing_manager' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid nonce.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$provider = VinSearchProvider::get_current_provider();

	if ( ! $provider ) {
		wp_send_json_error(
			array(
				'message' => __( 'No VIN provider available.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$fields        = $provider->get_all_fields();
	$provider_name = $provider->get_provider_name();

	if ( ! $fields ) {
		wp_send_json_error(
			array(
				'message' => __( 'Failed to get provider fields.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$display_fields = array_slice( $fields, 0, 5, true );

	wp_send_json_success(
		array(
			'fields'        => $display_fields,
			'provider_name' => $provider_name,
		)
	);
}

/**
 * AJAX handler for applying fields to listing.
 *
 * @return void
 */
function apply_fields_to_listing() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mvl_listing_manager' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid nonce.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	if ( ! isset( $_POST['vehicle_data'] ) || empty( $_POST['vehicle_data'] ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Vehicle data is required.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$vehicle_data = $_POST['vehicle_data'];
	$data_type    = isset( $_POST['data_type'] ) ? sanitize_text_field( $_POST['data_type'] ) : 'ymmt';

	if ( 'vin' === $data_type ) {
		$fields_map       = apply_filters( 'get_vin_search_fields_map', '' );
		$default_meta_map = apply_filters( 'get_default_meta_fields_map_vin', array() );
	} else {
		$fields_map       = apply_filters( 'get_ymmt_fields_map', '' );
		$default_meta_map = apply_filters( 'get_default_meta_fields_map_ymmt', array() );
	}

	$listing_options = get_option( 'stm_vehicle_listing_options', array() );

	// Check if we have either fields_map or default_meta_map
	if ( empty( $fields_map ) && empty( $default_meta_map ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'No field mapping found.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$applied_fields = array();
	$created_terms  = array();
	$applied_meta   = array();

	// Process fields from fields_map
	foreach ( $fields_map as $provider_field => $listing_field ) {
		if ( ! isset( $vehicle_data[ $provider_field ] ) || empty( $vehicle_data[ $provider_field ] ) ) {
			continue;
		}

		$provider_value = sanitize_text_field( $vehicle_data[ $provider_field ] );

		$field_option = null;
		foreach ( $listing_options as $option ) {
			if ( isset( $option['slug'] ) && $option['slug'] === $listing_field ) {
				$field_option = $option;
				break;
			}
		}

		if ( ! $field_option ) {
			if ( isset( $default_meta_map[ $provider_field ] ) ) {
				$meta_key                  = sanitize_key( $default_meta_map[ $provider_field ] );
				$applied_meta[ $meta_key ] = $provider_value;
			}
			continue;
		}

		// Check if field is price type
		if ( isset( $field_option['field_type'] ) && 'price' === $field_option['field_type'] ) {
			if ( is_numeric( $provider_value ) ) {
				$applied_fields[ $listing_field ] = array(
					'type'  => 'price',
					'value' => $provider_value,
				);
			}
		} elseif ( isset( $field_option['numeric'] ) && $field_option['numeric'] ) {
			if ( is_numeric( $provider_value ) ) {
				$applied_fields[ $listing_field ] = array(
					'type'  => 'numeric',
					'value' => $provider_value,
				);
			}
		} else {
			$taxonomy      = $listing_field;
			$existing_term = get_term_by( 'name', $provider_value, $taxonomy );

			// Handle color fields with RGB values for CarAPI provider
			$color_hex = '';
			if ( isset( $vehicle_data['provider_id'] ) && 'carapi' === $vehicle_data['provider_id'] ) {
				$rgb_field = $provider_field . '_rgb';
				if ( isset( $vehicle_data[ $rgb_field ] ) && ! empty( $vehicle_data[ $rgb_field ] ) ) {
					$color_rgb = sanitize_text_field( $vehicle_data[ $rgb_field ] );
					$color_hex = rgb_to_hex( $color_rgb );
				}
			}

			if ( $existing_term && ! is_wp_error( $existing_term ) ) {
				// Update existing term with HEX value if available and not set
				if ( ! empty( $color_hex ) && ! get_term_meta( $existing_term->term_id, '_category_color', true ) ) {
					update_term_meta( $existing_term->term_id, '_category_color', $color_hex );
				}

				$applied_fields[ $listing_field ] = array(
					'type'      => 'term',
					'value'     => $existing_term->slug,
					'term_id'   => $existing_term->term_id,
					'term_name' => $existing_term->name,
					'is_new'    => false,
				);
			} else {
				$new_term = wp_insert_term( $provider_value, $taxonomy );

				if ( ! is_wp_error( $new_term ) ) {
					// Add HEX meta to the new term if available
					if ( ! empty( $color_hex ) ) {
						update_term_meta( $new_term['term_id'], '_category_color', $color_hex );
					}

					clean_term_cache( $new_term['term_id'], $taxonomy );
					wp_cache_delete( 'terms', $taxonomy );
					$created_term = get_term( $new_term['term_id'], $taxonomy );

					if ( $created_term && ! is_wp_error( $created_term ) ) {
						$applied_fields[ $listing_field ] = array(
							'type'      => 'term',
							'value'     => $created_term->slug,
							'term_id'   => $created_term->term_id,
							'term_name' => $created_term->name,
							'is_new'    => true,
						);
						$created_terms[]                  = array(
							'field'     => $listing_field,
							'term_name' => $created_term->name,
							'term_slug' => $created_term->slug,
							'term_id'   => $created_term->term_id,
						);
					}
				}
			}
		}
	}

	// Process fields from default_meta_map (e.g. city_mpg, highway_mpg)
	foreach ( $default_meta_map as $provider_field => $meta_key ) {
		if ( ! isset( $vehicle_data[ $provider_field ] ) || empty( $vehicle_data[ $provider_field ] ) ) {
			continue;
		}

		$provider_value            = sanitize_text_field( $vehicle_data[ $provider_field ] );
		$meta_key                  = sanitize_key( $meta_key );
		$applied_meta[ $meta_key ] = $provider_value;
	}

	// Process color fields through mapping like other fields
	// Colors will be handled by the general mapping logic above

	wp_send_json_success(
		array(
			'applied_fields' => $applied_fields,
			'applied_meta'   => $applied_meta,
			'created_terms'  => $created_terms,
			'message'        => sprintf(
				/* translators: 1: fields count, 2: new terms count */
				__( 'Successfully applied %1$d fields. Created %2$d new terms.', 'motors-car-dealership-classified-listings-pro' ),
				count( $applied_fields ),
				count( $created_terms )
			),
		)
	);
}

/**
 * AJAX handler for updating options fields after new terms are created.
 *
 * @return void
 */
function update_options_fields_after_terms() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mvl_listing_manager' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid nonce.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$listing_options = get_option( 'stm_vehicle_listing_options', array() );
	foreach ( $listing_options as $option ) {
		if ( isset( $option['slug'] ) && ! isset( $option['numeric'] ) ) {
			wp_cache_delete( 'terms', $option['slug'] );
			clean_term_cache( '', $option['slug'] );
		}
	}

	$option_page = new \MotorsVehiclesListing\ListingManager\Pages\Option();
	$result      = $option_page->get_options_form();

	wp_send_json_success( $result );
}

/**
 * Convert RGB color string to HEX format.
 *
 * @param string $rgb RGB color string in format "r,g,b" (e.g., "255,128,64").
 * @return string HEX color string (e.g., "#ff8040") or empty string on error.
 */
function rgb_to_hex( $rgb ) {
	if ( empty( $rgb ) ) {
		return '';
	}

	// Parse RGB values
	$rgb_parts = explode( ',', $rgb );
	if ( count( $rgb_parts ) !== 3 ) {
		return '';
	}

	// Clean and validate each component
	$r = intval( trim( $rgb_parts[0] ) );
	$g = intval( trim( $rgb_parts[1] ) );
	$b = intval( trim( $rgb_parts[2] ) );

	// Validate range (0-255)
	if ( $r < 0 || $r > 255 || $g < 0 || $g > 255 || $b < 0 || $b > 255 ) {
		return '';
	}
	// Convert to HEX
	$hex = sprintf( '%02x%02x%02x', $r, $g, $b );
	return $hex;
}

function load_add_car_autocomplete_modal() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mvl_listing_manager' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid nonce.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
	}

	$listing_id = isset( $_POST['listing_id'] ) ? intval( $_POST['listing_id'] ) : 0;

	ob_start();
	do_action(
		'stm_listings_load_template',
		'addons/CarInfoAutoComplite/add-car-modal',
		array(
			'listing_id' => $listing_id,
		)
	);
	$html = ob_get_clean();

	wp_send_json_success(
		array(
			'html' => $html,
		)
	);
}

add_action( 'wp_ajax_load_add_car_autocomplete_modal', 'load_add_car_autocomplete_modal' );
add_action( 'wp_ajax_nopriv_load_add_car_autocomplete_modal', 'load_add_car_autocomplete_modal' );
