<?php

namespace MotorsVehiclesListing\Pro\Addons\VinDecoder;

use MotorsVehiclesListing\Plugin;
use MotorsVehiclesListing\Addons\Addon;
use MotorsVehiclesListing\Addons\Addons;

final class VinDecoder implements Addon {
	public function get_name(): string {
		return Addons::VIN_DECODER;
	}

	public function register( Plugin $plugin ): void {
		$plugin->load_file( __DIR__ . '/const.php' );
		$plugin->load_file( __DIR__ . '/VinDecoderMain.php' );
	}
}
