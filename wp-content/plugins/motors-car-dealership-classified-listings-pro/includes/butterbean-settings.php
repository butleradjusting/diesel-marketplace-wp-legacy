<?php
if ( ! function_exists( 'mvl_pro_custom_field_types' ) ) {
	add_filter( 'mvl_field_type_choices', 'mvl_pro_custom_field_types', 1, 1 );

	function mvl_pro_custom_field_types( $choices ) {
		$choices['checkbox'] = esc_html__( 'Checkbox', 'motors-car-dealership-classified-listings-pro' );
		$choices['price']    = esc_html__( 'Price', 'motors-car-dealership-classified-listings-pro' );
		$choices['location'] = esc_html__( 'Location', 'motors-car-dealership-classified-listings-pro' );
		$choices['color']    = esc_html__( 'Color', 'motors-car-dealership-classified-listings-pro' );

		return $choices;
	}
}

if ( ! function_exists( 'mvl_dropdown_skins_config' ) ) {
	add_filter( 'stm_listings_page_options_group_4', 'mvl_dropdown_skins_config', 1, 1 );

	function mvl_dropdown_skins_config( $skins_conf ) {
		$conf = array(
			'dropdown_skins' => array(
				'label'      => esc_html__( 'Select a skin for this field that will be used in the inventory filter.', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => 'radio-image',
				'dependency' => array(
					'slug'  => 'field_type',
					'value' => 'dropdown',
					'type'  => 'not_empty',
				),
				'choices'    => array(
					'skin_1' => array(
						'label' => 'Classic',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/dropdown-1.png',
					),
					'skin_2' => array(
						'label' => 'Modern',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/dropdown-2.png',
					),
				),
				'group'      => 'skins',
			),
		);

		return array_merge( $skins_conf, $conf );
	}
}

if ( ! function_exists( 'mvl_checkbox_skins_config' ) ) {
	add_filter( 'stm_listings_page_options_group_4', 'mvl_checkbox_skins_config', 2, 1 );

	function mvl_checkbox_skins_config( $skins_conf ) {
		$conf = array(
			'checkbox_skins' => array(
				'label'      => esc_html__( 'Select a skin for this field that will be used in the inventory filter.', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => 'radio-image',
				'dependency' => array(
					'slug'  => 'field_type',
					'value' => 'checkbox',
					'type'  => 'not_empty',
				),
				'choices'    => array(
					'skin_1' => array(
						'label' => 'Classic',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/checkbox-1.png',
					),
					'skin_4' => array(
						'label' => 'Classic (Two Columns)',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/checkbox-4.png',
					),
					'skin_2' => array(
						'label' => 'Buttons',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/checkbox-2.png',
					),
					'skin_3' => array(
						'label' => 'Framed',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/checkbox-3.png',
					),
					'skin_5' => array(
						'label' => 'Iconed',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/checkbox-5.png',
					),
				),
				'group'      => 'skins',
			),
		);

		return array_merge( $skins_conf, $conf );
	}
}

if ( ! function_exists( 'mvl_price_skins_config' ) ) {
	add_filter( 'stm_listings_page_options_group_4', 'mvl_price_skins_config', 4, 1 );

	function mvl_price_skins_config( $skins_conf ) {
		$conf = array(
			'price_skins' => array(
				'label'      => esc_html__( 'Select a skin for this field that will be used in the inventory filter.', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => 'radio-image',
				'dependency' => array(
					'slug'  => 'field_type',
					'value' => 'price',
					'type'  => 'not_empty',
				),
				'choices'    => array(
					'skin_1' => array(
						'label' => 'Classic',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/price-1.png',
					),
					'skin_2' => array(
						'label' => 'Modern',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/price-2.png',
					),
				),
				'group'      => 'skins',
			),
		);

		return array_merge( $skins_conf, $conf );
	}
}

if ( ! function_exists( 'mvl_color_skins_config' ) ) {
	add_filter( 'stm_listings_page_options_group_4', 'mvl_color_skins_config', 5, 1 );

	function mvl_color_skins_config( $skins_conf ) {
		$conf = array(
			'color_skins' => array(
				'label'      => esc_html__( 'Select a skin for this field that will be used in the inventory filter.', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => 'radio-image',
				'dependency' => array(
					'slug'  => 'field_type',
					'value' => 'color',
					'type'  => 'not_empty',
				),
				'choices'    => array(
					'skin_1' => array(
						'label' => 'Color Swatches',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/color-1.png',
					),
				),
				'group'      => 'skins',
			),
		);

		return array_merge( $skins_conf, $conf );
	}
}

if ( ! function_exists( 'mvl_location_skins_config' ) ) {
	add_filter( 'stm_listings_page_options_group_4', 'mvl_location_skins_config', 6, 1 );

	function mvl_location_skins_config( $skins_conf ) {
		$conf = array(
			'location_skins'               => array(
				'label'      => esc_html__( 'Select a skin for this field that will be used in the inventory filter.', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => 'radio-image',
				'dependency' => array(
					'slug'  => 'field_type',
					'value' => 'location',
					'type'  => 'not_empty',
				),
				'choices'    => array(
					'skin_1' => array(
						'label' => 'Location Search Field',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/location-2.png',
					),
				),
				'group'      => 'skins',
			),
			'enable_distance_search'       => array(
				'label'       => esc_html__( 'Sort by distance', 'stm_vehicles_listing' ),
				'description' => esc_html__( 'The results will be shown from the nearest to the farthest for the location', 'stm_vehicles_listing' ),
				'type'        => 'checkbox',
				'dependency'  => array(
					'slug'  => 'field_type',
					'value' => 'location',
					'type'  => 'not_empty',
				),
				'value'       => true,
				'group'       => 'filter',
			),
			'recommend_items_empty_result' => array(
				'label'       => esc_html__( 'Recommend vehicles in other locations in case of empty result', 'stm_vehicles_listing' ),
				'description' => esc_html__( 'If there are no search results there will be a list of other recommended vehicles', 'stm_vehicles_listing' ),
				'type'        => 'checkbox',
				'dependency'  => array(
					'slug'  => 'field_type',
					'value' => 'location',
					'type'  => 'not_empty',
				),
				'value'       => true,
				'group'       => 'filter',
			),
			'distance_measure_unit'        => array(
				'label'       => esc_html__( 'Unit of measurement', 'stm_vehicles_listing' ),
				'description' => esc_html__( 'Define a measuring unit for distance', 'stm_vehicles_listing' ),
				'type'        => 'select',
				'choices'     => array(
					'miles'      => esc_html__( 'Miles', 'stm_vehicles_listing' ),
					'kilometers' => esc_html__( 'Kilometers', 'stm_vehicles_listing' ),
				),
				'dependency'  => array(
					'slug'  => 'field_type',
					'value' => 'location',
					'type'  => 'not_empty',
				),
				'value'       => 'miles',
				'group'       => 'filter',
				'column'      => 2,
			),
			'distance_search'              => array(
				'label'       => esc_html__( 'Max search radius', 'stm_vehicles_listing' ),
				'description' => esc_html__( 'Put the maximum search radius', 'stm_vehicles_listing' ),
				'type'        => 'text',
				'dependency'  => array(
					'slug'  => 'field_type',
					'value' => 'location',
					'type'  => 'not_empty',
				),
				'group'       => 'filter',
				'column'      => 2,
			),
		);

		return array_merge( $skins_conf, $conf );
	}
}

if ( ! function_exists( 'mvl_numeric_skins_config' ) ) {
	add_filter( 'stm_listings_page_options_group_4', 'mvl_numeric_skins_config', 7, 1 );

	function mvl_numeric_skins_config( $skins_conf ) {
		$conf = array(
			'numeric_skins' => array(
				'label'      => esc_html__( 'Select a skin for this field that will be used in the inventory filter.', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => 'radio-image',
				'dependency' => array(
					'slug'  => 'field_type',
					'value' => 'numeric',
					'type'  => 'not_empty',
				),
				'choices'    => array(
					'skin_1' => array(
						'label' => 'Classic',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/numeric-1.png',
					),
					'skin_2' => array(
						'label' => 'Range with Dropdowns',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/numeric-2.png',
					),
					'skin_3' => array(
						'label' => 'Range with Inputs',
						'url'   => STM_LISTINGS_PRO_ASSETS_URL . '/images/custom_field_skins/numeric-3.png',
					),
				),
				'group'      => 'skins',
			),
		);
		return array_merge( $skins_conf, $conf );
	}
}
