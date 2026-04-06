<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Listing;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;
use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;

class ListingWaiting extends TemplateConfig {

	protected string $base_smart_tags_class = 'ListingSmartTags';

	public function name(): string {
		return esc_html__( 'Listing Awaiting Moderation', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Listing Awaiting Moderation', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent to the listing author to inform that their submission was received and is waiting for moderation before publication.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'Your listing has been submitted for review', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Thank you for submitting your listing!', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi {{user_login},', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Your listing has been successfully received and is now under moderation.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Once approved, your listing will be published automatically.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Best regards,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}
}
