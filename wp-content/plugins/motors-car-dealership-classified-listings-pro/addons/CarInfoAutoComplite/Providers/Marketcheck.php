<?php
/**
 * Marketcheck Provider.
 *
 * @package Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers
 * @since 1.0.0
 */

namespace Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers;

use Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\VinSearchProvider;

/**
 * Marketcheck Provider.
 */
class MarketCheckProvider extends VinSearchProvider {

	/**
	 * Initialize provider.
	 *
	 * @return void
	 */
	protected function init() {
		$this->provider_name = 'Marketcheck';
		$this->provider_slug = 'marketcheck';
		$this->api_url       = 'http://mc-api.marketcheck.com/v2/';
	}

	/**
	 * Get vehicle by VIN.
	 *
	 * @param string $vin VIN.
	 * @return array|false
	 */
	public function get_vehicle_by_vin( $vin ) {
		$vin     = $this->clean_vin( $vin );
		$api_key = $this->get_api_key_from_settings();

		if ( ! $vin ) {
			return false;
		}

		$endpoint = 'decode/car/' . $vin . '/specs';
		$args     = array(
			'api_key' => $api_key,
		);

		$response = $this->make_request( $endpoint, $args );

		if ( false === $response ) {
			return false;
		}

		$formatted_data = $this->format_vehicle_data( $response );

		// Add VIN to the formatted data.
		$formatted_data['Results'][0]['VIN'] = $vin;

		return $formatted_data;
	}

	/**
	 * Make HTTP request to the API.
	 *
	 * @param string $endpoint API endpoint.
	 * @param array  $args     Request arguments.
	 * @return array|false Response data or false on failure.
	 */
	protected function make_request( $endpoint, $args = array() ) {
		$url = $this->api_url . $endpoint;

		// Add query parameters to URL for Marketcheck API.
		if ( ! empty( $args ) ) {
			$url = add_query_arg( $args, $url );
		}

		$defaults = array(
			'timeout' => $this->timeout,
			'headers' => array(
				'User-Agent' => 'Motors-Vehicles-Listing/1.0',
			),
		);

		$request_args = wp_parse_args( array(), $defaults );

		$response = wp_remote_get( $url, $request_args );
		if ( is_wp_error( $response ) ) {
			return false;
		}

		$body = wp_remote_retrieve_body( $response );
		$code = wp_remote_retrieve_response_code( $response );

		if ( 200 !== $code ) {
			return false;
		}

		return json_decode( $body, true );
	}

	/**
	 * Get API key from settings.
	 *
	 * @return string
	 */
	private function get_api_key_from_settings() {
		return apply_filters( 'motors_vl_get_nuxy_mod', '', 'marketcheck_api_key' );
	}

	/**
	 * Get API keys configuration.
	 *
	 * @return array
	 */
	public function get_api_keys() {
		$config = array();

		$config['marketcheck_api_key'] = array(
			'label'        => __( 'API Key', 'motors-car-dealership-classified-listings-pro' ),
			'type'         => 'text',
			'column'       => 1,
			'value'        => '',
			'dependency'   => array(
				array(
					'key'     => 'vin_search_default_provider',
					'value'   => 'marketcheck',
					'compare' => '=',
				),
				array(
					'key'   => 'vin_search_auto_complete_enabled',
					'value' => 'not_empty',
				),
			),
			'dependencies' => '&&',
		);

		return $config;
	}

	/**
	 * Format vehicle data.
	 *
	 * @param array $raw_data Raw data from API.
	 * @return array
	 */
	protected function format_vehicle_data( $raw_data ) {
		if ( ! is_array( $raw_data ) || empty( $raw_data ) ) {
			return array();
		}

		$formatted_data = array(
			'Results' => array(
				array(
					'VIN' => '',
				),
			),
		);

		foreach ( $raw_data as $key => $value ) {
			if ( ! empty( $value ) ) {
				$formatted_data['Results'][0][ $key ] = $value;
			}
		}

		$formatted_data['provider_id'] = $this->provider_slug;

		return $formatted_data;
	}

	/**
	 * Get all fields.
	 *
	 * @return array
	 */
	public function get_all_fields() {
		$base_fields = array(
			'make'            => __( 'Make', 'motors-car-dealership-classified-listings-pro' ),
			'model'           => __( 'Model', 'motors-car-dealership-classified-listings-pro' ),
			'trim'            => __( 'Trim', 'motors-car-dealership-classified-listings-pro' ),
			'year'            => __( 'Year', 'motors-car-dealership-classified-listings-pro' ),
			'body_type'       => __( 'Body', 'motors-car-dealership-classified-listings-pro' ),
			'engine'          => __( 'Engine', 'motors-car-dealership-classified-listings-pro' ),
			'transmission'    => __( 'Transmission', 'motors-car-dealership-classified-listings-pro' ),
			'fuel_type'       => __( 'Fuel Type', 'motors-car-dealership-classified-listings-pro' ),
			'doors'           => __( 'Doors', 'motors-car-dealership-classified-listings-pro' ),
			'std_seating'     => __( 'Seats', 'motors-car-dealership-classified-listings-pro' ),
			'tank_size'       => __( 'Tank Size', 'motors-car-dealership-classified-listings-pro' ),
			'steering_type'   => __( 'Steering Type', 'motors-car-dealership-classified-listings-pro' ),
			'vehicle_type'    => __( 'Vehicle Type', 'motors-car-dealership-classified-listings-pro' ),
			'drivetrain'      => __( 'Drive', 'motors-car-dealership-classified-listings-pro' ),
			'engine_size'     => __( 'Engine Size', 'motors-car-dealership-classified-listings-pro' ),
			'engine_block'    => __( 'Engine Block', 'motors-car-dealership-classified-listings-pro' ),
			'cylinders'       => __( 'Cylinders', 'motors-car-dealership-classified-listings-pro' ),
			'made_in'         => __( 'Made In', 'motors-car-dealership-classified-listings-pro' ),
			'antibrake_sys'   => __( 'Anti-brake System', 'motors-car-dealership-classified-listings-pro' ),
			'overall_height'  => __( 'Overall Height', 'motors-car-dealership-classified-listings-pro' ),
			'overall_length'  => __( 'Overall Length', 'motors-car-dealership-classified-listings-pro' ),
			'overall_width'   => __( 'Overall Width', 'motors-car-dealership-classified-listings-pro' ),
			'powertrain_type' => __( 'Powertrain Type', 'motors-car-dealership-classified-listings-pro' ),
			'highway_mpg'     => __( 'Highway MPG', 'motors-car-dealership-classified-listings-pro' ),
			'city_mpg'        => __( 'City MPG', 'motors-car-dealership-classified-listings-pro' ),
		);

		$fields = array();
		foreach ( $base_fields as $key => $value ) {
			$fields[ $this->provider_slug . '_' . $key ] = $value;
		}

		return $fields;
	}

	/**
	 * Get fields config.
	 *
	 * @return array
	 */
	public function get_fields_config() {
		$fields         = $this->get_all_fields();
		$options_fields = $this->get_options_fields();

		if ( ! $fields ) {
			return array();
		}

		$config       = array();
		$field_keys   = array_keys( $fields );
		$total_fields = count( $field_keys );

		foreach ( $field_keys as $index => $field_name ) {
			$field_label  = $fields[ $field_name ];
			$field_config = array(
				'label'        => $field_label,
				'type'         => 'select',
				'column'       => 2,
				'options'      => $options_fields,
				'value'        => '',
				'dependency'   => array(
					array(
						'key'     => 'vin_search_default_provider',
						'value'   => 'marketcheck',
						'compare' => '=',
					),
					array(
						'key'   => 'vin_search_auto_complete_enabled',
						'value' => 'not_empty',
					),
				),
				'dependencies' => '&&',
			);

			if ( ( $total_fields - 1 ) === $index ) {
				$field_config['group'] = 'ended';
			}

			$config[ $field_name ] = $field_config;
		}

		return $config;
	}
}
