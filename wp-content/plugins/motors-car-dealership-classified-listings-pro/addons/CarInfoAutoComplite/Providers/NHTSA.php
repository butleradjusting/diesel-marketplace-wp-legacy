<?php
/**
 * NHTSA API Provider.
 *
 * @package Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers
 */

namespace Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\Providers;

use Motors\CarDealershipClassifiedListingsPro\Addons\CarInfoAutoComplite\VinSearchProvider;

/**
 * NHTSA Provider Class.
 */
class NHTSAProvider extends VinSearchProvider {

	/**
	 * Initialize provider.
	 *
	 * @return void
	 */
	protected function init() {
		$this->provider_name = 'NHTSA';
		$this->provider_slug = 'nhtsa';
		$this->api_url       = 'https://vpic.nhtsa.dot.gov/api/';
	}

	/**
	 * Get vehicle data by VIN.
	 *
	 * @param string $vin VIN number.
	 *
	 * @return array|false
	 */
	public function get_vehicle_by_vin( $vin ) {
		$response = wp_remote_get( $this->api_url . 'vehicles/decodevinvaluesextended/' . $vin . '?format=json' );
		if ( is_wp_error( $response ) ) {
			return false;
		}
		return json_decode( wp_remote_retrieve_body( $response ), true );
	}

	/**
	 * Format vehicle data.
	 *
	 * @param array $raw_data Raw data.
	 *
	 * @return array
	 */
	protected function format_vehicle_data( $raw_data ) {
		return $raw_data;
	}

	/**
	 * Get all fields.
	 *
	 * @return array
	 */
	public function get_all_fields() {
		$base_fields = array(
			'Make'                                => __( 'Make', 'motors-car-dealership-classified-listings-pro' ),
			'Model'                               => __( 'Model', 'motors-car-dealership-classified-listings-pro' ),
			'Trim'                                => __( 'Trim', 'motors-car-dealership-classified-listings-pro' ),
			'ModelYear'                           => __( 'Year', 'motors-car-dealership-classified-listings-pro' ),
			'BodyClass'                           => __( 'Body', 'motors-car-dealership-classified-listings-pro' ),
			'FuelTypePrimary'                     => __( 'Fuel Type', 'motors-car-dealership-classified-listings-pro' ),
			'TransmissionStyle'                   => __( 'Transmission', 'motors-car-dealership-classified-listings-pro' ),
			'EngineModel'                         => __( 'Engine Model', 'motors-car-dealership-classified-listings-pro' ),
			'EngineCylinders'                     => __( 'Engine Cylinders', 'motors-car-dealership-classified-listings-pro' ),
			'DisplacementCC'                      => __( 'Displacement CC', 'motors-car-dealership-classified-listings-pro' ),
			'DisplacementCI'                      => __( 'Displacement CI', 'motors-car-dealership-classified-listings-pro' ),
			'DisplacementL'                       => __( 'Displacement L', 'motors-car-dealership-classified-listings-pro' ),
			'EngineHP'                            => __( 'Engine HP', 'motors-car-dealership-classified-listings-pro' ),
			'EngineKW'                            => __( 'Engine KW', 'motors-car-dealership-classified-listings-pro' ),
			'EngineConfiguration'                 => __( 'Engine Configuration', 'motors-car-dealership-classified-listings-pro' ),
			'TransmissionSpeeds'                  => __( 'Transmission Speeds', 'motors-car-dealership-classified-listings-pro' ),
			'DriveType'                           => __( 'Drive Type', 'motors-car-dealership-classified-listings-pro' ),
			'FuelTypeSecondary'                   => __( 'Fuel Type Secondary', 'motors-car-dealership-classified-listings-pro' ),
			'VehicleType'                         => __( 'Vehicle Type', 'motors-car-dealership-classified-listings-pro' ),
			'Doors'                               => __( 'Number of Doors', 'motors-car-dealership-classified-listings-pro' ),
			'Seats'                               => __( 'Number of Seats', 'motors-car-dealership-classified-listings-pro' ),
			'ElectrificationLevel'                => __( 'Electrification Level', 'motors-car-dealership-classified-listings-pro' ),
			'BatteryType'                         => __( 'Battery Type', 'motors-car-dealership-classified-listings-pro' ),
			'BatteryA'                            => __( 'Battery (A)', 'motors-car-dealership-classified-listings-pro' ),
			'BatteryV'                            => __( 'Battery (V)', 'motors-car-dealership-classified-listings-pro' ),
			'BatteryKWh'                          => __( 'Battery (KWh)', 'motors-car-dealership-classified-listings-pro' ),
			'EVDriveUnit'                         => __( 'EVDrive Unit', 'motors-car-dealership-classified-listings-pro' ),
			'ChargerLevel'                        => __( 'Charger Level', 'motors-car-dealership-classified-listings-pro' ),
			'ChargerPowerKW'                      => __( 'Charger Power (KW)', 'motors-car-dealership-classified-listings-pro' ),
			'Manufacturer'                        => __( 'Manufacturer', 'motors-car-dealership-classified-listings-pro' ),
			'Series'                              => __( 'Series', 'motors-car-dealership-classified-listings-pro' ),
			'VehicleDescriptor'                   => __( 'Vehicle Descriptor', 'motors-car-dealership-classified-listings-pro' ),
			'WheelBaseType'                       => __( 'Wheel Base Type', 'motors-car-dealership-classified-listings-pro' ),
			'Wheels'                              => __( 'Wheels', 'motors-car-dealership-classified-listings-pro' ),
			'WheelSizeFront'                      => __( 'Wheel Size Front', 'motors-car-dealership-classified-listings-pro' ),
			'WheelSizeRear'                       => __( 'Wheel Size Rear', 'motors-car-dealership-classified-listings-pro' ),
			'PlantCompanyName'                    => __( 'Assembly Company', 'motors-car-dealership-classified-listings-pro' ),
			'GVWR'                                => __( 'Gross Vehicle Weight Rating', 'motors-car-dealership-classified-listings-pro' ),
			'GVWR_to'                             => __( 'Gross Vehicle Weight Rating to', 'motors-car-dealership-classified-listings-pro' ),
			'GCWR'                                => __( 'Gross Combination Weight Rating', 'motors-car-dealership-classified-listings-pro' ),
			'GCWR_to'                             => __( 'Gross Combination Weight Rating to', 'motors-car-dealership-classified-listings-pro' ),
			'CurbWeightLB'                        => __( 'Curb Weight', 'motors-car-dealership-classified-listings-pro' ),
			'TrackWidth'                          => __( 'Track Width', 'motors-car-dealership-classified-listings-pro' ),
			'ValveTrainDesign'                    => __( 'Valve Train Design', 'motors-car-dealership-classified-listings-pro' ),
			'Turbo'                               => __( 'Turbo', 'motors-car-dealership-classified-listings-pro' ),
			'PlantCity'                           => __( 'Assembly City', 'motors-car-dealership-classified-listings-pro' ),
			'PlantCountry'                        => __( 'Assembly Country', 'motors-car-dealership-classified-listings-pro' ),
			'PlantState'                          => __( 'Assembly State', 'motors-car-dealership-classified-listings-pro' ),
			'TopSpeedMPH'                         => __( 'Top Speed MPH', 'motors-car-dealership-classified-listings-pro' ),
			'SteeringLocation'                    => __( 'Steering Location', 'motors-car-dealership-classified-listings-pro' ),
			'SeatBeltsAll'                        => __( 'Seat Belts All', 'motors-car-dealership-classified-listings-pro' ),
			'AirBagLocFront'                      => __( 'Front Airbags', 'motors-car-dealership-classified-listings-pro' ),
			'AirBagLocSide'                       => __( 'Side Airbags', 'motors-car-dealership-classified-listings-pro' ),
			'AirBagLocCurtain'                    => __( 'Curtain Airbags', 'motors-car-dealership-classified-listings-pro' ),
			'AirBagLocKnee'                       => __( 'Knee Airbags', 'motors-car-dealership-classified-listings-pro' ),
			'AirBagLocSeatCushion'                => __( 'Seat Cushion Airbags', 'motors-car-dealership-classified-listings-pro' ),
			'Pretensioner'                        => __( 'Pretensioner', 'motors-car-dealership-classified-listings-pro' ),
			'OtherRestraintSystemInfo'            => __( 'Additional Restraint System Details', 'motors-car-dealership-classified-listings-pro' ),
			'ABS'                                 => __( 'ABS', 'motors-car-dealership-classified-listings-pro' ),
			'ESC'                                 => __( 'ESC', 'motors-car-dealership-classified-listings-pro' ),
			'TractionControl'                     => __( 'Traction Control', 'motors-car-dealership-classified-listings-pro' ),
			'TPMS'                                => __( 'TPMS', 'motors-car-dealership-classified-listings-pro' ),
			'AdaptiveCruiseControl'               => __( 'Adaptive Cruise Control', 'motors-car-dealership-classified-listings-pro' ),
			'CIB'                                 => __( 'CIB', 'motors-car-dealership-classified-listings-pro' ),
			'ForwardCollisionWarning'             => __( 'Forward Collision Warning', 'motors-car-dealership-classified-listings-pro' ),
			'DynamicBrakeSupport'                 => __( 'Dynamic Brake Support', 'motors-car-dealership-classified-listings-pro' ),
			'PedestrianAutomaticEmergencyBraking' => __( 'Pedestrian Automatic Emergency Braking', 'motors-car-dealership-classified-listings-pro' ),
			'BlindSpotMon'                        => __( 'Blind Spot Monitoring', 'motors-car-dealership-classified-listings-pro' ),
			'LaneDepartureWarning'                => __( 'Lane Departure Warning', 'motors-car-dealership-classified-listings-pro' ),
			'LaneKeepSystem'                      => __( 'Lane Keep Assist', 'motors-car-dealership-classified-listings-pro' ),
			'BlindSpotIntervention'               => __( 'Blind Spot Intervention', 'motors-car-dealership-classified-listings-pro' ),
			'LaneCenteringAssistance'             => __( 'Lane Centering Assistance', 'motors-car-dealership-classified-listings-pro' ),
			'RearVisibilitySystem'                => __( 'Rear View Camera', 'motors-car-dealership-classified-listings-pro' ),
			'ParkAssist'                          => __( 'Parking Assist', 'motors-car-dealership-classified-listings-pro' ),
			'RearCrossTrafficAlert'               => __( 'Rear Cross Traffic Alert', 'motors-car-dealership-classified-listings-pro' ),
			'RearAutomaticEmergencyBraking'       => __( 'Rear Automatic Emergency Braking', 'motors-car-dealership-classified-listings-pro' ),
			'DaytimeRunningLight'                 => __( 'Daytime Running Light', 'motors-car-dealership-classified-listings-pro' ),
			'LowerBeamHeadlampLightSource'        => __( 'Low Beam Light Source', 'motors-car-dealership-classified-listings-pro' ),
			'SemiautomaticHeadlampBeamSwitching'  => __( 'Semi-Automatic High Beam Assist', 'motors-car-dealership-classified-listings-pro' ),
			'AdaptiveDrivingBeam'                 => __( 'Adaptive Driving Beam', 'motors-car-dealership-classified-listings-pro' ),
			'AdaptiveHeadlights'                  => __( 'Adaptive Headlights', 'motors-car-dealership-classified-listings-pro' ),
			'DriverAssist'                        => __( 'Driver Assistance Systems', 'motors-car-dealership-classified-listings-pro' ),
			'AutoReverseSystem'                   => __( 'Auto Reverse System', 'motors-car-dealership-classified-listings-pro' ),
			'AutomaticPedestrianAlertingSound'    => __( 'Pedestrian Alert Sound', 'motors-car-dealership-classified-listings-pro' ),
			'EDR'                                 => __( 'EDR', 'motors-car-dealership-classified-listings-pro' ),
			'KeylessIgnition'                     => __( 'Keyless Ignition System', 'motors-car-dealership-classified-listings-pro' ),
			'CAN_AACN'                            => __( 'CAN AACN', 'motors-car-dealership-classified-listings-pro' ),
			'NCSAMake'                            => __( 'NCSA Make', 'motors-car-dealership-classified-listings-pro' ),
			'NCSAModel'                           => __( 'NCSA Model', 'motors-car-dealership-classified-listings-pro' ),
			'NCSABodyType'                        => __( 'NCSA Body Type', 'motors-car-dealership-classified-listings-pro' ),
			'VIN'                                 => __( 'VIN', 'motors-car-dealership-classified-listings-pro' ),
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

		$config     = array();
		$field_keys = array_keys( $fields );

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
						'value'   => 'nhtsa',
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
