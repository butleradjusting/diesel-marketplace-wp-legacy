<?php
/**
 * Abstract VIN Provider Class.
 *
 * @package MotorsVehiclesListing\Pro\Addons\CarInfoAutoComplite\Providers
 * @since 1.0.0
 */

namespace Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite;

/**
 * Abstract class for VIN decoder providers.
 *
 * This class provides a common interface for different VIN decoder services
 * like Vindecoder, NHTSA, Marketcheck, etc.
 */
abstract class VinSearchProvider {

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
	 * Get vehicle information by VIN.
	 *
	 * @param string $vin Vehicle Identification Number.
	 * @return array|false Vehicle data or false on failure.
	 */
	abstract public function get_vehicle_by_vin( $vin );

	/**
	 * Get all available fields from provider.
	 *
	 * @return array Array of field keys and labels.
	 */
	abstract public function get_all_fields();

	/**
	 * Get provider name.
	 *
	 * @return string
	 */
	public function get_provider_name() {
		return $this->provider_name;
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

		$defaults = array(
			'timeout' => $this->timeout,
			'headers' => array(
				'User-Agent' => 'Motors-Vehicles-Listing/1.0',
			),
		);

		$args = wp_parse_args( $args, $defaults );

		$response = wp_remote_get( $url, $args );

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
	 * Validate VIN format.
	 *
	 * @param string $vin Vehicle Identification Number.
	 * @return bool
	 */
	protected function validate_vin( $vin ) {
		$vin = strtoupper( str_replace( ' ', '', $vin ) );
		if ( strlen( $vin ) !== 17 ) {
			return false;
		}
		if ( ! preg_match( '/^[A-HJ-NPR-Z0-9]{17}$/', $vin ) ) {
			return false;
		}
		return true;
	}

	/**
	 * Clean and format VIN.
	 *
	 * @param string $vin Vehicle Identification Number.
	 * @return string|false Cleaned VIN or false if invalid.
	 */
	protected function clean_vin( $vin ) {
		if ( ! $this->validate_vin( $vin ) ) {
			return false;
		}

		return strtoupper( str_replace( ' ', '', $vin ) );
	}

	/**
	 * Format vehicle data to standard format.
	 *
	 * @param array $raw_data Raw data from API.
	 * @return array Formatted vehicle data.
	 */
	abstract protected function format_vehicle_data( $raw_data );

	/**
	 * Check if provider is available.
	 *
	 * @return bool
	 */
	public function is_available() {
		return ! empty( $this->api_key ) && ! empty( $this->api_url );
	}

	/**
	 * Get error message.
	 *
	 * @param string $error_code Error code.
	 * @return string
	 */
	protected function get_error_message( $error_code ) {
		$messages = array(
			'invalid_vin' => __( 'Invalid VIN format', 'motors-car-dealership-classified-listings-pro' ),
			'api_error'   => __( 'API request failed', 'motors-car-dealership-classified-listings-pro' ),
			'not_found'   => __( 'Vehicle not found', 'motors-car-dealership-classified-listings-pro' ),
		);

		return isset( $messages[ $error_code ] ) ? $messages[ $error_code ] : __( 'Unknown error', 'motors-car-dealership-classified-listings-pro' );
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
	 * Get vehicle by VIN from provider.
	 *
	 * @param string $vin Vehicle Identification Number.
	 * @return array|false Vehicle data or false on failure.
	 */
	public static function get_vehicle_by_vin_from_provider( $vin ) {
		$provider = self::get_current_provider();
		return $provider->get_vehicle_by_vin( $vin );
	}

	/**
	 * Get provider.
	 *
	 * @return object|null
	 */
	public static function get_current_provider() {
		$selected_provider = apply_filters( 'motors_vl_get_nuxy_mod', 'nhtsa', 'vin_search_default_provider' );

		$providers = array(
			'nhtsa'       => 'Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers\NHTSAProvider',
			'carapivin'   => 'Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers\CarAPIvinProvider',
			'vindecoder'  => 'Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers\VindecoderProvider',
			'marketcheck' => 'Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers\MarketCheckProvider',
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
	 * Get current provider name.
	 *
	 * @return string|null
	 */
	public static function get_current_provider_name() {
		$provider = self::get_current_provider();
		if ( $provider ) {
			return $provider->get_provider_name();
		}
		return null;
	}
}
