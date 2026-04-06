<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class UserAddListing extends TemplateConfig {
	protected string $base_smart_tags_class            = 'ListingSmartTags';
	protected static array $default_content_smart_tags = array(
		'site_name',
		'user_id',
		'user_login',
		'listing_id',
		'listing_title',
		'listing_status',
		'listing_url',
		'revision_link',
	);

	public function name(): string {
		return esc_html__( 'New Listing Added', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'New Listing Added', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent to the admin when a user or dealer adds a new car listing through the submission form.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'New Listing Added by a User', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'New Listing Notification', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi Admin,', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'A new listing has just been added to your website. Please review the details below:', 'motors-car-dealership-classified-listings-pro' ) . '<br/>' . parent::template() . '</p>';
		$content .= '<p>' . esc_html__( 'All the best,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}
}
