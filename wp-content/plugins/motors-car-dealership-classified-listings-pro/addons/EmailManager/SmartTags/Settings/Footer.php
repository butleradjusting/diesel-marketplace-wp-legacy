<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\Settings;

use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;

class Footer extends SmartTags {

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		return array(
			'site_url' => esc_html__( 'Site URL', 'motors-car-dealership-classified-listings-pro' ),
		);
	}

	public static function list( string $context = '', string $config_slug = '' ): array {
		$smart_tags = parent::list( $context, $config_slug );
		unset( $smart_tags['user_id'] );
		unset( $smart_tags['user_login'] );
		return $smart_tags;
	}

	public function smart_tag_site_url(): string {
		return home_url();
	}
}
