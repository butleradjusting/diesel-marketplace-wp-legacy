<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\User;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class Confirmation extends TemplateConfig {
	public function name(): string {
		return esc_html__( 'Account Approval', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Account Approval', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent to a new user to confirm their email address and activate their account.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'Welcome to {{site_name}}!', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Your Account is Confirmed', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi, {{user_login}},', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Your account with {{site_name}} has been successfully created.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Please confirm your account: ', 'motors-car-dealership-classified-listings-pro' ) . '<a href="{{confirmation_link}}">{{confirmation_link}}</a></p>';
		$content .= '<p>' . esc_html__( 'Thank you for joining us!', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		return $content;
	}

}
