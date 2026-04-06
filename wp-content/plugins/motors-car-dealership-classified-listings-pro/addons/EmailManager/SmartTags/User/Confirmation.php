<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\User;

use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;

class Confirmation extends SmartTags {
	protected string $confirmation_link = '';
	protected string $user_login        = '';

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		if ( 'template' === $context ) {
			return array(
				'confirmation_link' => esc_html__( 'Confirmation Link', 'motors-car-dealership-classified-listings-pro' ),
			);
		}

		return array();
	}

	public static function list( string $context = '', string $config_slug = '' ): array {
		$smart_tags = parent::list( $context, $config_slug );
		unset( $smart_tags['user_id'] );
		return $smart_tags;
	}

	public function smart_tag_confirmation_link(): string {
		return $this->confirmation_link;
	}

	protected function smart_tag_user_login(): string {
		return $this->user_login;
	}
}
