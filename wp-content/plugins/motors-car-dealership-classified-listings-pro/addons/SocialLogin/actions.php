<?php

use MotorsVehiclesListing\Pro\Addons\SocialLogin\SocialLoginManager;

function motors_vl_social_login_init() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['addon'], $_GET['provider'], $_GET['code'] ) && 'social_login' === $_GET['addon'] ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$provider = SocialLoginManager::get_provider( sanitize_text_field( $_GET['provider'] ) );

		if ( $provider ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$provider->set_token_exchange_code( sanitize_text_field( $_GET['code'] ) );
		}
	}
}
add_action( 'init', 'motors_vl_social_login_init' );

add_action(
	'wp_enqueue_scripts',
	function() {
		wp_enqueue_style( 'motors-vl-social-login', STM_LISTINGS_PRO_URL . '/addons/SocialLogin/assets/css/style.css', array(), STM_LISTINGS_PRO_V );
	}
);
