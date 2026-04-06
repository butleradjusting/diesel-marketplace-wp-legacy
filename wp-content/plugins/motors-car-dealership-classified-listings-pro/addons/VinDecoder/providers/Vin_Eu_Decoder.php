<?php

class VinEu_Decoder extends Vin_Decoder {
	public static $title;
	public static $description;
	public static $logo         = VIN_DECODER_PATH_URL . '/assets/img/VinEu-logo.png';
	public static $settings_key = 'vin-eu';
	private static $arr         = array(
		'Make',
		'Manufacturer',
		'Plant Country',
		'Manufacturer Address',
		'Model Year',
		'Sequential Number',
		'Model',
		'Body',
		'Drive',
		'Color',
		'Number of Seats',
		'Number of Doors',
		'Fuel Type - Primary',
		'Engine Displacement (ccm)',
		'Engine Power (kW)',
		'Transmission',
		'Made',
		'Registered',
		'Engine (full)',
		'Transmission (full)',
		'Number of Gears',
		'Steering',
		'Check Digit',
		'Equipment',
		'Odometer (km)',
	);
	private $vin;
	public static $test_vin = 'WF0MXXGBWM8R43240';
	private $api_key;
	private $api_secret;
	private $api_credentials = array( 'vineu_vin_api_key', 'vineu_vin_api_secret' );
	private $icon_arr        = array(
		'Make'                      => 'stm-icon-quotes3',
		'Manufacturer'              => 'stm-service-icon-car-listing',
		'Plant Country'             => 'stm-service-icon-staricon',
		'Manufacturer Address'      => 'stm-icon-ico_mag_map_pin',
		'Model Year'                => 'stm-icon-calendar',
		'Sequential Number'         => 'stm-icon-grid',
		'Model'                     => 'stm-icon-buoy',
		'Body'                      => 'stm-service-icon-body_type',
		'Drive'                     => 'stm-icon-drive_2',
		'Color'                     => 'stm-service-icon-color_type',
		'Number of Seats'           => 'stm-icon-label-reverse',
		'Number of Doors'           => 'stm-icon-label-reverse',
		'Fuel Type - Primary'       => 'stm-icon-fuel',
		'Engine Displacement (ccm)' => 'stm-icon-engine_fill',
		'Engine Power (kW)'         => 'stm-icon-engine_fill',
		'Transmission'              => 'stm-icon-transmission_fill',
		'Made'                      => 'stm-icon-calendar',
		'Registered'                => 'stm-icon-key',
		'Engine (full)'             => 'stm-icon-engine_fill',
		'Transmission (full)'       => 'stm-icon-transmission_fill',
		'Number of Gears'           => 'stm-icon-gear',
		'Steering'                  => 'stm-icon-steering_wheel',
		'Check Digit'               => 'stm-service-icon-hashtag',
		'Equipment'                 => 'stm-icon-auto_electric',
		'Odometer (km)'             => 'stm-icon-road',
		'Price'                     => 'stm-icon-car_sale',
		'stolen'                    => 'stm-icon-ico_mag_calendar',
	);


	public static function init() {
		self::$title       = __( 'Vindecoder.eu', 'motors-car-dealership-classified-listings-pro' );
		self::$description = __( '<a href="https://vindecoder.eu/api/">Vindecoder.eu</a> provides PAID API Service for Car Specifications. Also, here you can <a href="https://vindecoder.eu/login">Register a Dealer Account</a> and get API Keys.', 'motors-car-dealership-classified-listings-pro' );
	}

	public static function provider_setting_page_callback() {
		require_once STM_MOTORS_VIN_DECODERS_PRO_PATH . '/templates/providers/stm_vindecodereu_auto_complete_settings_page.php';
	}

	public static function custom_setting_callback() {
		register_setting( 'vin-decoder-settings_' . self::$settings_key, 'value' );
		add_settings_section( 'vin-decoder-sidebar-options', __( 'VinDecoder.eu Api options', 'motors-vin-decoder' ), array( self::class, 'stm_check_callback_options' ), 'stm_vin_decoder_settings_' . self::$settings_key );
		$terms = stm_listings_attributes_autoComplete_1();
		foreach ( self::$arr as $item ) {
			$item_tag = str_replace( ' ', '_', $item );
			add_settings_field( $item, $item, array( self::class, 'stm_audit_callback' ), 'stm_vin_decoder_settings_' . self::$settings_key, 'vin-decoder-sidebar-options', $argc = array( 'stm_vin_decoder_' . $item_tag, $terms ) );
		}
	}

	public function stm_vin_check_decoder_request( $autocomplete ) {
		$response    = array();
		$responseArr = array();

		$response_body = $this->stm_vin_market_check_decoder_response();

		if ( isset( $response_body->decode ) ) {
			$response = $response_body->decode;
		}

		foreach ( (array) $response_body->decode as $value ) {
			$responseArr[ $value->label ] = $value->value;
		}

		if ( ! empty( $responseArr['Odometer (km)'] ) ) {
			$last_odometr                 = end( $responseArr['Odometer (km)'] );
			$responseArr['Odometer (km)'] = $last_odometr->odometer;
		}

		if ( $autocomplete ) {
			$responseArr = $this->stm_vin_decoder_request( $responseArr, $this::$settings_key );
		} else {

			if ( isset( $response_body->decode ) ) {
				$response = $response_body->decode;
			}

			$responseArr = $this->stm_decode_eu_response( $response );
		}

		wp_send_json( $responseArr );
	}

	public function stm_vin_market_check_decoder_response() {
		$apiPrefix  = 'https://api.vindecoder.eu/3.2';
		$apikey     = $this->api_key;
		$secretkey  = $this->api_secret;
		$id         = 'decode';
		$vin        = $this->vin;
		$controlsum = substr( sha1( "{$vin}|{$id}|{$apikey}|{$secretkey}" ), 0, 10 );

		$data = file_get_contents( "$apiPrefix/$apikey/$controlsum/decode/$vin.json", false ); //phpcs:ignore
		return json_decode( $data );
	}

	public function stm_listing_vin_decoder_request() {
		$responseArr = array();

		$response_body = $this->stm_vin_market_check_decoder_response();

		$response_body = json_decode( $response_body['body'] );

		if ( isset( $response_body->decode ) ) {
			$response = $response_body->decode;
		}

		if ( $response ) {
			$i = 0;
			foreach ( $response as $key => $value ) {
				$key   = $value->label;
				$value = $value->value;

				$key            = str_replace( ' ', '_', $key );
				$get_option_key = get_option( 'stm_vin_decoder_' . $key );
				if ( ! empty( $get_option_key ) ) {
					$responseArr[ $i ]['original_name'] = $key;
					$responseArr[ $i ]['original_slug'] = $get_option_key;
					$responseArr[ $i ]['value']         = $value;
					$i ++;
				}
			}

			$temp          =
				array(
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

	public function request_set_vin( $vin ) {
		$options          = get_option( 'stm_vin_decoders_settings' );
		$this->api_key    = $options['vin-eu_api_key'];
		$this->api_secret = $options['vin-eu_secret_key'];
		$this->vin        = $vin;
	}

	public function stm_decode_eu_response( $response ) {
		if ( $response ) {
			foreach ( $response as $key => $value ) {
				$key   = $value->label;
				$value = $value->value;

				$specs[ $key ] = $value;
			}

			$price     = '';
			$odometr   = '';
			$stolen    = '';
			$equipment = '';

			foreach ( $specs['Price'] as $val ) {
				$price .= esc_html__( 'Date :', 'motors-vin-decoder' ) . ' ' . $val->date . '  ' . $val->price . '   ' . $val->currency . ' <br />';
			}

			foreach ( $specs['Odometer (km)'] as $val ) {
				$odometr .= esc_html__( 'Date :', 'motors-vin-decoder' ) . ' ' . $val->date . '  ' . esc_html__( 'Odometr: ', 'motors-vin-decoder' ) . ' ' . $val->odometer . ' <br />';
			}

			$equipment .= '';
			foreach ( $specs['Equipment'] as $eq ) {
				$equipment .= '<div class="vin_fl">' . $eq . '</div>';
			}

			$equipment1['Equipment'] = $equipment;
			unset( $specs['Equipment'] );
			unset( $specs['Price'] );
			unset( $specs['Odometer (km)'] );

			$stolen_check = $this->stm_vin_check_stolen_decoder_request();

			foreach ( $stolen_check->stolen as $val ) {
				$stolen .= esc_html__( 'Country Code: ', 'motors-vin-decoder' ) . " '" . $val->code . "'  " . esc_html__( 'status: ', 'motors-vin-decoder' ) . $val->status . ' <br />';
			}

			$arr                       = $specs;
			$hist['Price']             = $price;
			$hist['Odometer (km)']     = $odometr;
			$hist['stolen']            = $stolen;
			$arr['icons']              = $this->icon_arr;
			$hist['icons']             = $this->icon_arr;
			$equipment1['icons']       = $this->icon_arr;
			$arr1['specifications'][0] = $arr;
			$arr1['history'][0]        = $hist;
			$arr1['equipment'][0]      = $equipment1;

			return $arr1;
		}
	}

	public function stm_vin_check_decoder_api() {
		$response      = array();
		$response_body = $this->stm_vin_market_check_decoder_response();

		if ( ! $response_body || $response_body->error ) {
			$response['status'] = 401;
		} else {
			$response = $response_body;
		}
		wp_send_json( $response );
	}

	public function stm_vin_check_stolen_decoder_request() {
		$id       = 'stolen-check';
		$response = $this->stm_decode_check_request_by_id( $id );

		$response = json_decode( $response['body'] );

		return $response;
	}

	public function stm_decode_check_request_by_id( $id ) {
		$args       = array();
		$apikey     = $this->api_key;
		$secretkey  = $this->api_secret;
		$vin        = $this->vin;
		$controlsum = substr( sha1( "{$vin}|{$id}|{$apikey}|{$secretkey}" ), 0, 10 );
		$api_url    = 'https://api.vindecoder.eu/3.1/' . $this->api_key . '/' . $controlsum . '/' . $id . '/' . $this->vin . '.json';

		$response = $this->stm_vin_decoder_response( $api_url, $args );
		return $response;
	}

	public function get_api_terms() {
		return self::$arr;
	}

	public function request_check_vin( $api_key, $vin ) {
		$this->api_key    = $api_key['key'];
		$this->api_secret = $api_key['secret'];
		$this->vin        = $vin;
	}

	public function get_authorization_key() {
		return array(
			'api_key'    => array(
				'label' => __( 'API Key', 'motors-car-dealership-classified-listings-pro' ),
			),
			'secret_key' => array(
				'label' => __( 'Secret Key', 'motors-car-dealership-classified-listings-pro' ),
			),
		);
	}

	public function set_api_credentials() {
		return $this->api_credentials;
	}

}
