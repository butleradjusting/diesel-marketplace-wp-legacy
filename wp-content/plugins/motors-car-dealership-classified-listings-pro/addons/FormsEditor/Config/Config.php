<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Config;

use MotorsVehiclesListing\Libs\Traits\Instance;
use MotorsVehiclesListing\Libs\Traits\SnakeCaseClassName;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\SellYourCar;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\TradeIn;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\OfferPrice;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\TestDrive;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\RequestCarPrice;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\SignUp;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\BecomeDealer;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\ContactDealer;

class Config {
	use Instance;
	use SnakeCaseClassName;

	protected $configs        = array();
	protected $default_values = array();
	protected $custom_values  = array();
	protected $groups         = array();
	protected $fields_configs = array();

	protected function __construct() {
		$configs = array(
			'forms' => array(
				SellYourCar::class,
				TradeIn::class,
				OfferPrice::class,
				TestDrive::class,
				RequestCarPrice::class,
				SignUp::class,
				BecomeDealer::class,
				ContactDealer::class,
			),
		);

		$configs = apply_filters( 'mvl_forms_editor_configs', $configs );

		foreach ( $configs as $config_group => $config_list ) {
			foreach ( $config_list as $config_classname ) {
				$config = $config_classname::instance();
				$this->configs[ $config_group ][ $config->snake_case_class_name() ] = $config;
				foreach ( $config->data()['fields'] as $field_id => $field ) {
					$this->fields_configs[ $field_id ] = $config;
				}
			}
		}
	}

	public function get_value( string $key ) {
		return $this->fields_configs[ $key ]->get_value( $key );
	}

	public static function of( string $config_group ) {
		return static::instance()->configs[ $config_group ];
	}

	public static function value( string $key ) {
		return static::instance()->get_value( $key );
	}

	public static function instance_of( string $config_group ): ?ConfigGroup {
		$classname = null;

		foreach ( static::instance()->configs as $config_list ) {
			if ( isset( $config_list[ $config_group ] ) ) {
				$classname = $config_list[ $config_group ];
				break;
			}
		}

		return $classname ? $classname::instance() : null;
	}

	public static function update( string $key, $value ): void {
		static::instance()->fields_configs[ $key ]->update( $key, $value );
	}
}
