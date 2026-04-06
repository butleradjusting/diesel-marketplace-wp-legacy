<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class TradeIn extends TemplateConfig {
	protected string $base_smart_tags_class            = 'ListingSmartTags';
	protected static array $default_content_smart_tags = array(
		'site_name',
		'first_name',
		'last_name',
		'email',
		'phone',
		'make',
		'model',
		'year',
		'transmission',
		'mileage',
		'vin',
		'exterior_color',
		'interior_color',
		'exterior_condition',
		'interior_condition',
		'owner',
		'accident',
		'image_urls',
		'video_url',
		'comments',
		'listing_id',
		'listing_title',
		'listing_url',
	);

	public function name(): string {
		return esc_html__( 'Trade In', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Trade In', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent when a user submits a trade-in or sell-a-car request with complete car and contact details.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'A Trade-In Request Has Been Submitted for Your Listing', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Someone Submitted a Trade-In Request for Your Listing', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi {{user_login}}!', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'A potential buyer has submitted a trade-in request for your listing {{listing_title}}. Please review the details below and contact the buyer if necessary:', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= parent::template();
		$content .= '<p>' . esc_html__( 'Best regards,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}
}
