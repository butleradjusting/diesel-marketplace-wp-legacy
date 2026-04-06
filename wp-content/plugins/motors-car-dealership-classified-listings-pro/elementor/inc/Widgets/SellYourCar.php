<?php

namespace Motors_Elementor_Widgets\Widgets;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class SellYourCar extends WidgetBase {

	use ColorControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_enqueue( self::get_name() );

		$this->stm_ew_enqueue( 'sell-a-car-form', STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery' ) );
	}

	public function get_script_depends(): array {
		$depends = parent::get_script_depends();
		$depends[] = 'sell-a-car-form';
		return $depends;
	}

	public function get_style_depends(): array {
		$widget_styles   = parent::get_style_depends();
		$widget_styles[] = 'sell-a-car-form';
		return $widget_styles;
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-sell-your-car';
	}

	public function get_title() {
		return esc_html__( 'Sell Your Car', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-currency-usd';
	}

	protected function register_controls() {
		$this->stm_start_style_controls_section( 'sell-your-car_style', __( 'Style', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_color(
			'accent_color',
			array(
				'label'     => __( 'Accent Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-sell-a-car-form .form-navigation .form-navigation-unit .number'        => 'color: {{VALUE}};border-color: {{VALUE}}',
					'{{WRAPPER}} .stm-sell-a-car-form .form-navigation .form-navigation-unit.active .number' => 'background-color: {{VALUE}};color: #ffffff;',
					'{{WRAPPER}} .stm-sell-a-car-form .form-navigation .form-navigation-unit.active'         => 'border-bottom-color: {{VALUE}};',
				),
			)
		);

		$this->stm_end_control_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$is_edit = Helper::is_elementor_edit_mode();

		if ( ! $is_edit ) {
			wp_enqueue_script( 'sell-a-car-form' );
		}

		Helper::stm_ew_load_template( 'elementor/widgets/sell-your-car', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {

	}

}
