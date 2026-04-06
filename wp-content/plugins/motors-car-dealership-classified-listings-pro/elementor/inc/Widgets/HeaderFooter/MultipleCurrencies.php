<?php

namespace Motors_Elementor_Widgets\Widgets\HeaderFooter;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class MultipleCurrencies extends WidgetBase {

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );
		$this->stm_ew_admin_register_ss( $this->get_admin_name(), self::get_name(), STM_LISTINGS_PATH, STM_LISTINGS_URL, STM_LISTINGS_V );
		$this->stm_ew_enqueue(
			self::get_name(),
			STM_LISTINGS_PRO_PATH,
			STM_LISTINGS_PRO_URL,
			STM_LISTINGS_PRO_V,
			array(
				'jquery',
				'elementor-frontend',
			)
		);
		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_URL, array( 'jquery' ) );
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY_HEADER_FOOTER );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-multiple-currencies';
	}

	public function get_title() {
		return esc_html__( 'Multiple Currencies', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_script_depends() {
		$depends = array(
			'stmselect2',
			'app-select2',
			'elementor-frontend',
			$this->get_admin_name(),
			$this->get_name(),
		);

		return $depends;
	}

	public function get_style_depends() {
		$widget_styles   = parent::get_style_depends();
		$widget_styles[] = 'motors-general-admin';
		$widget_styles[] = 'stmselect2';
		$widget_styles[] = 'app-select2';

		return $widget_styles;
	}

	public function get_icon() {
		return 'stmew-add-listing';
	}

	protected function register_controls() {

		$this->stm_start_content_controls_section( 'currency_switcher_selection', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->add_control(
			'currency_switcher_heading',
			array(
				'label' => wp_kses(
					sprintf(
						__( 'Configure multiple currencies in <a href="%s" target="_blank">Currency settings</a>', 'motors-car-dealership-classified-listings-pro' ),
						esc_url( admin_url( 'admin.php?page=mvl_search_results_settings' ) )
					),
					array(
						'a' => array(
							'href'   => array(),
							'target' => array(),
						),
					)
				),
				'type'  => \Elementor\Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'enable_currency_switcher',
			array(
				'label'     => __( 'Show label text', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::SWITCHER,
				'label_on'  => __( 'Show', 'motors-car-dealership-classified-listings-pro' ),
				'label_off' => __( 'Hide', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'currency_switcher_label',
			array(
				'label'     => __( 'Label Text', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => __( 'Currency:', 'motors-car-dealership-classified-listings-pro' ),
				'condition' => array(
					'enable_currency_switcher' => 'yes',
				),
			)
		);

		$this->add_control(
			'currency_switcher_style',
			array(
				'label'   => __( 'Currency Sign Style', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'options' => array(
					'currency_title_usd'          => __( 'Currency Title: USD', 'motors-car-dealership-classified-listings-pro' ),
					'currency_sign'               => __( 'Currency Sign: $', 'motors-car-dealership-classified-listings-pro' ),
					'currency_title_with_bracket' => __( 'Currency Title (USD)', 'motors-car-dealership-classified-listings-pro' ),
					'currency_sign_with_bracket'  => __( 'Currency (Sign): ($)', 'motors-car-dealership-classified-listings-pro' ),
					'currency_title_sign_bracket' => __( 'Currency Title (Sign): USD ($)', 'motors-car-dealership-classified-listings-pro' ),
					'currency_title_bracket_sign' => __( 'Currency (Sign) Title: ($) USD', 'motors-car-dealership-classified-listings-pro' ),
				),
				'default' => 'currency_title_usd',
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_content_controls_section( 'currency_switcher_icons_selection', __( 'Icons', 'motors-car-dealership-classified-listings-pro' ) );

		$this->add_control(
			'currency_switcher_icon_enable',
			array(
				'label'     => __( 'Show icon', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::SWITCHER,
				'label_on'  => __( 'Show', 'motors-car-dealership-classified-listings-pro' ),
				'label_off' => __( 'Hide', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'currency_switcher_icon_enable_dropdown',
			array(
				'label'     => __( 'Show dropdown icon', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::SWITCHER,
				'label_on'  => __( 'Show', 'motors-car-dealership-classified-listings-pro' ),
				'label_off' => __( 'Hide', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => 'yes',
			)
		);

		$this->add_control(
			'currency_switcher_icon_divider',
			array(
				'type' => \Elementor\Controls_Manager::DIVIDER,
			)
		);

		$this->add_control(
			'currency_switcher_icon',
			array(
				'label'       => __( 'Icon', 'motors-car-dealership-classified-listings-pro' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
				'default'     => array(
					'value'   => 'fas fa-dollar-sign',
					'library' => 'fa-solid',
				),
				'condition'   => array(
					'currency_switcher_icon_enable' => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'currency_switcher_icon_spacing',
			array(
				'label'      => __( 'Icon Spacing', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .currency-switcher .select2-container--default .select2-selection--single .select2-selection__rendered > span i' => 'margin-right: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'currency_switcher_icon_enable' => 'yes',
				),
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'multiple_currencies_style', __( 'Style', 'motors-car-dealership-classified-listings-pro' ) );

		$this->add_control(
			'multiple_currencies_heading_select',
			array(
				'label' => __( 'Select Settings', 'motors-car-dealership-classified-listings-pro' ),
				'type'  => \Elementor\Controls_Manager::HEADING,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'multiple_currencies_typography',
				'label'    => __( 'Label Text Style', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .currency-switcher .select2-container--default .select2-selection--single .select2-selection__rendered > span .currency-label',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'multiple_currencies_currency_typography',
				'label'    => __( 'Currency Text Style', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .currency-switcher .select2-container--default .select2-selection--single .select2-selection__rendered > span .currency-text',
			)
		);

		$this->add_responsive_control(
			'multiple_currencies_padding',
			array(
				'label'      => __( 'Padding', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .currency-switcher .select2-container--default .select2-selection--single .select2-selection__rendered' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->stm_start_ctrl_tabs( 'multiple_currencies_tabs' );

		$this->start_controls_tab(
			'multiple_currencies_tab_normal',
			array(
				'label' => __( 'Normal', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'multiple_currencies_icon_color',
			array(
				'label'     => __( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .currency-switcher .select2-container--default .select2-selection--single .select2-selection__rendered > span i' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'currency_switcher_icon_enable' => 'yes',
				),
			)
		);

		$this->add_control(
			'multiple_currencies_icon_color_dropdown',
			array(
				'label'     => __( 'Dropdown Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .currency-switcher .select2-container--default .select2-selection--single .select2-selection__arrow b' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'currency_switcher_icon_enable_dropdown' => 'yes',
				),
			)
		);

		$this->add_control(
			'multiple_currencies_text_color',
			array(
				'label'     => __( 'Label Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .currency-switcher .select2-container--default .select2-selection--single .select2-selection__rendered > span .currency-label' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'multiple_currencies_currency_color',
			array(
				'label'     => __( 'Currency Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .currency-switcher .select2-container--default .select2-selection--single .select2-selection__rendered > span .currency-text' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'multiple_currencies_background_color',
			array(
				'label'     => __( 'Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .select2-container--default .select2-selection--single' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'multiple_currencies_border',
				'label'    => __( 'Border', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .select2-container--default .select2-selection--single',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'multiple_currencies_box_shadow',
				'label'    => __( 'Box Shadow', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .select2-container--default .select2-selection--single',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'multiple_currencies_tab_hover',
			array(
				'label' => __( 'Hover', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'multiple_currencies_icon_color_hover',
			array(
				'label'     => __( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .currency-switcher .select2-container--default .select2-selection--single:hover .select2-selection__rendered > span i' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'currency_switcher_icon_enable' => 'yes',
				),
			)
		);

		$this->add_control(
			'multiple_currencies_icon_color_dropdown_hover',
			array(
				'label'     => __( 'Dropdown Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .currency-switcher .select2-container--default .select2-selection--single:hover .select2-selection__arrow b' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'currency_switcher_icon_enable_dropdown' => 'yes',
				),
			)
		);

		$this->add_control(
			'multiple_currencies_text_color_hover',
			array(
				'label'     => __( 'Label Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .currency-switcher .select2-container--default .select2-selection--single:hover .select2-selection__rendered > span .currency-label' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'multiple_currencies_currency_color_hover',
			array(
				'label'     => __( 'Currency Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .currency-switcher .select2-container--default .select2-selection--single:hover .select2-selection__rendered > span .currency-text' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'multiple_currencies_background_color_hover',
			array(
				'label'     => __( 'Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .select2-container--default .select2-selection--single:hover' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'multiple_currencies_border_hover',
				'label'    => __( 'Border', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .select2-container--default .select2-selection--single:hover',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'multiple_currencies_box_shadow_hover',
				'label'    => __( 'Box Shadow', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .select2-container--default .select2-selection--single:hover',
			)
		);

		$this->end_controls_tab();

		$this->stm_end_ctrl_tabs();

		$this->add_control(
			'multiple_currencies_divider',
			array(
				'type' => \Elementor\Controls_Manager::DIVIDER,
			)
		);

		$this->add_control(
			'multiple_currencies_border_radius',
			array(
				'label'     => __( 'Border Radius', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::DIMENSIONS,
				'selectors' => array(
					'{{WRAPPER}} .select2-container--default .select2-selection--single' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'multiple_currencies_heading_dropdown',
			array(
				'label' => __( 'Dropdown Settings', 'motors-car-dealership-classified-listings-pro' ),
				'type'  => \Elementor\Controls_Manager::HEADING,
			)
		);

		$this->add_responsive_control(
			'multiple_currencies_dropdown_padding',
			array(
				'label'      => __( 'Padding', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'.select2-container--default .multiple-currency-dropdown li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'multiple_currencies_dropdown_typography',
				'label'    => __( 'Text Style', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '.select2-container--default .multiple-currency-dropdown li',
			)
		);

		$this->stm_start_ctrl_tabs( 'multiple_currencies_dropdown_tabs' );

		$this->start_controls_tab(
			'multiple_currencies_dropdown_tab_normal',
			array(
				'label' => __( 'Normal', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'multiple_currencies_dropdown_text_color',
			array(
				'label'     => __( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'.select2-container--default .multiple-currency-dropdown li'                           => 'color: {{VALUE}};',
					'.select2-container--open.stm-multi-currency .select2-dropdown .select2-results ul li' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'multiple_currencies_dropdown_background_color',
			array(
				'label'     => __( 'Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'.select2-container--default .multiple-currency-dropdown li' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'multiple_currencies_dropdown_tab_hover',
			array(
				'label' => __( 'Hover', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->add_control(
			'multiple_currencies_dropdown_text_color_hover',
			array(
				'label'     => __( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'.select2-container--default .multiple-currency-dropdown .select2-results__option[aria-selected=true]' => 'color: {{VALUE}}!important;',
					'.select2-container--default .multiple-currency-dropdown .select2-results__option--highlighted[aria-selected]' => 'color: {{VALUE}}!important;',
				),
			)
		);

		$this->add_control(
			'multiple_currencies_dropdown_background_color_hover',
			array(
				'label'     => __( 'Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'.select2-container--default .multiple-currency-dropdown .select2-results__option[aria-selected=true]' => 'background-color: {{VALUE}}!important;',
					'.select2-container--default .multiple-currency-dropdown .select2-results__option--highlighted[aria-selected]' => 'background-color: {{VALUE}}!important;',
				),
			)
		);

		$this->end_controls_tab();

		$this->stm_end_ctrl_tabs();

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'multiple_currencies_dropdown_border',
				'label'    => __( 'Border', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '.select2-dropdown.select2-dropdown--below.multiple-currency-dropdown .select2-results > .select2-results__options',
			)
		);

		$this->add_control(
			'multiple_currencies_dropdown_divider',
			array(
				'type' => \Elementor\Controls_Manager::DIVIDER,
			)
		);

		$this->add_control(
			'multiple_currencies_dropdown_border_radius',
			array(
				'label'     => __( 'Border Radius', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::DIMENSIONS,
				'selectors' => array(
					'.select2-dropdown.select2-dropdown--below.multiple-currency-dropdown .select2-results > .select2-results__options' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'multiple_currencies_dropdown_box_shadow',
				'label'    => __( 'Box Shadow', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '.select2-dropdown.select2-dropdown--below.multiple-currency-dropdown .select2-results > .select2-results__options',
			)
		);

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Helper::stm_ew_load_template( 'elementor/widgets/header-footer/multiple-currencies', STM_LISTINGS_PRO_PATH, $settings );
	}

}
