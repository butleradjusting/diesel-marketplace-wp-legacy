<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\User;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class Welcome extends TemplateConfig {

	public function name(): string {
		return esc_html__( 'Welcome', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Welcome', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent to a newly registered user to welcome and inform their successful registration.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'Welcome to {{site_name}}', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Glad to Have You With Us. Your Journey with {{site_name}} Starts Today!', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi, {{user_login}},', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'Congratulations and thank you for registering on our website! We’re excited to have you on board.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		return $content;
	}
}
