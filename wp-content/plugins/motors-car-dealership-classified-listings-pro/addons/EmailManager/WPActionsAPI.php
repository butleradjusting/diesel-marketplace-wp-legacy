<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager;

use MotorsVehiclesListing\Libs\Traits\Instance;
use MotorsVehiclesListing\Libs\Traits\ProtectedHooks;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Email;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Config;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Page;

class WPActionsAPI {
	use Instance;
	use ProtectedHooks;

	protected function __construct() {
		$this->add_action( 'mvl_send_email' );
		$this->add_filter( 'mvl_email_manager_config_value' );
		$this->add_filter( 'mvl_email_manager_url' );
	}

	protected function mvl_email_manager_url( string $url ): string {
		return Page::instance()->get_link();
	}

	protected function mvl_send_email( array $args ): void {
		( new Email( $args ) )->send();
	}

	protected function mvl_email_manager_config_value( string $value, string $key ): array {
		return Config::value( $key );
	}
}
