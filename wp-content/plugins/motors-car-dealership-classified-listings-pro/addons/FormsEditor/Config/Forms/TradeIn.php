<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers\AjaxResponse;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers\FormSubmission;

class TradeIn extends FormConfig {
	use AjaxResponse;

	public function name(): string {
		return esc_html__( 'Trade In', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Trade In Form', 'motors-car-dealership-classified-listings-pro' );
	}

	public function fields(): array {
		return array(
			$this->snake_case_class_name() . '_header' => array(
				'type'        => 'header',
				'label'       => esc_html__( 'Trade In', 'motors-car-dealership-classified-listings-pro' ),
				'value'       => esc_html__( 'Trade In', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => esc_html__( 'Enter modal title', 'motors-car-dealership-classified-listings-pro' ),
				'editable'    => false,
				'options'     => array(
					'icon'     => '',
					'icon-btn' => array(
						'show' => true,
						'text' => esc_html__( 'Add Icon', 'motors-car-dealership-classified-listings-pro' ),
						'icon' => 'motors-icons-trade',
					),
				),
			),
			$this->snake_case_class_name() . '_steps_wizard' => array(
				'type'        => 'steps_wizard',
				'label'       => esc_html__( 'Steps Wizard', 'motors-car-dealership-classified-listings-pro' ),
				'value'       => esc_html__( 'Steps Wizard', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => esc_html__( 'Steps Wizard', 'motors-car-dealership-classified-listings-pro' ),
				'editable'    => false,
				'steps'       => array(
					'car_information' => array(
						'title'       => esc_html__( 'Car Information', 'motors-car-dealership-classified-listings-pro' ),
						'description' => esc_html__( 'Add your car details', 'motors-car-dealership-classified-listings-pro' ),
					),
					'car_condition'   => array(
						'title'       => esc_html__( 'Car Condition', 'motors-car-dealership-classified-listings-pro' ),
						'description' => esc_html__( 'Add your car condition', 'motors-car-dealership-classified-listings-pro' ),
					),
					'contact_details' => array(
						'title'       => esc_html__( 'Contact Details', 'motors-car-dealership-classified-listings-pro' ),
						'description' => esc_html__( 'Add your contact details', 'motors-car-dealership-classified-listings-pro' ),
					),
				),
			),
			$this->snake_case_class_name() . '_step_1_title' => array(
				'type'     => 'title',
				'value'    => esc_html__( 'Step №1', 'motors-car-dealership-classified-listings-pro' ),
				'editable' => false,
				'step'     => 1,
			),
			$this->snake_case_class_name() . '_step_1_header' => array(
				'type'        => 'header',
				'label'       => esc_html__( 'Header', 'motors-car-dealership-classified-listings-pro' ),
				'value'       => esc_html__( 'Car Information', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => esc_html__( 'Car Information', 'motors-car-dealership-classified-listings-pro' ),
				'editable'    => false,
				'step'        => 1,
			),
			$this->snake_case_class_name() . '_step_1_description' => array(
				'type'        => 'description',
				'label'       => esc_html__( 'Description', 'motors-car-dealership-classified-listings-pro' ),
				'value'       => esc_html__( 'Add your car details', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => esc_html__( 'Please fill out the form below to sell your car.', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Please fill out the form below to sell your car.', 'motors-car-dealership-classified-listings-pro' ),
				'editable'    => false,
				'step'        => 1,
			),
			$this->snake_case_class_name() . '_editable_zone_1' => array(
				'type'      => 'editable_zone',
				'label'     => esc_html__( 'Editable Fields Zone 1', 'motors-car-dealership-classified-listings-pro' ),
				'editable'  => true,
				'zone_name' => 'after_step_1_description',
				'step'      => 1,
				'fields'    => array(
					$this->snake_case_class_name() . '_make'            => array(
						'id'          => $this->snake_case_class_name() . '_make',
						'type'        => 'input',
						'label'       => esc_html__( 'Make', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'make',
						'editable'    => true,
						'required'    => true,
						'width'       => '1/3',
						'placeholder' => esc_html__( 'Enter make', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_model'           => array(
						'id'          => $this->snake_case_class_name() . '_model',
						'type'        => 'input',
						'label'       => esc_html__( 'Model', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'model',
						'editable'    => true,
						'required'    => true,
						'width'       => '1/3',
						'placeholder' => esc_html__( 'Enter model', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_year'            => array(
						'id'          => $this->snake_case_class_name() . '_year',
						'type'        => 'input',
						'label'       => esc_html__( 'Year', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'year',
						'editable'    => true,
						'required'    => true,
						'width'       => '1/3',
						'placeholder' => esc_html__( 'Enter year', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_transmission'    => array(
						'id'          => $this->snake_case_class_name() . '_transmission',
						'type'        => 'input',
						'label'       => esc_html__( 'Transmission', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'transmission',
						'editable'    => true,
						'width'       => '1/3',
						'placeholder' => esc_html__( 'Enter transmission', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_mileage'         => array(
						'id'          => $this->snake_case_class_name() . '_mileage',
						'type'        => 'input',
						'label'       => esc_html__( 'Mileage', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'mileage',
						'editable'    => true,
						'width'       => '1/3',
						'placeholder' => esc_html__( 'Enter mileage', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_vin'             => array(
						'id'          => $this->snake_case_class_name() . '_vin',
						'type'        => 'input',
						'label'       => esc_html__( 'VIN', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'vin',
						'editable'    => true,
						'width'       => '1/3',
						'placeholder' => esc_html__( 'Enter VIN', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_file_upload'     => array(
						'id'       => $this->snake_case_class_name() . '_file_upload',
						'type'     => 'file_upload',
						'label'    => esc_html__( 'Car Photos', 'motors-car-dealership-classified-listings-pro' ),
						'slug'     => 'car_photos',
						'editable' => true,
						'width'    => '1/1',
						'settings' => array(
							'max_size'        => 10,
							'accepted_types'  => array( 'image' ),
							'allow_multiple'  => true,
							'max_files_count' => 10,
						),
					),
					$this->snake_case_class_name() . '_video_url'       => array(
						'id'          => $this->snake_case_class_name() . '_video_url',
						'type'        => 'input',
						'label'       => esc_html__( 'Video URL', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'video_url',
						'editable'    => true,
						'width'       => '1/1',
						'placeholder' => esc_html__( 'Enter video URL', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_exterior_color'  => array(
						'id'          => $this->snake_case_class_name() . '_exterior_color',
						'type'        => 'input',
						'label'       => esc_html__( 'Exterior Color', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'exterior_color',
						'editable'    => true,
						'width'       => '1/3',
						'placeholder' => esc_html__( 'Enter exterior color', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_interior_color'  => array(
						'id'          => $this->snake_case_class_name() . '_interior_color',
						'type'        => 'input',
						'label'       => esc_html__( 'Interior Color', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'interior_color',
						'editable'    => true,
						'width'       => '1/3',
						'placeholder' => esc_html__( 'Enter interior color', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_owner'           => array(
						'id'          => $this->snake_case_class_name() . '_owner',
						'type'        => 'input',
						'label'       => esc_html__( 'Owner', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'owner',
						'editable'    => true,
						'width'       => '1/3',
						'placeholder' => esc_html__( 'Enter owner', 'motors-car-dealership-classified-listings-pro' ),
					),
				),
			),
			$this->snake_case_class_name() . '_step_2_title' => array(
				'type'     => 'title',
				'value'    => esc_html__( 'Step №2', 'motors-car-dealership-classified-listings-pro' ),
				'editable' => false,
				'step'     => 2,
			),
			$this->snake_case_class_name() . '_step_2_header' => array(
				'type'        => 'header',
				'label'       => esc_html__( 'Header', 'motors-car-dealership-classified-listings-pro' ),
				'value'       => esc_html__( 'Car Condition', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => esc_html__( 'Car Condition', 'motors-car-dealership-classified-listings-pro' ),
				'editable'    => false,
				'step'        => 2,
			),
			$this->snake_case_class_name() . '_step_2_description' => array(
				'type'        => 'description',
				'label'       => esc_html__( 'Description', 'motors-car-dealership-classified-listings-pro' ),
				'value'       => esc_html__( 'Add your car condition', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => esc_html__( 'Please fill out the form below to describe your car condition.', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Please fill out the form below to describe your car condition.', 'motors-car-dealership-classified-listings-pro' ),
				'editable'    => false,
				'step'        => 2,
			),
			$this->snake_case_class_name() . '_editable_zone_2' => array(
				'type'      => 'editable_zone',
				'label'     => esc_html__( 'Editable Fields Zone 2', 'motors-car-dealership-classified-listings-pro' ),
				'editable'  => true,
				'zone_name' => 'after_step_2_description',
				'step'      => 2,
				'fields'    => array(
					$this->snake_case_class_name() . '_car_exterior_condition' => array(
						'id'       => $this->snake_case_class_name() . '_car_exterior_condition',
						'type'     => 'radio',
						'label'    => esc_html__( 'What is the Exterior Condition?', 'motors-car-dealership-classified-listings-pro' ),
						'slug'     => 'exterior_condition',
						'options'  => array(
							'extra_clean'   => esc_html__( 'Extra clean', 'motors-car-dealership-classified-listings-pro' ),
							'clean'         => esc_html__( 'Clean', 'motors-car-dealership-classified-listings-pro' ),
							'average'       => esc_html__( 'Average', 'motors-car-dealership-classified-listings-pro' ),
							'below_average' => esc_html__( 'Below Average', 'motors-car-dealership-classified-listings-pro' ),
							'i_dont_know'   => esc_html__( 'I don\'t know', 'motors-car-dealership-classified-listings-pro' ),
						),
						'editable' => true,
						'width'    => '1/1',
						'required' => true,
						'settings' => array(
							'bind_custom_field' => false,
						),
					),
					$this->snake_case_class_name() . '_car_interior_condition' => array(
						'id'       => $this->snake_case_class_name() . '_car_interior_condition',
						'type'     => 'radio',
						'label'    => esc_html__( 'What is the Interior Condition?', 'motors-car-dealership-classified-listings-pro' ),
						'slug'     => 'interior_condition',
						'options'  => array(
							'extra_clean'   => esc_html__( 'Extra clean', 'motors-car-dealership-classified-listings-pro' ),
							'clean'         => esc_html__( 'Clean', 'motors-car-dealership-classified-listings-pro' ),
							'average'       => esc_html__( 'Average', 'motors-car-dealership-classified-listings-pro' ),
							'below_average' => esc_html__( 'Below Average', 'motors-car-dealership-classified-listings-pro' ),
							'i_dont_know'   => esc_html__( 'I don\'t know', 'motors-car-dealership-classified-listings-pro' ),
						),
						'editable' => true,
						'width'    => '1/1',
						'required' => true,
						'settings' => array(
							'bind_custom_field' => false,
						),
					),
					$this->snake_case_class_name() . '_car_has_accidents'      => array(
						'id'       => $this->snake_case_class_name() . '_car_has_accidents',
						'type'     => 'radio',
						'label'    => esc_html__( 'Has the car had any accidents?', 'motors-car-dealership-classified-listings-pro' ),
						'slug'     => 'has_accidents',
						'options'  => array(
							'yes' => esc_html__( 'Yes', 'motors-car-dealership-classified-listings-pro' ),
							'no'  => esc_html__( 'No', 'motors-car-dealership-classified-listings-pro' ),
						),
						'editable' => true,
						'width'    => '1/1',
						'required' => true,
						'settings' => array(
							'bind_custom_field' => false,
						),
					),
				),
			),
			$this->snake_case_class_name() . '_step_3_title' => array(
				'type'     => 'title',
				'value'    => esc_html__( 'Step №3', 'motors-car-dealership-classified-listings-pro' ),
				'editable' => false,
				'step'     => 3,
			),
			$this->snake_case_class_name() . '_step_3_header' => array(
				'type'        => 'header',
				'label'       => esc_html__( 'Header', 'motors-car-dealership-classified-listings-pro' ),
				'value'       => esc_html__( 'Contact Details', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => esc_html__( 'Contact Details', 'motors-car-dealership-classified-listings-pro' ),
				'editable'    => false,
				'step'        => 3,
			),
			$this->snake_case_class_name() . '_step_3_description' => array(
				'type'        => 'description',
				'label'       => esc_html__( 'Description', 'motors-car-dealership-classified-listings-pro' ),
				'value'       => esc_html__( 'Your contact details', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => esc_html__( 'Please fill out the form below to provide your contact details.', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Please fill out the form below to provide your contact details.', 'motors-car-dealership-classified-listings-pro' ),
				'editable'    => false,
				'step'        => 3,
			),
			$this->snake_case_class_name() . '_editable_zone_3' => array(
				'type'      => 'editable_zone',
				'label'     => esc_html__( 'Editable Fields Zone 3', 'motors-car-dealership-classified-listings-pro' ),
				'editable'  => true,
				'zone_name' => 'after_step_3_description',
				'step'      => 3,
				'fields'    => array(
					$this->snake_case_class_name() . '_first_name' => array(
						'id'          => $this->snake_case_class_name() . '_first_name',
						'type'        => 'input',
						'label'       => esc_html__( 'First Name', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'first_name',
						'editable'    => true,
						'required'    => true,
						'width'       => '1/2',
						'placeholder' => esc_html__( 'Enter first name', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_last_name'  => array(
						'id'          => $this->snake_case_class_name() . '_last_name',
						'type'        => 'input',
						'label'       => esc_html__( 'Last Name', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'last_name',
						'editable'    => true,
						'required'    => true,
						'width'       => '1/2',
						'placeholder' => esc_html__( 'Enter last name', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_email'      => array(
						'id'          => $this->snake_case_class_name() . '_email',
						'type'        => 'email',
						'label'       => esc_html__( 'Email', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'email',
						'editable'    => true,
						'required'    => true,
						'width'       => '1/2',
						'placeholder' => esc_html__( 'Enter email', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_phone'      => array(
						'id'          => $this->snake_case_class_name() . '_phone',
						'type'        => 'phone',
						'label'       => esc_html__( 'Phone', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'phone',
						'editable'    => true,
						'required'    => true,
						'width'       => '1/2',
						'placeholder' => esc_html__( 'Enter phone', 'motors-car-dealership-classified-listings-pro' ),
					),
					$this->snake_case_class_name() . '_message'    => array(
						'id'          => $this->snake_case_class_name() . '_message',
						'type'        => 'textarea',
						'label'       => esc_html__( 'Message', 'motors-car-dealership-classified-listings-pro' ),
						'slug'        => 'message',
						'editable'    => true,
						'width'       => '1/1',
						'placeholder' => esc_html__( 'Enter message', 'motors-car-dealership-classified-listings-pro' ),
					),
				),
			),
			$this->snake_case_class_name() . '_button' => array(
				'type'        => 'button',
				'label'       => esc_html__( 'Save and Continue', 'motors-car-dealership-classified-listings-pro' ),
				'value'       => esc_html__( 'Save and Continue', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => esc_html__( 'Save and Continue', 'motors-car-dealership-classified-listings-pro' ),
				'editable'    => true,
				'width'       => '1/2',
				'alignment'   => 'end',
				'settings'    => array(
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

		$steps = array();
		foreach ( $fields as $field_id => $field_config ) {
			if ( isset( $field_config['type'] ) && 'steps_wizard' === $field_config['type'] ) {
				if ( isset( $saved_values[ $field_id ]['steps'] ) ) {
					$steps = $saved_values[ $field_id ]['steps'];
				} elseif ( isset( $field_config['steps'] ) ) {
					$steps = $field_config['steps'];
				}
				break;
			}
		}

		$template_data = array(
			'form_slug'    => $this->snake_case_class_name(),
			'args'         => $args,
			'fields'       => $fields,
			'saved_values' => $saved_values,
			'steps'        => $steps,
		);

		ob_start();
		do_action( 'stm_listings_load_template', 'addons/forms-editor/page/partials/forms/trade-in', $template_data );
		return ob_get_clean();
	}

	public function wp_ajax_mvl_trade_in_form(): void {
		$nonce_valid = check_ajax_referer( 'stm_trade_in_nonce', 'trade_in_wpnonce', false );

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

		$listing_id = isset( $_POST['car'] ) ? intval( $_POST['car'] ) : 0;
		$form_type  = isset( $_POST['form_type'] ) ? sanitize_text_field( $_POST['form_type'] ) : 'trade_in';
		$form_slug  = isset( $_POST['form_slug'] ) ? sanitize_key( wp_unslash( $_POST['form_slug'] ) ) : $form_type;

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

		$car_name   = $listing_id ? get_the_title( $listing_id ) : '';
		$smart_tags = array(
			'listing_id' => $listing_id,
			'car'        => $car_name,
			'form_slug'  => $form_slug,
		);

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

		$email_config = ( 'sell_your_car' === $form_type && apply_filters( 'mvl_is_addon_enabled', false, 'email_manager' ) ) ? 'sell_your_car' : 'trade_in';

		if ( 'sell_your_car' === $form_type && apply_filters( 'mvl_is_addon_enabled', false, 'email_manager' ) ) {
			$recipient_email = get_option( 'admin_email' );
		} else {
			$user_id = $listing_id ? get_post_meta( $listing_id, 'stm_car_user', true ) : 0;
			if ( ! $user_id && $listing_id ) {
				$user_id = get_post_field( 'post_author', $listing_id );
			}
			$user            = $user_id ? get_userdata( $user_id ) : null;
			$recipient_email = $user && ! empty( $user->user_email ) ? $user->user_email : get_option( 'admin_email' );
		}

		if ( ! empty( $recipient_email ) ) {
			do_action(
				'mvl_send_email',
				array(
					'config'          => $email_config,
					'files'           => $files,
					'attachment_ids'  => $attachment_ids,
					'to'              => $recipient_email,
					'smart_tags_args' => $smart_tags,
				)
			);

			$this->send_success( esc_html__( 'Form submitted successfully!', 'motors-car-dealership-classified-listings-pro' ) );
		} else {
			$this->send_error( esc_html__( 'No content to send', 'motors-car-dealership-classified-listings-pro' ) );
		}
	}
}
