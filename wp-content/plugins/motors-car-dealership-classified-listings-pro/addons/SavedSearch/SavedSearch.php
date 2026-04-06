<?php

namespace MotorsVehiclesListing\Pro\Addons\SavedSearch;

use MotorsVehiclesListing\Addons\Addon;
use MotorsVehiclesListing\Addons\Addons;
use MotorsVehiclesListing\Plugin;

final class SavedSearch implements Addon {
	public function get_name(): string {
		return Addons::SAVED_SEARCH;
	}

	public function register( Plugin $plugin ): void {
		$plugin->load_file( __DIR__ . '/const.php' );
		$plugin->load_file( __DIR__ . '/actions.php' );
		$plugin->load_file( __DIR__ . '/filters.php' );
	}
}
