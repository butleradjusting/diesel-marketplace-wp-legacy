<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\System;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;
use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;

class NewUser extends TemplateConfig {
	public function name(): string {
		return esc_html__( 'New User', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'New User', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( 'Sent to the admin to notify that a new user has successfully registered on the website.', 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'A new user has been registered on the website!', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'New Registration Notification – {{user_login}}', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hi Admin,', 'motors-car-dealership-classified-listings-pro' ) . '</p>';
		$content .= '<p>';
		$content .= esc_html__( 'A new user has just registered on your website. Here are the details:', 'motors-car-dealership-classified-listings-pro' );
		$content .= '<br/>' . esc_html__( 'Nickname:', 'motors-car-dealership-classified-listings-pro' ) . ' {{user_login}}';
		$content .= '</p>';
		$content .= '<p>' . esc_html__( 'All the best,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';
		return $content;
	}
}
