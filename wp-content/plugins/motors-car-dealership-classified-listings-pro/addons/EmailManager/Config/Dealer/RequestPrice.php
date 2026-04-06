<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class RequestPrice extends TemplateConfig {
	protected string $base_smart_tags_class            = 'ListingSmartTags';
	protected static array $default_content_smart_tags = array(
		'site_name',
		'name',
		'email',
		'phone',
		'listing_id',
		'listing_title',
		'listing_url',
	);

	public function name(): string {
		return esc_html__( 'Request Price', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Request Price', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent when a user requests the price of a car that has a hidden price.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'Price Inquiry Received for Your Listing', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'A Buyer is Interested in Your Listing Price', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi {{user_login}},', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'A potential customer is interested in the price for your listing {{listing_title}}. The request to learn more is submitted. Please review the details below and respond directly if needed.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Details:', 'motors-car-dealership-classified-listings-pro' ) . '<br/>' . parent::template() . '</p>';
		$content .= '<p>' . esc_html__( 'Best regards,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}
}
