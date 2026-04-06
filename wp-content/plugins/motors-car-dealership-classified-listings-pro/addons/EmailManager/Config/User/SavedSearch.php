<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\User;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\TemplateConfig;

class SavedSearch extends TemplateConfig {
	public function name(): string {
		return esc_html__( 'Search Match Found', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Search Match Found', 'motors-car-dealership-classified-listings-pro' );
	}

	public function description(): string {
		return esc_html__( "Sent when a user's saved search finds new listings that match their criteria.", 'motors-car-dealership-classified-listings-pro' );
	}

	public function subject(): string {
		return esc_html__( 'New Listings Notification', 'motors-car-dealership-classified-listings-pro' );
	}

	public function heading(): string {
		return esc_html__( 'New Listings Notification', 'motors-car-dealership-classified-listings-pro' );
	}

	public function template(): string {
		$content  = '<p>' . esc_html__( 'Hello', 'motors-car-dealership-classified-listings-pro' ) . ', {{user_login}}!</p>';
		$content .= '<p>' . esc_html__( 'We have found new listings for your saved search:', 'motors-car-dealership-classified-listings-pro' ) . '<br/>{{search_data}}</p>';
		$content .= '<p>' . esc_html__( 'You can view them by following this link:', 'motors-car-dealership-classified-listings-pro' ) . '<br/><a href="{{search_url}}">' . esc_html__( 'View new listings', 'motors-car-dealership-classified-listings-pro' ) . '</a></p>';
		$content .= '<p>' . esc_html__( 'Best regards,', 'motors-car-dealership-classified-listings-pro' ) . '<br><a href="{{site_url}}">{{site_name}}</a></p>';

		return $content;
	}
}
