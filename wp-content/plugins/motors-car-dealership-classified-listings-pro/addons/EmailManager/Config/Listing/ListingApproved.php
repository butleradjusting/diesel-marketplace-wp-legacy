<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Listing;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;
use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;

class ListingApproved extends TemplateConfig {

	protected string $base_smart_tags_class = 'ListingSmartTags';

	public function name(): string {
		return esc_html__( 'Listing Approved', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Listing Approved', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent to the listing author to notify that their submitted listing has been approved and successfully published on the website.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'Your Listing Has Been Approved', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Your Listing is Now Live!', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi {{user_login}},', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'We’re happy to inform you that your listing "{{listing_title}}" has been reviewed and approved. It is now live and visible on {{site_name}}.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'You can now:', 'motors-car-dealership-classified-listings-pro' );
		$content .= '<br/>' . esc_html__( 'View your listing: ', 'motors-car-dealership-classified-listings-pro' ) . ' <a href="{{listing_url}}">{{listing_url}}</a>';
		$content .= '<br/>' . esc_html__( 'Edit or update details: ', 'motors-car-dealership-classified-listings-pro' ) . '<a href="{{edit_listing_url}}">{{edit_listing_url}}</a>';
		$content .= '<br/>' . esc_html__( 'Share with others: ', 'motors-car-dealership-classified-listings-pro' ) . '{{share_listing_links}}</p>';
		// translators: %s: site name
		$content .= '<p>' . sprintf( esc_html__( 'Thank you for contributing to %s!', 'motors-car-dealership-classified-listings-pro' ), '<a href="{{site_url}}">{{site_name}}</a>' ) . '</p>';
		return $content;
	}
}
