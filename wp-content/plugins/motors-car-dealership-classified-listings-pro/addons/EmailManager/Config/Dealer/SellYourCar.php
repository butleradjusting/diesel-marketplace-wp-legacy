<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class SellYourCar extends TemplateConfig {

	protected function __construct() {
		$this->base_smart_tags_class        = 'ListingSmartTags';
		static::$default_content_smart_tags = array(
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
	}

	public function name(): string {
		return esc_html__( 'Sell Your Car', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Sell Your Car', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent when a user submits a sell-your-car request with vehicle and contact details.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'A Sell Your Car Request Has Been Submitted for Your Listing', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Someone Submitted a Sell Your Car Request for Your Listing', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi {{user_login}}!', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'A potential seller has submitted a request for your listing {{listing_title}}. Please review the details below and contact the seller if necessary:', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= parent::template();
		$content .= '<p>' . esc_html__( 'Best regards,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}
}

