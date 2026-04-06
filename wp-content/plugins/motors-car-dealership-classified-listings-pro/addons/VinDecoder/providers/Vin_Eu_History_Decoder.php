<?php

class VinEuHistory_Decoder extends Vin_History_Decoder {
	public static $title;
	public static $description;
	public static $logo = VIN_DECODER_PATH_URL . '/assets/img/VinEu-logo.png';
	private $vin;
	public static $test_vin = 'XXXDEF1GH23456789';
	private $api_key;
	public static $settings_key = 'vin-eu-history';
	private $api_credentials    = array( 'vin_eu_history_api_key', 'vin_eu_history_api_secret' );
	private $api_secret;

	public static function init() {
		self::$title       = __( 'Vindecoder.eu', 'motors-car-dealership-classified-listings-pro' );
		self::$description = __( '<a href="https://vindecoder.eu/api/">Vindecoder.eu</a> provides PAID API Service for Car Specifications. Also, here you can <a href="https://vindecoder.eu/login">Register a Dealer Account</a> and get API Keys.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function request_set_vin( $vin ) {
		$options          = get_option( 'stm_vin_decoders_settings' );
		$this->api_key    = $options['vin-eu-history_api_key'] ? $options['vin-eu-history_api_key'] : '';
		$this->api_secret = $options['vin-eu-history_secret_key'] ? $options['vin-eu-history_secret_key'] : '';
		$this->vin        = mb_strtoupper( $vin );
	}

	public function stm_vin_check_decoder_request( $autocomplete ) {
		$id       = 'decode';
		$response = $this->stm_decode_check_request_by_id( $id );
		$this->stm_vin_check_decoder_response( $response );
	}

	public function stm_vin_check_stolen_decoder_request() {
		$id       = 'stolen-check';
		$response = $this->stm_decode_check_request_by_id( $id );
		return $response;
	}

	public function stm_decode_check_request_by_id( $id ) {
		$apiPrefix = 'https://api.vindecoder.eu/3.2';
		$apiKey    = $this->api_key;
		$secretKey = $this->api_secret;
		$vin       = $this->vin;

		$controlSum = substr( sha1( "{$vin}|{$id}|{$apiKey}|{$secretKey}" ), 0, 10 );

		$data   = file_get_contents( "{$apiPrefix}/{$apiKey}/{$controlSum}/{$id}/{$vin}.json", false ); //phpcs:ignore
		$result = json_decode( $data );

		return $result;
	}

	public function stm_vin_check_decoder_response( $response_body ) {
		$arr   = array();
		$specs = array();

		if ( isset( $response_body->decode ) ) {
			$response = $response_body->decode;
		}

		if ( $response ) {

			foreach ( $response as $key => $value ) {
				$key           = $value->label;
				$value         = $value->value;
				$specs[ $key ] = $value;
			}

			$price   = '';
			$odometr = '';
			$stolen  = '';

			foreach ( $specs['Price'] as $val ) {
				$price .= esc_html__( 'Date:', 'motors-vin-decoder' ) . ' ' . esc_html( $val->date ) . '  ' . esc_html( $val->price ) . ' ' . esc_html( $val->currency ) . ' <br />';
			}

			foreach ( $specs['Odometer (km)'] as $val ) {
				$odometr .= esc_html__( 'Date:', 'motors-vin-decoder' ) . ' ' . esc_html( $val->date ) . '  ' . esc_html__( 'Odometer:', 'motors-vin-decoder' ) . ' ' . esc_html( $val->odometer ) . ' <br />';
			}
			unset( $specs['Price'] );
			unset( $specs['Odometer (km)'] );

			$stolen_check = $this->stm_vin_check_stolen_decoder_request();

			foreach ( $stolen_check->stolen as $val ) {
				$stolen .= esc_html__( 'Country Code: ', 'motors-vin-decoder' ) . ' \'' . $val->code . '\' ' . esc_html__( 'status: ', 'motors-vin-decoder' ) . $val->status . ' <br />';
			}

			$arr['specifications'][0]           = $specs;
			$arr['history'][0]['Price']         = $price;
			$arr['history'][0]['Odometer (km)'] = $odometr;
			$arr['history'][0]['stolen']        = $stolen;
		}

		wp_send_json( $arr );
	}

	public function stm_vin_market_check_decoder_response() {
		$apiPrefix  = 'https://api.vindecoder.eu/3.2';
		$apikey     = $this->api_key;
		$secretkey  = $this->api_secret;
		$id         = 'stolen-check';
		$vin        = $this->vin;
		$controlsum = substr( sha1( "{$vin}|{$id}|{$apikey}|{$secretkey}" ), 0, 10 );
		$data       = file_get_contents( "$apiPrefix/$apikey/$controlsum/stolen-check/$vin.json", false ); //phpcs:ignore
		return json_decode( $data );
	}

	public function stm_vin_check_decoder_api() {
		$response      = array();
		$response_body = $this->stm_vin_market_check_decoder_response();
		if ( $response_body->error ) {
			$response['status'] = 401;
		} else {
			$response = $response_body;
		}
		wp_send_json( $response );
	}

	public static function history_setting_title() {
		esc_html_e( 'VIN Eu History', 'motors-vin-decoder-pro' );
	}

	public function get_api_terms() {
		return null;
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
