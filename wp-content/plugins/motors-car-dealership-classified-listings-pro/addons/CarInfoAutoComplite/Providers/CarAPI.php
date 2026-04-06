<?php
/**
 * CarAPIProvider class for vehicle data autocomplete.
 *
 * @package Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers
 */

namespace Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers;

use Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\YMMASearchProvider;

/**
 * Class CarAPIProvider
 */
class CarAPIProvider extends YMMASearchProvider {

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
	 * Initialize provider properties.
	 *
	 * @return void
	 */
	protected function init() {
		$this->provider_name = 'CarApi';
		$this->provider_slug = 'carapi';
		$this->api_url       = 'https://carapi.app/api/';
		$this->use_jwt_flow  = true;
	}

	/**
	 * Make GET request to the API.
	 *
	 * @param string $endpoint API endpoint.
	 * @param array  $args     Request arguments.
	 * @return array|false Response data or false on failure.
	 */
	protected function make_request( $endpoint, $args = array() ) {
		$url = $this->build_full_url( $endpoint );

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

		return $decoded;
	}

	/**
	 * Make POST request to the API.
	 *
	 * @param string $endpoint API endpoint.
	 * @param array  $data     POST data.
	 * @param array  $args     Request arguments.
	 * @return array|false Response data or false on failure.
	 */
	protected function make_post_request( $endpoint, $data = array(), $args = array() ) {
		$url = $this->build_full_url( $endpoint );

		$defaults = array(
			'timeout'   => $this->timeout,
			'headers'   => array_merge(
				$this->build_request_headers(),
				array( 'Content-Type' => 'application/json' )
			),
			'body'      => wp_json_encode( $data ),
			'sslverify' => false,
		);

		$args = wp_parse_args( $args, $defaults );

		$response = wp_remote_post( $url, $args );

		if ( is_wp_error( $response ) ) {
			$args['sslverify'] = true;
			$args['timeout']   = 60;
			$response          = wp_remote_post( $url, $args );

			if ( is_wp_error( $response ) ) {
				return false;
			}
		}

		$body = wp_remote_retrieve_body( $response );
		$code = wp_remote_retrieve_response_code( $response );

		if ( 200 !== $code ) {
			return false;
		}

		return json_decode( $body, true );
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

		$transient_key = 'ymma_provider_' . $this->provider_name . '_carapi_jwt';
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
		$token  = apply_filters( 'motors_vl_get_nuxy_mod', '', 'carapi_token' );
		$secret = apply_filters( 'motors_vl_get_nuxy_mod', '', 'carapi_secret' );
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
	 * Get all available fields for the provider.
	 *
	 * @return array
	 */
	public function get_all_fields() {
		$base_fields = array(
			'make'                                => __( 'Make', 'motors-car-dealership-classified-listings-pro' ),
			'model'                               => __( 'Model', 'motors-car-dealership-classified-listings-pro' ),
			'year'                                => __( 'Year', 'motors-car-dealership-classified-listings-pro' ),
			'transmission'                        => __( 'Transmission', 'motors-car-dealership-classified-listings-pro' ),
			'drive_type'                          => __( 'Drive Type', 'motors-car-dealership-classified-listings-pro' ),
			'fuel_type'                           => __( 'Fuel Type', 'motors-car-dealership-classified-listings-pro' ),
			'series'                              => __( 'Series', 'motors-car-dealership-classified-listings-pro' ),
			'msrp'                                => __( 'MSRP', 'motors-car-dealership-classified-listings-pro' ),
			'invoice'                             => __( 'Invoice', 'motors-car-dealership-classified-listings-pro' ),
			'engine_type'                         => __( 'Engine Type', 'motors-car-dealership-classified-listings-pro' ),
			'cylinders'                           => __( 'Cylinders', 'motors-car-dealership-classified-listings-pro' ),
			'size'                                => __( 'Engine Size (L)', 'motors-car-dealership-classified-listings-pro' ),
			'horsepower_hp'                       => __( 'Horsepower (HP)', 'motors-car-dealership-classified-listings-pro' ),
			'torque_ft_lbs'                       => __( 'Torque (ft-lbs)', 'motors-car-dealership-classified-listings-pro' ),
			'valves'                              => __( 'Valves', 'motors-car-dealership-classified-listings-pro' ),
			'doors'                               => __( 'Doors', 'motors-car-dealership-classified-listings-pro' ),
			'seats'                               => __( 'Seats', 'motors-car-dealership-classified-listings-pro' ),
			'body_style'                          => __( 'Body Style', 'motors-car-dealership-classified-listings-pro' ),
			'length'                              => __( 'Length', 'motors-car-dealership-classified-listings-pro' ),
			'width'                               => __( 'Width', 'motors-car-dealership-classified-listings-pro' ),
			'height'                              => __( 'Height', 'motors-car-dealership-classified-listings-pro' ),
			'wheel_base'                          => __( 'Wheel Base', 'motors-car-dealership-classified-listings-pro' ),
			'curb_weight'                         => __( 'Curb Weight', 'motors-car-dealership-classified-listings-pro' ),
			'cargo_capacity'                      => __( 'Cargo Capacity', 'motors-car-dealership-classified-listings-pro' ),
			'fuel_tank_capacity'                  => __( 'Fuel Tank Capacity', 'motors-car-dealership-classified-listings-pro' ),
			'combined_mpg'                        => __( 'Combined MPG', 'motors-car-dealership-classified-listings-pro' ),
			'city_mpg'                            => __( 'City MPG', 'motors-car-dealership-classified-listings-pro' ),
			'highway_mpg'                         => __( 'Highway MPG', 'motors-car-dealership-classified-listings-pro' ),
			'battery_capacity_electric'           => __( 'Battery Capacity (kWh)', 'motors-car-dealership-classified-listings-pro' ),
			'range_electric'                      => __( 'Electric Range (miles)', 'motors-car-dealership-classified-listings-pro' ),
			'epa_time_to_charge_hr_240v_electric' => __( 'Charging Time 240V (hours)', 'motors-car-dealership-classified-listings-pro' ),
			'epa_kwh_100_mi_electric'             => __( 'kWh per 100 miles', 'motors-car-dealership-classified-listings-pro' ),
			'epa_combined_mpg_electric'           => __( 'Combined MPGe', 'motors-car-dealership-classified-listings-pro' ),
			'epa_city_mpg_electric'               => __( 'City MPGe', 'motors-car-dealership-classified-listings-pro' ),
			'epa_highway_mpg_electric'            => __( 'Highway MPGe', 'motors-car-dealership-classified-listings-pro' ),
			'exterior_color'                      => __( 'Exterior Color', 'motors-car-dealership-classified-listings-pro' ),
			'interior_color'                      => __( 'Interior Color', 'motors-car-dealership-classified-listings-pro' ),
		);

		$fields = array();
		foreach ( $base_fields as $key => $value ) {
			$fields[ $this->provider_slug . '_' . $key ] = $value;
		}

		return $fields;
	}

	/**
	 * Prepare vehicle data with additional description.
	 *
	 * @param array $fields Vehicle fields from API.
	 * @return array Prepared fields with description.
	 */
	private function prepare_vehicle_data( $fields ) {
		$display = array_filter(
			array(
				isset( $fields['make'] ) ? $fields['make'] : '',
				isset( $fields['model'] ) ? $fields['model'] : '',
				isset( $fields['year'] ) ? $fields['year'] : '',
				isset( $fields['description'] ) ? $fields['description'] : '',
			)
		);

		$fields['trim']        = implode( ' ', $display );
		$fields['trim_id']     = $fields['id'];
		$fields['provider_id'] = $this->provider_slug;

		if ( isset( $fields['bodies'] ) && is_array( $fields['bodies'] ) && ! empty( $fields['bodies'] ) ) {
			$body                     = $fields['bodies'][0];
			$fields['doors']          = isset( $body['doors'] ) ? $body['doors'] : '';
			$fields['seats']          = isset( $body['seats'] ) ? $body['seats'] : '';
			$fields['length']         = isset( $body['length'] ) ? $body['length'] : '';
			$fields['width']          = isset( $body['width'] ) ? $body['width'] : '';
			$fields['height']         = isset( $body['height'] ) ? $body['height'] : '';
			$fields['wheel_base']     = isset( $body['wheel_base'] ) ? $body['wheel_base'] : '';
			$fields['curb_weight']    = isset( $body['curb_weight'] ) ? $body['curb_weight'] : '';
			$fields['cargo_capacity'] = isset( $body['cargo_capacity'] ) ? $body['cargo_capacity'] : '';
			$fields['body_style']     = isset( $body['type'] ) ? $body['type'] : '';
		}

		if ( isset( $fields['engines'] ) && is_array( $fields['engines'] ) && ! empty( $fields['engines'] ) ) {
			$engine                  = $fields['engines'][0];
			$fields['engine_type']   = isset( $engine['engine_type'] ) ? $engine['engine_type'] : '';
			$fields['fuel_type']     = isset( $engine['fuel_type'] ) ? $engine['fuel_type'] : '';
			$fields['cylinders']     = isset( $engine['cylinders'] ) ? $engine['cylinders'] : '';
			$fields['size']          = isset( $engine['size'] ) ? $engine['size'] : '';
			$fields['horsepower_hp'] = isset( $engine['horsepower_hp'] ) ? $engine['horsepower_hp'] : '';
			$fields['torque_ft_lbs'] = isset( $engine['torque_ft_lbs'] ) ? $engine['torque_ft_lbs'] : '';
			$fields['valves']        = isset( $engine['valves'] ) ? $engine['valves'] : '';
		}

		if ( isset( $fields['transmissions'] ) && is_array( $fields['transmissions'] ) && ! empty( $fields['transmissions'] ) ) {
			$fields['transmission'] = isset( $fields['transmissions'][0]['description'] ) ? $fields['transmissions'][0]['description'] : '';
		}

		if ( isset( $fields['drive_types'] ) && is_array( $fields['drive_types'] ) && ! empty( $fields['drive_types'] ) ) {
			$fields['drive_type'] = isset( $fields['drive_types'][0]['description'] ) ? $fields['drive_types'][0]['description'] : '';
		}

		if ( isset( $fields['mileages'] ) && is_array( $fields['mileages'] ) && ! empty( $fields['mileages'] ) ) {
			$mileage                                       = $fields['mileages'][0];
			$fields['fuel_tank_capacity']                  = isset( $mileage['fuel_tank_capacity'] ) ? $mileage['fuel_tank_capacity'] : '';
			$fields['combined_mpg']                        = isset( $mileage['combined_mpg'] ) ? $mileage['combined_mpg'] : '';
			$fields['city_mpg']                            = isset( $mileage['epa_city_mpg'] ) ? $mileage['epa_city_mpg'] : '';
			$fields['highway_mpg']                         = isset( $mileage['epa_highway_mpg'] ) ? $mileage['epa_highway_mpg'] : '';
			$fields['battery_capacity_electric']           = isset( $mileage['battery_capacity_electric'] ) ? $mileage['battery_capacity_electric'] : '';
			$fields['range_electric']                      = isset( $mileage['range_electric'] ) ? $mileage['range_electric'] : '';
			$fields['epa_time_to_charge_hr_240v_electric'] = isset( $mileage['epa_time_to_charge_hr_240v_electric'] ) ? $mileage['epa_time_to_charge_hr_240v_electric'] : '';
			$fields['epa_kwh_100_mi_electric']             = isset( $mileage['epa_kwh_100_mi_electric'] ) ? $mileage['epa_kwh_100_mi_electric'] : '';
			$fields['epa_combined_mpg_electric']           = isset( $mileage['epa_combined_mpg_electric'] ) ? $mileage['epa_combined_mpg_electric'] : '';
			$fields['epa_city_mpg_electric']               = isset( $mileage['epa_city_mpg_electric'] ) ? $mileage['epa_city_mpg_electric'] : '';
			$fields['epa_highway_mpg_electric']            = isset( $mileage['epa_highway_mpg_electric'] ) ? $mileage['epa_highway_mpg_electric'] : '';
		}

		// Process exterior colors - take first color and prepare for mapping
		if ( isset( $fields['exterior_colors'] ) && is_array( $fields['exterior_colors'] ) && ! empty( $fields['exterior_colors'] ) ) {
			$first_color = $fields['exterior_colors'][0];
			if ( isset( $first_color['name'] ) ) {
				$fields['exterior_color'] = $first_color['name'];
				if ( isset( $first_color['rgb'] ) ) {
					$fields['exterior_color_rgb'] = $first_color['rgb'];
				}
			}
		}

		// Process interior colors - take first color and prepare for mapping
		if ( isset( $fields['interior_colors'] ) && is_array( $fields['interior_colors'] ) && ! empty( $fields['interior_colors'] ) ) {
			$first_color = $fields['interior_colors'][0];
			if ( isset( $first_color['name'] ) ) {
				$fields['interior_color'] = $first_color['name'];
				if ( isset( $first_color['rgb'] ) ) {
					$fields['interior_color_rgb'] = $first_color['rgb'];
				}
			}
		}

		return $fields;
	}

	/**
	 * Request trims list, trying v2 then v1 for compatibility.
	 *
	 * @param array $params Request parameters.
	 * @return array|false Trims data or false on failure.
	 */
	private function request_trims( $params ) {
		$query = $this->build_query_string( $params );
		// Try v2 first.
		$response = $this->make_request( 'trims/v2?' . $query );
		if ( false !== $response ) {
			if ( isset( $response['data'] ) && is_array( $response['data'] ) ) {
				return $response['data'];
			}
			if ( isset( $response['trims'] ) && is_array( $response['trims'] ) ) {
				return $response['trims'];
			}
		}
		// Fallback to v1.
		$response = $this->make_request( 'trims?' . $query );
		if ( false !== $response && isset( $response['data'] ) && is_array( $response['data'] ) ) {
			return $response['data'];
		}
		return false;
	}

	/**
	 * Get vehicle data by year, make, and model.
	 *
	 * @param string $make  Vehicle make.
	 * @param string $model Vehicle model.
	 * @param string $year  Vehicle year.
	 * @return array|false
	 */
	public function get_vehicle_by_ymm( $make, $model, $year ) {
		$cache_key      = 'vehicle_' . sanitize_key( $make ) . '_' . sanitize_key( $model ) . '_' . sanitize_key( $year );
		$cached_vehicle = $this->get_cached_data( $cache_key );
		if ( false !== $cached_vehicle ) {
			return $cached_vehicle;
		}

		$params = array(
			'make'  => $make,
			'model' => $model,
			'year'  => $year,
		);

		$items = $this->request_trims( $params );
		if ( is_array( $items ) ) {
			$result = array();
			foreach ( $items as $vehicle ) {
				// Get full data for each trim if we have an ID.
				if ( isset( $vehicle['id'] ) ) {
					$full_data = $this->get_full_data_by_trim( $vehicle['id'] );
					if ( $full_data ) {
						$result[] = $this->prepare_vehicle_data( $full_data );
					} else {
						// Fallback to basic data if full data not available.
						$result[] = $this->prepare_vehicle_data( $vehicle );
					}
				} else {
					$result[] = $this->prepare_vehicle_data( $vehicle );
				}
			}
			$this->cache_data( $cache_key, $result, 300 );
			return $result;
		}

		return false;
	}

	/**
	 * Get API keys configuration.
	 *
	 * @return array API keys configuration array.
	 */
	public function get_api_keys() {
		$config = array();

		$config['carapi_token'] = array(
			'label'        => __( 'API Token', 'motors-car-dealership-classified-listings-pro' ),
			'type'         => 'text',
			'column'       => 1,
			'value'        => '',
			'group'        => 'started',
			'dependency'   => array(
				array(
					'key'     => 'make_model_default_provider',
					'value'   => 'carapi',
					'compare' => '=',
				),
				array(
					'key'   => 'make_model_auto_complete_enabled',
					'value' => 'not_empty',
				),
			),
			'dependencies' => '&&',
		);

		$config['carapi_secret'] = array(
			'label'        => __( 'API Secret', 'motors-car-dealership-classified-listings-pro' ),
			'type'         => 'text',
			'column'       => 1,
			'value'        => '',
			'group'        => 'ended',
			'dependency'   => array(
				array(
					'key'     => 'make_model_default_provider',
					'value'   => 'carapi',
					'compare' => '=',
				),
				array(
					'key'   => 'make_model_auto_complete_enabled',
					'value' => 'not_empty',
				),
			),
			'dependencies' => '&&',
		);

		return $config;
	}

	/**
	 * Get configuration for all fields.
	 *
	 * @return array
	 */
	public function get_fields_config() {
		$fields         = $this->get_all_fields();
		$options_fields = $this->get_options_fields();

		$config = array();

		if ( $fields ) {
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
							'key'     => 'make_model_default_provider',
							'value'   => 'carapi',
							'compare' => '=',
						),
						array(
							'key'   => 'make_model_auto_complete_enabled',
							'value' => 'not_empty',
						),
					),
					'dependencies' => '&&',
				);

				if ( $index === $total_fields - 1 ) {
					$field_config['group'] = 'ended';
				}

				$config[ $field_name ] = $field_config;
			}
		}

		return $config;
	}

	/**
	 * Get all available makes.
	 *
	 * @return array|false
	 */
	public function get_makes() {
		$cache_key    = 'makes_list';
		$cached_makes = $this->get_cached_data( $cache_key );
		if ( false !== $cached_makes ) {
			return $cached_makes;
		}

		// Try v2 first.
		$response = $this->make_request( 'makes/v2' );
		if ( isset( $response['data'] ) && is_array( $response['data'] ) ) {
			$makes = array();
			foreach ( $response['data'] as $row ) {
				$name = isset( $row['name'] ) ? $row['name'] : ( isset( $row['make'] ) ? $row['make'] : '' );
				if ( $name ) {
					$makes[] = $name;
				}
			}
			$this->cache_data( $cache_key, $makes, 300 );
			return $makes;
		}

		// Fallback to v1.
		$response = $this->make_request( 'makes' );
		if ( isset( $response['data'] ) && is_array( $response['data'] ) ) {
			$makes = array();
			foreach ( $response['data'] as $row ) {
				if ( isset( $row['name'] ) ) {
					$makes[] = $row['name'];
				}
			}
			$this->cache_data( $cache_key, $makes, 300 );
			return $makes;
		}

		return false;
	}

	/**
	 * Get all available models for a make.
	 *
	 * @param string $make Vehicle make.
	 * @return array|false
	 */
	public function get_models( $make ) {
		$cache_key     = 'models_' . sanitize_key( $make );
		$cached_models = $this->get_cached_data( $cache_key );
		if ( false !== $cached_models ) {
			return $cached_models;
		}

		$params = array(
			'make' => $make,
		);

		$query = $this->build_query_string( $params );

		// Try v2 first.
		$response = $this->make_request( 'models/v2?' . $query );
		if ( isset( $response['data'] ) && is_array( $response['data'] ) ) {
			$models = array();
			foreach ( $response['data'] as $row ) {
				$name = isset( $row['name'] ) ? $row['name'] : ( isset( $row['model'] ) ? $row['model'] : '' );
				if ( $name ) {
					$models[] = $name;
				}
			}
			$this->cache_data( $cache_key, $models, 300 );
			return $models;
		}

		// Fallback to v1.
		$response = $this->make_request( 'models?' . $query );
		if ( isset( $response['data'] ) && is_array( $response['data'] ) ) {
			$models = array();
			foreach ( $response['data'] as $row ) {
				if ( isset( $row['name'] ) ) {
					$models[] = $row['name'];
				}
			}
			$this->cache_data( $cache_key, $models, 300 );
			return $models;
		}

		return false;
	}

	/**
	 * Get all available years for a make and model.
	 *
	 * @param string $make  Vehicle make.
	 * @param string $model Vehicle model.
	 * @return array|false
	 */
	public function get_years( $make, $model ) {
		$cache_key    = 'years_' . sanitize_key( $make ) . '_' . sanitize_key( $model );
		$cached_years = $this->get_cached_data( $cache_key );
		if ( false !== $cached_years ) {
			return $cached_years;
		}

		$params = array(
			'make'  => $make,
			'model' => $model,
		);

		$query = $this->build_query_string( $params );

		// Try v2 first.
		$response = $this->make_request( 'years/v2?' . $query );
		if ( is_array( $response ) ) {
			$years = array();
			if ( isset( $response['data'] ) && is_array( $response['data'] ) ) {
				foreach ( $response['data'] as $row ) {
					$val = isset( $row['year'] ) ? $row['year'] : ( isset( $row['name'] ) ? $row['name'] : null );
					if ( null !== $val ) {
						$years[] = (int) $val;
					}
				}
			} elseif ( isset( $response['years'] ) && is_array( $response['years'] ) ) {
				foreach ( $response['years'] as $val ) {
					$years[] = (int) $val;
				}
			}
			if ( ! empty( $years ) ) {
				rsort( $years );
				$this->cache_data( $cache_key, $years, 300 );
				return $years;
			}
		}

		// Fallback to v1.
		$response = $this->make_request( 'years?' . $query );
		if ( is_array( $response ) && isset( $response['data'] ) && is_array( $response['data'] ) ) {
			$years = array();
			foreach ( $response['data'] as $row ) {
				if ( isset( $row['year'] ) ) {
					$years[] = (int) $row['year'];
				}
			}
			if ( ! empty( $years ) ) {
				rsort( $years );
				$this->cache_data( $cache_key, $years, 300 );
				return $years;
			}
		}

		// Final fallback: derive years from trims list.
		$trims = $this->request_trims( $params );
		if ( is_array( $trims ) ) {
			$years = array();
			foreach ( $trims as $row ) {
				if ( isset( $row['year'] ) ) {
					$years[] = (int) $row['year'];
				}
			}
			$years = array_values( array_unique( $years ) );
			rsort( $years );
			if ( ! empty( $years ) ) {
				$this->cache_data( $cache_key, $years, 300 );
				return $years;
			}
		}

		return false;
	}

	/**
	 * Search vehicles by criteria.
	 *
	 * @param array $criteria Search criteria.
	 * @return array|false
	 */
	public function search_vehicles( $criteria ) {
		$cache_key      = 'search_' . md5( serialize( $criteria ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_serialize
		$cached_results = $this->get_cached_data( $cache_key );
		if ( false !== $cached_results ) {
			return $cached_results;
		}

		$params = array();
		foreach ( $criteria as $key => $value ) {
			if ( ! empty( $value ) ) {
				$params[ $key ] = $value;
			}
		}

		$items = $this->request_trims( $params );
		if ( false !== $items ) {
			$results = $items;
			$this->cache_data( $cache_key, $results, 300 );
			return $results;
		}

		return false;
	}

	/**
	 * Get full details by trim id (trim + specs + engines + equipment) for UI after trim selection.
	 *
	 * @param int $trim_id Trim ID.
	 * @return array|false Full trim data or false on failure.
	 */
	public function get_full_data_by_trim( $trim_id ) {
		$trim_id = (int) $trim_id;
		if ( $trim_id <= 0 ) {
			return false;
		}

		$cache_key = 'full_trim_' . $trim_id;
		$cached    = $this->get_cached_data( $cache_key );
		if ( false !== $cached ) {
			return $cached;
		}

		$payload = array(
			'trim'      => array(),
			'specs'     => array(),
			'engines'   => array(),
			'equipment' => array(),
		);

		// Use the correct endpoint for getting full trim data by ID.
		$trim_resp = $this->make_request( 'trims/v2/' . rawurlencode( (string) $trim_id ) );

		// Return the full response as is.
		if ( isset( $trim_resp['data'] ) ) {
			$payload = (array) $trim_resp['data'];
		} elseif ( isset( $trim_resp ) && is_array( $trim_resp ) ) {
			$payload = (array) $trim_resp;
		}

		$this->cache_data( $cache_key, $payload, 300 );
		return $payload;
	}
}
