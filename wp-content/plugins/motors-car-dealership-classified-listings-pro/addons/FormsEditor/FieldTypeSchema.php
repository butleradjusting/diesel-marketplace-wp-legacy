<?php

namespace MotorsVehiclesListing\Pro\Addons\FormsEditor;

class FieldTypeSchema {

	public static function get_schema( string $type ): array {
		$schemas = self::get_all_schemas();
		return $schemas[ $type ] ?? $schemas['input'];
	}

	public static function get_all_schemas(): array {
		return array(
			'input'       => array(
				'fields'   => array( 'label', 'placeholder', 'slug', 'description', 'width', 'required' ),
				'settings' => array(),
			),

			'textarea'    => array(
				'fields'   => array( 'label', 'placeholder', 'slug', 'description', 'width', 'required' ),
				'settings' => array(),
			),

			'email'       => array(
				'fields'   => array( 'label', 'placeholder', 'slug', 'description', 'width', 'required' ),
				'settings' => array(),
			),

			'phone'       => array(
				'fields'   => array( 'label', 'placeholder', 'slug', 'description', 'width', 'required' ),
				'settings' => array(),
			),

			'dropdown'    => array(
				'fields'   => array( 'label', 'slug', 'description', 'width', 'required' ),
				'settings' => array(
					'bind_custom_field'   => array(
						'type'    => 'toggle',
						'label'   => esc_html__( 'Bind to Custom Field', 'motors-car-dealership-classified-listings-pro' ),
						'default' => false,
					),
					'custom_field_source' => array(
						'type'        => 'select',
						'label'       => esc_html__( 'Custom Field Source', 'motors-car-dealership-classified-listings-pro' ),
						'options'     => 'get_custom_fields',
						'conditional' => 'bind_custom_field',
					),
					'options'             => array(
						'type'        => 'options_builder',
						'label'       => esc_html__( 'Options', 'motors-car-dealership-classified-listings-pro' ),
						'conditional' => '!bind_custom_field',
					),
				),
			),

			'checkbox'    => array(
				'fields'   => array( 'label', 'slug', 'description', 'width', 'required' ),
				'settings' => array(
					'bind_custom_field'   => array(
						'type'    => 'toggle',
						'label'   => esc_html__( 'Bind to Custom Field', 'motors-car-dealership-classified-listings-pro' ),
						'default' => false,
					),
					'custom_field_source' => array(
						'type'        => 'select',
						'label'       => esc_html__( 'Custom Field Source', 'motors-car-dealership-classified-listings-pro' ),
						'options'     => 'get_custom_fields',
						'conditional' => 'bind_custom_field',
					),
					'options'             => array(
						'type'        => 'options_builder',
						'label'       => esc_html__( 'Options', 'motors-car-dealership-classified-listings-pro' ),
						'conditional' => '!bind_custom_field',
					),
				),
			),

			'radio'       => array(
				'fields'   => array( 'label', 'slug', 'description', 'width', 'required' ),
				'settings' => array(
					'options' => array(
						'type'  => 'options_builder',
						'label' => esc_html__( 'Options', 'motors-car-dealership-classified-listings-pro' ),
					),
				),
			),

			'datetime'    => array(
				'fields'   => array( 'label', 'placeholder', 'slug', 'description', 'width', 'required' ),
				'settings' => array(
					'mode'               => array(
						'type'    => 'select',
						'label'   => esc_html__( 'Date/Time Mode', 'motors-car-dealership-classified-listings-pro' ),
						'options' => array(
							'date'           => esc_html__( 'Date Only', 'motors-car-dealership-classified-listings-pro' ),
							'time'           => esc_html__( 'Time Only', 'motors-car-dealership-classified-listings-pro' ),
							'datetime-local' => esc_html__( 'Date & Time', 'motors-car-dealership-classified-listings-pro' ),
						),
						'default' => 'date',
					),
					'disable_past_dates' => array(
						'type'        => 'toggle',
						'label'       => esc_html__( 'Disable Past Dates', 'motors-car-dealership-classified-listings-pro' ),
						'default'     => false,
						'conditional' => array(
							'mode' => array( 'date', 'datetime-local' ),
						),
					),
					'excluded_weekdays'  => array(
						'type'        => 'multiselect',
						'label'       => esc_html__( 'Excluded Weekdays (Holidays)', 'motors-car-dealership-classified-listings-pro' ),
						'options'     => array(
							'0' => esc_html__( 'Sunday', 'motors-car-dealership-classified-listings-pro' ),
							'1' => esc_html__( 'Monday', 'motors-car-dealership-classified-listings-pro' ),
							'2' => esc_html__( 'Tuesday', 'motors-car-dealership-classified-listings-pro' ),
							'3' => esc_html__( 'Wednesday', 'motors-car-dealership-classified-listings-pro' ),
							'4' => esc_html__( 'Thursday', 'motors-car-dealership-classified-listings-pro' ),
							'5' => esc_html__( 'Friday', 'motors-car-dealership-classified-listings-pro' ),
							'6' => esc_html__( 'Saturday', 'motors-car-dealership-classified-listings-pro' ),
						),
						'default'     => array(),
						'conditional' => array(
							'mode' => array( 'date', 'datetime-local' ),
						),
					),
					'hours_start'        => array(
						'type'        => 'time',
						'label'       => esc_html__( 'Hours Start', 'motors-car-dealership-classified-listings-pro' ),
						'placeholder' => '10:00',
						'default'     => '',
						'conditional' => array(
							'mode' => array( 'time', 'datetime-local' ),
						),
					),
					'hours_end'          => array(
						'type'        => 'time',
						'label'       => esc_html__( 'Hours End', 'motors-car-dealership-classified-listings-pro' ),
						'placeholder' => '18:00',
						'default'     => '',
						'conditional' => array(
							'mode' => array( 'time', 'datetime-local' ),
						),
					),
				),
			),

			'file_upload' => array(
				'fields'   => array( 'label', 'slug', 'description', 'width', 'required' ),
				'settings' => array(
					'max_size'        => array(
						'type'    => 'number',
						'label'   => esc_html__( 'Max File Size (MB)', 'motors-car-dealership-classified-listings-pro' ),
						'default' => 10,
						'min'     => 1,
						'max'     => 100,
					),
					'accepted_types'  => array(
						'type'    => 'multiselect',
						'label'   => esc_html__( 'Accepted File Types', 'motors-car-dealership-classified-listings-pro' ),
						'options' => array(
							'image'    => esc_html__( 'Images', 'motors-car-dealership-classified-listings-pro' ),
							'video'    => esc_html__( 'Videos', 'motors-car-dealership-classified-listings-pro' ),
							'document' => esc_html__( 'Documents', 'motors-car-dealership-classified-listings-pro' ),
						),
						'default' => array( 'image' ),
					),
					'allow_multiple'  => array(
						'type'    => 'toggle',
						'label'   => esc_html__( 'Allow Multiple Files', 'motors-car-dealership-classified-listings-pro' ),
						'default' => false,
					),
					'max_files_count' => array(
						'type'        => 'number',
						'label'       => esc_html__( 'Max Files Count', 'motors-car-dealership-classified-listings-pro' ),
						'default'     => 5,
						'min'         => 1,
						'max'         => 20,
						'conditional' => 'allow_multiple',
					),
				),
			),

			'custom_html' => array(
				'fields'   => array( 'label', 'slug', 'width' ),
				'settings' => array(
					'html_code' => array(
						'type'        => 'code_editor',
						'label'       => esc_html__( 'HTML Code', 'motors-car-dealership-classified-listings-pro' ),
						'default'     => '',
						'placeholder' => 'Your HTML here',
					),
				),
			),

			'header'      => array(
				'fields'   => array( 'label', 'value', 'width' ),
				'settings' => array(),
			),

			'description' => array(
				'fields'   => array( 'label', 'value', 'width' ),
				'settings' => array(),
			),

			'title'       => array(
				'fields'   => array( 'value', 'width' ),
				'settings' => array(),
			),

		);
	}

	public static function get_custom_fields(): array {
		$vehicle_options = get_option( 'stm_vehicle_listing_options', array() );
		$custom_fields   = array();

		if ( is_array( $vehicle_options ) && ! empty( $vehicle_options ) ) {
			foreach ( $vehicle_options as $field ) {
				if ( isset( $field['slug'] ) && isset( $field['single_name'] ) ) {
					$custom_fields[ $field['slug'] ] = $field['single_name'];
				}
			}
		}

		return $custom_fields;
	}

	public static function get_edit_modal_strings(): array {
		return array(
			'type'                 => array(
				'label'       => esc_html__( 'Type', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Select the type of field you want to create', 'motors-car-dealership-classified-listings-pro' ),
			),
			'width'                => array(
				'label'       => esc_html__( 'Width', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Select the width of the field', 'motors-car-dealership-classified-listings-pro' ),
			),
			'label'                => array(
				'label'       => esc_html__( 'Label', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Enter field label', 'motors-car-dealership-classified-listings-pro' ),
			),
			'placeholder'          => array(
				'label'       => esc_html__( 'Placeholder', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Enter placeholder text', 'motors-car-dealership-classified-listings-pro' ),
			),
			'field_id'             => array(
				'label'       => esc_html__( 'Field ID', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Unique identifier for this field', 'motors-car-dealership-classified-listings-pro' ),
				'info'        => wp_kses(
					sprintf(
						__( 'A unique field identifier used as a <a href="%s" target="_blank" rel="noopener noreferrer">Smart Tag</a> in the Email Template Manager to insert the user\'s submitted value into emails.', 'motors-car-dealership-classified-listings-pro' ),
						esc_url( 'https://docs.stylemixthemes.com/motors-car-dealer-classifieds-and-listing/motors-pro-addons/email-template-manager#footer' )
					),
					array(
						'a' => array(
							'href'   => array(),
							'target' => array(),
							'rel'    => array(),
						),
					)
				),
			),
			'required'             => array(
				'label'       => esc_html__( 'Required Field', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Make this field required', 'motors-car-dealership-classified-listings-pro' ),
			),
			'value'                => array(
				'label'       => esc_html__( 'Value', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Enter field value', 'motors-car-dealership-classified-listings-pro' ),
			),
			'alignment'            => array(
				'label'       => esc_html__( 'Alignment', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Select field alignment', 'motors-car-dealership-classified-listings-pro' ),
				'options'     => array(
					'start'  => esc_html__( 'Left', 'motors-car-dealership-classified-listings-pro' ),
					'center' => esc_html__( 'Center', 'motors-car-dealership-classified-listings-pro' ),
					'end'    => esc_html__( 'Right', 'motors-car-dealership-classified-listings-pro' ),
				),
			),
			'mode'                 => array(
				'label'       => esc_html__( 'Mode', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Select the mode of the field', 'motors-car-dealership-classified-listings-pro' ),
			),
			'excluded_weekdays'    => array(
				'label'       => esc_html__( 'Excluded Weekdays', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Select weekdays to exclude from date selection', 'motors-car-dealership-classified-listings-pro' ),
			),
			'working_hours_start'  => array(
				'label'       => esc_html__( 'Working Hours Start', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Enter start time in 24-hour format (HH:mm), e.g., 10:00', 'motors-car-dealership-classified-listings-pro' ),
			),
			'working_hours_end'    => array(
				'label'       => esc_html__( 'Working Hours End', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Enter end time in 24-hour format (HH:mm), e.g., 18:00', 'motors-car-dealership-classified-listings-pro' ),
			),
			'description'          => array(
				'label'       => esc_html__( 'Description', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Enter field description', 'motors-car-dealership-classified-listings-pro' ),
			),
			'custom_fields'        => array(
				'label'       => esc_html__( 'Custom Field', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Select the custom field', 'motors-car-dealership-classified-listings-pro' ),
			),
			'max_file_size'        => array(
				'label'       => esc_html__( 'Max File Size', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Enter the max file size', 'motors-car-dealership-classified-listings-pro' ),
			),
			'accepted_file_types'  => array(
				'label'       => esc_html__( 'Accepted File Types', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Enter the accepted file types', 'motors-car-dealership-classified-listings-pro' ),
			),
			'allow_multiple_files' => array(
				'label'       => esc_html__( 'Allow Multiple Files', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Allow multiple files to be uploaded', 'motors-car-dealership-classified-listings-pro' ),
			),
			'max_files_count'      => array(
				'label'       => esc_html__( 'Max Files Count', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Enter the max files count', 'motors-car-dealership-classified-listings-pro' ),
			),
			'html_content'         => array(
				'label'       => esc_html__( 'HTML Content', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Enter the HTML content', 'motors-car-dealership-classified-listings-pro' ),
			),
			'add_option'           => esc_html__( 'Add Option', 'motors-car-dealership-classified-listings-pro' ),
			'option_label'         => esc_html__( 'Option', 'motors-car-dealership-classified-listings-pro' ),
			'option_value'         => esc_html__( 'Option value', 'motors-car-dealership-classified-listings-pro' ),
			'option_placeholder'   => esc_html__( 'Enter option name...', 'motors-car-dealership-classified-listings-pro' ),
			'remove_option'        => esc_html__( 'Remove', 'motors-car-dealership-classified-listings-pro' ),
			'button_text'          => array(
				'label'       => esc_html__( 'Button Text', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Enter button text', 'motors-car-dealership-classified-listings-pro' ),
			),
			'edit_button'          => esc_html__( 'Edit button', 'motors-car-dealership-classified-listings-pro' ),
			'edit_field'           => esc_html__( 'Edit field', 'motors-car-dealership-classified-listings-pro' ),
			'confirm_delete'       => esc_html__( 'Are you sure you want to delete this field?', 'motors-car-dealership-classified-listings-pro' ),
		);
	}
}
