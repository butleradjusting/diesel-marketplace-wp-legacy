<?php

namespace Motors_Elementor_Widgets\Widgets\SingleListing;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\HeadingControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SelectControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\TextControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\GroupTypographyControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class CarGuru extends WidgetBase {

	use SelectControl;
	use TextControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_admin_register_ss( $this->get_admin_name(), self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery' ) );
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY_SINGLE );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-single-listing-car-guru';
	}

	public function get_title() {
		return esc_html__( 'CarGurus', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-car-gurus';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'cg_content', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_text(
			'carguru_default_height',
			array(
				'label'   => esc_html__( 'CarGurus Enter Height (in pixels)', 'stm_motors_extends' ),
				'default' => '42',
			)
		);

		$this->stm_ew_add_select(
			'carguru_style',
			array(
				'label'   => esc_html__( 'CarGurus Style', 'stm_motors_extends' ),
				'options' => $this->motors_get_cg_styles(),
				'default' => 'STYLE1',
			)
		);

		$this->stm_ew_add_select(
			'carguru_min_rating',
			array(
				'label'   => esc_html__( 'CarGurus Minimum Rating to Display', 'stm_motors_extends' ),
				'options' => $this->motors_get_cg_mrtd(),
				'default' => 'GREAT_PRICE',
			)
		);

		$this->stm_end_control_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Helper::stm_ew_load_template( 'elementor/widgets/single-listing/car-guru', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {

	}

	private function motors_get_cg_styles() {
		return array(
			'STYLE1'  => 'Style 1',
			'STYLE2'  => 'Style 2',
			'BANNER1' => 'Banner 1 - 900 x 60 pixels',
			'BANNER2' => 'Banner 2 - 900 x 42 pixels',
			'BANNER3' => 'Banner 3 - 748 x 42 pixels',
			'BANNER4' => 'Banner 4 - 550 x 42 pixels',
			'BANNER5' => 'Banner 5 - 374 x 42 pixels',
		);
	}

	private function motors_get_cg_mrtd() {
		return array(
			'GREAT_PRICE' => 'Great Price',
			'GOOD_PRICE'  => 'Good Price',
			'FAIR_PRICE'  => 'Fair Price',
		);
	}
}
