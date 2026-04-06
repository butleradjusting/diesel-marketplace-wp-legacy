<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Settings;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\ConfigGroup;
use MotorsVehiclesListing\Libs\NuxyGoogleFont;

class Appearance extends ConfigGroup {
	public function data(): array {
		return array(
			'name'   => 'Appearance',
			'title'  => 'Appearance',
			'fields' => array(
				'accent_color' => array(
					'type'        => 'color',
					'label'       => __( 'Primary Color', 'motors-car-dealership-classified-listings-pro' ),
					'required'    => true,
					'value'       => '#3783E1',
					'description' => '<i class="motors-icons-mvl-info"></i>' . __( 'Main color for buttons and links in emails.', 'motors-car-dealership-classified-listings-pro' ),
					'onchange'    => array(
						'update' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'attribute' => array(
										'bgcolor' => array(
											'.button' => '{{value}}',
										),
									),
								),
							),
						),
					),
				),
				'text_color'   => array(
					'type'        => 'color',
					'label'       => __( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
					'required'    => true,
					'value'       => '#1F2533',
					'description' => '<i class="motors-icons-mvl-info"></i>' . __( 'Main text color.', 'motors-car-dealership-classified-listings-pro' ),
					'onchange'    => array(
						'update' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'css' => array(
										'.text' => array(
											'color' => '{{value}} !important',
										),
									),
								),
							),
						),
					),
				),
				'bg_color'     => array(
					'type'        => 'color',
					'label'       => __( 'Background Color', 'motors-car-dealership-classified-listings-pro' ),
					'required'    => true,
					'value'       => '#EFF4FB',
					'description' => '<i class="motors-icons-mvl-info"></i>' . __( 'If you upload a background image, it will override the background color.', 'motors-car-dealership-classified-listings-pro' ),
					'onchange'    => array(
						'update' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'attribute' => array(
										'bgcolor' => array(
											'.main' => '{{value}}',
										),
									),
								),
							),
						),
					),
				),
				'bg_image'     => array(
					'type'        => 'wpimage',
					'label'       => __( 'Background Image', 'motors-car-dealership-classified-listings-pro' ),
					'description' => '<i class="motors-icons-mvl-info"></i>' . __( 'Recommended size: 600x900px. Max file size: 5MB.', 'motors-car-dealership-classified-listings-pro' ),
					'value'       => array(
						'id'  => 0,
						'url' => STM_LISTINGS_URL . '/assets/images/email-background.png',
					),
					'set'         => '<i class="motors-icons-upload-2"></i>' . __( 'Upload', 'motors-car-dealership-classified-listings-pro' ),
					'delete'      => '<i class="motors-icons-mvl-trash"></i>' . __( 'Remove', 'motors-car-dealership-classified-listings-pro' ),
					'onadd'       => array(
						'update' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'attribute' => array(
										'style' => array(
											'.main' => 'background-image: url({{value.url}})',
										),
									),
								),
							),
						),
					),
					'onremove'    => array(
						'update' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'attribute' => array(
										'style' => array(
											'.main' => 'background-image: none',
										),
									),
								),
							),
						),
					),
				),
				'font_family'  => array(
					'type'     => 'select',
					'label'    => __( 'Font Family', 'motors-car-dealership-classified-listings-pro' ),
					'choices'  => $this->get_fonts_list(),
					'value'    => 'Helvetica',
					'onchange' => array(
						'update' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'css' => array(
										'.text,.heading,a' => array(
											'font-family' => '{{value.label}} !important',
										),
									),
								),
							),
						),
					),
				),
			),
		);
	}

	protected function get_bg_image_value( $value ): array {
		if ( is_string( $value ) ) {
			return array(
				'url'   => $value,
				'id'    => 0,
				'title' => '',
			);
		}
		return $value;
	}

	public function get_fonts_list(): array {
		return array(
			'Arial'             => 'Arial',
			'Book Antiqua'      => 'Book Antiqua',
			'Courier'           => 'Courier',
			'Courier New'       => 'Courier New',
			'Geneva'            => 'Geneva',
			'Garamond'          => 'Garamond',
			'Georgia'           => 'Georgia',
			'Helvetica'         => 'Helvetica',
			'Lucida Console'    => 'Lucida Console',
			'Monaco'            => 'Monaco',
			'Palatino Linotype' => 'Palatino Linotype',
			'Segoe UI'          => 'Segoe UI',
			'Tahoma'            => 'Tahoma',
			'Times New Roman'   => 'Times New Roman',
			'Trebuchet MS'      => 'Trebuchet MS',
			'Verdana'           => 'Verdana',
		);
	}

	public function get_font_family_value( $value ): array {
		if ( is_string( $value ) ) {
			return array(
				'label' => $value,
				'slug'  => $value,
			);
		}
		return $value;
	}
}
