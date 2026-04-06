<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config;

use MotorsVehiclesListing\Libs\Traits\Instance;
use MotorsVehiclesListing\Libs\Traits\SnakeCaseClassName;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Settings\General;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Settings\Header;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Settings\Appearance;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Settings\Footer;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\User\Welcome;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System\NewUser;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\User\Confirmation;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\User\PasswordRecovery;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer\BecomeDealerRequest;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer\TestDrive;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer\RequestPrice;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer\TradeIn;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer\TradeOffer;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer\SellYourCar;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Listing\ListingWaiting;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Listing\ListingApproved;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System\UpdatedPaymentListing;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System\PayPerListing;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Listing\PriceApproved;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Listing\PriceRejected;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System\UserAddListing;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System\UserUpdateListing;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System\ReportReview;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer\MessageToDealer;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\User\SavedSearch;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System\DealerMembershipPaid;


class Config {
	use Instance;
	use SnakeCaseClassName;

	/**
	 * Alias map for external config keys.
	 *
	 * @var array<string, string>
	 */
	protected static array $config_group_aliases = array(
		'request_car_price' => 'request_price',
	);

	protected array $configs        = array();
	protected array $default_values = array();
	protected array $custom_values  = array();
	protected array $groups         = array();
	protected array $fields_configs = array();

	protected function __construct() {
		$configs = array(
			'settings' => array(
				General::class,
				Header::class,
				Appearance::class,
				Footer::class,
			),
			'user'     => array(
				Welcome::class,
				Confirmation::class,
				PasswordRecovery::class,
			),
			'system'   => array(
				NewUser::class,
				UserAddListing::class,
				UserUpdateListing::class,
				PayPerListing::class,
				UpdatedPaymentListing::class,
				ReportReview::class,
				DealerMembershipPaid::class,
			),
			'dealer'   => array(
				BecomeDealerRequest::class,
				TradeIn::class,
				TradeOffer::class,
				RequestPrice::class,
				TestDrive::class,
				SellYourCar::class,
				MessageToDealer::class,
			),
			'listing'  => array(
				ListingWaiting::class,
				ListingApproved::class,
			),
		);

		if ( mvl_is_addon_enabled( false, 'saved_search' ) ) {
			$configs['user'][] = SavedSearch::class;
		}

		if ( stm_is_motors_theme() && function_exists( 'is_listing' ) && boolval( apply_filters( 'is_listing', array( 'listing', 'listing_two', 'listing_two_elementor', 'listing_three', 'listing_one_elementor', 'listing_three_elementor', 'listing_four_elementor' ) ) ) ) {
			$configs['listing'][] = PriceApproved::class;
			$configs['listing'][] = PriceRejected::class;
		}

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

	public function get_value( string $key, array $smart_tags_args = array() ) {
		return $this->fields_configs[ $key ]->get_value( $key, $smart_tags_args );
	}

	public static function of( string $config_group ) {
		return static::instance()->configs[ $config_group ];
	}

	public static function value( string $key, array $smart_tags_args = array() ) {
		return static::instance()->get_value( $key, $smart_tags_args );
	}

	public static function instance_of( string $config_group ): ?ConfigGroup {
		$classname = null;
		$instance  = static::instance();

		foreach ( $instance->configs as $config_list ) {
			if ( isset( $config_list[ $config_group ] ) ) {
				$classname = $config_list[ $config_group ];
				break;
			}
		}

		if ( null === $classname && isset( static::$config_group_aliases[ $config_group ] ) ) {
			$alias = static::$config_group_aliases[ $config_group ];

			foreach ( $instance->configs as $config_list ) {
				if ( isset( $config_list[ $alias ] ) ) {
					$classname = $config_list[ $alias ];
					break;
				}
			}
		}

		if ( null === $classname ) {
			return null;
		}

		return $classname::instance();
	}

	public static function template( string $config_group ): string {
		return static::value( $config_group . '_template' );
	}

	public static function subject( string $config_group ): string {
		return static::value( $config_group . '_subject' );
	}

	public static function heading( string $config_group ): string {
		return static::value( $config_group . '_heading' );
	}

	public static function update( string $key, $value ): void {
		static::instance()->fields_configs[ $key ]->update( $key, $value );
	}
}
