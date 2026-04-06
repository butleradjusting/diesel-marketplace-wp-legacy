<?php

class VinAudit_Decoder extends Vin_Decoder {
	public static $title;
	public static $description;
	public static $logo         = VIN_DECODER_PATH_URL . '/assets/img/VinAudit-logo.png';
	public static $settings_key = 'vin-audit';
	private static $arr         = array(
		'Year',
		'Make',
		'Model',
		'Trim',
		'Short Trim',
		'Trim Variations',
		'Made In',
		'Vehicle Type',
		'Vehicle Size',
		'Vehicle Category',
		'Doors',
		'Fuel Type',
		'Fuel Capacity',
		'City Mileage',
		'Highway Mileage',
		'Engine',
		'Engine Size',
		'Engine Cylinders',
		'Transmission Type',
		'Transmission Gears',
		'Driven Wheels',
		'Anti-Brake System',
		'Standard Seating',
		'Invoice Price',
		'MSRP',
		'fuel_consumption',
		'exterior_color',
	);
	private $vin;
	public static $test_vin = '1NXBR32E85Z505904';
	private $api_key;
	private $api_credentials = array( 'vinaudit_vin_api_key' );
	private $icon_arr        = array(
		'Year'               => 'stm-icon-calendar',
		'Make'               => 'stm-icon-quotes3',
		'Model'              => 'stm-icon-buoy',
		'Trim'               => 'stm-icon-buoy',
		'Short Trim'         => 'stm-icon-buoy',
		'Trim Variations'    => 'stm-icon-buoy',
		'Made In'            => 'stm-service-icon-staricon',
		'Vehicle Type'       => 'stm-service-icon-body_type',
		'Vehicle Size'       => 'stm-service-icon-body_type',
		'Vehicle Category'   => 'stm-service-icon-body_type',
		'Doors'              => 'stm-icon-label-reverse',
		'Fuel Type'          => 'stm-icon-fuel',
		'Fuel Capacity'      => 'stm-icon-fuel',
		'City Mileage'       => 'stm-icon-road',
		'Highway Mileage'    => 'stm-icon-road',
		'Engine'             => 'stm-icon-engine_fill',
		'Engine Size'        => 'stm-icon-engine_fill',
		'Engine Cylinders'   => 'stm-icon-engine_fill',
		'Transmission Type'  => 'stm-icon-transmission_fill',
		'Transmission Gears' => 'stm-icon-gear',
		'Driven Wheels'      => 'stm-icon-steering_wheel',
		'Anti-Brake System'  => 'stm-icon-Tire_Wheel_Service2',
		'Standard Seating'   => 'stm-icon-label-reverse',
		'Invoice Price'      => 'stm-icon-car_sale',
		'MSRP'               => 'stm-icon-car_sale',
		'fuel_consumption'   => 'stm-icon-fuel',
		'exterior_color'     => 'stm-service-icon-color_type',
		'VIN'                => 'stm-service-icon-vin_check',
		'Delivery Charges'   => 'stm-icon-car_sale',
	);

	public static function init() {
		self::$title       = __( 'VinAudit', 'motors-car-dealership-classified-listings-pro' );
		self::$description = __( '<a href="https://www.vinaudit.com/">VinAudit</a> provides PAID API Service for Car Specifications. Here you can get more information about <a href="https://www.vinaudit.com/dealers?r=cG1Ac3R5bGVtaXh0aGVtZXMuY29t">Dealers Program.</a> Also, here you can <a href="https://www.vinaudit.com/p/register.php?p=6e9e0cad&vin=1VXBR12EXCP901213&uid=dealer_151">Register a Dealer Account</a> and get API Keys.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function stm_vin_check_decoder_request( $autocomplete ) {
		$response    = $this->stm_vin_vinaudit_check_decoder_response();
		$response    = json_decode( $response['body'] )->attributes;
		$responseArr = null;
		if ( $response ) {
			$responseArr['specifications'][0] = $response;
			if ( $autocomplete ) {
				$responseArr = $this->stm_vin_decoder_request( $response, $this::$settings_key );
			}
		}
		wp_send_json( $responseArr );
	}

	public function stm_vin_vinaudit_check_decoder_response() {
		$args    = array();
		$api_url = 'https://specifications.vinaudit.com/v3/specifications?key=' . $this->api_key . '&vin=' . $this->vin;

		return $this->stm_vin_decoder_response( $api_url, $args );
	}

	public function stm_listing_vin_decoder_request() {
		$responseArr = array();

		$response = $this->stm_vin_vinaudit_check_decoder_response();
		$response = json_decode( $response['body'] )->attributes;

		if ( $response ) {
			$i = 0;
			foreach ( $response as $key => $value ) {
				$key            = str_replace( ' ', '_', $key );
				$get_option_key = get_option( 'stm_vin_decoder_' . $key );
				if ( ! empty( $get_option_key ) ) {
					$responseArr[ $i ]['original_name'] = $key;
					$responseArr[ $i ]['original_slug'] = $get_option_key;
					$responseArr[ $i ]['value']         = $value;
					$i ++;
				}
			}
			$temp          = array(
				'value'         => $this->vin,
				'original_name' => 'vin',
			);
			$responseArr[] = $temp;
			wp_send_json(
				array(
					'status'  => true,
					'message' => $responseArr,
				)
			);
		}

		wp_send_json(
			array(
				'status'  => false,
				'message' => 'Request not found',
			)
		);
	}

	public function stm_vin_check_decoder_api() {
		$response      = array();
		$response_body = $this->stm_vin_vinaudit_check_decoder_response();
		$response_body = json_decode( $response_body['body'], true );
		if ( ! empty( $response_body ) && ! $response_body['success'] && 'invalid_key' === $response_body['error'] ) {
			$response['status'] = 401;
		} else {
			$response = $response_body;
		}
		wp_send_json( $response );
	}

	public function request_set_vin( $vin ) {
		$options       = get_option( 'stm_vin_decoders_settings' );
		$this->api_key = $options['vin-audit_api_key'];
		$this->vin     = $vin;
	}

	public function request_check_vin( $api_key, $vin ) {
		$this->api_key = $api_key;
		$this->vin     = $vin;
	}

	public function get_api_terms() {
		return self::$arr;
	}

	public function get_authorization_key() {
		return array(
			'api_key' => array(
				'label' => __( 'API Key', 'motors-car-dealership-classified-listings-pro' ),
			),
		);
	}

	public function set_api_credentials() {
		return $this->api_credentials;
	}

}
