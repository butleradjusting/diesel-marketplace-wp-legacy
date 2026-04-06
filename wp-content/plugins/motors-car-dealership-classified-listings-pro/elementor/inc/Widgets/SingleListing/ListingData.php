<?php

namespace Motors_Elementor_Widgets\Widgets\SingleListing;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\ChooseControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SwitcherControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class ListingData extends WidgetBase {

	use SwitcherControl;
	use ChooseControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_admin_register_ss( $this->get_admin_name(), self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery' ) );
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
		return MotorsElementorWidgets::STM_PREFIX . '-single-listing-listing-data';
	}

	public function get_title() {
		return esc_html__( 'Data', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-stack';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'ld_content', esc_html__( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_switcher(
			'show_table',
			array(
				'label'   => esc_html__( 'Show Table', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 'yes',
			)
		);

		$this->stm_ew_add_switcher(
			'show_vin',
			array(
				'label'     => esc_html__( 'VIN Number', 'motors-car-dealership-classified-listings-pro' ),
				'condition' => array(
					'show_table' => 'yes',
				),
			)
		);

		$this->stm_ew_add_switcher(
			'show_certified_logo_1',
			array(
				'label' => esc_html__( 'Certified Logo 1', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'show_certified_logo_2',
			array(
				'label' => esc_html__( 'Certified Logo 2', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'ld_style', esc_html__( 'Style', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_choose(
			'logos_layout',
			array(
				'label'   => esc_html__( 'Logotypes layout', 'motors-car-dealership-classified-listings-pro' ),
				'options' => array(
					'one_column'   => array(
						'title' => __( 'One column', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'stmew-icon-box',
					),
					'two_column' => array(
						'title' => __( 'Two Columns', 'motors-car-dealership-classified-listings-pro' ),
						'icon'  => 'stmew-grid-view',
					),
				),
				'default' => 'one_column',
			)
		);

		$this->stm_end_control_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Helper::stm_ew_load_template( 'elementor/widgets/single-listing/listing-data', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {
	}
}
