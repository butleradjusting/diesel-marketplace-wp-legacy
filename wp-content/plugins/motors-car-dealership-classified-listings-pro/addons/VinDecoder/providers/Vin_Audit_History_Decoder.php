<?php

class VinAuditHistory_Decoder extends Vin_History_Decoder {
	public static $title;
	public static $description;
	public static $logo = VIN_DECODER_PATH_URL . '/assets/img/VinAudit-logo.png';
	private $vin;
	public static $test_vin = '1VXBR12EXCP901214';
	private $api_key;
	private $username;
	private $password;
	private $api_credentials    = array(
		'vin_audit_history_api_key',
		'vin_audit_history_api_user',
		'vin_audit_history_api_password',
	);
	public static $settings_key = 'vin-audit-history';

	public static function init() {
		self::$title       = __( 'VinAudit', 'motors-car-dealership-classified-listings-pro' );
		self::$description = __( '<a href="https://www.vinaudit.com/">VinAudit</a> provides PAID API Service for Car Specifications. Here you can get more information about <a href="https://www.vinaudit.com/dealers?r=cG1Ac3R5bGVtaXh0aGVtZXMuY29t">Dealers Program.</a> Also, here you can <a href="https://www.vinaudit.com/p/register.php?p=6e9e0cad&vin=1VXBR12EXCP901213&uid=dealer_151">Register a Dealer Account</a> and get API Keys.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function request_set_vin( $vin ) {
		$options       = get_option( 'stm_vin_decoders_settings' );
		$this->vin     = $vin;
		$this->api_key = $options['vin-audit-history_api_key'];
	}

	public function stm_vin_check_decoder_request( $autocomplete ) {
		$options  = get_option( 'stm_vin_decoders_settings' );
		$args     = array();
		$key      = $this->api_key;
		$user     = $options['vin-audit-history_username'] ? $options['vin-audit-history_username'] : '';
		$password = $options['vin-audit-history_password'] ? $options['vin-audit-history_password'] : '';
		$api_url  = 'http://api.vinaudit.com/pullreport.php?id=00000000000001&key=' . $key . '&vin=' . $this->vin . '&mode=&user=' . $user . '&pass=' . $password . '&format=json';
		$response = $this->stm_vin_decoder_response( $api_url, $args );

		$response = json_decode( $response['body'] );

		$this->stm_vin_check_decoder_response( $response );
	}

	public function stm_vin_check_decoder_api() {
		$response        = array();
		$args            = array();
		$key             = $this->api_key;
		$user            = $this->username;
		$password        = $this->password;
		$api_url         = 'http://api.vinaudit.com/pullreport.php?id=00000000000001&key=' . $key . '&vin=' . $this->vin . '&mode=&user=' . $user . '&pass=' . $password . '&format=json';
		$remote_response = $this->stm_vin_decoder_response( $api_url, $args );
		$response_body   = json_decode( $remote_response->body );
		if ( ! $response_body->success ) {
			$response['status'] = 401;
		} else {
			$response = $response_body;
		}
		wp_send_json( $response );
	}

	public function stm_vin_check_decoder_response( $responseBody ) {
		$arr   = array();
		$specs = array();

		if ( ! empty( $responseBody ) && false !== $responseBody->success ) {
			foreach ( $responseBody as $key => $item ) {
				$i = 0;
				foreach ( $item as $key2 => $value ) {
					if ( 'specs' === $key ) {
						$specs[ $key2 ] = $value;
					} elseif ( $value->type || $value->theftStatus ) {
						$arr[ $key ][ $i ++ ] = $value;
					}
				}
			}
			$arr['specifications'][0] = $specs;
		}
		wp_send_json( $arr );
	}

	public static function history_setting_title() {
		echo esc_html__( 'VIN Audit History', 'motors-vin-decoder-pro' );
	}

	public function get_api_terms() {
		return null;
	}

	public function request_check_vin( $api_key, $vin ) {
		$this->api_key  = $api_key['key'];
		$this->username = $api_key['username'];
		$this->password = $api_key['password'];
		$this->vin      = $vin;
	}

	public function get_authorization_key() {
		return array(
			'api_key'  => array(
				'label' => __( 'API Key', 'motors-car-dealership-classified-listings-pro' ),
			),
			'username' => array(
				'label' => __( 'Username', 'motors-car-dealership-classified-listings-pro' ),
			),
			'password' => array(
				'label' => __( 'Password', 'motors-car-dealership-classified-listings-pro' ),
			),
		);
	}

	public function set_api_credentials() {
		return $this->api_credentials;
	}

}
