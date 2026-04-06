<?php
namespace MotorsVehiclesListing\Pro;

use MotorsVehiclesListing\Libs\Traits\ProtectedHooks;
use MotorsVehiclesListing\Libs\Traits\Instance;
use MotorsVehiclesListing\Libs\Validator;

class ContactForm {
	use ProtectedHooks;
	use Instance;

	protected array $rules = array(
		'name'           => 'required|text',
		'email'          => 'required|email',
		'phone'          => 'required|numeric|minlength:7|maxlength:13',
		'message'        => 'required|textarea',
		'privacy_policy' => 'required|possiblevalues:on',
		'listing_id'     => 'required|numeric',
		'listing_title'  => 'required|text',
	);

	protected function __construct() {
		$this->add_action( 'wp_ajax_mvl_pro_contact_form' );
		$this->add_action( 'wp_ajax_nopriv_mvl_pro_contact_form' );
		$this->add_action( 'wp_enqueue_scripts' );
	}

	protected function wp_ajax_mvl_pro_contact_form(): void {
		if ( ! wp_verify_nonce( $_POST['nonce'], 'stm_security_nonce' ) ) {
			wp_send_json_error( __( 'Invalid nonce', 'motors-car-dealership-classified-listings-pro' ) );
		}

		if ( ! isset( $_POST['contact_form'] ) ) {
			wp_send_json_error( __( 'Invalid contact form', 'motors-car-dealership-classified-listings-pro' ) );
		}

		if ( ! wp_doing_ajax() ) {
			wp_send_json_error( __( 'Invalid request', 'motors-car-dealership-classified-listings-pro' ) );
		}

		$validator = new Validator( $this->rules, $_POST['contact_form'] );

		if ( $validator->validate()->success() ) {
			/*Mail to user/dealer*/
			$user_id = get_post_meta( $validator->validated( 'listing_id' ), 'stm_car_user', true );

			if ( ! $user_id ) {
				wp_send_json_error( __( 'Car owner not found', 'motors-car-dealership-classified-listings-pro' ) );
			}

			$user_data = get_userdata( $user_id );

			$smart_tags_args            = $validator->validated();
			$smart_tags_args['user_id'] = $user_id;

			do_action(
				'mvl_send_email',
				array(
					'config'          => 'message_to_dealer',
					'to'              => $user_data->user_email,
					'smart_tags_args' => $smart_tags_args,
				)
			);

			wp_send_json_success(
				__( 'Message sent successfully', 'motors-car-dealership-classified-listings-pro' )
			);
		} else {
			wp_send_json_error(
				$validator->errors()
			);
		}
	}

	protected function wp_ajax_nopriv_mvl_pro_contact_form(): void {
		$this->wp_ajax_mvl_pro_contact_form();
	}

	protected function wp_enqueue_scripts(): void {
		if ( is_singular( apply_filters( 'stm_listings_post_type', 'listings' ) ) ) {
			wp_register_script( 'mvl-pro-contact-form', STM_LISTINGS_PRO_URL . '/assets/js/single-listing/contact-form.js', array( 'jquery' ), STM_LISTINGS_PRO_V, true );
		}
	}
}
