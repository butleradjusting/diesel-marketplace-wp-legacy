<?php
/**
 * Add Car Info Autocomplete options page.
 */
function car_info_auto_complete_options_page_setup( $setups ) {
	$setups[] = array(
		'option_name' => 'stm_car_info_auto_complete_settings',
		'title'       => __( 'Car Info Autocomplete', 'motors-car-dealership-classified-listings-pro' ),
		'sub_title'   => __( 'by Motors Plugin', 'motors-car-dealership-classified-listings-pro' ),
		'page'        => array(
			'parent_slug' => 'mvl_plugin_settings',
			'page_title'  => __( 'Car Info Autocomplete', 'motors-car-dealership-classified-listings-pro' ),
			'menu_title'  => __( 'Car Info Autocomplete', 'motors-car-dealership-classified-listings-pro' ),
			'menu_slug'   => 'car_info_auto_complete_settings',
			'position'    => 8,
		),
		'fields'      => car_info_auto_complete_settings_fields(),
		'logo'        => STM_LISTINGS_URL . '/includes/class/Plugin/assets/img/logo.png',
	);

	return $setups;
}
add_filter( 'wpcfto_options_page_setup', 'car_info_auto_complete_options_page_setup' );

/**
 * Set submenu position for Car Info Autocomplete.
 */
function car_info_auto_complete_submenu_positions( $positions ) {
	$positions['car_info_auto_complete_settings'] = 110;
	return $positions;
}
add_filter( 'mvl_submenu_positions', 'car_info_auto_complete_submenu_positions' );

/**
 * Define settings fields for Car Info Autocomplete.
 */
function car_info_auto_complete_settings_fields() {
	$make_model_providers = apply_filters(
		'motors_make_model_providers',
		array(
			'opendatasoft' => new \Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers\OpenDataSoftProvider(),
			'carapi'       => new \Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers\CarAPIProvider(),
		)
	);

	$vin_search_providers = apply_filters(
		'motors_vin_search_providers',
		array(
			'nhtsa'       => new \Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers\NHTSAProvider(),
			'carapivin'   => new \Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers\CarAPIvinProvider(),
			'vindecoder'  => new \Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers\VindecoderProvider(),
			'marketcheck' => new \Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers\MarketCheckProvider(),
		)
	);

	$make_model_provider_options = array();
	foreach ( $make_model_providers as $key => $provider ) {
		$make_model_provider_options[ $key ] = $provider->get_provider_name();
	}

	$vin_search_provider_options = array();
	foreach ( $vin_search_providers as $key => $provider ) {
		$vin_search_provider_options[ $key ] = $provider->get_provider_name();
	}

	$make_model_provider_fields   = array();
	$make_model_provider_api_keys = array();
	foreach ( $make_model_providers as $key => $provider ) {
		$provider_fields = $provider->get_fields_config();
		if ( ! empty( $provider_fields ) ) {
			$make_model_provider_fields = array_merge( $make_model_provider_fields, $provider_fields );
		}

		if ( method_exists( $provider, 'get_api_keys' ) ) {
			$provider_api_keys = $provider->get_api_keys();
			if ( ! empty( $provider_api_keys ) ) {
				$make_model_provider_api_keys = array_merge( $make_model_provider_api_keys, $provider_api_keys );
			}
		}
	}

	$vin_search_provider_fields   = array();
	$vin_search_provider_api_keys = array();
	foreach ( $vin_search_providers as $key => $provider ) {
		$provider_fields = $provider->get_fields_config();
		if ( ! empty( $provider_fields ) ) {
			$vin_search_provider_fields = array_merge( $vin_search_provider_fields, $provider_fields );
		}

		if ( method_exists( $provider, 'get_api_keys' ) ) {
			$provider_api_keys = $provider->get_api_keys();
			if ( ! empty( $provider_api_keys ) ) {
				$vin_search_provider_api_keys = array_merge( $vin_search_provider_api_keys, $provider_api_keys );
			}
		}
	}

	$fields = array(
		'make_model_auto_complete' => array(
			'name'   => __( 'Make/Model/Year Lookup', 'motors-car-dealership-classified-listings-pro' ),
			'fields' => array_merge(
				array(
					'make_model_auto_complete_enabled' => array(
						'label'       => __( 'Make/Model/Year Lookup', 'motors-car-dealership-classified-listings-pro' ),
						'type'        => 'checkbox',
						'description' => __( 'Retrieve detailed vehicle information by selecting its make, model, and year. This option lets you quickly fill listing fields with accurate data from your chosen provider.', 'motors-car-dealership-classified-listings-pro' ) . ' <a href="https://docs.stylemixthemes.com/motors-car-dealer-classifieds-and-listing/motors-pro-addons/car-info-autocomplete" target="_blank">' . __( 'Learn More', 'motors-car-dealership-classified-listings-pro' ) . '</a>',
						'value'       => true,
					),
					'make_model_default_provider'      => array(
						'label'       => __( 'Car Data Provider ', 'motors-car-dealership-classified-listings-pro' ),
						'type'        => 'select',
						'options'     => $make_model_provider_options,
						'description' => __( 'Choose the service that will provide vehicle details using Make, Model, and Year.', 'motors-car-dealership-classified-listings-pro' ),
						'value'       => 'opendatasoft',
						'dependency'  => array(
							'key'   => 'make_model_auto_complete_enabled',
							'value' => 'not_empty',
						),
					),
				),
				$make_model_provider_api_keys,
				array(
					'ymmt_mapping_group_title' => array(
						'type'        => 'group_title',
						'label'       => __( 'Field Mapping', 'motors-car-dealership-classified-listings-pro' ),
						'column'      => 2,
						'group'       => 'started',
						'description' => __( 'Сonnect incoming vehicle details to the right fields in your listings', 'motors-car-dealership-classified-listings-pro' ),
						'dependency'  => array(
							'key'   => 'make_model_auto_complete_enabled',
							'value' => 'not_empty',
						),
					),
				),
				$make_model_provider_fields
			),
		),
		'vin_search_auto_complete' => array(
			'name'   => __( 'VIN Lookup', 'motors-car-dealership-classified-listings-pro' ),
			'fields' => array_merge(
				array(
					'vin_search_auto_complete_enabled' => array(
						'label'       => __( 'VIN Lookup', 'motors-car-dealership-classified-listings-pro' ),
						'type'        => 'checkbox',
						'description' => __( 'Retrieve detailed vehicle information using its unique Vehicle Identification Number (VIN). This option lets you quickly fill listing fields with accurate data from your selected provider.', 'motors-car-dealership-classified-listings-pro' ) . ' <a href="https://docs.stylemixthemes.com/motors-car-dealer-classifieds-and-listing/motors-pro-addons/car-info-autocomplete" target="_blank">' . __( 'Learn More', 'motors-car-dealership-classified-listings-pro' ) . '</a>',
						'value'       => true,
					),
					'vin_search_default_provider'      => array(
						'label'       => __( 'Car Data Provider', 'motors-car-dealership-classified-listings-pro' ),
						'type'        => 'select',
						'options'     => $vin_search_provider_options,
						'description' => __( 'Choose the service that will provide vehicle details using the VIN. ', 'motors-car-dealership-classified-listings-pro' ),
						'value'       => 'nhtsa',
						'dependency'  => array(
							'key'   => 'vin_search_auto_complete_enabled',
							'value' => 'not_empty',
						),
					),
				),
				$vin_search_provider_api_keys,
				array(
					'vin_search_mapping_group_title' => array(
						'type'        => 'group_title',
						'label'       => __( 'Field Mapping', 'motors-car-dealership-classified-listings-pro' ),
						'column'      => 2,
						'group'       => 'started',
						'description' => __( 'Сonnect incoming vehicle details to the right fields in your listings', 'motors-car-dealership-classified-listings-pro' ),
						'dependency'  => array(
							'key'   => 'vin_search_auto_complete_enabled',
							'value' => 'not_empty',
						),
					),
				),
				$vin_search_provider_fields
			),
		),
	);

	return $fields;
}

/**
 * Get provider setting value from addon settings.
 */
function car_info_auto_complete_get_provider_setting( $default_value, $option_name ) {
	$addon_settings = get_option( 'stm_car_info_auto_complete_settings', array() );

	if ( ! empty( $addon_settings ) && isset( $addon_settings[ $option_name ] ) ) {
		return $addon_settings[ $option_name ];
	}

	return $default_value;
}
add_filter( 'wpcfto_motors_make_model_default_provider', 'car_info_auto_complete_get_provider_setting', 10, 2 );
add_filter( 'wpcfto_motors_vin_search_default_provider', 'car_info_auto_complete_get_provider_setting', 10, 2 );
add_filter( 'wpcfto_motors_make_model_auto_complete_enabled', 'car_info_auto_complete_get_provider_setting', 10, 2 );
add_filter( 'wpcfto_motors_vin_search_auto_complete_enabled', 'car_info_auto_complete_get_provider_setting', 10, 2 );
add_filter( 'motors_vl_get_nuxy_mod', 'car_info_auto_complete_get_nuxy_mod_setting', 10, 3 );

/**
 * Get addon setting value for motors_vl_get_nuxy_mod filter.
 */
function car_info_auto_complete_get_nuxy_mod_setting( $default_value, $option_name, $return_default = false ) {
	$addon_settings = get_option( 'stm_car_info_auto_complete_settings', array() );

	if ( ! empty( $addon_settings ) && isset( $addon_settings[ $option_name ] ) ) {
		return $addon_settings[ $option_name ];
	}

	return $default_value;
}

/**
 * Get YMMT fields map.
 */
function get_ymmt_fields_map() {
	$selected_provider = apply_filters( 'motors_vl_get_nuxy_mod', '', 'make_model_default_provider' );
	$settings          = get_option( 'stm_car_info_auto_complete_settings', array() );

	$provider_fields = array();
	if ( ! empty( $settings ) && is_array( $settings ) ) {
		foreach ( $settings as $key => $value ) {
			if ( strpos( $key, $selected_provider . '_' ) === 0 ) {
				$clean_key                     = str_replace( $selected_provider . '_', '', $key );
				$provider_fields[ $clean_key ] = $value;
			}
		}
	}

	return $provider_fields;
}
add_filter( 'get_ymmt_fields_map', 'get_ymmt_fields_map' );

/**
 * Get VIN search fields map.
 */
function get_vin_search_fields_map() {
	$selected_provider = apply_filters( 'motors_vl_get_nuxy_mod', '', 'vin_search_default_provider' );
	$settings          = get_option( 'stm_car_info_auto_complete_settings', array() );

	$provider_fields = array();
	if ( ! empty( $settings ) && is_array( $settings ) ) {
		foreach ( $settings as $key => $value ) {
			if ( strpos( $key, $selected_provider . '_' ) === 0 ) {
				$clean_key                     = str_replace( $selected_provider . '_', '', $key );
				$provider_fields[ $clean_key ] = $value;
			}
		}
	}

	return $provider_fields;
}
add_filter( 'get_vin_search_fields_map', 'get_vin_search_fields_map' );

/**
 * Universal mapping for default meta fields (e.g. city_mpg, highway_mpg) from VIN providers.
 */
function get_default_meta_fields_map_vin( $map = array() ) {
	$selected_provider = apply_filters( 'motors_vl_get_nuxy_mod', '', 'vin_search_default_provider' );

	switch ( $selected_provider ) {
		case 'vindecoder':
			$map['FuelConsumptionUrban']      = 'city_mpg';
			$map['FuelConsumptionExtraUrban'] = 'highway_mpg';
			break;
		case 'marketcheck':
			$map['city_mpg']    = 'city_mpg';
			$map['highway_mpg'] = 'highway_mpg';
			break;
		default:
			break;
	}

	return $map;
}
add_filter( 'get_default_meta_fields_map_vin', 'get_default_meta_fields_map_vin' );

/**
 * Universal mapping for default meta fields from YMMT providers.
 */
function get_default_meta_fields_map_ymmt( $map = array() ) {
	$selected_provider = apply_filters( 'motors_vl_get_nuxy_mod', '', 'make_model_default_provider' );

	switch ( $selected_provider ) {
		case 'opendatasoft':
			$map['city08']    = 'city_mpg';
			$map['highway08'] = 'highway_mpg';
			$map['createdon'] = 'registration_date';
			break;
		case 'carapi':
			$map['city_mpg']    = 'city_mpg';
			$map['highway_mpg'] = 'highway_mpg';
			break;
		default:
			break;
	}

	return $map;
}

add_filter( 'get_default_meta_fields_map_ymmt', 'get_default_meta_fields_map_ymmt' );
