<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers\FormSubmission;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers\AjaxResponse;

class ContactDealer extends FormConfig {
	use AjaxResponse;

	public function name(): string {
		return esc_html__( 'Message to Dealer', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Message to Dealer Form', 'motors-car-dealership-classified-listings-pro' );
	}

	public function fields(): array {
		return array(
			$this->snake_case_class_name() . '_editable_zone_contact_dealer' => array(
				'type'      => 'editable_zone',
				'editable'  => true,
				'zone_name' => 'after_step_1_description',
				'step'      => 1,
				'fields'    => array(
					$this->snake_case_class_name() . '_stm_dealer_message' => array(
						'id'          => 'message',
						'type'        => 'textarea',
						'label'       => esc_html__( 'Message', 'motors-car-dealership-classified-listings-pro' ),
						'placeholder' => esc_html__( 'Enter text', 'motors-car-dealership-classified-listings-pro' ),
						'editable'    => true,
						'slug'        => 'message',
						'width'       => '1/1',
					),
					$this->snake_case_class_name() . '_contact_form_name' => array(
						'id'          => 'name',
						'type'        => 'input',
						'label'       => esc_html__( 'Name', 'motors-car-dealership-classified-listings-pro' ),
						'placeholder' => esc_html__( 'Enter name', 'motors-car-dealership-classified-listings-pro' ),
						'editable'    => true,
						'slug'        => 'name',
						'width'       => '1/3',
					),
					$this->snake_case_class_name() . '_contact_form_email' => array(
						'id'          => 'email',
						'type'        => 'email',
						'label'       => esc_html__( 'Email', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'email',
						'width'       => '1/3',
						'placeholder' => esc_html__( 'Enter email', 'motors-car-dealership-classified-listings-pro' ),
						'editable'    => true,
					),
					$this->snake_case_class_name() . '_contact_form_phone' => array(
						'id'          => 'phone',
						'type'        => 'phone',
						'label'       => esc_html__( 'Phone', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'phone',
						'placeholder' => esc_html__( 'Enter phone', 'motors-car-dealership-classified-listings-pro' ),
						'editable'    => true,
						'width'       => '1/3',
					),
				),
			),
			$this->snake_case_class_name() . '_send_message' => array(
				'id'    => 'send_message',
				'type'  => 'button',
				'label' => esc_html__( 'Send Message', 'motors-car-dealership-classified-listings-pro' ),
				'value' => esc_html__( 'Send Message', 'motors-car-dealership-classified-listings-pro' ),
				'width' => '1/2',
			),
		);
	}

	public function get_form_html( array $args = array() ): string {
		$form_data    = $this->data();
		$saved_values = $this->get_values();
		$fields       = $form_data['fields'] ?? array();

		$template_data = array(
			'form_slug'    => $this->snake_case_class_name(),
			'args'         => $args,
			'fields'       => $fields,
			'saved_values' => $saved_values,
		);

		ob_start();
		do_action( 'stm_listings_load_template', 'addons/forms-editor/page/partials/forms/contact-dealer', $template_data );
		return ob_get_clean();
	}

	public function wp_ajax_mvl_contact_dealer_form(): void {
		$nonce_valid = check_ajax_referer( 'stm_security_nonce', 'security', false );

		if ( ! $nonce_valid ) {
			$this->send_error( esc_html__( 'Invalid nonce', 'motors-car-dealership-classified-listings-pro' ) );
		}

		// Check recaptcha if enabled.
		$recaptcha_enabled    = apply_filters( 'motors_vl_get_nuxy_mod', 0, 'enable_recaptcha' );
		$recaptcha_secret_key = apply_filters( 'motors_vl_get_nuxy_mod', '', 'recaptcha_secret_key' );
		if ( $recaptcha_enabled && isset( $_POST['g-recaptcha-response'] ) ) {
			if ( ! function_exists( 'stm_motors_check_recaptcha' ) || ! stm_motors_check_recaptcha( $recaptcha_secret_key, sanitize_text_field( $_POST['g-recaptcha-response'] ) ) ) {
				$this->send_error( esc_html__( 'Please prove you\'re not a robot', 'motors-car-dealership-classified-listings-pro' ) );
			}
		}

		$contact_form = isset( $_POST['contact_form'] ) && is_array( $_POST['contact_form'] ) ? wp_unslash( $_POST['contact_form'] ) : array();

		$listing_id    = isset( $contact_form['listing_id'] ) ? intval( $contact_form['listing_id'] ) : 0;
		$listing_title = isset( $contact_form['listing_title'] ) ? sanitize_text_field( $contact_form['listing_title'] ) : '';
		$privacy       = ! empty( $contact_form['privacy_policy'] );

		$saved_values = $this->get_values();
		$form_data    = $this->data();
		$fields       = $form_data['fields'] ?? array();

		// Get field configurations from saved values to check required flags.
		$field_configs = array();
		foreach ( $fields as $field_id => $field_config ) {
			if ( isset( $field_config['type'] ) && 'editable_zone' === $field_config['type'] ) {
				$zone_saved_fields = $saved_values[ $field_id ]['fields'] ?? array();
				$zone_default      = $field_config['fields'] ?? array();
				$zone_fields       = is_array( $zone_saved_fields ) && ! empty( $zone_saved_fields ) ? $zone_saved_fields : $zone_default;
				foreach ( $zone_fields as $zone_field ) {
					if ( ! empty( $zone_field['slug'] ) ) {
						$field_configs[ $zone_field['slug'] ] = $zone_field;
					}
				}
			}
		}

		// Collect all form field values from POST (fields now come directly from $_POST, not from $_POST['contact_form']).
		$form_values   = array();
		$is_form_empty = true;
		foreach ( $field_configs as $slug => $field_config ) {
			$value = '';
			if ( isset( $_POST[ $slug ] ) ) {
				$raw_value = $_POST[ $slug ];
				if ( is_array( $raw_value ) ) {
					$value = array_map( 'sanitize_text_field', wp_unslash( $raw_value ) );
				} elseif ( 'message' === $slug || 'textarea' === ( $field_config['type'] ?? '' ) ) {
					$value = sanitize_textarea_field( wp_unslash( $raw_value ) );
				} elseif ( 'email' === ( $field_config['type'] ?? '' ) ) {
					$value = sanitize_email( wp_unslash( $raw_value ) );
				} else {
					$value = sanitize_text_field( wp_unslash( $raw_value ) );
				}
			}
			$form_values[ $slug ] = $value;

			// Check if form has any value.
			if ( $is_form_empty && ! empty( $value ) ) {
				if ( is_array( $value ) ) {
					$is_form_empty = empty( array_filter( $value ) );
				} else {
					$is_form_empty = false;
				}
			}
		}

		// Check if form is completely empty.
		if ( $is_form_empty ) {
			$this->send_error( esc_html__( 'Please fill the form', 'motors-car-dealership-classified-listings-pro' ) );
		}

		// Privacy policy is always required.
		if ( ! $privacy ) {
			$this->send_error( esc_html__( 'Please accept privacy policy', 'motors-car-dealership-classified-listings-pro' ) );
		}

		$form_slug = $this->snake_case_class_name();
		$car_name  = $listing_title ? $listing_title : ( $listing_id ? get_the_title( $listing_id ) : '' );

		// Build smart_tags from form_values.
		$smart_tags = array(
			'listing_id'     => $listing_id,
			'car'            => $car_name,
			'form_slug'      => $form_slug,
			'privacy_policy' => $privacy ? 'on' : '',
		);

		// Add form values to smart_tags.
		foreach ( $form_values as $slug => $value ) {
			$smart_tags[ $slug ] = is_array( $value ) ? implode( ', ', $value ) : $value;
		}

		$files          = array();
		$attachment_ids = array();
		if ( class_exists( FormSubmission::class ) ) {
			$built          = FormSubmission::build( $form_slug, $_POST, $_FILES, $smart_tags );
			$smart_tags     = $built['smart_tags'];
			$files          = $built['attachments'];
			$attachment_ids = $built['attachment_ids'] ?? array();
		}

		$recipient = '';
		if ( $listing_id ) {
			$car_owner = get_post_meta( $listing_id, 'stm_car_user', true );
			if ( ! $car_owner ) {
				$car_owner = get_post_field( 'post_author', $listing_id );
			}
			if ( $car_owner ) {
				$user = get_userdata( $car_owner );
				if ( $user && ! empty( $user->user_email ) ) {
					$recipient = $user->user_email;
				}
			}
		}

		if ( empty( $recipient ) ) {
			$recipient = get_option( 'admin_email' );
		}

		if ( $recipient ) {
			do_action(
				'mvl_send_email',
				array(
					'config'          => 'message_to_dealer',
					'to'              => $recipient,
					'files'           => $files,
					'attachment_ids'  => $attachment_ids,
					'smart_tags_args' => $smart_tags,
				)
			);
		}

		$this->send_success( esc_html__( 'Message sent successfully', 'motors-car-dealership-classified-listings-pro' ) );
	}
}
