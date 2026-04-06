<?php
namespace MotorsVehiclesListing\Pro\Addons\SocialLogin\Providers;

use MotorsVehiclesListing\Pro\Addons\SocialLogin\Provider;

class Facebook extends Provider {
	public const CONFIG = array(
		'is_enabled'      => array(
			'setting' => 'social_login_facebook_enabled',
			'default' => false,
		),
		'provider_id'     => array(
			'setting' => 'social_login_facebook_app_id',
			'default' => '',
		),
		'provider_secret' => array(
			'setting' => 'social_login_facebook_app_secret',
			'default' => '',
		),
	);

	public function set_client() {
		$this->set_provider_configs();

		$this->client = new \League\OAuth2\Client\Provider\Facebook(
			array(
				'clientId'        => $this->settings['provider_id'],
				'clientSecret'    => $this->settings['provider_secret'],
				'on_off'          => $this->settings['is_enabled'],
				'redirectUri'     => site_url( '/?addon=social_login&provider=facebook' ),
				'graphApiVersion' => 'v6.0',
			)
		);
	}

	public function set_token_exchange_code( string $code ) {
		try {
			$this->token = $this->client->getAccessToken( 'authorization_code', array( 'code' => $code ) );
			$user_data   = $this->get_user_data( 'https://graph.facebook.com/me?fields=id,name,email&access_token=' . $this->token );

			$this->register_user( $user_data );

			return $this->token;
		} catch ( \Exception $e ) {
			return null;
		}
	}

	public function get_auth_url() {
		if ( $this->is_provider_enabled() && $this->is_provider_setup() ) {
			return $this->client->getAuthorizationUrl( array( 'scope' => array( 'email' ) ) );
		}

		return null;
	}

	public function provider_button() {
		$provider_on = $this->is_connected();
		if ( $provider_on ) {
			$button = '<div class="stm-social-providers"><a href="' . esc_url( $this->get_auth_url() ) . '" class="motors-facebook-sl"><img src="' . esc_attr( STM_LISTINGS_PRO_URL . '/addons/SocialLogin/assets/img/facebook.svg' ) . '"> ' . esc_html__( 'Facebook', 'motors-car-dealership-classified-listings-pro' ) . '</a></div>';
			return $button;
		}
	}
}
