<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Config;
use MotorsVehiclesListing\Features\EmailManagerCompatibility;
use MotorsVehiclesListing\Libs\Traits\ProtectedHooks;

class MigrationPatch extends EmailManagerCompatibility {
	protected static bool $updating = false;
	use ProtectedHooks;

	protected function __construct() {
		if ( ! get_option( 'mvl_email_manager_patched', false ) ) {
			$this->update_config();

			if ( stm_is_motors_theme() || self::$updating || 'activate' === get_option( 'mvl_email_manager_patch_action' ) ) {
				$this->activate_addon();
			}

			update_option( 'mvl_email_manager_patched', true );
		}
	}

	protected function activate_addon() {
		$addons                  = get_option( 'motors_vl_addons', array() );
		$addons['email_manager'] = 'on';
		update_option( 'motors_vl_addons', $addons );
		update_option( 'mvl_email_manager_updated_endpoint', '' );
	}

	protected function update_smart_tags( $content ): string {
		$content = preg_replace( '/\[([^\s\]]+)\]/', '{{$1}}', $content );
		foreach ( self::SMART_TAGS_ASSOCIATIONS as $old => $new ) {
			$content = str_replace( '{{' . $old . '}}', '{{' . $new . '}}', $content );
		}
		return $content;
	}

	protected function update_config(): void {
		foreach ( self::CONFIG_ASSOCIATIONS as $old => $new ) {
			$subject  = get_option( $old . '_subject', '' );
			$template = get_option( $old . '_template', '' );

			if ( $subject ) {
				Config::update( $new . '_subject', $this->update_smart_tags( $subject ) );
				Config::update( $new . '_heading', $this->update_smart_tags( $subject ) );

				self::$updating = true;
			}

			if ( $template ) {
				Config::update( $new . '_template', $this->update_smart_tags( $template ) );

				self::$updating = true;
			}
		}
	}
}
