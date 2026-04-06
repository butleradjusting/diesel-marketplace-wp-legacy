<?php

class ClearVin_Decoder extends Vin_Decoder {
	public static $title;

	public static $description;

	public static $logo = VIN_DECODER_PATH_URL . '/assets/img/ClearVin-logo.png';

	public static $settings_key = 'Clear-vin';
	private static $arr         = array(
		'vin',
		'year',
		'make',
		'model',
		'trim',
		'madeIn',
		'style',
		'engine',
		'fuelTank',
		'cityMileage',
		'highwayMileage',
		'antiBrakeSystem',
		'steeringType',
		'length',
		'width',
		'height',
		'standardSeating',
		'optionalSeating',
	);
	private $vin;
	private $api_key;
	private $api_secret;
	private $api_credentials = array( 'clearvin_vin_api_key' );
	private $icon_arr        = array(
		'vin'             => 'stm-service-icon-vin_check',
		'year'            => 'stm-icon-calendar',
		'make'            => 'stm-service-icon-car-listing',
		'model'           => 'stm-service-icon-car-listing',
		'trim'            => 'stm-icon-buoy',
		'madeIn'          => 'stm-service-icon-staricon',
		'style'           => 'stm-icon-transmission_fill',
		'engine'          => 'stm-icon-engine_fill',
		'fuelTank'        => 'stm-icon-fuel',
		'cityMileage'     => 'stm-icon-road',
		'highwayMileage'  => 'stm-icon-road',
		'antiBrakeSystem' => 'stm-icon-Tire_Wheel_Service2',
		'steeringType'    => 'stm-icon-steering_wheel',
		'length',
		'width',
		'height',
		'standardSeating',
		'optionalSeating',
	);

	public static function init() {
		self::$title       = __( 'Clearvin.com', 'motors-car-dealership-classified-listings-pro' );
		self::$description = __( "<a href=\"https://www.clearvin.com/en/\">Clearvin.com</a> provides PAID API Service for Car Specifications.\nAlso, here you can <a href=\"https://www.clearvin.com/en/dealer/\">Register a Dealer Account</a> and get API.", 'motors-car-dealership-classified-listings-pro' );
	}

	public function stm_vin_check_decoder_request( $autocomplete ) {
		$response      = array();
		$response_body = $this->stm_vin_market_check_decoder_response();
		$response_body = json_decode( $response_body['body'] );

		if ( 'ok' === $response_body->status ) {

			$responseArr = $this->get_provider_data( $response_body->result->report->decoder );

			if ( $autocomplete ) {
				$response = $this->stm_vin_decoder_request( $responseArr, $this::$settings_key );
			} else {
				$provider_per_section = array(
					'specifications' => 'decoder',
					'nada market'    => 'nada',
					'auctions'       => 'auctions',
					'recalls'        => 'recalls',
				);
				$response             = $this->get_provider_values_persection( $provider_per_section, $response_body );
			}
		}
		wp_send_json( $response );
	}

	public function stm_vin_market_check_decoder_response() {
		$args    = array(
			'method'      => 'GET',
			'timeout'     => 30,
			'headers'     => array(
				'Authorization' => 'Bearer ' . $this->api_key,
				'Content-type'  => 'application/x-www-form-urlencoded',
				'host'          => 'www.clearvin.com',
			),
			'httpversion' => '1.0',
			'user-agent'  => 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.2 (KHTML, like Gecko) Chrome/22.0.1216.0 Safari/537.2',
		);
		$api_url = 'https://www.clearvin.com/rest/vendor/report?vin=' . $this->vin;
		return wp_remote_post( $api_url, $args );
	}

	public function get_provider_data( $data ) {
		foreach ( (array) $data as $label => $value ) {
			if ( '' !== $value ) {
				$responseArr[ $label ] = $value;
			}
		}
		return $responseArr;
	}

	public function get_provider_values_persection( $provider_per_section, $response_body ) {
		$array_in = array( 'auctions', 'recalls' );
		foreach ( $provider_per_section as $section => $value ) {
			if ( ! in_array( $value, $array_in, true ) ) {
				$res = $this->get_provider_data( $response_body->result->report->$value );

				if ( ! empty( $res['tradeInValues'] ) ) {
					$trd   = $this->get_provider_data( $res['tradeInValues'] );
					$trdin = null;

					foreach ( (array) $trd as $dval ) {
						$date     = strtotime( $dval->date );
						$new_date = date( 'd-m-Y', $date );
						$trdin   .= __( 'Date', 'motors-car-dealership-classified-listings-pro' ) . ': ' . $new_date . '  ' . __( 'Value', 'motors-car-dealership-classified-listings-pro' ) . ': ' . $dval->value . '<br/>';
					}
					$res['tradeInValues'] = $trdin;
				}
				$auctionval = null;
				if ( ! empty( $res['auctionValues'] ) ) {
					foreach ( (array) $res['auctionValues'] as $kv => $acval ) {
						$auctionval .= $kv . ': ' . $acval . '<br/>';
					}
					$res['auctionValues'] = $auctionval;
				}

				$response[ $section ][0] = $res;
			} else {
				$auctions  = $this->get_provider_data( $response_body->result->report->$value );
				$res       = (array) $auctions[0];
				$aucimages = null;

				if ( ! empty( $res['images'] ) ) {
					$auctionimg = $res['images'];
					foreach ( $auctionimg as $auimg ) {
						$aucimages .= '<img class="aucimg" src="' . $auimg . '" />';
					}
					$res1['images']                         = $aucimages;
					$response['Auction Images'][0]          = $res1;
					$response['Auction Images'][0]['icons'] = $this->icon_arr;
					unset( $res['images'] );
				}
				$response[ $section ][0] = $res;
			}
			$response[ $section ][0]['icons'] = $this->icon_arr;
		}

		return $response;
	}

	public function request_set_vin( $vin ) {
		$options       = get_option( 'stm_vin_decoders_settings' );
		$this->api_key = $options['Clear-vin_api_key'];
		$this->vin     = $vin;
	}

	public function get_api_terms() {
		return self::$arr;
	}

	public function set_api_credentials() {
		return $this->api_credentials;
	}

}
