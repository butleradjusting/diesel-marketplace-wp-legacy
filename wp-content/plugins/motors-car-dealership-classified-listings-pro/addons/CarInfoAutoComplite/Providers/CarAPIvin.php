<?php
/**
 * CarAPIvin API Provider.
 *
 * @package Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers
 */

namespace Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers;

use Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\VinSearchProvider;

/**
 * CarAPIvin Provider class.
 */
class CarAPIvinProvider extends VinSearchProvider {

	/**
	 * Cached JWT token for carapi.app auth flow.
	 *
	 * @var string
	 */
	private $jwt_token = '';

	/**
	 * Whether SDK/JWT flow should be used instead of simple api_key.
	 *
	 * @var bool
	 */
	private $use_jwt_flow = false;

	/**
	 * Initialize provider.
	 *
	 * @return void
	 */
	protected function init() {
		$this->provider_name = 'CarAPI';
		$this->provider_slug = 'carapivin';
		$this->api_url       = 'https://carapi.app/api/';
		$this->use_jwt_flow  = true;
	}

	/**
	 * Get vehicle data by VIN.
	 *
	 * @param string $vin VIN number.
	 *
	 * @return array|false
	 */
	public function get_vehicle_by_vin( $vin ) {
		$vin = $this->clean_vin( $vin );
		if ( ! $vin ) {
			return false;
		}

		$response = $this->make_request( 'vin/' . $vin );
		if ( false === $response ) {
			return false;
		}

		$response['vin'] = $vin;

		return $this->format_vehicle_data( $response );
	}

	/**
	 * Format vehicle data.
	 *
	 * @param array $raw_data Raw data.
	 *
	 * @return array
	 */
	protected function format_vehicle_data( $raw_data ) {
		if ( ! is_array( $raw_data ) ) {
			return array();
		}

		$fields = array();

		// Basic vehicle info.
		$fields['vin']         = isset( $raw_data['vin'] ) ? $raw_data['vin'] : '';
		$fields['make']        = isset( $raw_data['make'] ) ? $raw_data['make'] : '';
		$fields['model']       = isset( $raw_data['model'] ) ? $raw_data['model'] : '';
		$fields['year']        = isset( $raw_data['year'] ) ? $raw_data['year'] : '';
		$fields['provider_id'] = $this->provider_slug;

		// Process specs if available.
		if ( isset( $raw_data['specs'] ) && is_array( $raw_data['specs'] ) ) {
			$specs = $raw_data['specs'];

			// Fields to extract from specs.
			$spec_fields = array(
				'body_class',
				'fuel_type_primary',
				'transmission_style',
				'engine_model',
				'engine_number_of_cylinders',
				'displacement_l',
				'displacement_cc',
				'displacement_ci',
				'drive_type',
				'doors',
				'number_of_seats',
				'manufacturer_name',
				'series',
				'vehicle_type',
				'plant_city',
				'plant_country',
				'plant_state',
				'engine_brake_hp_from',
				'engine_power_kw',
				'wheel_base_inches_from',
				'curb_weight_pounds',
				'gross_vehicle_weight_rating_from',
				'top_speed_mph',
				'transmission_speeds',
				'wheel_size_front_inches',
				'wheel_size_rear_inches',
				'cab_type',
				'turbo',
				'trim',
				'electrification_level',
				'battery_type',
				'battery_energy_kwh_from',
				'battery_energy_kwh_to',
				'battery_voltage_volts_from',
				'battery_voltage_volts_to',
				'battery_current_amps_from',
				'battery_current_amps_to',
				'charger_level',
				'charger_power_kw',
				'ev_drive_unit',
				'number_of_battery_cells_per_module',
				'number_of_battery_modules_per_pack',
				'number_of_battery_packs_per_vehicle',
			);

			// Extract fields from specs.
			foreach ( $spec_fields as $field ) {
				if ( isset( $specs[ $field ] ) && ! empty( $specs[ $field ] ) ) {
					$fields[ $field ] = $specs[ $field ];
				}
			}
		}

		// Remove empty values.
		$fields = array_filter(
			$fields,
			function ( $value ) {
				return '' !== $value && null !== $value;
			}
		);

		// Return in NHTSA format for compatibility.
		return array(
			'Results' => array( $fields ),
		);
	}

	/**
	 * Make GET request to the API.
	 *
	 * @param string $endpoint API endpoint.
	 * @param array  $args     Request arguments.
	 * @return array|false Response data or false on failure.
	 */
	protected function make_request( $endpoint, $args = array() ) {
		$url        = $this->build_full_url( $endpoint );
		$vin_number = '';
		if ( 0 === strpos( $endpoint, 'vin/' ) ) {
			$vin_number = substr( $endpoint, 4 );
		}

		$defaults = array(
			'timeout'   => $this->timeout,
			'headers'   => $this->build_request_headers(),
			'sslverify' => false,
		);

		$args = wp_parse_args( $args, $defaults );

		$response = wp_remote_get( $url, $args );

		if ( is_wp_error( $response ) ) {
			$args['sslverify'] = true;
			$args['timeout']   = 60;
			$response          = wp_remote_get( $url, $args );

			if ( is_wp_error( $response ) ) {
				return false;
			}
		}

		$body = wp_remote_retrieve_body( $response );
		$code = wp_remote_retrieve_response_code( $response );

		if ( 200 !== $code ) {
			return false;
		}

		$decoded = json_decode( $body, true );

		if ( JSON_ERROR_NONE !== json_last_error() ) {
			return false;
		}

		if ( isset( $decoded['model'] ) && false !== strpos( $decoded['model'], 'non-paying users' ) ) {
			return false;
		}

		if ( ! empty( $vin_number ) ) {
			$decoded['vin'] = $vin_number;
		}

		return $decoded;
	}

	/**
	 * Build full URL with base and api_key when needed.
	 *
	 * @param string $endpoint Endpoint path with optional query part.
	 * @return string
	 */
	private function build_full_url( $endpoint ) {
		$base_url = $this->api_url;
		$url      = rtrim( $base_url, '/' ) . '/' . ltrim( $endpoint, '/' );
		return $url;
	}

	/**
	 * Build request headers (User-Agent + optional Authorization).
	 *
	 * @return array
	 */
	private function build_request_headers() {
		$headers = array(
			'User-Agent' => 'Motors-Vehicles-Listing/1.0',
		);

		if ( $this->use_jwt_flow ) {
			$jwt = $this->get_jwt_token();
			if ( ! empty( $jwt ) ) {
				$headers['Authorization'] = 'Bearer ' . $jwt;
			}
		}

		return $headers;
	}

	/**
	 * Get JWT token, cached in transient when possible.
	 *
	 * @return string
	 */
	private function get_jwt_token() {
		if ( ! empty( $this->jwt_token ) ) {
			return $this->jwt_token;
		}

		$transient_key = 'vin_provider_' . $this->provider_name . '_carapi_jwt';
		$cached        = get_transient( $transient_key );
		if ( ! empty( $cached ) && is_string( $cached ) ) {
			$this->jwt_token = $cached;
			return $this->jwt_token;
		}

		// Authenticate and cache JWT for ~55 minutes.
		$jwt = $this->authenticate_and_get_jwt();
		if ( ! empty( $jwt ) ) {
			set_transient( $transient_key, $jwt, 55 * MINUTE_IN_SECONDS );
			$this->jwt_token = $jwt;
		}

		return $this->jwt_token;
	}

	/**
	 * Perform auth request to carapi.app to obtain JWT.
	 *
	 * @return string
	 */
	private function authenticate_and_get_jwt() {
		$token  = apply_filters( 'motors_vl_get_nuxy_mod', '', 'carapivin_token' );
		$secret = apply_filters( 'motors_vl_get_nuxy_mod', '', 'carapivin_secret' );
		$token  = trim( (string) $token );
		$secret = trim( (string) $secret );

		if ( empty( $token ) || empty( $secret ) ) {
			return '';
		}

		$request_args = array(
			'timeout'   => 30,
			'headers'   => array(
				'Accept'       => 'text/plain',
				'Content-Type' => 'application/json',
			),
			'body'      => wp_json_encode(
				array(
					'api_token'  => $token,
					'api_secret' => $secret,
				)
			),
			'sslverify' => false,
		);

		$response = wp_remote_post( 'https://carapi.app/api/auth/login', $request_args );
		if ( is_wp_error( $response ) ) {
			return '';
		}

		$code = wp_remote_retrieve_response_code( $response );
		$body = wp_remote_retrieve_body( $response );
		if ( 200 !== (int) $code || empty( $body ) ) {
			return '';
		}

		return is_string( $body ) ? trim( $body ) : '';
	}

	/**
	 * Get all fields.
	 *
	 * @return array
	 */
	public function get_all_fields() {
		$base_fields = array(
			'make'                        => __( 'Make', 'motors-car-dealership-classified-listings-pro' ),
			'model'                       => __( 'Model', 'motors-car-dealership-classified-listings-pro' ),
			'trim'                        => __( 'Trim', 'motors-car-dealership-classified-listings-pro' ),
			'year'                        => __( 'Year', 'motors-car-dealership-classified-listings-pro' ),
			'body_class'                  => __( 'Body Class', 'motors-car-dealership-classified-listings-pro' ),
			'fuel_type_primary'           => __( 'Fuel Type Primary', 'motors-car-dealership-classified-listings-pro' ),
			'transmission_style'          => __( 'Transmission', 'motors-car-dealership-classified-listings-pro' ),
			'transmission_speeds'         => __( 'Transmission Speeds', 'motors-car-dealership-classified-listings-pro' ),
			'engine_model'                => __( 'Engine Model', 'motors-car-dealership-classified-listings-pro' ),
			'engine_number_of_cylinders'  => __( 'Engine Cylinders', 'motors-car-dealership-classified-listings-pro' ),
			'engine_brake_hp_from'        => __( 'Engine HP', 'motors-car-dealership-classified-listings-pro' ),
			'engine_power_kw'             => __( 'Engine KW', 'motors-car-dealership-classified-listings-pro' ),
			'displacement_l'              => __( 'Displacement L', 'motors-car-dealership-classified-listings-pro' ),
			'displacement_cc'             => __( 'Displacement CC', 'motors-car-dealership-classified-listings-pro' ),
			'displacement_ci'             => __( 'Displacement CI', 'motors-car-dealership-classified-listings-pro' ),
			'drive_type'                  => __( 'Drive Type', 'motors-car-dealership-classified-listings-pro' ),
			'turbo'                       => __( 'Turbo', 'motors-car-dealership-classified-listings-pro' ),
			'top_speed_mph'               => __( 'Top Speed (mph)', 'motors-car-dealership-classified-listings-pro' ),
			'doors'                       => __( 'Doors', 'motors-car-dealership-classified-listings-pro' ),
			'number_of_seats'             => __( 'Number of Seats', 'motors-car-dealership-classified-listings-pro' ),
			'manufacturer_name'           => __( 'Manufacturer', 'motors-car-dealership-classified-listings-pro' ),
			'series'                      => __( 'Series', 'motors-car-dealership-classified-listings-pro' ),
			'vehicle_type'                => __( 'Vehicle Type', 'motors-car-dealership-classified-listings-pro' ),
			'plant_city'                  => __( 'Assembly City', 'motors-car-dealership-classified-listings-pro' ),
			'plant_country'               => __( 'Assembly Country', 'motors-car-dealership-classified-listings-pro' ),
			'plant_state'                 => __( 'Assembly State', 'motors-car-dealership-classified-listings-pro' ),
			'wheel_size_front_inches'     => __( 'Front Wheel Size (inches)', 'motors-car-dealership-classified-listings-pro' ),
			'wheel_size_rear_inches'      => __( 'Rear Wheel Size (inches)', 'motors-car-dealership-classified-listings-pro' ),
			'cab_type'                    => __( 'Cab Type', 'motors-car-dealership-classified-listings-pro' ),
			'electrification_level'       => __( 'Electrification Level', 'motors-car-dealership-classified-listings-pro' ),
			'battery_type'                => __( 'Battery Type', 'motors-car-dealership-classified-listings-pro' ),
			'battery_energy_kwh_from'     => __( 'Battery Energy (kWh) From', 'motors-car-dealership-classified-listings-pro' ),
			'charger_level'               => __( 'Charger Level', 'motors-car-dealership-classified-listings-pro' ),
			'charger_power_kw'            => __( 'Charger Power (kW)', 'motors-car-dealership-classified-listings-pro' ),
			'ev_drive_unit'               => __( 'EV Drive Unit', 'motors-car-dealership-classified-listings-pro' ),
		);

		$fields = array();
		foreach ( $base_fields as $key => $value ) {
			$fields[ $this->provider_slug . '_' . $key ] = $value;
		}

		return $fields;
	}

	/**
	 * Get API keys configuration.
	 *
	 * @return array API keys configuration array.
	 */
	public function get_api_keys() {
		$config = array();

		$config['carapivin_token'] = array(
			'label'        => __( 'API Token', 'motors-car-dealership-classified-listings-pro' ),
			'type'         => 'text',
			'column'       => 1,
			'value'        => '',
			'group'        => 'started',
			'dependency'   => array(
				array(
					'key'     => 'vin_search_default_provider',
					'value'   => 'carapivin',
					'compare' => '=',
				),
				array(
					'key'   => 'vin_search_auto_complete_enabled',
					'value' => 'not_empty',
				),
			),
			'dependencies' => '&&',
		);

		$config['carapivin_secret'] = array(
			'label'        => __( 'API Secret', 'motors-car-dealership-classified-listings-pro' ),
			'type'         => 'text',
			'column'       => 1,
			'value'        => '',
			'group'        => 'ended',
			'dependency'   => array(
				array(
					'key'     => 'vin_search_default_provider',
					'value'   => 'carapivin',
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

		$config = array();

		foreach ( array_keys( $fields ) as $field_name ) {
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
						'value'   => 'carapivin',
						'compare' => '=',
					),
					array(
						'key'   => 'vin_search_auto_complete_enabled',
						'value' => 'not_empty',
					),
				),
				'dependencies' => '&&',
			);

			$config[ $field_name ] = $field_config;
		}

		return $config;
	}
}
