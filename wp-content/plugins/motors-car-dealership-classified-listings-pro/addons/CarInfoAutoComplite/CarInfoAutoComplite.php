<?php
/**
 * CarInfoAutoComplite Addon.
 *
 * @package MotorsVehiclesListing\Pro\Addons\CarInfoAutoComplite
 */

namespace MotorsVehiclesListing\Pro\Addons\CarInfoAutoComplite;

use MotorsVehiclesListing\Addons\Addon;
use MotorsVehiclesListing\Addons\Addons;
use MotorsVehiclesListing\Plugin;

final class CarInfoAutoComplite implements Addon {

	/**
	 * Get addon name.
	 *
	 * @return string
	 */
	public function get_name(): string {
		return Addons::CAR_INFO_AUTO_COMPLETE;
	}

	/**
	 * Register addon files.
	 *
	 * @param Plugin $plugin Plugin instance.
	 * @return void
	 */
	public function register( Plugin $plugin ): void {
		$plugin->load_file( __DIR__ . '/YMMASearchProvider.php' );
		$plugin->load_file( __DIR__ . '/VinSearchProvider.php' );
		$plugin->load_file( __DIR__ . '/Providers/CarAPI.php' );
		$plugin->load_file( __DIR__ . '/Providers/OpenDataSoft.php' );
		$plugin->load_file( __DIR__ . '/Providers/NHTSA.php' );
		$plugin->load_file( __DIR__ . '/Providers/CarAPIvin.php' );
		$plugin->load_file( __DIR__ . '/Providers/Vindecoder.php' );
		$plugin->load_file( __DIR__ . '/Providers/Marketcheck.php' );
		$plugin->load_file( __DIR__ . '/const.php' );
		$plugin->load_file( __DIR__ . '/actions.php' );
		$plugin->load_file( __DIR__ . '/filters.php' );
	}

	/**
	 * Get options fields for vehicle listing.
	 *
	 * @return array
	 */
	public function get_options_fields() {
		$options        = get_option( 'stm_vehicle_listing_options' );
		$options_fields = array(
			'' => __( 'Select Option', 'motors-car-dealership-classified-listings-pro' ),
		);

		if ( ! empty( $options ) && is_array( $options ) ) {
			foreach ( $options as $option ) {
				if ( isset( $option['slug'], $option['single_name'] ) ) {
					$options_fields[ $option['slug'] ] = $option['single_name'];
				}
			}
		}

		return $options_fields;
	}
}
