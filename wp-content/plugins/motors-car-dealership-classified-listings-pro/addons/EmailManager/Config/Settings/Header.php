<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Settings;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\ConfigGroup;

class Header extends ConfigGroup {
	public function data(): array {
		return array(
			'name'   => 'Header',
			'title'  => 'Header',
			'fields' => array(
				'header_logo'         => array(
					'type'        => 'wpimage',
					'label'       => __( 'Logo', 'motors-car-dealership-classified-listings-pro' ),
					'required'    => true,
					'description' => '<i class="motors-icons-mvl-info"></i>' . __( 'Recommended size: 45x45px. Max file size: 5MB.', 'motors-car-dealership-classified-listings-pro' ),
					'value'       => array(
						'id'    => 0,
						'title' => 'Motors Logo',
						'url'   => STM_LISTINGS_URL . '/assets/images/motors-logo-new.png',
					),
					'set'         => '<i class="motors-icons-upload-2"></i>' . __( 'Upload Logo', 'motors-car-dealership-classified-listings-pro' ),
					'delete'      => '<i class="motors-icons-mvl-trash"></i>' . __( 'Remove Logo', 'motors-car-dealership-classified-listings-pro' ),
					'onremove'    => array(
						'remove' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => '.logo',
							),
						),
					),
					'onadd'       => array(
						'insert' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'.logo-wrap' => array(
										'afterbegin' => '<img class="logo" src="{{value.url}}" height="45" />',
									),
								),
							),
						),
					),
				),
				'header_style'        => array(
					'type'     => 'radio',
					'label'    => __( 'Header Style', 'motors-car-dealership-classified-listings-pro' ),
					'required' => true,
					'choices'  => array(
						'default' => array(
							'label' => __( 'Default', 'motors-car-dealership-classified-listings-pro' ),
							'image' => STM_LISTINGS_URL . '/assets/images/previews/email-header-default.png',
						),
						'modern'  => array(
							'label' => __( 'Modern', 'motors-car-dealership-classified-listings-pro' ),
							'image' => STM_LISTINGS_URL . '/assets/images/previews/email-header-modern-2.png',
						),
					),
					'value'    => 'default',
					'onchange' => array(
						'update' => array(
							'iframe'    => array(
								'.mvl-email-manager-preview-iframe' => array(
									'attribute' => array(
										'class' => array(
											'body' => '{{value}}',
										),
									),
								),
							),
							'attribute' => array(
								'style'      => array(
									'[data-item="header_bg_image"] [data-style="{{value}}"]' => 'display: block',
									'[data-item="header_bg_image"] [data-style]:not([data-style="{{value}}"])' => 'display: none',
								),
								'data-style' => array(
									'[data-item="header_border_color"]' => '{{value}}',
								),
							),
						),
					),
				),
				'header_bg_color'     => array(
					'type'        => 'color',
					'label'       => __( 'Header Background Color', 'motors-car-dealership-classified-listings-pro' ),
					'required'    => true,
					'value'       => '#1F2533',
					'description' => '<i class="motors-icons-mvl-info"></i>' . __( 'If you upload a background image, it will override the background color.', 'motors-car-dealership-classified-listings-pro' ),
					'swatches'    => array(
						'#1F2533',
						'#2D3442',
						'#3A404F',
						'#474D5C',
						'#545A69',
					),
					'default'     => '#1F2533',
					'onchange'    => array(
						'update' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'attribute' => array(
										'bgcolor' => array(
											'.header' => '{{value}}',
										),
									),
								),
							),
						),
					),
				),
				'header_border_color' => array(
					'type'     => 'color',
					'label'    => __( 'Header Border Color', 'motors-car-dealership-classified-listings-pro' ),
					'required' => true,
					'value'    => '#56637A',
					'swatches' => array(
						'#56637A',
						'#2D3442',
						'#3A404F',
						'#474D5C',
						'#545A69',
					),
					'default'  => '#56637A',
					'onchange' => array(
						'update' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'attribute' => array(
										'style' => array(
											'.header-border' => 'line-height:1px; font-size:0;background-color: {{value}};',
										),
									),
								),
							),
						),
					),
				),
				'header_bg_image'     => array(
					'type'        => 'wpimage',
					'label'       => __( 'Header Background Image', 'motors-car-dealership-classified-listings-pro' ),
					'description' => '<i class="motors-icons-mvl-info"></i><span data-style="modern">' . __( 'Recommended size: 600x250px. Max file size: 5MB.', 'motors-car-dealership-classified-listings-pro' ) . '</span>'
									. '<span data-style="default">' . __( 'Recommended size: 600x100px. Max file size: 5MB.', 'motors-car-dealership-classified-listings-pro' ) . '</span>',
					'value'       => array(
						'id'    => 0,
						'title' => '',
						'url'   => '',
					),
					'set'         => '<i class="motors-icons-upload-2"></i>' . __( 'Upload', 'motors-car-dealership-classified-listings-pro' ),
					'delete'      => '<i class="motors-icons-mvl-trash"></i>' . __( 'Remove', 'motors-car-dealership-classified-listings-pro' ),
					'onadd'       => array(
						'update' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'attribute' => array(
										'style' => array(
											'.header' => "background-image: url('{{value.url}}');background-size:cover;background-position:center;background-repeat:no-repeat;",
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
											'.header' => 'background-image: none',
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

	protected function get_style_value( $value ): string {
		if ( is_array( $value ) ) {
			if ( ! empty( $value ) ) {
				$value = end( $value );
			} else {
				$value = 'default';
			}
		}
		return $value;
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


	protected function get_logo_value( $value ): array {
		if ( is_string( $value ) ) {
			return array(
				'url'   => $value,
				'id'    => 0,
				'title' => '',
			);
		}
		return $value;

	}

	public function save( array $data ): void {
		if ( ! isset( $data['branding_enable'] ) ) {
			$data['branding_enable'] = false;
		}
		parent::save( $data );
	}
}
