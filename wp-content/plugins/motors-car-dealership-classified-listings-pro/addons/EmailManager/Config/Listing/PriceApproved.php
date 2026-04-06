<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Listing;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class PriceApproved extends TemplateConfig {

	protected string $base_smart_tags_class = 'ListingSmartTags';

	public function name(): string {
		return esc_html__( 'Price Approved', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Price Approved', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'Your Price Submission Has Been Approved', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Your Price Has Been Approved!', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi, {{email}}!', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Good news! We have carried out an estimation of your vehicle - {{car}}', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'According to our review, your car can cost up to {{price}} USD.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Best regards,', 'motors-car-dealership-classified-listings-pro' ) . '<br/><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}

}
