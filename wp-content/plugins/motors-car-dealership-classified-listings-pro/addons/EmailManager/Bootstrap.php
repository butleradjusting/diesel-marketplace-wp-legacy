<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager;

use MotorsVehiclesListing\Libs\Traits\ProtectedHooks;
use MotorsVehiclesListing\Libs\Traits\ProtectedActivationHook;
use MotorsVehiclesListing\Libs\Traits\Instance;

class Bootstrap {
	use Instance;
	use ProtectedHooks;
	use ProtectedActivationHook;

	protected function __construct() {

		if ( mvl_is_addon_enabled( false, 'email_manager' ) ) {
			//WP Hooks for initialization of Email Manager
			$this->add_action( 'init' );
			$this->add_filter( 'template_include' );
			$this->add_filter( 'query_vars' );
			$this->add_action( 'wpcfto_screen_motors_vehicles_listing_plugin_settings_added' );

			//Remove old email manager action
			remove_action( 'mvl_send_email', 'mvl_send_email' );

			Page::load();
			Ajax::load();
		}

		$this->add_action( 'mvl_pro_addons_saved' );
		$this->register_activation_hook( STM_LISTINGS_FILE );
		$this->register_update_hook( STM_LISTINGS_FILE );

		//Added new wp hooks from Email Manager API
		WPActionsAPI::load();

		//Migrate old configs
		MigrationPatch::load();
	}

	protected function init(): void {
		if ( ! $this->is_rules_rewritten() ) {
			flush_rewrite_rules();
			update_option( 'mvl_email_manager_updated_endpoint', Page::instance()->get_endpoint() );
		}
		add_rewrite_rule(
			'^' . Page::instance()->get_endpoint() . '/?$',
			'index.php?' . Page::instance()->get_endpoint() . '=1',
			'top'
		);
	}

	protected function query_vars( array $vars ): array {
		$vars[] = Page::instance()->get_endpoint();
		return $vars;
	}

	protected function template_include( string $template ): string {
		if ( Page::instance()->is_current() ) {
			if ( Page::instance()->is_user_has_access() ) {
				$template = Page::instance()->get_layout_path();
			} else {
				global $wp_query;
				$wp_query->set_404();
				status_header( 404 );
				$template = get_query_template( '404' );
			}
		}

		return $template;
	}

	protected function wpcfto_screen_motors_vehicles_listing_plugin_settings_added(): void {
		add_submenu_page(
			'mvl_plugin_settings',
			Page::instance()->get_title(),
			Page::instance()->get_title(),
			'manage_options',
			Page::instance()->get_link(),
			''
		);

		add_filter(
			'mvl_submenu_positions',
			function ( $positions ) {
				$positions[ Page::instance()->get_link() ] = 16;
				return $positions;
			}
		);
	}

	protected function on_activation(): void {
		$this->init();
	}

	protected function is_rules_rewritten(): bool {
		return get_option( 'mvl_email_manager_updated_endpoint', false ) === Page::instance()->get_endpoint();
	}

	protected function mvl_pro_addons_saved( $addons ): void {
		update_option( 'mvl_email_manager_updated_endpoint', '' );
	}
}
