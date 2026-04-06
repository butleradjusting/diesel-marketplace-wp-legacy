<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Settings;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\ConfigGroup;

class General extends ConfigGroup {
	public function data(): array {
		return array(
			'name'   => 'General',
			'title'  => 'General',
			'fields' => array(
				'branding_enable' => array(
					'type'        => 'switch',
					'label'       => __( 'Email Branding', 'motors-car-dealership-classified-listings-pro' ),
					'value'       => 'on',
					'description' => __( 'Disable if you want to use custom HTML template with your own header & footer.', 'motors-car-dealership-classified-listings-pro' ),
					'onchange'    => array(
						'update' => array(
							'iframe'    => array(
								'.mvl-email-manager-preview-iframe' => array(
									'attribute' => array(
										'data-branding' => array(
											'body > table' => '{{value}}',
											'.email-default' => '{{value}}',
										),
									),
								),
							),
							'attribute' => array(
								'data-branding' => array(
									'.mvl-email-manager-submenu-item' => '{{value}}',
									'.mvl-email-manager-content-body-page' => '{{value}}',
								),
							),
						),
					),
					'onsave'      => array(
						'update' => array(
							'attribute' => array(
								'data-branding-saved' => array(
									'.mvl-email-manager-submenu-item' => '{{value}}',
									'.mvl-email-manager-content-body-page' => '{{value}}',
								),
							),
						),
					),
				),
				'sender_name'     => array(
					'type'     => 'text',
					'label'    => 'Sender Name',
					'required' => true,
					'value'    => get_bloginfo( 'name' ),
					'onchange' => array(
						'update' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'content' => array(
										'.caption' => '{{value}} © 2025 All rights reserved.',
									),
								),
							),
						),
					),
				),
				'sender_email'    => array(
					'type'     => 'text',
					'label'    => 'Sender Email',
					'required' => true,
					'value'    => get_option( 'admin_email' ),
				),
				'reply_email'     => array(
					'type'     => 'text',
					'label'    => 'Reply-To Email',
					'required' => true,
					'value'    => get_option( 'admin_email' ),
				),
			),
		);
	}

	protected function get_branding_enable_value( $value ): string {
		if ( is_array( $value ) ) {
			return reset( $value );
		}
		return $value;
	}
}
