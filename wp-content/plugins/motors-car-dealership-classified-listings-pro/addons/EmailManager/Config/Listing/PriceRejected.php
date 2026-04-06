<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Listing;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class PriceRejected extends TemplateConfig {

	protected string $base_smart_tags_class = 'ListingSmartTags';

	public function name(): string {
		return esc_html__( 'Price Rejected', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Price Rejected', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'Your Price Submission Has Been Rejected', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Price Submission Update', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi, {{email}}!', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'We wanted to inform you that unfortunately we cannot estimate the value of your vehicle - {{car}}', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Thank you!', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Best regards,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}

}
