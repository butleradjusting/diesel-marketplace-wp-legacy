<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\User;

use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;

class PasswordRecovery extends SmartTags {
	protected string $password_reset_link = '';

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		$tags = array();

		if ( 'template' === $context ) {
			$tags['password_reset_link'] = esc_html__( 'Password Reset Link', 'motors-car-dealership-classified-listings-pro' );
		}

		return $tags;
	}

	public function smart_tag_password_reset_link(): string {
		return $this->password_reset_link;
	}
}
