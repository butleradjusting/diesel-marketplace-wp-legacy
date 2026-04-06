<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class PayPerListing extends TemplateConfig {

	protected static array $default_content_smart_tags = array(
		'site_name',
		'order_id',
		'order_status',
		'first_name',
		'last_name',
		'email',
		'listing_id',
		'listing_title',
		'listing_url',
	);

	public function name(): string {
		return esc_html__( 'Pay per Listing', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Pay Per Listing', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent to the admin when a user adds a new listing through the paid submission option.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'Listing has been added via Pay Per Listing', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'New Paid Listing Submitted', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi Admin,', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'A new listing has been submitted through the Pay Per Listing option. Please review the details below and approve it if everything looks good.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'New Pay per listing:', 'motors-car-dealership-classified-listings-pro' ) . '<br/>' . parent::template() . '</p>';
		$content .= '<p>' . esc_html__( 'Best regards,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}
}
