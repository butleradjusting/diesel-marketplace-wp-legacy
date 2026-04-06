<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\Listing;

use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;

class PriceApproved extends SmartTags {
	protected string $car   = '';
	protected string $email = '';
	protected string $price = '';

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		return array(
			'email' => esc_html__( 'Email', 'motors-car-dealership-classified-listings-pro' ),
			'car'   => esc_html__( 'Car', 'motors-car-dealership-classified-listings-pro' ),
			'price' => esc_html__( 'Price', 'motors-car-dealership-classified-listings-pro' ),
		);
	}

	public static function list( string $context = '', string $config_slug = '' ): array {
		$smart_tags = parent::list( $context, $config_slug );
		unset( $smart_tags['user_id'] );
		unset( $smart_tags['user_login'] );
		return $smart_tags;
	}

	protected function smart_tag_car(): string {
		return $this->car;
	}

	protected function smart_tag_email(): string {
		return $this->email;
	}

	protected function smart_tag_price(): string {
		return $this->price;
	}
}
