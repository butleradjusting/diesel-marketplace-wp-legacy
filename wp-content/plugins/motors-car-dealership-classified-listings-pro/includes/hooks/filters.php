<?php

add_filter(
	'motors_vl_plugin_addons',
	function ( $addons ) {
		$pro_addons = array(
			new MotorsVehiclesListing\Pro\Addons\SocialLogin\SocialLogin(),
			new MotorsVehiclesListing\Pro\Addons\VinDecoder\VinDecoder(),
			new MotorsVehiclesListing\Pro\Addons\SavedSearch\SavedSearch(),
		);

		if ( class_exists( 'MotorsVehiclesListing\Addons\Addons' ) && defined( 'MotorsVehiclesListing\Addons\Addons::CAR_INFO_AUTO_COMPLETE' ) ) {
			$pro_addons[] = new MotorsVehiclesListing\Pro\Addons\CarInfoAutoComplite\CarInfoAutoComplite();
		}

		return array_merge( $addons, $pro_addons );
	}
);

function mvl_is_addon_enabled( $default, $addon_name ) {
	$addons = get_option( 'motors_vl_addons' );
	return ( ! empty( $addons[ $addon_name ] ) && 'on' === $addons[ $addon_name ] );
}

add_filter( 'mvl_is_addon_enabled', 'mvl_is_addon_enabled', 10, 2 );

add_filter( 'mvl_filter_field_template', 'mvl_filter_field_template', 10, 3 );

function mvl_filter_field_template( $default_template_path, $folder, $template_name ) {
	return file_exists( STM_LISTINGS_PRO_PATH . '/templates/inventory/filter/' . $folder . '/' . $template_name );
}

add_filter(
	'motors_generate_elementor_widget_currency_title',
	function( $title, $style, $label, $currency, $symbol ) {
		switch ( $style ) {
			case 'currency_title_usd':
				return sprintf( '%s %s', $label, $currency );

			case 'currency_sign':
				return sprintf( '%s %s', $label, $symbol );

			case 'currency_title_with_bracket':
				return sprintf( '%s (%s)', $label, $currency );

			case 'currency_sign_with_bracket':
				return sprintf( '%s (%s)', $label, $symbol );

			case 'currency_title_sign_bracket':
				return sprintf( '%s %s (%s)', $label, $currency, $symbol );

			case 'currency_title_bracket_sign':
				return sprintf( '%s (%s) %s', $label, $symbol, $currency );

			default:
				return sprintf( '%s (%s)', $label, $currency );
		}
	},
	10,
	5
);

add_filter( 'mvl_custom_fields_settings', 'mvl_custom_fields_settings', 10, 1 );

function mvl_custom_fields_settings( $settings ) {
	$settings['skins']['label'] = __( 'Skins settings', 'motors-car-dealership-classified-listings-pro' );

	return $settings;
}

if ( ! function_exists( 'mvl_list_action_buttons' ) ) {
	function mvl_list_action_buttons( $default = array() ) {
		return array_merge(
			$default,
			array(
				'listing_test_drive' => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_test_drive_as_btn' ),
				'listing_share'      => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_share_as_btn' ),
				'listing_pdf'        => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_pdf_as_btn' ),
				'listing_quote'      => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_quote_as_btn' ),
				'listing_trade'      => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_trade_as_btn' ),
			)
		);
	}
	add_filter( 'mvl_list_action_buttons', 'mvl_list_action_buttons', 10, 1 );
}

if ( ! function_exists( 'mvl_list_action_popup_buttons' ) ) {
	function mvl_list_action_popup_buttons( $default = array() ) {
		return array_merge(
			$default,
			array(
				'listing_test_drive' => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_test_drive' ),
				'listing_share'      => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_share' ),
				'listing_pdf'        => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_pdf' ),
				'listing_quote'      => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_quote' ),
				'listing_trade'      => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_trade' ),
			)
		);
	}
	add_filter( 'mvl_list_action_popup_buttons', 'mvl_list_action_popup_buttons', 10, 1 );
}

if ( ! function_exists( 'mvl_grid_action_buttons' ) ) {
	function mvl_grid_action_buttons( $default = array() ) {
		return array_merge(
			$default,
			array(
				'listing_test_drive' => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_test_drive_grid_as_btn' ),
				'listing_share'      => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_share_grid_as_btn' ),
				'listing_pdf'        => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_pdf_grid_as_btn' ),
				'listing_quote'      => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_quote_grid_as_btn' ),
				'listing_trade'      => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_trade_grid_as_btn' ),
			)
		);
	}
	add_filter( 'mvl_grid_action_buttons', 'mvl_grid_action_buttons', 10, 1 );
}

if ( ! function_exists( 'mvl_grid_action_popup_buttons' ) ) {
	function mvl_grid_action_popup_buttons( $default = array() ) {
		return array_merge(
			$default,
			array(
				'listing_test_drive' => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_test_drive_grid' ),
				'listing_share'      => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_share_grid' ),
				'listing_pdf'        => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_pdf_grid' ),
				'listing_quote'      => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_quote_grid' ),
				'listing_trade'      => apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_listing_trade_grid' ),
			)
		);
	}
	add_filter( 'mvl_grid_action_popup_buttons', 'mvl_grid_action_popup_buttons', 10, 1 );
}

if ( ! function_exists( 'mvl_add_list_settings_to_array' ) ) {
	function mvl_add_list_settings_to_array( $array = array() ) {
		wp_enqueue_style( 'motors-listing-card-action-buttons_list' );
		$array['list_action_popup_btns'] = apply_filters( 'mvl_list_action_popup_buttons', array() );
		$array['list_action_buttons']    = apply_filters( 'mvl_list_action_buttons', array() );
		$array['veiw_details_list']      = apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_view_details_button' );
		return $array;
	}
	add_filter( 'mvl_add_list_settings_to_array', 'mvl_add_list_settings_to_array', 10, 1 );
}

if ( ! function_exists( 'mvl_add_grid_settings_to_array' ) ) {
	function mvl_add_grid_settings_to_array( $array = array() ) {
		wp_enqueue_style( 'motors-listing-card-action-buttons_grid' );
		$array['grid_action_popup_buttons'] = apply_filters( 'mvl_grid_action_popup_buttons', array() );
		$array['grid_action_buttons']       = apply_filters( 'mvl_grid_action_buttons', array() );
		$array['veiw_details_grid']         = apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_view_details_button_grid' );
		$array['action_buttons_hover']      = apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_actions_button_on_hover_grid' );
		return $array;
	}
	add_filter( 'mvl_add_grid_settings_to_array', 'mvl_add_grid_settings_to_array', 10, 1 );
}
