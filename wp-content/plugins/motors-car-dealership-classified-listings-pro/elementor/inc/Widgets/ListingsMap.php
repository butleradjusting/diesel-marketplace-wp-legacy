<?php

namespace Motors_Elementor_Widgets\Widgets;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\NumberControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SwitcherControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\TextControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\MediaControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class ListingsMap extends WidgetBase {
	use TextControl;
	use NumberControl;
	use SwitcherControl;
	use MediaControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_enqueue(
			self::get_name(),
			STM_LISTINGS_PRO_PATH,
			STM_LISTINGS_PRO_URL,
			STM_LISTINGS_PRO_V,
			array(
				'jquery',
				'stm_marker_cluster',
				'stm_gmap',
				'stm-google-places',
				'elementor-frontend',
			),
		);
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-listings-map';
	}

	public function get_title() {
		return esc_html__( 'Listings Map', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-google-map';
	}

	protected function register_controls() {

		$this->stm_start_content_controls_section( 'section_content', __( 'General', 'stm-elementor-widgets' ) );

		$this->stm_ew_add_text(
			'address',
			array(
				'label' => __( 'Address', 'motors-car-dealership-classified-listings-pro' ),
			),
		);

		$this->stm_ew_add_text(
			'lat',
			array(
				'label'   => __( 'Lattitute', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 36.169941,
			),
		);

		$this->stm_ew_add_text(
			'lng',
			array(
				'label'   => __( 'Longitude', 'motors-car-dealership-classified-listings-pro' ),
				'default' => -115.139830,
			),
		);

		$this->stm_ew_add_number(
			'search_radius',
			array(
				'label' => __( 'Search Radius', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_number(
			'map_height',
			array(
				'label' => __( 'Map Height', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_number(
			'map_zoom',
			array(
				'label'   => __( 'Map Zoom', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 4,
			)
		);

		$this->stm_ew_add_switcher(
			'map_scrollwheel',
			array(
				'label'   => __( 'Map ScrollWheel', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 'yes',
			),
		);

		$this->stm_ew_add_media(
			'pin_image',
			array(
				'label' => __( 'Pin Image', 'motors-car-dealership-classified-listings-pro' ),
			),
		);

		$this->stm_ew_add_media(
			'cluster_image',
			array(
				'label' => __( 'Cluster Image', 'motors-car-dealership-classified-listings-pro' ),
			),
		);

		$this->stm_end_control_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		Helper::stm_ew_load_template( 'elementor/widgets/listings-map', STM_LISTINGS_PRO_PATH, $settings );
	}
}
