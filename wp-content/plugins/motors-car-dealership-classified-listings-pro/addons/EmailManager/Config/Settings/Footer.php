<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Settings;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\ConfigGroup;
use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;

class Footer extends ConfigGroup {
	public function data(): array {
		return array(
			'name'   => 'Footer',
			'title'  => 'Footer',
			'fields' => array(
				'footer_text' => array(
					'type'      => 'editor',
					'label'     => esc_html__( 'Footer Text', 'motors-car-dealership-classified-listings-pro' ),
					'value'     => '<p>' . esc_html__( 'Reply to this email to communicate with the administrator.', 'motors-car-dealership-classified-listings-pro' ) . '</p>',
					'smart-tag' => array(
						'label'       => __( 'Add Smart Tag', 'motors-car-dealership-classified-listings-pro' ),
						'description' => __( 'To Add Smart Tag start typing {', 'motors-car-dealership-classified-listings-pro' ),
						'choices'     => $this->smart_tags(),
					),
					'onchange'  => array(
						'update' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'content' => array(
										'.footer.text' => '{{value}}',
									),
								),
							),
						),
					),
				),
			),
		);
	}
}
