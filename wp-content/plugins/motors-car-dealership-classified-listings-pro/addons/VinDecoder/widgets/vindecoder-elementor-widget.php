<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class VindecoderWidget extends \Elementor\Widget_Base {

	/**
	 * Widget script.
	 *
	 * @return array
	 * @since 1.0.0
	 * @access public
	 */
	public function get_script_depends() {
		return array( 'vindecoder_front_script' );
	}

	/**
	 * Editor mode style.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'vindecoder_widget_style' );
	}

	/**
	 * Get widget name.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'motors-vindecoder-input';
	}

	/**
	 * Get widget title.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return string Widget title.
	 */
	public function get_title() {
		return esc_html__( 'Motors VinDecoder Input', 'motors-car-dealership-classified-listings-pro' );
	}

	/**
	 * Get widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'motors-vindecoder-icon';
	}

	/**
	 * Get widget categories.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return array( 'general' );
	}

	/**
	 * Get widget keywords.
	 *
	 * @since 1.0.0
	 * @access public
	 * @return array Widget keywords.
	 */
	public function get_keywords() {
		return array( 'vindecoder', 'motors', 'input' );
	}

	/**
	 * Register widget controls.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function register_controls() {

		$this->start_controls_section(
			'vd_content',
			array(
				'label' => esc_html__( 'Content', 'motors-car-dealership-classified-listings-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'vd_show_vin_try',
			array(
				'label'        => esc_html__( 'Show “Try a sample VIN”', 'motors-car-dealership-classified-listings-pro' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'motors-car-dealership-classified-listings-pro' ),
				'label_off'    => esc_html__( 'Hide', 'motors-car-dealership-classified-listings-pro' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'vd_form_input_section',
			array(
				'label' => esc_html__( 'Form Input', 'motors-car-dealership-classified-listings-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'vd_form_input_placeholder',
			array(
				'label'       => esc_html__( 'Placeholder', 'motors-car-dealership-classified-listings-pro' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Enter your VIN to check', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => esc_html__( 'Enter placeholder', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'vd_button_section',
			array(
				'label' => esc_html__( 'Button', 'motors-car-dealership-classified-listings-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'vd_button_section_text',
			array(
				'label'       => esc_html__( 'Text', 'motors-car-dealership-classified-listings-pro' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Apply', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => esc_html__( 'Enter text', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'vd_button_section_icon',
			array(
				'label'       => esc_html__( 'Icon', 'motors-car-dealership-classified-listings-pro' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'default'     => array(
					'value'   => '',
					'library' => 'fa-solid',
				),
				'recommended' => array(
					'fa-solid'   => array(
						'circle',
						'dot-circle',
						'square-full',
					),
					'fa-regular' => array(
						'circle',
						'dot-circle',
						'square-full',
					),
				),
			)
		);

		$this->add_control(
			'vd_button_section_icon_position',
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
				'default' => 'left',
				'toggle'  => true,
			)
		);

		$this->add_control(
			'vd_button_section_icon_spacing',
			array(
				'label'      => esc_html__( 'Icon Spacing', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
					'%'  => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 0,
				),
			)
		);

		$this->end_controls_section();

		$this->inputStyle();

		$this->buttonStyle();

	}

	protected function inputStyle() {
		$this->start_controls_section(
			'vd_input_style_section',
			array(
				'label' => esc_html__( 'Input Field', 'motors-car-dealership-classified-listings-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'vd_input_text_align',
			array(
				'label'     => esc_html__( 'Alignment', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'    => array(
						'title' => esc_html__( 'Left', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'  => array(
						'title' => esc_html__( 'Center', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'   => array(
						'title' => esc_html__( 'Right', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-right',
					),
					'justify' => array(
						'title' => esc_html__( 'Justify', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-justify',
					),
				),
				'default'   => 'left',
				'toggle'    => true,
				'selectors' => array(
					'{{WRAPPER}} .vindecoder_widget__form input' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'vd_input_title_typography',
				'label'    => __( 'Typography', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input, {{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input::placeholder',
			)
		);

		$this->add_control(
			'vd_input_text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input' => 'color: {{VALUE}}',
				),
				'default'   => 'rgba(0,0,0, 1)',
			)
		);

		$this->add_control(
			'vd_input_placeholder_color',
			array(
				'label'     => esc_html__( 'Placeholder Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input::placeholder' => 'color: {{VALUE}}',
				),
				'default'   => 'rgba(0,0,0, 0.4)',
			)
		);

		$this->add_responsive_control(
			'vd_input_width',
			array(
				'label'      => esc_html__( 'Width', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 1000,
						'step' => 1,
					),
					'%'  => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 370,
				),
				'selectors'  => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'vd_input_height',
			array(
				'label'      => esc_html__( 'Height', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 1000,
						'step' => 1,
					),
					'%'  => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 40,
				),
				'selectors'  => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'vd_input_padding',
			array(
				'label'      => __( 'Padding', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'default'    => array(
					'top'      => '10',
					'right'    => '12',
					'bottom'   => '10',
					'left'     => '12',
					'unit'     => 'px',
					'isLinked' => false,
				),
				'selectors'  => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'vd_input_margin',
			array(
				'label'      => __( 'Margin', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'default'    => array(
					'top'      => '0',
					'right'    => '8',
					'bottom'   => '0',
					'left'     => '0',
					'unit'     => 'px',
					'isLinked' => false,
				),
				'selectors'  => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs(
			'vd_input_tabs'
		);

		$this->start_controls_tab(
			'vd_input_bg_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'vd_input_bg_normal',
				'types'    => array( 'classic', 'gradient' ),
				'exclude'  => array( 'image' ),
				'selector' => '{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'vd_bg_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'motors-car-dealership-classified-listings-pro' ),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'vd_input_bg_hover',
				'types'    => array( 'classic', 'gradient' ),
				'exclude'  => array( 'image' ),
				'selector' => '{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input:hover, {{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input:focus',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'vd_input_border_type',
				'selector' => '{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input',
			)
		);
		$this->add_responsive_control(
			'vd_input_border_radius',
			array(
				'label'      => __( 'Border Radius', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'default'    => array(
					'top'      => '4',
					'right'    => '4',
					'bottom'   => '4',
					'left'     => '4',
					'unit'     => 'px',
					'isLinked' => true,
				),
				'selectors'  => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'vd_input_box_shadow',
				'selector' => '{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form input',
			)
		);

		$this->end_controls_section();
	}

	protected function buttonStyle() {
		$this->start_controls_section(
			'vd_button_style_section',
			array(
				'label' => esc_html__( 'Button', 'motors-car-dealership-classified-listings-pro' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'vd_button_text_align',
			array(
				'label'     => esc_html__( 'Alignment', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'    => array(
						'title' => esc_html__( 'Left', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'  => array(
						'title' => esc_html__( 'Center', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'   => array(
						'title' => esc_html__( 'Right', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-right',
					),
					'justify' => array(
						'title' => esc_html__( 'Justify', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-text-align-justify',
					),
				),
				'default'   => 'left',
				'toggle'    => true,
				'selectors' => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'vd_button_typography',
				'label'    => __( 'Typography', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'vd_button_box_shadow',
				'label'    => __( 'Text Shadow', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button',
			)
		);

		$this->start_controls_tabs(
			'vd_button_tabs'
		);

		$this->start_controls_tab(
			'vd_button_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'vd_button_text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button' => 'color: {{VALUE}}',
				),
				'default'   => 'rgba(0,0,0, 1)',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'vd_button_bg',
				'types'    => array( 'classic', 'gradient' ),
				'exclude'  => array( 'image' ),
				'selector' => '{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'vd_button_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'vd_button_text_color_hover',
			array(
				'label'     => esc_html__( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button:hover' => 'color: {{VALUE}}',
				),
				'default'   => 'rgba(0,0,0, 1)',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'vd_button_bg_hover',
				'types'    => array( 'classic', 'gradient' ),
				'exclude'  => array( 'image' ),
				'selector' => '{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button:hover',
			)
		);

		$this->end_controls_tabs();

		$this->end_controls_tabs();

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'vd_button_border_type',
				'selector' => '{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button',
				'exclude'  => array( 'color' ),
			)
		);

		$this->add_responsive_control(
			'vd_button_border_radius',
			array(
				'label'      => __( 'Border Radius', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'default'    => array(
					'top'      => '4',
					'right'    => '4',
					'bottom'   => '4',
					'left'     => '4',
					'unit'     => 'px',
					'isLinked' => true,
				),
				'selectors'  => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'vd_button_box_shadow',
				'selector' => '{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button',
			)
		);

		$this->add_responsive_control(
			'vd_button_padding',
			array(
				'label'      => __( 'Padding', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'default'    => array(
					'top'      => '10',
					'right'    => '32',
					'bottom'   => '10',
					'left'     => '32',
					'unit'     => 'px',
					'isLinked' => false,
				),
				'selectors'  => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'vd_button_margin',
			array(
				'label'      => __( 'Margin', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'default'    => array(
					'top'      => '0',
					'right'    => '0',
					'bottom'   => '0',
					'left'     => '0',
					'unit'     => 'px',
					'isLinked' => true,
				),
				'selectors'  => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'vd_button_extra_colors',
			array(
				'label'     => esc_html__( 'Button extra colors', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->start_controls_tabs(
			'vd_extra_button_tabs'
		);

		$this->start_controls_tab(
			'vd_extra_button_normal_tab',
			array(
				'label' => esc_html__( 'Normal', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'vd_extra_button_border_color',
			array(
				'label'     => esc_html__( 'Border color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button' => 'border-color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'vd_extra_button_icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button i' => 'color: {{VALUE}}',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'vd_extra_button_hover_tab',
			array(
				'label' => esc_html__( 'Hover', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'vd_extra_button_border_color_hover',
			array(
				'label'     => esc_html__( 'Border color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button:hover' => 'border-color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'vd_extra_button_icon_color_hover',
			array(
				'label'     => esc_html__( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} #vindecoder_widget .vindecoder_widget__form button:hover i' => 'color: {{VALUE}}',
				),
			)
		);

		$this->end_controls_tabs();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/**
	 * Render list widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$placeholder_text = $settings['vd_form_input_placeholder'];
		$btn_text         = $settings['vd_button_section_text'];
		$show_vin_try     = 'yes' === $settings['vd_show_vin_try'];

		$button_icon          = $settings['vd_button_section_icon']['value'];
		$button_icon_library  = $settings['vd_button_section_icon']['library'];
		$button_icon_position = $settings['vd_button_section_icon_position'];
		$button_icon_space    = ! empty( $settings['vd_button_section_icon_spacing'] ) ? $settings['vd_button_section_icon_spacing']['size'] . $settings['vd_button_section_icon_spacing']['unit'] : '';
		$options              = get_option( 'stm_vin_decoders_settings' );
		$active_provider      = $options['vin_decoder_api_active'];

		$test_vin     = '';
		$all_decoders = getAllProviders();
		foreach ( $all_decoders as $decoder ) {
			if ( $decoder::$settings_key === $active_provider && property_exists( $decoder, 'test_vin' ) ) {
				$test_vin = $decoder::$test_vin;
			}
		}
		?>

		<div id="vindecoder_widget" class="
		<?php
		if ( ! $active_provider ) {
			echo 'disabled'; }
		?>
		">
			<div class="vindecoder_widget__form">
				<input type="text" placeholder="<?php echo esc_attr( $placeholder_text ); ?>">
				<button id="vindecoder_widget_btn">
					<?php if ( ! empty( $button_icon ) && 'left' === $button_icon_position ) : ?>
						<span class="vindecoder_widget_try_vin_icon" style="margin-right: <?php echo esc_attr( $button_icon_space ); ?>;">
							<i class="<?php echo esc_attr( $button_icon_library . ' ' . $button_icon ); ?>"></i>
						</span>
					<?php endif; ?>
					<?php echo esc_attr( $btn_text ); ?>
					<?php if ( ! empty( $button_icon ) && 'right' === $button_icon_position ) : ?>
						<span class="vindecoder_widget_try_vin_icon" style="margin-left: <?php echo esc_attr( $button_icon_space ); ?>;">
							<i class="<?php echo esc_attr( $button_icon_library . ' ' . $button_icon ); ?>"></i>
						</span>
					<?php endif; ?>
				</button>
				<div class="vindecoder_widget_loading" style="display: none;"></div>
			</div>
			<?php if ( $show_vin_try && $test_vin ) : ?>
				<a href="#" class="vindecoder_widget_try_vin">
					<?php esc_html_e( 'Try a sample VIN', 'motors-car-dealership-classified-listings-pro' ); ?>
				</a>
			<?php endif; ?>
			<input type="hidden" id="active_provider" value="<?php echo esc_attr( $active_provider ); ?>">
			<input type="hidden" id="test_vin" value="<?php echo esc_attr( $test_vin ); ?>">
		</div>
		<div id="vindecoder_result"></div>
		<div id="vindecoder_error" style="display: none;"><?php esc_html_e( 'Whoops, looks like something went wrong. Please try again', 'motors-car-dealership-classified-listings-pro' ); ?></div>
		<?php
	}

	protected function content_template() {
		?>
		<#
		var placeholder_text = settings.vd_form_input_placeholder;
		var btn_text         = settings.vd_button_section_text;
		var show_vin_try     = settings.vd_show_vin_try === 'yes';

		var button_icon          = settings.vd_button_section_icon.value;
		var button_icon_library  = settings.vd_button_section_icon.library;
		var button_icon_position = settings.vd_button_section_icon_position;
		var button_icon_space    = settings.vd_button_section_icon_spacing ? settings.vd_button_section_icon_spacing.size + settings.vd_button_section_icon_spacing.unit : '';
		#>

		<div id="vindecoder_widget">
			<div class="vindecoder_widget__form">
				<input type="text" placeholder="{{{ placeholder_text }}}">
				<button id="vindecoder_widget_btn">
					<# if (button_icon && button_icon_position === 'left') { #>
					<span class="vindecoder_widget_try_vin_icon" style="margin-right: {{ button_icon_space }};">
						<i class="{{ button_icon_library }} {{ button_icon }}"></i>
					</span>
					<# } #>
					{{{ btn_text }}}
					<# if (button_icon && button_icon_position === 'right') { #>
					<span class="vindecoder_widget_try_vin_icon" style="margin-left: {{ button_icon_space }};">
						<i class="{{ button_icon_library }} {{ button_icon }}"></i>
					</span>
					<# } #>
				</button>
			</div>
			<# if (show_vin_try) { #>
			<a href="#" class="vindecoder_widget_try_vin">
				<?php esc_html_e( 'Try a sample VIN', 'motors-car-dealership-classified-listings-pro' ); ?>
			</a>
			<# } #>
		</div>
		<?php
	}
}
