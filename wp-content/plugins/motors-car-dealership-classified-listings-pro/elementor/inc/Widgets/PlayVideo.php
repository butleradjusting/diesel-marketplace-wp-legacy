<?php

namespace Motors_Elementor_Widgets\Widgets;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\UrlControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class PlayVideo extends WidgetBase {

	use UrlControl;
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
		return MotorsElementorWidgets::STM_PREFIX . '-play-video';
	}

	public function get_title() {
		return esc_html__( 'Play Video', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-play-video';
	}

	public function get_script_depends() {
		return array( 'motors-general-admin' );
	}

	protected function register_controls() {

		$this->stm_start_content_controls_section( 'section_content', esc_html__( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_url(
			'video_link',
			array(
				'label' => esc_html__( 'Link to Video', 'motors-car-dealership-classified-listings-pro' ),
			),
		);

		$this->stm_ew_add_color(
			'play_video_btn_color',
			array(
				'label' => esc_html__( 'Button color', 'motors-car-dealership-classified-listings-pro' ),
			),
		);

		$this->stm_end_control_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		Helper::stm_ew_load_template( 'elementor/widgets/play-video', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {

	}
}
