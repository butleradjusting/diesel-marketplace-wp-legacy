<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class TestDrive extends TemplateConfig {
	protected static array $default_content_smart_tags = array(
		'site_name',
		'name',
		'email',
		'phone',
		'date',
		'listing_id',
		'listing_title',
		'listing_url',
	);
	public function name(): string {
		return esc_html__( 'Test Drive', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Test Drive', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent to the admin when a user submits a request to schedule a test drive for a specific car.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'New Test Drive Request for Your Listing', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'A Potential Buyer Wants to Take a Test Drive', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi {{user_login}},', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Great news!', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		// translators: %s: listing title
		$content .= '<p>' . sprintf( esc_html__( 'A potential buyer has requested a test drive for your listing %s. Please review the details below and get in touch with the buyer to arrange the test drive.', 'motors-car-dealership-classified-listings-pro' ), '<a href="{{listing_url}}">{{listing_title}}</a>' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Here are the details:', 'motors-car-dealership-classified-listings-pro' ) . '<br/>' . parent::template() . '</p>';
		$content .= '<p>' . esc_html__( 'Best regards,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}
}
