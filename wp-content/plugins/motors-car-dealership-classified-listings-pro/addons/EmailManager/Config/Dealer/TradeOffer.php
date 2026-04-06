<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class TradeOffer extends TemplateConfig {
	protected static array $default_content_smart_tags = array(
		'site_name',
		'name',
		'email',
		'phone',
		'price',
		'listing_id',
		'listing_title',
		'listing_url',
	);
	public function name(): string {
		return esc_html__( 'Trade Offer', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Trade Offer', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent when a user makes a price offer for a listed car through the offer form.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'You’ve Received a New Offer for Your Listing', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Check your trade offer now!', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi {{user_login}},', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Good news! A potential buyer has submitted a trade offer for your listing {{listing_title}}. Please review the details below and contact the buyer if you’re interested.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= parent::template();
		$content .= '<p>' . esc_html__( 'Best regards,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}
}
