<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig;

class SignUp extends FormConfig {
	public function name(): string {
		return esc_html__( 'Sign Up', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Sign Up Form', 'motors-car-dealership-classified-listings-pro' );
	}

	public function fields(): array {
		return array(
			$this->snake_case_class_name() . '_editable_zone_sign_up' => array(
				'type'      => 'editable_zone',
				'label'     => esc_html__( 'Editable Fields Zone Sign Up', 'motors-car-dealership-classified-listings-pro' ),
				'editable'  => true,
				'zone_name' => 'after_step_1_description',
				'step'      => 1,
				'fields'    => array(
					$this->snake_case_class_name() . '_stm_user_first_name' => array(
						'id'             => $this->snake_case_class_name() . '_stm_user_first_name',
						'type'           => 'input',
						'label'          => esc_html__( 'First Name', 'motors-car-dealership-classified-listings-pro' ),
						'placeholder'    => esc_html__( 'First Name', 'motors-car-dealership-classified-listings-pro' ),
						'editable'       => true,
						'slug'           => 'stm_user_first_name',
						'width'          => '1/2',
						'deleteable'     => false,
						'hide_parametrs' => array(
							'type',
							'field_id',
						),
					),
					$this->snake_case_class_name() . '_stm_user_last_name'  => array(
						'id'             => $this->snake_case_class_name() . '_stm_user_last_name',
						'type'           => 'input',
						'label'          => esc_html__( 'Last Name', 'motors-car-dealership-classified-listings-pro' ),
						'placeholder'    => esc_html__( 'Last Name', 'motors-car-dealership-classified-listings-pro' ),
						'editable'       => true,
						'slug'           => 'stm_user_last_name',
						'width'          => '1/2',
						'deleteable'     => false,
						'hide_parametrs' => array(
							'type',
							'field_id',
						),
					),
					$this->snake_case_class_name() . '_stm_user_phone'      => array(
						'id'             => $this->snake_case_class_name() . '_stm_user_phone',
						'type'           => 'phone',
						'label'          => esc_html__( 'Phone', 'motors-car-dealership-classified-listings-pro' ),
						'slug'           => 'stm_user_phone',
						'width'          => '1/2',
						'placeholder'    => esc_html__( 'Phone', 'motors-car-dealership-classified-listings-pro' ),
						'editable'       => true,
						'deleteable'     => false,
						'settings'       => array(
							'whatsapp' => true,
						),
						'hide_parametrs' => array(
							'type',
							'field_id',
						),
					),
					$this->snake_case_class_name() . '_stm_user_mail'       => array(
						'id'             => $this->snake_case_class_name() . '_stm_user_mail',
						'type'           => 'email',
						'label'          => esc_html__( 'Email', 'motors-car-dealership-classified-listings-pro' ),
						'slug'           => 'stm_user_mail',
						'placeholder'    => esc_html__( 'Email', 'motors-car-dealership-classified-listings-pro' ),
						'editable'       => true,
						'required'       => true,
						'deleteable'     => false,
						'width'          => '1/2',
						'settings'       => array(
							'show_email' => true,
						),
						'hide_parametrs' => array(
							'type',
							'field_id',
						),
					),
					$this->snake_case_class_name() . '_stm_nickname'        => array(
						'id'             => $this->snake_case_class_name() . '_stm_nickname',
						'type'           => 'input',
						'label'          => esc_html__( 'Login', 'motors-car-dealership-classified-listings-pro' ),
						'slug'           => 'stm_nickname',
						'placeholder'    => esc_html__( 'Login', 'motors-car-dealership-classified-listings-pro' ),
						'editable'       => true,
						'width'          => '1/2',
						'required'       => true,
						'deleteable'     => false,
						'hide_parametrs' => array(
							'type',
							'field_id',
						),
					),
					$this->snake_case_class_name() . '_stm_user_password'   => array(
						'id'             => $this->snake_case_class_name() . '_stm_user_password',
						'type'           => 'input',
						'label'          => esc_html__( 'Password', 'motors-car-dealership-classified-listings-pro' ),
						'slug'           => 'stm_user_password',
						'placeholder'    => esc_html__( 'Password', 'motors-car-dealership-classified-listings-pro' ),
						'editable'       => true,
						'width'          => '1/2',
						'required'       => true,
						'deleteable'     => false,
						'settings'       => array(
							'input_type' => 'password',
						),
						'hide_parametrs' => array(
							'type',
							'field_id',
						),
					),
				),
			),
			$this->snake_case_class_name() . '_sign_up' => array(
				'id'        => $this->snake_case_class_name() . '_sign_up',
				'type'      => 'button',
				'label'     => esc_html__( 'Sign Up Now', 'motors-car-dealership-classified-listings-pro' ),
				'value'     => esc_html__( 'Sign Up Now', 'motors-car-dealership-classified-listings-pro' ),
				'editable'  => true,
				'width'     => '1/1',
				'alignment' => 'end',
				'settings'  => array(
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
		do_action( 'stm_listings_load_template', 'addons/forms-editor/page/partials/forms/sign-up', $template_data );
		return ob_get_clean();
	}
}
