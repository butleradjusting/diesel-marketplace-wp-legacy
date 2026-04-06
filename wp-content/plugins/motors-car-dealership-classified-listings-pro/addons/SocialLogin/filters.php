<?php

use MotorsVehiclesListing\Pro\Addons\SocialLogin\Providers\Facebook;
use MotorsVehiclesListing\Pro\Addons\SocialLogin\Providers\Google;

function motors_vl_add_social_login_providers( $providers ) {
	$providers['google']   = new Google();
	$providers['facebook'] = new Facebook();

	return $providers;
}
add_filter( 'motors_vl_social_login_providers', 'motors_vl_add_social_login_providers' );


