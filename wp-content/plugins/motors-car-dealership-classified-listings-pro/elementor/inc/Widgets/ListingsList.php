<?php

namespace Motors_Elementor_Widgets\Widgets;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\HeadingControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\TextControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SelectControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SwitcherControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\Select2Control;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\IconsControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\NumberControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\SliderControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class ListingsList extends WidgetBase {

	use ColorControl;
	use TextControl;
	use SelectControl;
	use SwitcherControl;
	use Select2Control;
	use IconsControl;
	use NumberControl;
	use SliderControl;
	use HeadingControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery' ) );
	}
	public function get_script_depends() {

		return array(
			$this->get_name(),
			'addtoany-core',
		);
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-listings-list';
	}

	public function get_title() {
		return esc_html__( 'Listings List', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-grid-view';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'section_content', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		do_action( 'mvl_add_listings_list_skins_elementor_control', $this );

		$this->stm_ew_add_select_2(
			'listing_types',
			array(
				'label'    => __( 'Listing Types', 'motors-car-dealership-classified-listings-pro' ),
				'default'  => 'listings',
				'multiple' => true,
				'options'  => Helper::stm_ew_get_multilisting_types( true ),
			)
		);

		$this->stm_ew_add_number(
			'listings_number',
			array(
				'label'       => __( 'Overall Number of Listings', 'motors-car-dealership-classified-listings-pro' ),
				'min'         => 1,
				'step'        => 1,
				'default'     => 9,
				'description' => __( 'Leave empty or input "-1" to show infinite number of listings', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'only_featured',
			array(
				'label' => __( 'Only Featured Listings', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'include_sold',
			array(
				'label' => __( 'Include Sold Listings', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'enable_pagination',
			array(
				'label' => __( 'Enable pagination', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_select(
			'grid_thumb_img_size',
			array(
				'label'   => __( 'Image size', 'motors-car-dealership-classified-listings-pro' ),
				'options' => Helper::stm_ew_get_image_sizes( true, true, true ),
			),
		);

		$this->stm_end_control_section();

		$this->start_controls_section(
			'section_styles',
			array(
				'label'     => __( 'Styles', 'motors-car-dealership-classified-listings-pro' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'listings_list_view_skin' => array( 'default' ) ),
			)
		);

		$this->stm_ew_add_slider(
			'grid_thumb_height',
			array(
				'label'      => __( 'Image Height', 'motors-car-dealership-classified-listings-pro' ),
				'size_units' => array(
					'px',
				),
				'range'      => array(
					'px' => array(
						'min'  => 100,
						'max'  => 300,
						'step' => 1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .listing-cars-list .listing-list-loop .image'                        => 'min-height: {{SIZE}}{{UNIT}};max-height: 100%;',
					'{{WRAPPER}} .listing-cars-list .listing-list-loop .image .interactive-hoverable' => 'height: {{SIZE}}{{UNIT}};min-height: {{SIZE}}{{UNIT}} !important',
					'{{WRAPPER}} .listing-cars-list .listing-list-loop .image img'                    => 'width: 100%;min-height: 100%;object-fit: cover;',
				),
			)
		);

		$this->stm_ew_add_heading(
			'isr_pagination_styles',
			array(
				'label'     => __( 'Pagination', 'motors-car-dealership-classified-listings-pro' ),
				'separator' => 'before',
				'condition' => array(
					'enable_pagination' => 'yes',
				),
			)
		);

		$this->stm_start_ctrl_tabs( 'pagination_style' );

		$this->stm_start_ctrl_tab(
			'pagination_normal',
			array(
				'label'     => __( 'Normal', 'motors-car-dealership-classified-listings-pro' ),
				'condition' => array(
					'enable_pagination' => 'yes',
				),
			)
		);

		$this->stm_ew_add_color(
			'isr_pagination_item_bg',
			array(
				'label'     => __( 'Background', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_list .stm-blog-pagination ul.page-numbers li > a' => 'background-color: {{VALUE}};',
				),
				'condition' => array(
					'enable_pagination' => 'yes',
				),
			)
		);

		$this->stm_end_ctrl_tab();

		$this->stm_start_ctrl_tab(
			'pagination_active',
			array(
				'label'     => __( 'Active', 'motors-car-dealership-classified-listings-pro' ),
				'condition' => array(
					'enable_pagination' => 'yes',
				),
			)
		);

		$this->stm_ew_add_color(
			'isr_pagination_active_item_bg',
			array(
				'label'     => __( 'Background', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_list .stm-blog-pagination ul.page-numbers li .current' => 'background-color: {{VALUE}};',
				),
				'condition' => array(
					'enable_pagination' => 'yes',
				),
			)
		);

		$this->stm_end_ctrl_tab();

		$this->stm_end_control_section();

		do_action( 'mvl_add_listings_list_styles_elementor_section', $this );
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		Helper::stm_ew_load_template( 'elementor/widgets/listings-list', STM_LISTINGS_PRO_PATH, apply_filters( 'mvl_add_listings_skins_to_elementor_display_settings', $settings, 'list' ) );
	}

	protected function content_template() {}
}
