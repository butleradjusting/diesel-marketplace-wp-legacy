<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers\FormSubmission;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers\AjaxResponse;

class TestDrive extends FormConfig {
	use AjaxResponse;

	public function name(): string {
		return esc_html__( 'Test Drive', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Test Drive Form', 'motors-car-dealership-classified-listings-pro' );
	}

	public function fields(): array {
		return array(
			$this->snake_case_class_name() . '_header'  => array(
				'type'             => 'header',
				'label'            => esc_html__( 'Test Drive', 'motors-car-dealership-classified-listings-pro' ),
				'value'            => esc_html__( 'Test Drive', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder'      => esc_html__( 'Enter modal title', 'motors-car-dealership-classified-listings-pro' ),
				'editable'         => false,
				'options'          => array(
					'icon'     => '',
					'icon-btn' => array(
						'show' => true,
						'text' => esc_html__( 'Add Icon', 'motors-car-dealership-classified-listings-pro' ),
						'icon' => 'motors-icons-steering-wheel-skin',
					),
				),
				'separator_bottom' => true,
				'separator_top'    => false,
			),
			$this->snake_case_class_name() . '_editable_zone_test_drive' => array(
				'type'      => 'editable_zone',
				'label'     => esc_html__( 'Editable Fields Zone Test Drive', 'motors-car-dealership-classified-listings-pro' ),
				'editable'  => true,
				'zone_name' => 'after_step_1_description',
				'step'      => 1,
				'fields'    => array(
					$this->snake_case_class_name() . '_name'      => array(
						'id'          => $this->snake_case_class_name() . '_name',
						'type'        => 'input',
						'label'       => esc_html__( 'Name', 'motors-car-dealership-classified-listings-pro' ),
						'placeholder' => esc_html__( 'Name', 'motors-car-dealership-classified-listings-pro' ),
						'editable'    => true,
						'slug'        => 'name',
						'width'       => '1/2',
						'required'    => true,
					),
					$this->snake_case_class_name() . '_email'     => array(
						'id'          => $this->snake_case_class_name() . '_email',
						'type'        => 'email',
						'label'       => esc_html__( 'Email', 'motors-car-dealership-classified-listings-pro' ),
						'placeholder' => esc_html__( 'Email', 'motors-car-dealership-classified-listings-pro' ),
						'editable'    => true,
						'slug'        => 'email',
						'width'       => '1/2',
						'required'    => true,
					),
					$this->snake_case_class_name() . '_phone'     => array(
						'id'          => $this->snake_case_class_name() . '_phone',
						'type'        => 'phone',
						'label'       => esc_html__( 'Phone', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'phone',
						'width'       => '1/2',
						'placeholder' => esc_html__( 'Phone', 'motors-car-dealership-classified-listings-pro' ),
						'editable'    => true,
					),
					$this->snake_case_class_name() . '_best_time' => array(
						'id'          => $this->snake_case_class_name() . '_best_time',
						'type'        => 'datetime',
						'label'       => esc_html__( 'Best time', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'date',
						'placeholder' => esc_html__( 'Best time', 'motors-car-dealership-classified-listings-pro' ),
						'editable'    => true,
						'width'       => '1/2',
					),
				),
			),
			$this->snake_case_class_name() . '_request' => array(
				'id'        => $this->snake_case_class_name() . '_request',
				'type'      => 'button',
				'label'     => esc_html__( 'Request', 'motors-car-dealership-classified-listings-pro' ),
				'value'     => esc_html__( 'Request', 'motors-car-dealership-classified-listings-pro' ),
				'editable'  => true,
				'width'     => '1/2',
				'alignment' => 'end',
				'settings'  => array(
					'button_type'  => 'submit',
					'button_style' => 'primary',
				),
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
		do_action( 'stm_listings_load_template', 'addons/forms-editor/page/partials/forms/test-drive', $template_data );
		return ob_get_clean();
	}

	public function wp_ajax_mvl_test_drive_form(): void {
		$nonce_valid = check_ajax_referer( 'stm_add_test_drive_nonce', 'security', false );

		if ( ! $nonce_valid ) {
			$this->send_error( esc_html__( 'Invalid nonce', 'motors-car-dealership-classified-listings-pro' ) );
		}

		$recaptcha_enabled    = apply_filters( 'motors_vl_get_nuxy_mod', 0, 'enable_recaptcha' );
		$recaptcha_secret_key = apply_filters( 'motors_vl_get_nuxy_mod', '', 'recaptcha_secret_key' );
		if ( $recaptcha_enabled && isset( $_POST['g-recaptcha-response'] ) ) {
			if ( ! function_exists( 'stm_motors_check_recaptcha' ) || ! stm_motors_check_recaptcha( $recaptcha_secret_key, sanitize_text_field( $_POST['g-recaptcha-response'] ) ) ) {
				$this->send_error( esc_html__( 'Please prove you\'re not a robot', 'motors-car-dealership-classified-listings-pro' ) );
			}
		}

		$vehicle_id   = isset( $_POST['vehicle_id'] ) ? intval( $_POST['vehicle_id'] ) : 0;
		$vehicle_name = isset( $_POST['vehicle_name'] ) ? sanitize_text_field( wp_unslash( $_POST['vehicle_name'] ) ) : '';

		$saved_values = $this->get_values();
		$form_data    = $this->data();
		$fields       = $form_data['fields'] ?? array();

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

		$form_values   = array();
		$is_form_empty = true;
		foreach ( $field_configs as $slug => $field_config ) {
			$value = '';
			if ( isset( $_POST[ $slug ] ) ) {
				if ( is_array( $_POST[ $slug ] ) ) {
					$value = array_map( 'sanitize_text_field', wp_unslash( $_POST[ $slug ] ) );
				} else {
					$value = sanitize_text_field( wp_unslash( $_POST[ $slug ] ) );
				}
			}
			$form_values[ $slug ] = $value;

			if ( $is_form_empty && ! empty( $value ) ) {
				if ( is_array( $value ) ) {
					$is_form_empty = empty( array_filter( $value ) );
				} else {
					$is_form_empty = false;
				}
			}
		}

		if ( $is_form_empty ) {
			$this->send_error( esc_html__( 'Please fill the form', 'motors-car-dealership-classified-listings-pro' ) );
		}

		$post_title = esc_html__( 'New request for test drive', 'motors-car-dealership-classified-listings-pro' );
		if ( ! empty( $vehicle_name ) ) {
			$post_title .= ' ' . $vehicle_name;
		} elseif ( $vehicle_id ) {
			$post_title .= ' ' . get_the_title( $vehicle_id );
		}

		$test_drive_id = wp_insert_post(
			array(
				'post_title'  => $post_title,
				'post_type'   => 'test_drive_request',
				'post_status' => 'draft',
			),
			true
		);

		if ( is_wp_error( $test_drive_id ) ) {
			$this->send_error( esc_html__( 'Failed to create test drive', 'motors-car-dealership-classified-listings-pro' ) );
		}

		foreach ( $form_values as $slug => $value ) {
			if ( ! empty( $value ) ) {
				update_post_meta( $test_drive_id, $slug, $value );
			}
		}

		if ( $vehicle_id ) {
			update_post_meta( $test_drive_id, 'listing_id', $vehicle_id );
		}

		$form_slug = $this->snake_case_class_name();
		$car_name  = $vehicle_name ? $vehicle_name : ( $vehicle_id ? get_the_title( $vehicle_id ) : '' );

		$smart_tags = array(
			'listing_id' => $vehicle_id,
			'car'        => $car_name,
			'form_slug'  => $form_slug,
		);

		$files          = array();
		$attachment_ids = array();
		if ( class_exists( FormSubmission::class ) ) {
			$built          = FormSubmission::build( $form_slug, $_POST, $_FILES, $smart_tags );
			$smart_tags     = $built['smart_tags'];
			$files          = $built['attachments'];
			$attachment_ids = $built['attachment_ids'] ?? array();
		}

		$recipient = '';
		if ( $vehicle_id ) {
			$car_owner = get_post_meta( $vehicle_id, 'stm_car_user', true );
			if ( ! $car_owner ) {
				$car_owner = get_post_field( 'post_author', $vehicle_id );
			}

			if ( $car_owner ) {
				$user_fields = function_exists( 'stm_get_user_custom_fields' ) ? stm_get_user_custom_fields( $car_owner ) : array();
				if ( ! empty( $user_fields['email'] ) ) {
					$recipient = $user_fields['email'];
				} else {
					$user = get_userdata( $car_owner );
					if ( $user && ! empty( $user->user_email ) ) {
						$recipient = $user->user_email;
					}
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
					'config'          => 'test_drive',
					'to'              => $recipient,
					'files'           => $files,
					'attachment_ids'  => $attachment_ids,
					'smart_tags_args' => $smart_tags,
				)
			);
		}

		$this->send_success( esc_html__( 'Your request was sent', 'motors-car-dealership-classified-listings-pro' ) );
	}
}
