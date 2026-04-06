<?php

namespace Motors_Elementor_Widgets\Widgets\SingleListing;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class SellOnlineButton extends WidgetBase {

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_admin_register_ss( $this->get_admin_name(), self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery' ) );
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY_SINGLE );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-sell-online-button';
	}

	public function get_title() {
		return esc_html__( 'Sell Online Button', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'eicon-cart-light mvl-icon-color';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'sell_online_button_content', __( 'Button', 'motors-car-dealership-classified-listings-pro' ) );

		$this->add_control(
			'sell_online_button_text',
			array(
				'label'       => __( 'Button Text', 'motors-car-dealership-classified-listings-pro' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'Buy Car Online', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => __( 'Type your button text here', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'sell_online_button_icon',
			array(
				'label'       => esc_html__( 'Icon', 'motors-car-dealership-classified-listings-pro' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'default'     => array(
					'value' => 'fa-solid fa-cart-shopping',
				),
				'label_block' => false,
			)
		);

		$this->add_control(
			'sell_online_button_icon_position',
			array(
				'label'   => esc_html__( 'Icon Position', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'left'  => array(
						'title' => esc_html__( 'Left', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-h-align-left',
					),
					'right' => array(
						'title' => esc_html__( 'Right', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default' => 'before',
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_content_controls_section( 'sell_online_stock_avialability', __( 'Stock', 'motors-car-dealership-classified-listings-pro' ) );

		$this->add_control(
			'sell_online_show_stock_number',
			array(
				'label'        => __( 'Show Stock', 'motors-car-dealership-classified-listings-pro' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'motors-car-dealership-classified-listings-pro' ),
				'label_off'    => __( 'Hide', 'motors-car-dealership-classified-listings-pro' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'sell_online_stock_text',
			array(
				'label'       => __( 'In-Stock Text', 'motors-car-dealership-classified-listings-pro' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'in stock', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => __( 'Type your "in-stock" text', 'motors-car-dealership-classified-listings-pro' ),
				'description' => __( 'This text is displayed when there are items available in stock, based on the quantity entered in the settings.', 'motors-car-dealership-classified-listings-pro' ),
				'condition'   => array(
					'sell_online_show_stock_number' => 'yes',
				),
			)
		);

		$this->add_control(
			'sell_online_out_of_stock_text',
			array(
				'label'       => __( 'Out-of-Stock Text', 'motors-car-dealership-classified-listings-pro' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'Out of stock', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => __( 'Type your "out of stock" text', 'motors-car-dealership-classified-listings-pro' ),
				'description' => __( 'This text is displayed when no items are available in stock, indicated by a stock quantity of zero in the settings.', 'motors-car-dealership-classified-listings-pro' ),
				'condition'   => array(
					'sell_online_show_stock_number' => 'yes',
				),
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'sell_online_style_section', __( 'Button', 'motors-car-dealership-classified-listings-pro' ) );

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'sell_online_button_typography',
				'label'    => __( 'Typography', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .buy-car-online-btn',
			)
		);

		$this->add_control(
			'sell_online_button_alignment',
			array(
				'label'   => esc_html__( 'Alignment', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'text-left'   => array(
						'title' => esc_html__( 'Left', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-left',
					),
					'text-center' => array(
						'title' => esc_html__( 'Center', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-center',
					),
					'text-right'  => array(
						'title' => esc_html__( 'Right', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default' => 'text-left',
			)
		);

		$this->add_responsive_control(
			'sell_online_button_padding',
			array(
				'label'      => __( 'Padding', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .buy-car-online-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		//icon size
		$this->add_responsive_control(
			'sell_online_button_icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min'  => 8,
						'max'  => 50,
						'step' => 1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .buy-car-online-btn i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .buy-car-online-btn svg' => 'width: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'sell_online_button_icon[value]!' => '',
				),
			)
		);

		$this->add_control(
			'sell_online_button_icon_spacing',
			array(
				'label'      => esc_html__( 'Icon Spacing', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .buy-car-online-btn i'    => 'margin-right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .buy-car-online-btn svg' => 'margin-right: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .buy-car-online-btn.right i' => 'margin-left: {{SIZE}}{{UNIT}}; margin-right: 0;',
					'{{WRAPPER}} .buy-car-online-btn.right svg' => 'margin-left: {{SIZE}}{{UNIT}}; margin-right: 0;',
				),
				'condition'  => array(
					'sell_online_button_icon[value]!' => '',
				),
				'separator'  => 'after',
			)
		);

		$this->start_controls_tabs( 'sell_online_button_tabs' );

		$this->start_controls_tab( 'sell_online_button_normal', array( 'label' => __( 'Normal', 'motors-car-dealership-classified-listings-pro' ) ) );

		$this->add_control(
			'sell_online_button_text_color',
			array(
				'label'     => __( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .buy-car-online-btn' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'sell_online_button_background_color',
			array(
				'label'     => __( 'Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .buy-car-online-btn' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'sell_online_button_icon_color',
			array(
				'label'     => __( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .buy-car-online-btn i' => 'color: {{VALUE}};',
					'{{WRAPPER}} .buy-car-online-btn svg path' => 'fill: {{VALUE}};',
				),
				'condition' => array(
					'sell_online_button_icon[value]!' => '',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'sell_online_button_border',
				'label'    => __( 'Border', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .buy-car-online-btn',
			)
		);

		$this->add_control(
			'sell_online_button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .buy-car-online-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'sell_online_button_box_shadow',
				'label'    => __( 'Box Shadow', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .buy-car-online-btn',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'sell_online_button_hover', array( 'label' => __( 'Hover', 'motors-car-dealership-classified-listings-pro' ) ) );

		$this->add_control(
			'sell_online_button_text_hover_color',
			array(
				'label'     => __( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .buy-car-online-btn:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'sell_online_button_background_hover_color',
			array(
				'label'     => __( 'Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .buy-car-online-btn:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'sell_online_button_icon_hover_color',
			array(
				'label'     => __( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .buy-car-online-btn:hover i' => 'color: {{VALUE}};',
					'{{WRAPPER}} .buy-car-online-btn:hover svg path' => 'fill: {{VALUE}};',
				),
				'condition' => array(
					'sell_online_button_icon[value]!' => '',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'sell_online_button_hover_border',
				'label'    => __( 'Border', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .buy-car-online-btn:hover',
			)
		);

		$this->add_control(
			'sell_online_button_hover_border_radius',
			array(
				'label'      => __( 'Border Radius', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .buy-car-online-btn:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'sell_online_button_hover_box_shadow',
				'label'    => __( 'Box Shadow', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .buy-car-online-btn:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'sell_online_stock_style_section', __( 'Stock Availability', 'motors-car-dealership-classified-listings-pro' ) );

		$this->add_control(
			'sell_online_stock_alignment',
			array(
				'label'   => esc_html__( 'Alignment', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default' => 'left',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'sell_online_stock_typography',
				'label'    => __( 'Typography', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .buy-car-online-stock',
			)
		);

		$this->add_responsive_control(
			'sell_online_stock_margin',
			array(
				'label'      => __( 'Margin', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .buy-car-online-stock' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'sell_online_stock_tabs' );

		$this->start_controls_tab(
			'sell_online_stock_normal',
			array(
				'label' => __( 'In Stock', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'sell_online_stock_text_color',
			array(
				'label'     => __( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .buy-car-online-stock.in_stock' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'sell_online_stock_out_of_stock',
			array(
				'label' => __( 'Out of Stock', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'sell_online_out_of_stock_text_color',
			array(
				'label'     => __( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .buy-car-online-stock.out_stock' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		Helper::stm_ew_load_template( 'elementor/widgets/single-listing/sell-online-button', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {}
}
