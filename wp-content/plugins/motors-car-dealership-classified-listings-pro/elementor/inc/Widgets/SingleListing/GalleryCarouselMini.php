<?php

namespace Motors_Elementor_Widgets\Widgets\SingleListing;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\HeadingControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SwitcherControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\NumberControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class GalleryCarouselMini extends WidgetBase {

	use SwitcherControl, NumberControl, HeadingControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_admin_register_ss( $this->get_admin_name(), self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		$this->stm_ew_enqueue(
			self::get_name(),
			STM_LISTINGS_PRO_PATH,
			STM_LISTINGS_PRO_URL,
			STM_LISTINGS_PRO_V,
			array(
				'jquery',
				'swiper',
				'elementor-frontend',
			)
		);
	}

	public function get_script_depends(): array {
		$depends   = parent::get_script_depends();
		$depends[] = 'swiper';
		return $depends;
	}

	public function get_style_depends(): array {
		$widget_styles   = parent::get_style_depends();
		$widget_styles[] = 'swiper';

		return $widget_styles;
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY_SINGLE );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-single-listing-gallery-carousel-mini';
	}

	public function get_title() {
		return esc_html__( 'Gallery Carousel Mini', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'eicon-slider-push';
	}

	protected function register_controls() {

		$this->stm_start_content_controls_section( 'General', esc_html__( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_number(
			'slides_per_view',
			array(
				'label'   => esc_html__( 'Slides Count per view', 'motors-car-dealership-classified-listings-pro' ),
				'min'     => 2,
				'max'     => 6,
				'step'    => 1,
				'default' => 3,
			)
		);

		$this->stm_ew_add_switcher(
			'navigation',
			array(
				'label'   => esc_html__( 'Previous/Next Buttons', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 'yes',
			),
		);

		$this->stm_ew_add_number(
			'transition_speed',
			array(
				'label'       => esc_html__( 'Animation Speed', 'motors-car-dealership-classified-listings-pro' ),
				'min'         => 100,
				'step'        => 100,
				'default'     => 400,
				'description' => esc_html__( 'Speed of slide animation in milliseconds', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'autoplay',
			array(
				'label'   => esc_html__( 'Autoplay', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 'yes',
			)
		);

		$this->stm_ew_add_number(
			'delay',
			array(
				'label'       => esc_html__( 'Slide Duration', 'motors-car-dealership-classified-listings-pro' ),
				'min'         => 100,
				'step'        => 100,
				'default'     => 3000,
				'condition'   => array(
					'autoplay' => 'yes',
				),
				'description' => esc_html__( 'Delay between transitions in milliseconds', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'pause_on_mouseover',
			array(
				'label'       => esc_html__( 'Pause on Mouseover', 'motors-car-dealership-classified-listings-pro' ),
				'condition'   => array(
					'autoplay' => 'yes',
				),
				'description' => esc_html__( 'When enabled autoplay will be paused on mouse enter over carousel container', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_end_control_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Helper::stm_ew_load_template( 'elementor/widgets/single-listing/gallery-carousel-mini', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {
	}
}
