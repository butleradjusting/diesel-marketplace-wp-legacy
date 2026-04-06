<?php

namespace MotorsVehiclesListing\Pro\Addons\SocialLogin;

use MotorsVehiclesListing\Plugin;
use MotorsVehiclesListing\Addons\Addon;
use MotorsVehiclesListing\Addons\Addons;

final class SocialLogin implements Addon {
	public function get_name(): string {
		return Addons::SOCIAL_LOGIN;
	}

	public function register( Plugin $plugin ): void {
		$plugin->load_file( __DIR__ . '/actions.php' );
		$plugin->load_file( __DIR__ . '/filters.php' );
		$plugin->load_file( __DIR__ . '/shortcode.php' );
	}
}
