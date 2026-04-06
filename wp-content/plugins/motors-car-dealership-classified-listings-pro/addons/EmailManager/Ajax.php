<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager;

use MotorsVehiclesListing\Libs\Traits\ProtectedHooks;
use MotorsVehiclesListing\Libs\Traits\Instance;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Config;

class Ajax {
	use ProtectedHooks;
	use Instance;

	protected array $data = array();

	protected function __construct() {
		$this->add_action( 'wp_ajax_mvl_email_manager_save' );
		$this->add_action( 'wp_ajax_mvl_email_manager_reset' );
		$this->add_action( 'wp_ajax_mvl_send_test_email' );
		$this->add_action( 'wp_ajax_mvl_email_manager_page_loaded' );
	}

	protected function wp_ajax_mvl_email_manager_page_loaded(): void {
		$this->verify();
		wp_send_json_success(
			array(
				'config'  => Page::instance()->get_config(),
				'preview' => ( new Email(
					array(
						'config'       => $this->data['config_group_id'],
						'test_mode'    => true,
						'preview_mode' => true,
					)
				) )->get_html(),
			)
		);
	}

	protected function wp_ajax_mvl_email_manager_save(): void {
		$this->verify();
		$config_group_id = isset( $this->data['config_group_id'] ) ? sanitize_text_field( $this->data['config_group_id'] ) : '';

		if ( $config_group_id && isset( $this->data['values'] ) ) {
			Config::instance_of( $config_group_id )->save( json_decode( stripslashes( $this->data['values'] ), true ) );
			wp_send_json_success( __( 'Saved successfully', 'motors-car-dealership-classified-listings-pro' ) );
		}
	}

	protected function wp_ajax_mvl_email_manager_reset(): void {
		$this->verify();
		$config_group_id = isset( $this->data['config_group_id'] ) ? sanitize_text_field( $this->data['config_group_id'] ) : '';
		if ( $config_group_id ) {
			$config_group = Config::instance_of( $config_group_id );
			$config_group->reset();
			wp_send_json_success(
				array(
					'values'  => $config_group->get_values(),
					'message' => __( 'Reset successfully', 'motors-car-dealership-classified-listings-pro' ),
				)
			);
		}
	}

	protected function wp_ajax_mvl_send_test_email(): void {
		$this->verify();

		do_action(
			'mvl_send_email',
			array(
				'config'    => $this->data['config_group_id'],
				'test_mode' => true,
			)
		);

		wp_send_json_success( __( 'Test email sent successfully', 'motors-car-dealership-classified-listings-pro' ) );
	}

	protected function verify(): void {
		if ( ! wp_doing_ajax() || ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'mvl_email_manager' ) ) {
			wp_send_json_error(
				array(
					'message' => __( 'Invalid nonce.', 'motors-car-dealership-classified-listings-pro' ),
				)
			);
		}

		if ( ! Page::instance()->is_user_has_access() ) {
			wp_send_json_error(
				array(
					'message' => __( 'User does not have access.', 'motors-car-dealership-classified-listings-pro' ),
				)
			);
		}

		$this->data = $_POST;
	}
}
