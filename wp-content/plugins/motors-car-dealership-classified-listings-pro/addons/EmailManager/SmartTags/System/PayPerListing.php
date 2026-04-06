<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\System;

use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\ListingSmartTags;

class PayPerListing extends ListingSmartTags {
	protected string $order_id     = '';
	protected string $order_status = '';
	protected string $first_name   = '';
	protected string $last_name    = '';
	protected string $email        = '';

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		return array(
			'order_id'     => esc_html__( 'Order ID', 'motors-car-dealership-classified-listings-pro' ),
			'order_status' => esc_html__( 'Order Status', 'motors-car-dealership-classified-listings-pro' ),
			'first_name'   => esc_html__( 'First Name', 'motors-car-dealership-classified-listings-pro' ),
			'last_name'    => esc_html__( 'Last Name', 'motors-car-dealership-classified-listings-pro' ),
			'email'        => esc_html__( 'Email', 'motors-car-dealership-classified-listings-pro' ),
		);
	}


	public static function list( string $context = '', string $config_slug = '' ): array {
		$smart_tags = parent::list( $context, $config_slug );
		if ( 'template' !== $context ) {
			unset( $smart_tags['email'] );
		}
		return $smart_tags;
	}

	protected function smart_tag_order_id(): string {
		return $this->order_id;
	}

	protected function smart_tag_order_status(): string {
		return $this->order_status;
	}

	protected function smart_tag_first_name(): string {
		return $this->first_name;
	}

	protected function smart_tag_last_name(): string {
		return $this->last_name;
	}

	protected function smart_tag_email(): string {
		return $this->email;
	}
}
