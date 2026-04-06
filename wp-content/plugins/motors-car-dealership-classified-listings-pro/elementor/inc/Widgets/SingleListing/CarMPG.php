<?php

namespace Motors_Elementor_Widgets\Widgets\SingleListing;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\IconsControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\SliderControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class CarMPG extends WidgetBase {

	use IconsControl;
	use SliderControl;
	use ColorControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_admin_register_ss( $this->get_admin_name(), self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery' ) );
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY_SINGLE );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-single-listing-mpg';
	}

	public function get_title() {
		return esc_html__( 'Car MPG', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-gas-station';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'title_content', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_icons(
			'car_mpg_icon',
			array(
				'label'            => __( 'Icon', 'motors-car-dealership-classified-listings-pro' ),
				'skin'             => 'inline',
				'fa4compatibility' => 'icon',
				'default'          => array(
					'value' => 'motors-icons-fuel',
				),
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'mpg_styles', __( 'Style', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_slider(
			'icon_typography',
			array(
				'label'      => __( 'Icon Size', 'motors-car-dealership-classified-listings-pro' ),
				'size_units' => array(
					'px',
				),
				'range'      => array(
					'px' => array(
						'min'  => 8,
						'max'  => 50,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 26,
				),
				'selectors'  => array(
					'{{WRAPPER}} .stm_single_car_mpg .mpg-icon i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .stm_single_car_mpg .mpg-icon svg' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'icon_color',
			array(
				'label'     => __( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .stm_single_car_mpg .mpg-icon i'   => 'color: {{VALUE}}',
					'{{WRAPPER}} .stm_single_car_mpg .mpg-icon svg' => 'color: {{VALUE}}',
				),
			),
		);

		$this->stm_ew_add_color(
			'icon_bg_color',
			array(
				'label'     => __( 'Icon Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm_single_car_mpg .mpg-icon' => 'background-color: {{VALUE}}',
				),
			),
		);

		$this->stm_end_control_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$settings['car_mpg_icon'] = $this->stm_ew_get_rendered_icon( 'car_mpg_icon', $settings );

		Helper::stm_ew_load_template( 'elementor/widgets/single-listing/car-mpg', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {}
}
