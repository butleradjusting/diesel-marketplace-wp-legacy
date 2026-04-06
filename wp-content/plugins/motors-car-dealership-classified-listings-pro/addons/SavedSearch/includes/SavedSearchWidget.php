<?php

namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class SavedSearchWidget extends Widget_Base {

	public function get_name() {
		return 'mvl_saved_search';
	}

	public function get_title() {
		return __( 'Save Search', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		// Возвращаем HTML код для SVG иконки
		return 'icon-mvl-save-search';
	}

	public function get_categories() {
		return array( 'motors' );
	}

	protected function _register_controls() { // phpcs:ignore
		$this->start_controls_section(
			'content_section',
			array(
				'label' => esc_html__( 'Content', 'motors-car-dealership-classified-listings-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'mvl_save_search_button_text',
			array(
				'label'   => esc_html__( 'Text', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Save search', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'mvl_save_search_button_icon',
			array(
				'label'       => esc_html__( 'Icon', 'motors-car-dealership-classified-listings-pro' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'default'     => array(
					'value'   => 'far fa-bell',
					'library' => 'fa-regular',
				),
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$this->add_control(
			'mvl_save_search_button_icon_position',
			array(
				'label'   => esc_html__( 'Icon Position', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'default' => 'left',
				'options' => array(
					'left'  => array(
						'title' => 'Left',
						'icon'  => 'eicon-h-align-left',
					),
					'right' => array(
						'title' => 'Right',
						'icon'  => 'eicon-h-align-right',
					),
				),
			)
		);

		$this->add_control(
			'mvl_save_search_button_icon_spacing',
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
				'default'    => array(
					'unit' => 'px',
					'size' => 5,
				),
				'selectors'  => array(
					'{{WRAPPER}} .mvl-save-search-btn-icon-position-left i'  => 'margin-right: {{SIZE}}{{UNIT}} !important;',
					'{{WRAPPER}} .mvl-save-search-btn-icon-position-right i' => 'margin-left: {{SIZE}}{{UNIT}} !important;',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_section',
			array(
				'label' => esc_html__( 'Style', 'motors-car-dealership-classified-listings-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'mvl_save_search_button_alignment',
			array(
				'label'   => esc_html__( 'Button Alignment', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'left'   => array(
						'title' => 'Left',
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => 'Center',
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => 'Right',
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default' => 'left',
			)
		);

		$this->add_responsive_control(
			'mvl_save_search_button_text_alignment',
			array(
				'label'   => esc_html__( 'Text Alignment', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'left'   => array(
						'title' => 'Left',
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => 'Center',
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => 'Right',
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default' => 'left',
			)
		);

		$this->add_responsive_control(
			'mvl_save_search_button_width',
			array(
				'label'           => esc_html__( 'Width', 'motors-car-dealership-classified-listings-pro' ),
				'type'            => \Elementor\Controls_Manager::SLIDER,
				'size_units'      => array( 'px', '%' ),
				'range'           => array(
					'px' => array(
						'min'  => 0,
						'max'  => 2000,
						'step' => 1,
					),
					'%'  => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'devices'         => array( 'desktop', 'tablet', 'mobile' ),
				'desktop_default' => array(
					'unit' => 'px',
					'size' => 134,
				),
				'tablet_default'  => array(
					'unit' => 'px',
					'size' => 134,
				),
				'mobile_default'  => array(
					'unit' => 'px',
					'size' => 134,
				),
				'selectors'       => array(
					'{{WRAPPER}} .mvl-saved-search-button' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'mvl_save_search_button_height',
			array(
				'label'           => esc_html__( 'Height', 'motors-car-dealership-classified-listings-pro' ),
				'type'            => \Elementor\Controls_Manager::SLIDER,
				'size_units'      => array( 'px', '%' ),
				'range'           => array(
					'px' => array(
						'min'  => 0,
						'max'  => 2000,
						'step' => 1,
					),
					'%'  => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'devices'         => array( 'desktop', 'tablet', 'mobile' ),
				'desktop_default' => array(
					'unit' => 'px',
					'size' => 32,
				),
				'tablet_default'  => array(
					'unit' => 'px',
					'size' => 32,
				),
				'mobile_default'  => array(
					'unit' => 'px',
					'size' => 32,
				),
				'selectors'       => array(
					'{{WRAPPER}} .mvl-saved-search-button' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'mvl_save_search_button_typography',
				'selector' => '{{WRAPPER}} .mvl-saved-search-button',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'mvl_save_search_button_text_shadow',
				'selector' => '{{WRAPPER}} .mvl-saved-search-button',
			)
		);

		$this->start_controls_tabs(
			'style_tabs'
		);

		$this->start_controls_tab(
			'style_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'mvl_save_search_button_icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mvl-saved-search-button i'  => 'color: {{VALUE}};',
					'{{WRAPPER}} .saved-search-popup-inner i' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'mvl_save_search_button_text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#555',
				'selectors' => array(
					'{{WRAPPER}} .mvl-saved-search-button' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'mvl_save_search_button_background_color',
			array(
				'label'     => esc_html__( 'Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#F1F2F5',
				'selectors' => array(
					'{{WRAPPER}} .mvl-saved-search-button' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'border',
				'selector' => '{{WRAPPER}} .mvl-saved-search-button',
			)
		);

		$this->add_control(
			'mvl_save_search_button_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'default'    => array(
					'unit'   => 'px',
					'top'    => 2,
					'right'  => 2,
					'bottom' => 2,
					'left'   => 2,
				),
				'selectors'  => array(
					'{{WRAPPER}} .mvl-saved-search-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'mvl_save_search_button_box_shadow',
				'selector' => '{{WRAPPER}} .mvl-saved-search-button',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'style_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'mvl_save_search_button_icon_color_hover',
			array(
				'label'     => esc_html__( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mvl-saved-search-button:hover i' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'mvl_save_search_button_text_color_hover',
			array(
				'label'     => esc_html__( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mvl-saved-search-button:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'mvl_save_search_button_background_color_hover',
			array(
				'label'     => esc_html__( 'Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .mvl-saved-search-button:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'border_hover',
				'selector' => '{{WRAPPER}} .mvl-saved-search-button:hover',
			)
		);

		$this->add_control(
			'mvl_save_search_button_border_radius_hover',
			array(
				'label'      => esc_html__( 'Border Radius', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .mvl-saved-search-button:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'mvl_save_search_button_box_shadow_hover',
				'selector' => '{{WRAPPER}} .mvl-saved-search-button:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_responsive_control(
			'mvl_save_search_button_padding',
			array(
				'label'      => esc_html__( 'Padding', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .mvl-saved-search-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'mvl_save_search_button_margin',
			array(
				'label'      => esc_html__( 'Margin', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .mvl-saved-search-widget' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		do_action( 'render_ew_save_search_button_template', $settings );
	}
}
