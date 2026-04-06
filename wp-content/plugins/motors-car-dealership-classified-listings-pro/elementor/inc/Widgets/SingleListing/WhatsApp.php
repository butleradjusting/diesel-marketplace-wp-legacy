<?php

namespace Motors_Elementor_Widgets\Widgets\SingleListing;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\HeadingControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\IconsControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\TextControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\GroupBorderControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\SliderControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\DimensionsControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\GroupBoxShadowControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\GroupTypographyControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class WhatsApp extends WidgetBase {

	use HeadingControl;
	use TextControl;
	use IconsControl;
	use GroupTypographyControl;
	use DimensionsControl;
	use ColorControl;
	use GroupBoxShadowControl;
	use GroupBorderControl;
	use SliderControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_admin_register_ss( $this->get_admin_name(), self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery' ) );
		if ( is_rtl() ) {
			$this->stm_ew_enqueue( self::get_name() . '-rtl', STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		}
	}
	public function get_style_depends(): array {
		$widget_styles   = parent::get_style_depends();
		$widget_styles[] = self::get_name() . '-rtl';

		return $widget_styles;
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY_SINGLE );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-single-listing-whatsapp';
	}

	public function get_title() {
		return esc_html__( 'WhatsApp', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-whatsapp';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'wa_content', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_text(
			'wa_label',
			array(
				'label'   => __( 'Label', 'motors-car-dealership-classified-listings-pro' ),
				'default' => __( 'CHAT VIA WHATSAPP', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_icons(
			'wa_icon',
			array(
				'label'            => __( 'Icon', 'motors-car-dealership-classified-listings-pro' ),
				'skin'             => 'inline',
				'fa4compatibility' => 'icon',
				'default'          => array(
					'value' => 'motors-icons-whatsapp',
				),
			)
		);

		$this->stm_ew_add_text(
			'wa_massage',
			array(
				'label'       => esc_html__( 'Massage to owner', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => esc_html__( 'Browse by' ) . ' {{category}}',
				'default'     => esc_html__( 'Hello, I am interested in your', 'motors-car-dealership-classified-listings-pro' ) . esc_html( ' {{listing_url}} ' ) . esc_html__( 'Is it available for rent?', 'motors-car-dealership-classified-listings-pro' ),
				'description' => esc_html__( 'Enter text with shortcodes like', 'motors-car-dealership-classified-listings-pro' ) . wp_kses_post( ' <strong>{{listing_url}}</strong> ' ) . esc_html__( 'and', 'motors-car-dealership-classified-listings-pro' ) . wp_kses_post( ' <strong>{{listing_title}}</strong> ' ),
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'wa_styles', __( 'Style', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_start_ctrl_tabs( 'wa_btn_bg_style' );

		$this->stm_start_ctrl_tab(
			'wa_bg_normal',
			array(
				'label' => __( 'Normal', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_color(
			'wa_btn_bg',
			array(
				'label'     => __( 'Background', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .whatsapp-btn' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'wa_icon_color',
			array(
				'label'     => __( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#45c655',
				'selectors' => array(
					'{{WRAPPER}} .whatsapp-btn i:before' => 'color: {{VALUE}};',
					'{{WRAPPER}} .whatsapp-btn svg'      => 'fill: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'wa_text_color',
			array(
				'label'     => __( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#121e24',
				'selectors' => array(
					'{{WRAPPER}} .whatsapp-btn' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'wa_border_color',
			array(
				'label'     => __( 'Border Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#e0e3e7',
				'selectors' => array(
					'{{WRAPPER}} .whatsapp-btn' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_group_box_shadow(
			'wa_box_shadow',
			array(
				'label'          => __( 'Box shadow', 'motors-car-dealership-classified-listings-pro' ),
				'fields_options' => array(
					'box_shadow_type' => array(
						'default' => 'yes',
					),
					'box_shadow'      => array(
						'default' => array(
							'horizontal' => 0,
							'vertical'   => 0,
							'blur'       => 7,
							'spread'     => 1,
							'color'      => 'rgba(0, 0, 0, 0.09)',
						),
					),
				),
				'selector'       => '{{WRAPPER}} .whats-button-wrap .whatsapp .whatsapp-btn',
			)
		);

		$this->stm_end_ctrl_tab();

		$this->stm_start_ctrl_tab(
			'wa_bg_hover',
			array(
				'label' => __( 'Hover', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_color(
			'wa_btn_bg_hover',
			array(
				'label'     => __( 'Background', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#f8f8f8',
				'selectors' => array(
					'{{WRAPPER}} .whatsapp-btn:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'wa_icon_color_hover',
			array(
				'label'     => __( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#45c655',
				'selectors' => array(
					'{{WRAPPER}} .whatsapp-btn:hover i:before' => 'color: {{VALUE}};',
					'{{WRAPPER}} .whatsapp-btn:hover svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'wa_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#121e24',
				'selectors' => array(
					'{{WRAPPER}} .whatsapp-btn:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'wa_border_color_hover',
			array(
				'label'     => __( 'Border Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#e0e3e7',
				'selectors' => array(
					'{{WRAPPER}} .whatsapp-btn:hover' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_group_box_shadow(
			'wa_box_shadow_hover',
			array(
				'label'          => __( 'Box shadow', 'motors-car-dealership-classified-listings-pro' ),
				'fields_options' => array(
					'box_shadow_type' => array(
						'default' => 'yes',
					),
					'box_shadow'      => array(
						'default' => array(
							'horizontal' => 0,
							'vertical'   => 0,
							'blur'       => 7,
							'spread'     => 1,
							'color'      => 'rgba(0, 0, 0, 0.09)',
						),
					),
				),
				'selector'       => '{{WRAPPER}} .whats-button-wrap .whatsapp .whatsapp-btn:hover',
			)
		);

		$this->stm_end_ctrl_tab();

		$this->stm_end_ctrl_tabs();

		$this->stm_ew_add_heading(
			'wa_btn_bg_after',
			array(
				'separator' => 'after',
			)
		);

		$this->stm_ew_add_group_typography(
			'wa_typography',
			array(
				'label'          => __( 'Typography', 'motors-car-dealership-classified-listings-pro' ),
				'separator'      => 'before',
				'exclude'        => array(
					'font_style',
					'text_decoration',
					'letter_spacing',
					'word_spacing',
				),
				'fields_options' => array(
					'font_size'      => array(
						'default' => array(
							'unit' => 'px',
							'size' => 14,
						),
					),
					'font_weight'    => array(
						'default' => '400',
					),
					'line_height'    => array(
						'default' => array(
							'unit' => 'px',
							'size' => 22,
						),
					),
					'text_transform' => array(
						'default' => 'uppercase',
					),
				),
				'selector'       => '{{WRAPPER}} .whatsapp-btn',
			)
		);

		$this->stm_ew_add_heading(
			'border_before',
			array(
				'separator' => 'before',
			)
		);

		$this->stm_ew_add_border(
			'wa_border',
			array(
				'label'          => __( 'Border', 'motors-car-dealership-classified-listings-pro' ),
				'fields_options' => array(
					'border' => array(
						'default' => 'solid',
					),
					'width'  => array(
						'default' => array(
							'top'      => '1',
							'right'    => '1',
							'bottom'   => '1',
							'left'     => '1',
							'isLinked' => true,
						),
					),
				),
				'exclude'        => array( 'color' ),
				'selector'       => '{{WRAPPER}} .whatsapp-btn',
			)
		);

		$this->stm_ew_add_dimensions(
			'wa_btn_border_radius',
			array(
				'label'     => __( 'Border Radius', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => array(
					'top'      => '5',
					'right'    => '5',
					'bottom'   => '5',
					'left'     => '5',
					'isLinked' => true,
				),
				'selectors' => array(
					'{{WRAPPER}} .whatsapp-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_heading(
			'border_after',
			array(
				'separator' => 'after',
			)
		);

		$this->stm_ew_add_dimensions(
			'wa_btn_padding',
			array(
				'label'     => __( 'Padding', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => array(
					'top'      => '13',
					'right'    => '17',
					'bottom'   => '13',
					'left'     => '17',
					'isLinked' => false,
				),
				'selectors' => array(
					'{{WRAPPER}} .whatsapp-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_heading(
			'icon_styles',
			array(
				'label'     => __( 'Icon', 'motors-car-dealership-classified-listings-pro' ),
				'separator' => 'before',
			)
		);

		$this->stm_ew_add_slider(
			'wa_icon_size',
			array(
				'label'      => __( 'Icon Size', 'motors-car-dealership-classified-listings-pro' ),
				'size_units' => array(
					'px',
				),
				'range'      => array(
					'px' => array(
						'min'  => 8,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 26,
				),
				'selectors'  => array(
					'{{WRAPPER}} .whatsapp-btn i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .whatsapp-btn svg' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_dimensions(
			'wa_icon_margin',
			array(
				'label'     => __( 'Icon Margin', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => array(
					'top'      => '',
					'right'    => '17',
					'bottom'   => '',
					'left'     => '',
					'isLinked' => false,
				),
				'selectors' => array(
					'{{WRAPPER}} .whatsapp-btn i'   => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .whatsapp-btn svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->stm_end_control_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$settings['wa_icon'] = $this->stm_ew_get_rendered_icon( 'wa_icon', $settings );

		Helper::stm_ew_load_template( 'elementor/widgets/single-listing/whatsapp', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {
	}
}
