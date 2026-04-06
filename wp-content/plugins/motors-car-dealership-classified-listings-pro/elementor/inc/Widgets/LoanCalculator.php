<?php

namespace Motors_Elementor_Widgets\Widgets;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\ChooseControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\IconsControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SelectControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SwitcherControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\TextControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\GroupTypographyControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\SliderControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class LoanCalculator extends WidgetBase {

	use ChooseControl;
	use TextControl;
	use GroupTypographyControl;
	use SelectControl;
	use SwitcherControl;
	use IconsControl;
	use SliderControl;
	use ColorControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_admin_register_ss( $this->get_admin_name(), self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery' ) );
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-loan-calculator';
	}

	public function get_title() {
		return esc_html__( 'Loan Calculator', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-calculation';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'title_content', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_text(
			'default_interest_rate',
			array(
				'label'   => __( 'Default Interest Rate', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 3,
			)
		);

		$this->stm_ew_add_text(
			'default_month_period',
			array(
				'label'   => __( 'Default Loan Term', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 24,
			)
		);

		$this->stm_ew_add_choose(
			'default_down_payment_type',
			array(
				'label'   => __( 'Default Down Payment Type', 'motors-car-dealership-classified-listings-pro' ),
				'options' => array(
					'percent' => array(
						'title' => __( 'Percent', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-user-preferences',
					),
					'static'  => array(
						'title' => __( 'Amount', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-number-field',
					),
				),
				'default' => 'static',
			)
		);

		$this->stm_ew_add_text(
			'default_down_payment',
			array(
				'label' => __( 'Down Payment Amount', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_text(
			'default_down_payment_percent',
			array(
				'label' => __( 'Down Payment Percent (%)', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_text(
			'title',
			array(
				'label'     => __( 'Title', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => __( 'Loan Calculator', 'motors-car-dealership-classified-listings-pro' ),
				'separator' => 'before',
			)
		);

		$this->stm_ew_add_choose(
			'calculator_type',
			array(
				'label'   => __( 'View Type', 'motors-car-dealership-classified-listings-pro' ),
				'options' => array(
					'vertical'   => array(
						'title' => __( 'Vertical', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-form-vertical',
					),
					'horizontal' => array(
						'title' => __( 'Horizontal', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-form-horizontal',
					),
					'inline'     => array(
						'title' => __( 'Inline', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'eicon-ellipsis-h',
					),
				),
				'default' => 'horizontal',
			)
		);

		$this->stm_ew_add_select(
			'title_tag',
			array(
				'label'   => __( 'Heading Tag', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 'h1',
				'options' => array(
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
				),
			)
		);

		$this->stm_ew_add_icons(
			'title_icon',
			array(
				'label'            => __( 'Icon', 'motors-car-dealership-classified-listings-pro' ),
				'skin'             => 'inline',
				'fa4compatibility' => 'icon',
				'default'          => array(
					'value' => 'motors-icons-calculator',
				),
			)
		);

		$this->stm_ew_add_switcher(
			'wide_version',
			array(
				'label'     => __( 'Wide version', 'motors-car-dealership-classified-listings-pro' ),
				'wide_on'   => __( 'On', 'motors-car-dealership-classified-listings-pro' ),
				'wide_off'  => __( 'Off', 'motors-car-dealership-classified-listings-pro' ),
				'condition' => array( 'calculator_type' => 'horizontal' ),
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'calculator_style', __( 'Style', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_slider(
			'icon_size',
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
					'size' => 42,
				),
				'selectors'  => array(
					'{{WRAPPER}} .stm_auto_loan_calculator .title i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .stm_auto_loan_calculator .title svg' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_group_typography(
			'title_typography',
			array(
				'label'          => __( 'Title Typography', 'motors-car-dealership-classified-listings-pro' ),
				'exclude'        => array(
					'font_family',
					'font_style',
					'text_transform',
					'text_decoration',
					'letter_spacing',
					'word_spacing',
				),
				'fields_options' => array(
					'font_size'   => array(
						'default' => array(
							'unit' => 'px',
							'size' => 20,
						),
					),
					'font_weight' => array(
						'default' => '700',
					),
					'line_height' => array(
						'default' => array(
							'unit' => 'px',
							'size' => 24,
						),
					),
				),
				'selector'       => '{{WRAPPER}} .stm_auto_loan_calculator .title .heading-font',
			)
		);

		$this->stm_ew_add_group_typography(
			'labels_typography',
			array(
				'label'          => __( 'Label Typography', 'motors-car-dealership-classified-listings-pro' ),
				'exclude'        => array(
					'font_family',
					'font_style',
					'text_decoration',
					'letter_spacing',
					'word_spacing',
				),
				'fields_options' => array(
					'font_size'   => array(
						'default' => array(
							'unit' => 'px',
							'size' => 14,
						),
					),
					'font_weight' => array(
						'default' => '600',
					),
					'line_height' => array(
						'default' => array(
							'unit' => 'px',
							'size' => 25,
						),
					),
				),
				'selector'       => '{{WRAPPER}} .stm_auto_loan_calculator .form-group .labeled',
			)
		);

		$this->stm_ew_add_group_typography(
			'button_typography',
			array(
				'label'    => __( 'Button Typography', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .stm_auto_loan_calculator .calculate_loan_payment',
			)
		);

		$this->stm_ew_add_color(
			'labels_color',
			array(
				'label'     => __( 'Labels color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#888',
				'selectors' => array(
					'{{WRAPPER}} .stm_auto_loan_calculator .form-group .labeled' => 'color: {{VALUE}}',
					'#wrapper #main {{WRAPPER}} .stm_auto_loan_calculator .form-group .labeled' => 'color: {{VALUE}}',
				),
			)
		);

		$this->stm_ew_add_color(
			'labels_meta_color',
			array(
				'label'     => __( 'Labels meta color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm_auto_loan_calculator .form-group .labeled > span' => 'color: {{VALUE}}',
					'#wrapper #main {{WRAPPER}} .stm_auto_loan_calculator .form-group .labeled > span' => 'color: {{VALUE}}',
				),
			)
		);

		$this->stm_ew_add_color(
			'lc_btn_background_color',
			array(
				'label'     => __( 'Button Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm_auto_loan_calculator .inline-form .calculate_loan_payment' => 'background-color: {{VALUE}}',
				),
			)
		);

		$this->stm_ew_add_color(
			'lc_btn_text_color',
			array(
				'label'     => __( 'Button Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm_auto_loan_calculator .inline-form .calculate_loan_payment' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'lc_btn_border_radius',
			array(
				'label'     => __( 'Inputs/Button Border Radius', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::DIMENSIONS,
				'default'   => array(
					'top'      => '5',
					'right'    => '5',
					'bottom'   => '5',
					'left'     => '5',
					'isLinked' => true,
				),
				'selectors' => array(
					'{{WRAPPER}} .stm_auto_loan_calculator .calculate_loan_payment' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .stm_auto_loan_calculator .inline-form .col input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->stm_end_control_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$settings['title_icon'] = $this->stm_ew_get_rendered_icon( 'title_icon', $settings );

		Helper::stm_ew_load_template( 'elementor/widgets/calculator-' . $settings['calculator_type'], STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {
	}
}
