<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class UserUpdateListing extends TemplateConfig {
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
		return esc_html__( 'Listing Updated', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Listing Updated', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent to the admin when a user or dealer updates an existing car listing on the website.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'Listing Updated by a User', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Your Listing Update Is Confirmed', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi Admin,', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'A user has updated one of their listings on your website. Please review the changes to ensure they meet the platform’s guidelines.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Updated Listing Details:', 'motors-car-dealership-classified-listings-pro' ) . '<br/>' . parent::template() . '</p>';
		$content .= '<p>' . esc_html__( 'All the best,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}
}
