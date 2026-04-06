<?php
/**
 * Abstract YMMA Provider Class.
 *
 * @package MotorsVehiclesListing\Pro\Addons\CarInfoAutoComplite\Providers
 * @since 1.0.0
 */

namespace Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite;

/**
 * Abstract class for YMMA (Year, Make, Model, Additional) providers.
 *
 * This class provides a common interface for different vehicle data services
 * that work with make/model/year combinations like OpenDataSoft, CarAPI, etc.
 */
abstract class YMMASearchProvider {

	/**
	 * Provider name.
	 *
	 * @var string
	 */
	protected $provider_name;

	/**
	 * Provider slug.
	 *
	 * @var string
	 */
	protected $provider_slug;

	/**
	 * API base URL.
	 *
	 * @var string
	 */
	protected $api_url;

	/**
	 * API key for the provider.
	 *
	 * @var string
	 */
	protected $api_key;

	/**
	 * Request timeout in seconds.
	 *
	 * @var int
	 */
	protected $timeout = 30;

	/**
	 * Constructor.
	 *
	 * @param string $api_key API key for the provider.
	 */
	public function __construct( $api_key = '' ) {
		$this->api_key = $api_key;
		$this->init();
	}

	/**
	 * Initialize provider specific settings.
	 *
	 * @return void
	 */
	abstract protected function init();

	/**
	 * Get vehicle information by make, model, and year.
	 *
	 * @param string $make  Vehicle make.
	 * @param string $model Vehicle model.
	 * @param int    $year  Vehicle year.
	 * @return array|false Vehicle data or false on failure.
	 */
	abstract public function get_vehicle_by_ymm( $make, $model, $year );

	/**
	 * Get all makes available.
	 *
	 * @return array|false List of makes or false on failure.
	 */
	abstract public function get_makes();

	/**
	 * Get models for specific make.
	 *
	 * @param string $make Vehicle make.
	 * @return array|false List of models or false on failure.
	 */
	abstract public function get_models( $make );

	/**
	 * Get years for specific make and model.
	 *
	 * @param string $make  Vehicle make.
	 * @param string $model Vehicle model.
	 * @return array|false List of years or false on failure.
	 */
	abstract public function get_years( $make, $model );

	/**
	 * Search vehicles by criteria.
	 *
	 * @param array $criteria Search criteria (make, model, year, fuel_type, etc.).
	 * @return array|false Vehicle data or false on failure.
	 */
	abstract public function search_vehicles( $criteria );

	/**
	 * Get provider name.
	 *
	 * @return string
	 */
	public function get_provider_name() {
		return $this->provider_name;
	}

	/**
	 * Get provider slug.
	 *
	 * @return string
	 */
	public function get_provider_slug() {
		return $this->provider_slug;
	}

	/**
	 * Get API URL.
	 *
	 * @return string
	 */
	public function get_api_url() {
		return $this->api_url;
	}

	/**
	 * Make HTTP request to the API.
	 *
	 * @param string $endpoint API endpoint.
	 * @param array  $args     Request arguments.
	 * @return array|false Response data or false on failure.
	 */
	abstract protected function make_request( $endpoint, $args = array() );

	/**
	 * Make POST request to the API.
	 *
	 * @param string $endpoint API endpoint.
	 * @param array  $data     POST data.
	 * @param array  $args     Request arguments.
	 * @return array|false Response data or false on failure.
	 */
	abstract protected function make_post_request( $endpoint, $data = array(), $args = array() );

	/**
	 * Build query string from parameters.
	 *
	 * @param array $params Query parameters.
	 * @return string
	 */
	protected function build_query_string( $params ) {
		$params = array_filter(
			$params,
			function( $value ) {
				return ! empty( $value );
			}
		);

		$query = http_build_query( $params );
		return $query;
	}

	/**
	 * Check if provider is available.
	 *
	 * @return bool
	 */
	public function is_available() {
		return ! empty( $this->api_url );
	}

	/**
	 * Cache data for specified time.
	 *
	 * @param string $key    Cache key.
	 * @param mixed  $data   Data to cache.
	 * @param int    $expiry Expiry time in seconds (default: 3600 = 1 hour).
	 * @return bool
	 */
	protected function cache_data( $key, $data, $expiry = 3600 ) {
		$cache_key = 'ymma_provider_' . $this->provider_name . '_' . $key;
		return set_transient( $cache_key, $data, $expiry );
	}

	/**
	 * Get cached data.
	 *
	 * @param string $key Cache key.
	 * @return mixed|false Cached data or false if not found.
	 */
	protected function get_cached_data( $key ) {
		$cache_key = 'ymma_provider_' . $this->provider_name . '_' . $key;
		return get_transient( $cache_key );
	}

	/**
	 * Delete cached data.
	 *
	 * @param string $key Cache key.
	 * @return bool
	 */
	protected function delete_cached_data( $key ) {
		$cache_key = 'ymma_provider_' . $this->provider_name . '_' . $key;
		return delete_transient( $cache_key );
	}

	/**
	 * Get all fields.
	 *
	 * @return array
	 */
	public function get_all_fields() {
		return array();
	}

	/**
	 * Get provider credential fields for settings UI.
	 *
	 * @return array
	 */
	public function get_api_keys() {
		return array();
	}

	/**
	 * Get options fields.
	 *
	 * @return array
	 */
	public function get_options_fields() {
		$options        = get_option( 'stm_vehicle_listing_options' );
		$options_fields = array(
			'' => __( 'Select Option', 'motors-car-dealership-classified-listings-pro' ),
		);
		if ( ! empty( $options ) && is_array( $options ) ) {
			foreach ( $options as $option ) {
				$options_fields[ $option['slug'] ] = $option['single_name'];
			}
		}
		return $options_fields;
	}

	/**
	 * Get fields config.
	 *
	 * @return array
	 */
	public function get_fields_config() {
		return array();
	}

	/**
	 * Get full data by selected trim (for providers that support it).
	 * Default: not supported.
	 *
	 * @param int $trim_id
	 * @return array|false
	 */
	public function get_full_data_by_trim( $trim_id ) {
		return false;
	}

	/**
	 * Get current provider instance based on settings.
	 *
	 * @return YMMASearchProvider|null
	 */
	public static function get_current_provider() {
		$selected_provider = apply_filters( 'motors_vl_get_nuxy_mod', 'opendatasoft', 'make_model_default_provider' );

		$providers = array(
			'opendatasoft' => 'Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers\OpenDataSoftProvider',
			'carapi'       => 'Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers\CarAPIProvider',
		);

		if ( isset( $providers[ $selected_provider ] ) ) {
			$provider_class = $providers[ $selected_provider ];

			if ( class_exists( $provider_class ) ) {
				return new $provider_class();
			}
		}

		return null;
	}

	/**
	 * Get makes from current provider.
	 *
	 * @return array|false
	 */
	public static function get_makes_from_provider() {
		$provider = self::get_current_provider();
		if ( ! $provider ) {
			return false;
		}

		return $provider->get_makes();
	}

	/**
	 * Get models for specific make from current provider.
	 *
	 * @param string $make Vehicle make.
	 * @return array|false
	 */
	public static function get_models_from_provider( $make ) {
		$provider = self::get_current_provider();
		if ( ! $provider || empty( $make ) ) {
			return false;
		}

		return $provider->get_models( $make );
	}

	/**
	 * Get years for specific make and model from current provider.
	 *
	 * @param string $make  Vehicle make.
	 * @param string $model Vehicle model.
	 * @return array|false
	 */
	public static function get_years_from_provider( $make, $model ) {
		$provider = self::get_current_provider();
		if ( ! $provider || empty( $make ) || empty( $model ) ) {
			return false;
		}

		return $provider->get_years( $make, $model );
	}

	/**
	 * Get vehicle information by make, model, and year from current provider.
	 *
	 * @param string $make  Vehicle make.
	 * @param string $model Vehicle model.
	 * @param int    $year  Vehicle year.
	 * @return array|false
	 */
	public static function get_vehicle_by_ymm_from_provider( $make, $model, $year ) {
		$provider = self::get_current_provider();
		if ( ! $provider || empty( $make ) || empty( $model ) || empty( $year ) ) {
			return false;
		}

		return $provider->get_vehicle_by_ymm( $make, $model, $year );
	}

	/**
	 * Check if current provider is available.
	 *
	 * @return bool
	 */
	public static function is_provider_available() {
		$provider = self::get_current_provider();
		return $provider && $provider->is_available();
	}

	/**
	 * Get current provider name.
	 *
	 * @return string
	 */
	public static function get_current_provider_name() {
		$provider = self::get_current_provider();
		if ( $provider ) {
			return $provider->get_provider_name();
		}
		return '';
	}
}
