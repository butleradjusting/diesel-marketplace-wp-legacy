<?php
/**
 * OpenDataSoftProvider class for vehicle data autocomplete.
 *
 * @package Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers
 */

namespace Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers;

use Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\YMMASearchProvider;

/**
 * Class OpenDataSoftProvider
 */
class OpenDataSoftProvider extends YMMASearchProvider {

	/**
	 * Initialize provider properties.
	 *
	 * @return void
	 */
	protected function init() {
		$this->provider_name = 'OpenDataSoft';
		$this->provider_slug = 'opendatasoft';
		$this->api_url       = 'https://public.opendatasoft.com/api/';
	}

	/**
	 * Make GET request to the API.
	 *
	 * @param string $endpoint API endpoint.
	 * @param array  $args     Request arguments.
	 * @return array|false Response data or false on failure.
	 */
	protected function make_request( $endpoint, $args = array() ) {
		$url = $this->api_url . $endpoint;

		$defaults = array(
			'timeout'   => $this->timeout,
			'headers'   => array(
				'User-Agent' => 'Motors-Vehicles-Listing/1.0',
			),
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

		if ( json_last_error() !== JSON_ERROR_NONE ) {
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
		$url = $this->api_url . $endpoint;

		$defaults = array(
			'timeout'   => $this->timeout,
			'headers'   => array(
				'User-Agent'   => 'Motors-Vehicles-Listing/1.0',
				'Content-Type' => 'application/json',
			),
			'body'      => json_encode( $data ),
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
	 * Get all available fields for the provider.
	 *
	 * @return array
	 */
	public function get_all_fields() {
		$base_fields = array(
			'make'       => __( 'Make', 'motors-car-dealership-classified-listings-pro' ),
			'model'      => __( 'Model', 'motors-car-dealership-classified-listings-pro' ),
			'year'       => __( 'Year', 'motors-car-dealership-classified-listings-pro' ),
			'drive'      => __( 'Drive', 'motors-car-dealership-classified-listings-pro' ),
			'trany'      => __( 'Transmission', 'motors-car-dealership-classified-listings-pro' ),
			'trans_dscr' => __( 'Transmission Description', 'motors-car-dealership-classified-listings-pro' ),
			'fueltype1'  => __( 'Fuel Type', 'motors-car-dealership-classified-listings-pro' ),
			'eng_dscr'   => __( 'Engine Description', 'motors-car-dealership-classified-listings-pro' ),
			'displ'      => __( 'Displacement', 'motors-car-dealership-classified-listings-pro' ),
			'cylinders'  => __( 'Cylinders', 'motors-car-dealership-classified-listings-pro' ),
			'atvtype'    => __( 'ATV Type', 'motors-car-dealership-classified-listings-pro' ),
			'evmotor'    => __( 'Electric Motor', 'motors-car-dealership-classified-listings-pro' ),
			'vclass'     => __( 'Vehicle Class', 'motors-car-dealership-classified-listings-pro' ),
			'charge240'  => __( 'Time to charge at 240V', 'motors-car-dealership-classified-listings-pro' ),
			'charge120'  => __( 'Time to charge at 120V', 'motors-car-dealership-classified-listings-pro' ),
			'combe'      => __( 'Combined electricity consumption', 'motors-car-dealership-classified-listings-pro' ),
			'city08'     => __( 'City Mpg', 'motors-car-dealership-classified-listings-pro' ),
			'highway08'  => __( 'Highway Mpg', 'motors-car-dealership-classified-listings-pro' ),
			'ucity'      => __( 'Unadjusted City Mpg', 'motors-car-dealership-classified-listings-pro' ),
			'uhighway'   => __( 'Unadjusted Highway Mpg', 'motors-car-dealership-classified-listings-pro' ),
			'lv2'        => __( '2 Door Luggage Volume', 'motors-car-dealership-classified-listings-pro' ),
			'lv4'        => __( '4 Door Luggage Volume', 'motors-car-dealership-classified-listings-pro' ),
			'pv2'        => __( '2 Door Passenger Volume', 'motors-car-dealership-classified-listings-pro' ),
			'pv4'        => __( '4 Door Passenger Volume', 'motors-car-dealership-classified-listings-pro' ),
			'createdon'  => __( 'Created On', 'motors-car-dealership-classified-listings-pro' ),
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
		$trim = array_filter(
			array(
				isset( $fields['make'] ) ? $fields['make'] : '',
				isset( $fields['model'] ) ? $fields['model'] : '',
				isset( $fields['year'] ) ? $fields['year'] : '',
				isset( $fields['eng_dscr'] ) ? $fields['eng_dscr'] : '',
				isset( $fields['trany'] ) ? $fields['trany'] : '',
			)
		);

		$fields['trim']        = implode( ' ', $trim );
		$fields['provider_id'] = $this->provider_slug;

		return $fields;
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
			'dataset'      => 'all-vehicles-model',
			'refine.make'  => $make,
			'refine.model' => $model,
			'refine.year'  => $year,
			'rows'         => 10,
			'sort'         => 'modifiedon',
		);

		$query    = $this->build_query_string( $params );
		$endpoint = 'records/1.0/search/?' . $query;

		$response = $this->make_request( $endpoint );

		if ( isset( $response['records'] ) && is_array( $response['records'] ) ) {
			$result = array();
			foreach ( $response['records'] as $record ) {
				if ( isset( $record['fields'] ) ) {
					$result[] = $this->prepare_vehicle_data( $record['fields'] );
				}
			}
			$this->cache_data( $cache_key, $result, 300 );

			return $result;
		}

		return false;
	}

	/**
	 * Get configuration for all fields.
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
				'label'         => $field_label,
				'type'          => 'select',
				'column'        => 2,
				'options'       => $options_fields,
				'value'         => '',
				'dependency'    => array(
					array(
						'key'     => 'make_model_default_provider',
						'value'   => 'opendatasoft',
						'compare' => '=',
					),
					array(
						'key'   => 'make_model_auto_complete_enabled',
						'value' => 'not_empty',
					),
				),
				'dependencies' => '&&',
			);

			$config[ $field_name ] = $field_config;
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

		$endpoint = 'explore/v2.1/catalog/datasets/all-vehicles-model/records?select=make&group_by=make&order_by=make ASC&limit=500';

		$response = $this->make_request( $endpoint );

		if ( isset( $response['results'] ) && is_array( $response['results'] ) ) {
			$makes = array_map(
				function( $row ) {
					return $row['make'];
				},
				$response['results']
			);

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

		$endpoint = 'explore/v2.1/catalog/datasets/all-vehicles-model/records?select=model&group_by=model&order_by=model ASC&limit=500&where=make="' . urlencode( $make ) . '"';

		$response = $this->make_request( $endpoint );

		if ( isset( $response['results'] ) && is_array( $response['results'] ) && count( $response['results'] ) > 0 ) {
			$models = array_map(
				function( $row ) {
					return $row['model'];
				},
				$response['results']
			);

			$this->cache_data( $cache_key, $models, 300 );

			return $models;
		}

		$endpoint = 'explore/v2.1/catalog/datasets/all-vehicles-model/records?select=model&group_by=model&order_by=model ASC&limit=500&refine=make:"' . urlencode( $make ) . '"';

		$response = $this->make_request( $endpoint );

		if ( isset( $response['results'] ) && is_array( $response['results'] ) && count( $response['results'] ) > 0 ) {
			$models = array_map(
				function( $row ) {
					return $row['model'];
				},
				$response['results']
			);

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

		$endpoint = 'explore/v2.1/catalog/datasets/all-vehicles-model/records?select=year&group_by=year&order_by=year DESC&limit=100&where=make="' . urlencode( $make ) . '" AND model="' . urlencode( $model ) . '"';

		$response = $this->make_request( $endpoint );

		if ( isset( $response['results'] ) && is_array( $response['results'] ) && count( $response['results'] ) > 0 ) {
			$years = array_map(
				function( $row ) {
					return $row['year'];
				},
				$response['results']
			);

			$this->cache_data( $cache_key, $years, 300 );

			return $years;
		}

		$endpoint = 'explore/v2.1/catalog/datasets/all-vehicles-model/records?select=year&group_by=year&order_by=year DESC&limit=100&refine=make:"' . urlencode( $make ) . '",model:"' . urlencode( $model ) . '"';

		$response = $this->make_request( $endpoint );

		if ( isset( $response['results'] ) && is_array( $response['results'] ) && count( $response['results'] ) > 0 ) {
			$years = array_map(
				function( $row ) {
					return $row['year'];
				},
				$response['results']
			);

			$this->cache_data( $cache_key, $years, 300 );

			return $years;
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
		$cache_key      = 'search_' . md5( serialize( $criteria ) );
		$cached_results = $this->get_cached_data( $cache_key );
		if ( false !== $cached_results ) {
			return $cached_results;
		}

		$params = array();
		foreach ( $criteria as $key => $value ) {
			if ( ! empty( $value ) ) {
				$params[ "refine.$key" ] = $value;
			}
		}
		$params['rows'] = 50;
		$query          = $this->build_query_string( $params );
		$endpoint       = 'explore/v2.1/catalog/datasets/all-vehicles-model/records?' . $query;
		$response       = $this->make_request( $endpoint );

		$results = isset( $response['results'] ) ? $response['results'] : false;

		if ( false !== $results ) {
			$this->cache_data( $cache_key, $results, 300 );
		}

		return $results;
	}
}
