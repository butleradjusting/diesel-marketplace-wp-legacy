<?php

namespace Motors_Elementor_Widgets\Widgets\SingleListing;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\HeadingControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;

class Price extends WidgetBase {

	use HeadingControl;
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
		return MotorsElementorWidgets::STM_PREFIX . '-single-listing-price';
	}

	public function get_icon() {
		return 'stmew-price-tag';
	}

	public function get_title() {
		return esc_html__( 'Price', 'motors-car-dealership-classified-listings-pro' );
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'price_section', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_heading(
			'price_heading',
			array(
				'label' => __( 'The listing price value can be edited in<br />the Listing Manager > Prices section<br />individually for each single listing.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'price_styles', __( 'Style', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_color(
			'mvl_price_background_color',
			array(
				'label'     => __( 'Background', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-car-prices' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'mvl_regular_price_color',
			array(
				'label'     => __( 'Regular Price Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-regular-sale-price > table tr td:first-child' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'mvl_regular_price_typography',
				'label'    => __( 'Regular  Typography', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .single-regular-sale-price > table tr td:first-child',
			)
		);

		$this->stm_ew_add_color(
			'mvl_sale_price_color',
			array(
				'label'     => __( 'Sale Price Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-regular-sale-price > table tr td' => 'color: {{VALUE}};',
					'{{WRAPPER}} .single-regular-sale-price > table tr td .h4' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'mvl_sale_price_typography',
				'label'    => __( 'Sale  Typography', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .single-regular-sale-price > table tr td, {{WRAPPER}} .single-regular-sale-price > table tr td .h4',
			)
		);

		$this->stm_ew_add_color(
			'mvl_instant_price_color',
			array(
				'label'     => __( 'Instant Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .sale-price-description-single' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'mvl_instant_price_text_color',
			array(
				'label'     => __( 'Instant Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .sale-price-description-single' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'mvl_instant_price_typography',
				'label'    => __( 'Instant  Typography', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .sale-price-description-single',
			)
		);

		$this->stm_end_control_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Helper::stm_ew_load_template( 'elementor/widgets/single-listing/price', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {}
}
