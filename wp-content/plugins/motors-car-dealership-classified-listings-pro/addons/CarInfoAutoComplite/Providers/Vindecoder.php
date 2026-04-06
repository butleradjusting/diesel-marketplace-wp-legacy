<?php
/**
 * Vindecoder API Provider.
 *
 * @package Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers
 */

namespace Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers;

use Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\VinSearchProvider;

/**
 * Vindecoder Provider class.
 */
class VindecoderProvider extends VinSearchProvider {

	/**
	 * Initialize provider.
	 *
	 * @return void
	 */
	protected function init() {
		$this->provider_name = 'Vindecoder';
		$this->provider_slug = 'vindecoder';
		$this->api_url       = 'https://api.vindecoder.eu/3.2/';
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

		// Get API keys from settings.
		$api_key    = $this->get_api_key_from_settings();
		$api_secret = $this->get_api_secret_from_settings();

		if ( empty( $api_key ) || empty( $api_secret ) ) {
			return false;
		}

		// Generate control sum for Vindecoder API.
		$id         = 'decode';
		$controlsum = substr( sha1( "{$vin}|{$id}|{$api_key}|{$api_secret}" ), 0, 10 );

		// Build URL with correct format.
		$url = "https://api.vindecoder.eu/3.2/{$api_key}/{$controlsum}/decode/{$vin}.json";

		$args = array(
			'timeout' => $this->timeout,
			'headers' => array(
				'User-Agent' => 'Motors-Vehicles-Listing/1.0',
				'Accept'     => 'application/json',
			),
		);

		$response = wp_remote_get( $url, $args );

		if ( is_wp_error( $response ) ) {
			return false;
		}

		$body = wp_remote_retrieve_body( $response );
		$code = wp_remote_retrieve_response_code( $response );

		if ( 200 !== $code ) {
			return false;
		}

		$response_data = json_decode( $body, true );

		if ( false === $response_data ) {
			return false;
		}

		// Check for API errors.
		if ( isset( $response_data['error'] ) ) {
			return false;
		}

		return $this->format_vehicle_data( $response_data );
	}

	/**
	 * Get API key from settings.
	 *
	 * @return string
	 */
	private function get_api_key_from_settings() {
		return apply_filters( 'motors_vl_get_nuxy_mod', '', 'vindecoder_api_key' );
	}

	/**
	 * Get API secret from settings.
	 *
	 * @return string
	 */
	private function get_api_secret_from_settings() {
		return apply_filters( 'motors_vl_get_nuxy_mod', '', 'vindecoder_api_secret' );
	}

	/**
	 * Format vehicle data.
	 *
	 * @param array $raw_data Raw data.
	 *
	 * @return array
	 */
	protected function format_vehicle_data( $raw_data ) {

		if ( empty( $raw_data ) || ! isset( $raw_data['decode'] ) ) {
			return array();
		}

		$decode         = $raw_data['decode'];
		$formatted_data = array(
			'Results' => array(
				array(
					'VIN' => '', // Will be filled from decode data.
				),
			),
		);

		// Process decode data - each item has label and value properties.
		foreach ( $decode as $item ) {
			if ( isset( $item['label'] ) && isset( $item['value'] ) ) {
				$label = $item['label'];
				$value = $item['value'];

				// Handle array values properly.
				if ( is_array( $value ) ) {
					$value = implode( ', ', $value );
				}

				// Map Vindecoder labels to our standard field names.
				$field_mapping = array(
					'Make'                                      => 'Make',
					'Model'                                     => 'Model',
					'Trim'                                      => 'Trim',
					'Model Year'                                => 'ModelYear',
					'Body'                                      => 'Body',
					'Series'                                    => 'Series',
					'Fuel Type - Primary'                       => 'FuelTypePrimary',
					'Engine Model'                              => 'EngineModel',
					'Engine Cylinders Position'                 => 'EngineCylindersPosition',
					'Engine Displacement (ccm)'                 => 'EngineDisplacement',
					'Battery Capacity (kWh)'                    => 'BatteryCapacity',
					'Transmission'                              => 'Transmission',
					'Drive'                                     => 'Drive',
					'Number of Doors'                           => 'NumberofDoors',
					'Number of Seats'                           => 'NumberofSeats',
					'Wheel Size'                                => 'WheelSize',
					'Wheel Rims Size'                           => 'WheelRimsSize',
					'Engine Cylinders'                          => 'EngineCylinders',
					'Engine Power (HP)'                         => 'EnginePowerHP',
					'Engine Power (kW)'                         => 'EnginePower',
					'Engine Position'                           => 'EnginePosition',
					'Engine Torque (RPM)'                       => 'EngineTorque',
					'Engine Oil Capacity (l)'                   => 'EngineOilCapacity',
					'Engine Turbine'                            => 'EngineTurbine',
					'Engine (full)'                             => 'EngineDescription',
					'Battery Type'                              => 'BatteryType',
					'Fuel System'                               => 'FuelSystem',
					'Fuel Capacity (l)'                         => 'FuelCapacity',
					'Fuel Consumption Urban (l/100km)'          => 'FuelConsumptionUrban',
					'Fuel Consumption Extra Urban (l/100km)'    => 'FuelConsumptionExtraUrban',
					'Fuel Consumption Combined (l/100km)'       => 'FuelConsumptionCombined',
					'Number of Gears'                           => 'NumberofGears',
					'Length (mm)'                               => 'Length',
					'Height (mm)'                               => 'Height',
					'Width (mm)'                                => 'Width',
					'Wheelbase (mm)'                            => 'Wheelbase',
					'Max Weight (kg)'                           => 'MaxWeight',
					'Max Speed (km/h)'                          => 'MaxSpeed',
					'Acceleration 0-100 km/h (s)'               => 'Acceleration',
					'Maximum Trunk Capacity (l)'                => 'MaximumTrunkCapacity',
					'Front Brakes'                              => 'FrontBrakes',
					'Rear Brakes'                               => 'RearBrakes',
					'Power Steering'                            => 'PowerSteering',
					'Steering Type'                             => 'SteeringType',
					'Front Suspension'                          => 'FrontSuspension',
					'Rear Suspension'                           => 'RearSuspension',
					'Odometer (km)'                             => 'Odometer',
					'Plant Country'                             => 'PlantCountry',
					'Plant City'                                => 'PlantCity',
					'VIN'                                       => 'VIN',
				);

				// Map the label to our standard field name.
				if ( isset( $field_mapping[ $label ] ) ) {
					$formatted_data['Results'][0][ $field_mapping[ $label ] ] = $value;
				} else {
					// For unmapped fields, use the original label.
					$formatted_data['Results'][0][ $label ] = $value;
				}
			}
		}

		return $formatted_data;
	}

	/**
	 * Get all fields.
	 *
	 * @return array
	 */
	public function get_all_fields() {
		$base_fields = array(
			'Make'                      => __( 'Make', 'motors-car-dealership-classified-listings-pro' ),
			'Model'                     => __( 'Model', 'motors-car-dealership-classified-listings-pro' ),
			'Trim'                      => __( 'Trim', 'motors-car-dealership-classified-listings-pro' ),
			'ModelYear'                 => __( 'Year', 'motors-car-dealership-classified-listings-pro' ),
			'Body'                      => __( 'Body', 'motors-car-dealership-classified-listings-pro' ),
			'Series'                    => __( 'Series', 'motors-car-dealership-classified-listings-pro' ),
			'FuelTypePrimary'           => __( 'Fuel Type', 'motors-car-dealership-classified-listings-pro' ),
			'EngineModel'               => __( 'Engine Model', 'motors-car-dealership-classified-listings-pro' ),
			'EngineCylindersPosition'   => __( 'Engine Cylinders Position', 'motors-car-dealership-classified-listings-pro' ),
			'EngineDisplacement'        => __( 'Engine Displacement (ccm)', 'motors-car-dealership-classified-listings-pro' ),
			'BatteryCapacity'           => __( 'Battery Capacity (kWh)', 'motors-car-dealership-classified-listings-pro' ),
			'Transmission'              => __( 'Transmission', 'motors-car-dealership-classified-listings-pro' ),
			'Drive'                     => __( 'Drive', 'motors-car-dealership-classified-listings-pro' ),
			'NumberofDoors'             => __( 'Number of Doors', 'motors-car-dealership-classified-listings-pro' ),
			'NumberofSeats'             => __( 'Number of Seats', 'motors-car-dealership-classified-listings-pro' ),
			'WheelSize'                 => __( 'Wheel Size', 'motors-car-dealership-classified-listings-pro' ),
			'WheelRimsSize'             => __( 'Wheel Rims Size', 'motors-car-dealership-classified-listings-pro' ),
			'Odometer'                  => __( 'Odometer (km)', 'motors-car-dealership-classified-listings-pro' ),
			'EngineCylinders'           => __( 'Engine Cylinders', 'motors-car-dealership-classified-listings-pro' ),
			'EnginePowerHP'             => __( 'Engine Power (HP)', 'motors-car-dealership-classified-listings-pro' ),
			'EnginePower'               => __( 'Engine Power (kW)', 'motors-car-dealership-classified-listings-pro' ),
			'EnginePosition'            => __( 'Engine Position', 'motors-car-dealership-classified-listings-pro' ),
			'EngineTorque'              => __( 'Engine Torque (RPM)', 'motors-car-dealership-classified-listings-pro' ),
			'EngineOilCapacity'         => __( 'Engine Oil Capacity (l)', 'motors-car-dealership-classified-listings-pro' ),
			'EngineTurbine'             => __( 'Engine Turbine', 'motors-car-dealership-classified-listings-pro' ),
			'EngineDescription'         => __( 'Engine Description', 'motors-car-dealership-classified-listings-pro' ),
			'BatteryType'               => __( 'Battery Type', 'motors-car-dealership-classified-listings-pro' ),
			'FuelSystem'                => __( 'Fuel System', 'motors-car-dealership-classified-listings-pro' ),
			'FuelCapacity'              => __( 'Fuel Capacity (l)', 'motors-car-dealership-classified-listings-pro' ),
			'FuelConsumptionUrban'      => __( 'Fuel Consumption Urban (l/100km)', 'motors-car-dealership-classified-listings-pro' ),
			'FuelConsumptionExtraUrban' => __( 'Fuel Consumption Extra Urban (l/100km)', 'motors-car-dealership-classified-listings-pro' ),
			'FuelConsumptionCombined'   => __( 'Fuel Consumption Combined (l/100km)', 'motors-car-dealership-classified-listings-pro' ),
			'NumberofGears'             => __( 'Number of Gears', 'motors-car-dealership-classified-listings-pro' ),
			'Length'                    => __( 'Length (mm)', 'motors-car-dealership-classified-listings-pro' ),
			'Height'                    => __( 'Height (mm)', 'motors-car-dealership-classified-listings-pro' ),
			'Width'                     => __( 'Width (mm)', 'motors-car-dealership-classified-listings-pro' ),
			'Wheelbase'                 => __( 'Wheelbase (mm)', 'motors-car-dealership-classified-listings-pro' ),
			'MaxWeight'                 => __( 'Max Weight (kg)', 'motors-car-dealership-classified-listings-pro' ),
			'MaxSpeed'                  => __( 'Max Speed (km/h)', 'motors-car-dealership-classified-listings-pro' ),
			'Acceleration'              => __( 'Acceleration 0-100 km/h (s)', 'motors-car-dealership-classified-listings-pro' ),
			'MaximumTrunkCapacity'      => __( 'Maximum Trunk Capacity (l)', 'motors-car-dealership-classified-listings-pro' ),
			'FrontBrakes'               => __( 'Front Brakes', 'motors-car-dealership-classified-listings-pro' ),
			'RearBrakes'                => __( 'Rear Brakes', 'motors-car-dealership-classified-listings-pro' ),
			'PowerSteering'             => __( 'Power Steering', 'motors-car-dealership-classified-listings-pro' ),
			'SteeringType'              => __( 'Steering Type', 'motors-car-dealership-classified-listings-pro' ),
			'FrontSuspension'           => __( 'Front Suspension', 'motors-car-dealership-classified-listings-pro' ),
			'RearSuspension'            => __( 'Rear Suspension', 'motors-car-dealership-classified-listings-pro' ),
			'PlantCountry'              => __( 'Plant Country', 'motors-car-dealership-classified-listings-pro' ),
			'PlantCity'                 => __( 'Plant City', 'motors-car-dealership-classified-listings-pro' ),
			'VIN'                       => __( 'VIN', 'motors-car-dealership-classified-listings-pro' ),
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
	 * @return array
	 */
	public function get_api_keys() {
		$config = array();

		$config['vindecoder_api_key'] = array(
			'label'        => __( 'API Key', 'motors-car-dealership-classified-listings-pro' ),
			'type'         => 'text',
			'column'       => 1,
			'value'        => '',
			'group'        => 'started',
			'dependency'   => array(
				array(
					'key'     => 'vin_search_default_provider',
					'value'   => 'vindecoder',
					'compare' => '=',
				),
				array(
					'key'   => 'vin_search_auto_complete_enabled',
					'value' => 'not_empty',
				),
			),
			'dependencies' => '&&',
		);

		$config['vindecoder_api_secret'] = array(
			'label'        => __( 'API Secret', 'motors-car-dealership-classified-listings-pro' ),
			'type'         => 'text',
			'column'       => 1,
			'value'        => '',
			'group'        => 'ended',
			'dependency'   => array(
				array(
					'key'     => 'vin_search_default_provider',
					'value'   => 'vindecoder',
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
	 * Check if provider is available.
	 *
	 * @return bool
	 */
	public function is_available() {
		return ! empty( $this->get_api_key_from_settings() ) && ! empty( $this->get_api_secret_from_settings() );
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

		$config     = array();
		$field_keys = array_keys( $fields );

		foreach ( $field_keys as $field_name ) {
			$field_label  = $fields[ $field_name ];
			$field_config = array(
				'label'         => $field_label,
				'type'          => 'select',
				'column'        => 2,
				'options'       => $options_fields,
				'value'         => '',
				'dependency'    => array(
					array(
						'key'     => 'vin_search_default_provider',
						'value'   => 'vindecoder',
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
