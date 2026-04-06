<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig;

class BecomeDealer extends FormConfig {
	public function name(): string {
		return esc_html__( 'Become Dealer', 'motors-car-dealership-classified-listings-pro' );
	}

	public function title(): string {
		return esc_html__( 'Become Dealer Form', 'motors-car-dealership-classified-listings-pro' );
	}

	public function fields(): array {
		return array(
			$this->snake_case_class_name() . '_company_logo'                => array(
				'id'               => $this->snake_case_class_name() . '_company_logo',
				'type'             => 'file_upload',
				'label'            => esc_html__( 'Upload your company logo', 'motors-car-dealership-classified-listings-pro' ),
				'title'            => esc_html__( 'File Upload', 'motors-car-dealership-classified-listings-pro' ),
				'slug'             => 'company_logo',
				'placeholder'      => esc_html__( 'Company Logo', 'motors-car-dealership-classified-listings-pro' ),
				'editable'         => false,
				'template'         => 'addons/forms-editor/page/partials/elements/field-titled',
				'width'            => '1/1',
				'separator_bottom' => true,
				'separator_top'    => false,
			),

			$this->snake_case_class_name() . '_editable_zone_become_dealer' => array(
				'type'      => 'editable_zone',
				'editable'  => true,
				'zone_name' => 'after_step_1_description',
				'step'      => 2,
				'fields'    => array(
					$this->snake_case_class_name() . '_stm_company_name' => array(
						'id'             => 'stm_company_name',
						'type'           => 'input',
						'label'          => esc_html__( 'Company Name', 'motors-car-dealership-classified-listings-pro' ),
						'placeholder'    => esc_html__( 'Company Name', 'motors-car-dealership-classified-listings-pro' ),
						'editable'       => true,
						'slug'           => 'stm_company_name',
						'width'          => '1/2',
						'required'       => true,
						'deleteable'     => false,
						'hide_parametrs' => array(
							'type',
							'field_id',
						),
					),
					$this->snake_case_class_name() . '_stm_licence'      => array(
						'id'             => 'stm_licence',
						'type'           => 'input',
						'label'          => esc_html__( 'License Number', 'motors-car-dealership-classified-listings-pro' ),
						'placeholder'    => esc_html__( 'License Number', 'motors-car-dealership-classified-listings-pro' ),
						'editable'       => true,
						'slug'           => 'stm_licence',
						'width'          => '1/2',
						'required'       => true,
						'hide_parametrs' => array(
							'type',
							'field_id',
						),
					),
					$this->snake_case_class_name() . '_stm_location'     => array(
						'id'             => 'stm_location',
						'type'           => 'input',
						'label'          => esc_html__( 'Location', 'motors-car-dealership-classified-listings-pro' ),
						'slug'           => 'stm_location',
						'width'          => '1/2',
						'placeholder'    => esc_html__( 'Location', 'motors-car-dealership-classified-listings-pro' ),
						'editable'       => true,
						'deleteable'     => false,
						'settings'       => array(
							'input_type' => 'location',
						),
						'hide_parametrs' => array(
							'type',
							'field_id',
						),
					),
					$this->snake_case_class_name() . '_stm_sales_hours'  => array(
						'id'             => 'stm_sales_hours',
						'type'           => 'input',
						'label'          => esc_html__( 'Sales Hours', 'motors-car-dealership-classified-listings-pro' ),
						'slug'           => 'stm_sales_hours',
						'placeholder'    => esc_html__( 'Sales Hours', 'motors-car-dealership-classified-listings-pro' ),
						'editable'       => true,
						'width'          => '1/2',
						'deleteable'     => false,
						'hide_parametrs' => array(
							'type',
							'field_id',
						),
					),
					$this->snake_case_class_name() . '_stm_notes'        => array(
						'id'             => 'stm_notes',
						'type'           => 'textarea',
						'label'          => esc_html__( 'Notes', 'motors-car-dealership-classified-listings-pro' ),
						'slug'           => 'stm_notes',
						'placeholder'    => esc_html__( 'Notes', 'motors-car-dealership-classified-listings-pro' ),
						'editable'       => true,
						'width'          => '1/1',
						'hide_parametrs' => array(
							'type',
							'field_id',
						),
						'deleteable'     => false,
					),
				),
			),
			$this->snake_case_class_name() . '_submit_become_dealer'        => array(
				'id'        => $this->snake_case_class_name() . '_submit_become_dealer',
				'type'      => 'button',
				'label'     => esc_html__( 'Submit for review', 'motors-car-dealership-classified-listings-pro' ),
				'value'     => esc_html__( 'Submit for review', 'motors-car-dealership-classified-listings-pro' ),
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
		do_action( 'stm_listings_load_template', 'addons/forms-editor/page/partials/forms/become-dealer', $template_data );
		return ob_get_clean();
	}
}
