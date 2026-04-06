<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\User;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class PasswordRecovery extends TemplateConfig {
	public function name(): string {
		return esc_html__( 'Password Recovery', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Password Recovery', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent to a user who requests to reset their password through the Forgot Password form.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'Password Reset Request', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'Forgot Your Password? No Problem! Create a New Password', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi, {{user_login}},', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'We received a request to reset your password for your {{site_name}} account.', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>' . esc_html__( 'To reset your password, click the link below:', 'motors-car-dealership-classified-listings-pro' ) . '<br/><a href="{{password_reset_link}}">{{password_reset_link}}</a></p>';
		// translators: %s: site name
		$content .= '<p>' . esc_html__( 'Thank you,', 'motors-car-dealership-classified-listings-pro' ) . '<br>' . sprintf( esc_html__( 'The %s Team', 'motors-car-dealership-classified-listings-pro' ), '<a href="{{site_url}}">{{site_name}}</a>' ) . '</p>';
		return $content;
	}
}
