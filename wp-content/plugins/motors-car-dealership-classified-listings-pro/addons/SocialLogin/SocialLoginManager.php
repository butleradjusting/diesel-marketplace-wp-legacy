<?php

namespace MotorsVehiclesListing\Pro\Addons\SocialLogin;

class SocialLoginManager {
	public static function get_provider( string $provider ) {
		$providers = apply_filters( 'motors_vl_social_login_providers', array() );

		if ( ! empty( $providers[ $provider ] ) ) {
			return $providers[ $provider ];
		}

		return null;
	}
}
