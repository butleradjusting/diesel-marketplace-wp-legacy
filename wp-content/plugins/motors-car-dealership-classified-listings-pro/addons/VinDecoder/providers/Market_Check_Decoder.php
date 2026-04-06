<?php

class MarketCheck_Decoder extends Vin_Decoder {
	public static $title;

	public static $description;

	public static $logo = VIN_DECODER_PATH_URL . '/assets/img/MarketCheck-logo.png';
	private $vin;
	public static $test_vin = '1FAHP3F28CL148530';
	private $api_key;
	public static $settings_key = 'market-check';
	private $shortcode;
	private $api_credentials = array( 'marketcheck_vin_api_key' );
	private static $arr      = array(
		'year',
		'make',
		'model',
		'trim',
		'short_trim',
		'body_type',
		'body_subtype',
		'vehicle_type',
		'transmission',
		'drivetrain',
		'fuel_type',
		'engine',
		'engine_size',
		'engine_block',
		'doors',
		'cylinders',
		'made_in',
		'steering_type',
		'tank_size',
		'overall_height',
		'overall_length',
		'overall_width',
		'std_seating',
		'highway_miles',
		'city_miles',
		'fuel_consumption',
		'exterior_color',
	);
	private $icon_arr        = array(
		'year'             => 'stm-icon-calendar',
		'make'             => 'stm-icon-quotes3',
		'model'            => 'stm-icon-buoy',
		'trim'             => 'stm-icon-buoy',
		'short_trim'       => 'stm-icon-buoy',
		'body_type'        => 'stm-service-icon-body_type',
		'body_subtype'     => 'stm-service-icon-body_type',
		'vehicle_type'     => 'stm-service-icon-body_type',
		'transmission'     => 'stm-icon-transmission_fill',
		'drivetrain'       => 'stm-icon-drive_2',
		'fuel_type'        => 'stm-icon-fuel',
		'engine'           => 'stm-icon-engine_fill',
		'engine_size'      => 'stm-icon-engine_fill',
		'engine_block'     => 'stm-icon-engine_fill',
		'doors'            => 'stm-icon-label-reverse',
		'cylinders'        => 'stm-icon-engine_fill',
		'made_in'          => 'stm-service-icon-staricon',
		'steering_type'    => 'stm-icon-steering_wheel',
		'tank_size'        => 'stm-icon-fuel',
		'overall_height'   => 'stm-icon-label-reverse',
		'overall_length'   => 'stm-icon-label-reverse',
		'overall_width'    => 'stm-icon-label-reverse',
		'std_seating'      => 'stm-icon-label-reverse',
		'highway_miles'    => 'stm-icon-road',
		'city_miles'       => 'stm-icon-road',
		'fuel_consumption' => 'stm-icon-fuel',
		'exterior_color'   => 'stm-service-icon-color_type',
	);

	public static function init() {
		self::$title       = __( 'MarketCheck', 'motors-car-dealership-classified-listings-pro' );
		self::$description = __( '<a href="https://www.marketcheck.com/">MarketCheck</a> provides PAID API Service. Here you can get more information about <a href="https://www.marketcheck.com/pricing#automotive">API Pricing.</a> Here you can - <a href="https://universe.marketcheck.com/login">Register the Account</a> and get API Keys.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function stm_vin_check_decoder_request( $autocomplete ) {
		$color       = '';
		$response    = array();
		$responseArr = array();

		$response_body = $this->stm_vin_market_check_decoder_response();
		$response_body = json_decode( $response_body['body'] );

		if ( isset( $response_body->listings[0] ) && $response_body->listings[0]->build ) {
			if ( isset( $response_body->listings[0]->exterior_color ) ) {
				$color = $response_body->listings[0]->exterior_color;
			}
			$response                 = $response_body->listings[0]->build;
			$response->exterior_color = $color;
		}

		if ( $response ) {
			$response->icons                  = $this->icon_arr;
			$responseArr['specifications'][0] = $response;
			if ( $autocomplete ) {
				$responseArr = $this->stm_vin_decoder_request( $response, $this::$settings_key );
			}
		}

		wp_send_json( $responseArr );
	}

	public function stm_vin_check_decoder_api() {
		$response      = array();
		$response_body = $this->stm_vin_market_check_decoder_response();
		if ( ! empty( $response_body['response'] ) && 401 === $response_body['response']['code'] ) {
			$response['status'] = 401;
		} else {
			$response = $response_body;
		}
		wp_send_json( $response );
	}

	public function stm_listing_vin_decoder_request() {
		$responseArr   = array();
		$response_body = $this->stm_vin_market_check_decoder_response();
		$response_body = json_decode( $response_body['body'] );

		if ( isset( $response_body->listings[0] ) && $response_body->listings[0]->build ) {
			$response = $response_body->listings[0]->build;
		}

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

	public function stm_vin_market_check_decoder_response() {
		$api_url = 'http://mc-api.marketcheck.com/v2/search/car/active?api_key=' . $this->api_key . '&vins=' . $this->vin;
		$args    = array();
		return $this->stm_vin_decoder_response( $api_url, $args );
	}

	public function request_set_vin( $vin ) {
		$options       = get_option( 'stm_vin_decoders_settings' );
		$this->api_key = $options['market-check_api_key'];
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
