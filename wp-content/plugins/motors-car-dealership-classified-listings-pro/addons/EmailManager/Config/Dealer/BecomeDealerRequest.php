<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Dealer;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class BecomeDealerRequest extends TemplateConfig {
	public function name(): string {
		return esc_html__( 'Request For A Dealer', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Request For A Dealer', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent when a user submits a request to become a dealer through the form on their profile.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'We’ve Received Your Dealer Request', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Thank You for Your Dealer Application', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi {{user_login}},', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Thank you for your interest in becoming a dealer with {{site_name}}.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Once your request has been reviewed, you’ll receive a follow-up email regarding your approval status.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'We appreciate your interest and look forward to the possibility of working with you!', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Best regards,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}
}
