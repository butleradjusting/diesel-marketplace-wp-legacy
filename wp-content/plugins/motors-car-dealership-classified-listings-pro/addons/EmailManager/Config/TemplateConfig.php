<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config;

use MotorsVehiclesListing\Libs\Str;
use MotorsVehiclesListing\Libs\Traits\SnakeCaseClassName;
use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;

abstract class TemplateConfig extends ConfigGroup {
	use SnakeCaseClassName;
	protected static array $default_content_smart_tags = array();

	public function data(): array {
		return array(
			'name'        => $this->name(),
			'title'       => $this->title(),
			'description' => $this->description(),
			'fields'      => array(
				$this->snake_case_class_name() . '_enabled' => array(
					'type'     => 'switch',
					'value'    => 'on',
					'onchange' => array(
						'update' => array(
							'attribute' => array(
								'data-enabled' => array(
									'.{{kit.data.id}} .mvl-email-manager-content-body-page-text' => '{{value}}',
								),
							),
						),
					),
				),
				$this->snake_case_class_name() . '_subject' => array(
					'type'      => 'text',
					'label'     => esc_html__( 'Subject', 'motors-car-dealership-classified-listings-pro' ),
					'value'     => $this->subject(),
					'required'  => true,
					'smart-tag' => array(
						'label'       => esc_html__( 'Add Smart Tag', 'motors-car-dealership-classified-listings-pro' ) . '<i class="motors-icons-chevron-up"></i>',
						'description' => '<i class="motors-icons-info-filled"></i>' . esc_html__( 'To Add Smart Tag start typing {', 'motors-car-dealership-classified-listings-pro' ),
						'choices'     => $this->smart_tags( 'subject' ),
					),
				),
				$this->snake_case_class_name() . '_heading' => array(
					'type'      => 'text',
					'label'     => esc_html__( 'Heading', 'motors-car-dealership-classified-listings-pro' ),
					'value'     => $this->heading(),
					'required'  => true,
					'smart-tag' => array(
						'label'       => esc_html__( 'Add Smart Tag', 'motors-car-dealership-classified-listings-pro' ) . '<i class="motors-icons-chevron-up"></i>',
						'description' => '<i class="motors-icons-info-filled"></i>' . esc_html__( 'To Add Smart Tag start typing {', 'motors-car-dealership-classified-listings-pro' ),
						'choices'     => $this->smart_tags( 'heading' ),
					),
					'onchange'  => array(
						'update' => array(
							'iframe'    => array(
								'.mvl-email-manager-preview-iframe' => array(
									'content' => array(
										'.heading' => '{{value}}',
									),
								),
							),
							'attribute' => array(
								'data-kit-id' => array(
									'.mvl-email-preview' => '{{kit.data.id}}',
								),
							),
						),
					),
				),
				$this->snake_case_class_name() . '_template' => array(
					'type'      => 'editor',
					'label'     => esc_html__( 'Template', 'motors-car-dealership-classified-listings-pro' ),
					'value'     => $this->template(),
					'required'  => true,
					'smart-tag' => array(
						'label'       => esc_html__( 'Add Smart Tag', 'motors-car-dealership-classified-listings-pro' ) . '<i class="motors-icons-chevron-up"></i>',
						'description' => '<i class="motors-icons-info-filled"></i>' . esc_html__( 'To Add Smart Tag start typing {', 'motors-car-dealership-classified-listings-pro' ),
						'choices'     => $this->smart_tags( 'template' ),
					),
					'media'     => array(
						'image' => array(
							'html' => '<table width="100%" style="padding: 30px 0 0;max-width: 430%;margin:0;"><tbody><tr><td><img width="100%" style="max-width: 100%;margin:0;padding:0;" src="{{image.url}}" alt="{{image.name}}" /></td></tr></tbody></table>',
						),
					),
					'onchange'  => array(
						'update' => array(
							'iframe' => array(
								'.mvl-email-manager-preview-iframe' => array(
									'content' => array(
										'.content' => '{{value}}',
									),
								),
							),
						),
					),
				),
			),
		);
	}

	protected function template(): string {
		$smart_tags = $this->smart_tags( 'template' );
		$i          = 0;
		$content    = '';
		foreach ( $smart_tags as $tag => $label ) {
			if ( ! empty( static::$default_content_smart_tags ) && ! in_array( $tag, static::$default_content_smart_tags, true ) ) {
				continue;
			}
			if ( $i > 0 ) {
				$content .= '<br/>';
			}
			$content .= esc_html( $label . ': {{' . $tag . '}}' );
			$i++;
		}
		return $content;
	}

	protected function description(): string {
		return '';
	}

	abstract protected function name(): string;
	abstract protected function title(): string;
	abstract protected function subject(): string;
	abstract protected function heading(): string;

	protected function get_enabled_value( $value ): string {
		if ( is_array( $value ) ) {
			$value = reset( $value );
		}
		return $value;
	}

}
