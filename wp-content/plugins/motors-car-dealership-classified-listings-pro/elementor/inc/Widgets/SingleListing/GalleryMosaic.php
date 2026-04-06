<?php

namespace Motors_Elementor_Widgets\Widgets\SingleListing;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\HeadingControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\IconsControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\NumberControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SwitcherControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\GroupTypographyControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\SliderControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class GalleryMosaic extends WidgetBase {

	use SwitcherControl, NumberControl, GroupTypographyControl, SliderControl, HeadingControl, ColorControl, IconsControl;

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
		return MotorsElementorWidgets::STM_PREFIX . '-single-listing-gallery-mosaic';
	}

	public function get_title() {
		return esc_html__( 'Gallery Mosaic', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'eicon-gallery-justified';
	}

	protected function register_controls() {

		$this->stm_start_content_controls_section( 'Media', esc_html__( 'Media', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_switcher(
			'include_video',
			array(
				'label'   => esc_html__( 'Include videos', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 'yes',
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_content_controls_section( 'Labels', esc_html__( 'Labels', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_switcher(
			'show_sold_label',
			array(
				'label'   => esc_html__( 'Show Sold label', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 'yes',
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_content_controls_section( 'Action buttons', esc_html__( 'Actions', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_switcher(
			'show_print',
			array(
				'label'   => esc_html__( 'Print', 'motors-car-dealership-classified-listings-pro' ),
				'default' => '',
			)
		);

		$this->stm_ew_add_switcher(
			'show_compare',
			array(
				'label'   => esc_html__( 'Compare', 'motors-car-dealership-classified-listings-pro' ),
				'default' => '',
			)
		);

		$this->stm_ew_add_switcher(
			'show_share',
			array(
				'label'   => esc_html__( 'Share', 'motors-car-dealership-classified-listings-pro' ),
				'default' => '',
			)
		);

		$this->stm_ew_add_switcher(
			'show_featured',
			array(
				'label'   => esc_html__( 'Favorite', 'motors-car-dealership-classified-listings-pro' ),
				'default' => '',
			)
		);

		$this->stm_ew_add_switcher(
			'show_test_drive',
			array(
				'label'   => esc_html__( 'Test Drive', 'motors-car-dealership-classified-listings-pro' ),
				'default' => '',
			)
		);

		$this->stm_ew_add_switcher(
			'show_pdf',
			array(
				'label'   => esc_html__( 'PDF', 'motors-car-dealership-classified-listings-pro' ),
				'default' => '',
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'style', esc_html__( 'Style', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_heading(
			'featured_heading',
			array(
				'label' => esc_html__( 'Featured listing label', 'motors-car-dealership-classified-listings-pro' ),
			),
		);

		$this->stm_ew_add_group_typography(
			'featured_label_typography',
			array(
				'label'          => esc_html__( 'Label typography', 'motors-car-dealership-classified-listings-pro' ),
				'exclude'        => array(
					'line_height',
					'text_transform',
					'text_decoration',
					'word_spacing',
				),
				'fields_options' => array(
					'font_size' => array(
						'size_units' => array(
							'px',
							'em',
						),
						'default'    => array(
							'unit' => 'px',
							'size' => 12,
						),
					),
				),
				'selector' => '{{WRAPPER}} .stm-gallery-listing-info .special-label-inline',
			),
		);

		$this->stm_ew_add_icons(
			'featured_icon',
			array(
				'label'            => esc_html__( 'Icon', 'motors-car-dealership-classified-listings-pro' ),
				'skin'             => 'inline',
				'fa4compatibility' => 'icon',
				'default'          => array(
					'value'   => 'fas fa-crown',
					'library' => 'fa-solid',
				),
			)
		);

		$this->stm_ew_add_slider(
			'featured_icon_size',
			array(
				'label'      => __( 'Icon Size', 'motors-car-dealership-classified-listings-pro' ),
				'size_units' => array(
					'px',
				),
				'range'      => array(
					'px' => array(
						'min'  => 5,
						'max'  => 30,
						'step' => 1,
					),
				),
				'default'    => array(
					'size' => 12,
					'unit' => 'px',
				),
				'selectors'  => array(
					'{{WRAPPER}} .stm-gallery-listing-info .special-label-inline i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .stm-gallery-listing-info .special-label-inline svg' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'featured_color',
			array(
				'label'    => __( 'Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors'  => array(
					'{{WRAPPER}} .stm-gallery-listing-info .special-label-inline' => 'color: {{VALUE}};',
				),
			),
		);

		$this->stm_end_control_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Helper::stm_ew_load_template( 'elementor/widgets/single-listing/gallery-mosaic', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {
	}
}
