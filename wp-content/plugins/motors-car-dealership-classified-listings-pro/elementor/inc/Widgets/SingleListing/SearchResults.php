<?php


namespace Motors_Elementor_Widgets\Widgets\SingleListing;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\HeadingControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\NumberControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SwitcherControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SelectControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\SliderControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;
use Elementor\Group_Control_Typography;

class SearchResults extends WidgetBase {
	use HeadingControl;
	use ColorControl;
	use NumberControl;
	use SwitcherControl;
	use SelectControl;
	use SliderControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_admin_register_ss( $this->get_admin_name(), self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery', 'swiper', 'elementor-frontend' ) );
		if ( is_rtl() ) {
			$this->stm_ew_enqueue( self::get_name() . '-rtl', STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		}
	}

	public function get_script_depends(): array {
		$depends   = parent::get_script_depends();
		$depends[] = 'swiper';
		return $depends;
	}

	public function get_style_depends(): array {
		$widget_styles   = parent::get_style_depends();
		$widget_styles[] = 'swiper';
		$widget_styles[] = self::get_name() . '-rtl';

		return $widget_styles;
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY_SINGLE );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-single-listing-search-results';
	}

	public function get_title() {
		return esc_html__( 'Search results carousel', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-listings-carousel';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'section_content', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		do_action( 'mvl_add_listings_grid_skins_elementor_control', $this );

		$this->stm_ew_add_switcher(
			'click_drag',
			array(
				'label'       => __( 'Click & Drag', 'motors-car-dealership-classified-listings-pro' ),
				'description' => __( 'Accept mouse events like touch events (click and drag to change slides)', 'motors-car-dealership-classified-listings-pro' ),
				'default'     => 'yes',
			)
		);

		$this->stm_ew_add_number(
			'transition_speed',
			array(
				'label'       => __( 'Animation Speed', 'motors-car-dealership-classified-listings-pro' ),
				'min'         => 100,
				'step'        => 100,
				'default'     => 500,
				'description' => __( 'Speed of slide animation in milliseconds', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_select(
			'desktop_items_count',
			array(
				'label'       => __( 'Number of Items on Desktop', 'motors-car-dealership-classified-listings-pro' ),
				'description' => __( 'Minimum width: 1024px.', 'motors-car-dealership-classified-listings-pro' ),
				'options'     => array(
					'1' => __( '1 item', 'motors-car-dealership-classified-listings-pro' ),
					'2' => __( '2 items', 'motors-car-dealership-classified-listings-pro' ),
					'3' => __( '3 items', 'motors-car-dealership-classified-listings-pro' ),
					'4' => __( '4 items', 'motors-car-dealership-classified-listings-pro' ),
					'5' => __( '5 items', 'motors-car-dealership-classified-listings-pro' ),
					'6' => __( '6 items', 'motors-car-dealership-classified-listings-pro' ),
				),
				'default'     => '4',
				'label_block' => true,
			)
		);

		$this->stm_ew_add_select(
			'tablet_items_count',
			array(
				'label'       => __( 'Number of Items on Tablet', 'motors-car-dealership-classified-listings-pro' ),
				'description' => __( 'Minimum width: 768px.', 'motors-car-dealership-classified-listings-pro' ),
				'options'     => array(
					'1' => __( '1 item', 'motors-car-dealership-classified-listings-pro' ),
					'2' => __( '2 items', 'motors-car-dealership-classified-listings-pro' ),
					'3' => __( '3 items', 'motors-car-dealership-classified-listings-pro' ),
					'4' => __( '4 items', 'motors-car-dealership-classified-listings-pro' ),
					'5' => __( '5 items', 'motors-car-dealership-classified-listings-pro' ),
					'6' => __( '6 items', 'motors-car-dealership-classified-listings-pro' ),
				),
				'default'     => '3',
				'label_block' => true,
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
			'section_colors',
			array(
				'label'     => esc_html__( 'Colors', 'motors-car-dealership-classified-listings-pro' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array(
					'listings_grid_view_skin' => 'default',
				),
			)
		);

		$this->stm_ew_add_color(
			'top_line_color',
			array(
				'label'     => __( 'Top Line Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .motors-elementor-search-results-wrap' => 'box-shadow: 0 2px 5px rgba(0, 0, 0, 0.18), inset 0 4px 0 {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'active_listing_border',
			array(
				'label'     => __( 'Active Listing Border Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .motors-elementor-search-results-wrap .stm-template-front-loop.current .image:before' => 'border: 5px solid {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_price_bg',
			array(
				'label'     => __( 'Listing Price Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .motors-elementor-search-results-wrap .stm-template-front-loop .price, {{WRAPPER}} .motors-elementor-search-results-wrap .stm-template-front-loop .price:before' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_label_price_text',
			array(
				'label'     => __( 'Listing Price Label Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#fff',
				'selectors' => array(
					'{{WRAPPER}} .motors-elementor-search-results-wrap .stm-template-front-loop .price .label-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_normal_price_text',
			array(
				'label'     => __( 'Listing Normal Price Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#fff',
				'selectors' => array(
					'{{WRAPPER}} .motors-elementor-search-results-wrap .stm-template-front-loop .price .sale-price,
					{{WRAPPER}} .motors-elementor-search-results-wrap .stm-template-front-loop .price .normal-price,
					{{WRAPPER}} .motors-elementor-search-results-wrap .stm-template-front-loop .price .heading-font' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_regular_price_text',
			array(
				'label'     => __( 'Listing Regular Price Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#232628',
				'selectors' => array(
					'{{WRAPPER}} .motors-elementor-search-results-wrap .stm-template-front-loop .price.discounted-price .regular-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_title_text',
			array(
				'label'     => __( 'Listing Title Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#232628',
				'selectors' => array(
					'{{WRAPPER}} .motors-elementor-search-results-wrap .stm-template-front-loop .listing-car-item-meta .car-meta-top .car-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_slider(
			'grid_thumb_height',
			array(
				'label'      => __( 'Listing Image Height', 'motors-car-dealership-classified-listings-pro' ),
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
					'{{WRAPPER}} .motors-elementor-search-results-wrap .stm-isearch-results-carousel .swiper-slide .stm-template-front-loop .image img' => 'height: {{SIZE}}{{UNIT}}; max-height: 100%;',
				),
			)
		);

		$this->stm_ew_add_color(
			'inventory_link_color',
			array(
				'label'     => __( 'Inventory Link Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#232628',
				'selectors' => array(
					'{{WRAPPER}} .motors-elementor-search-results-wrap .navigation-controls .back-search-results h4' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'nav_buttons_bg',
			array(
				'label'     => __( 'Navigation Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#fff',
				'selectors' => array(
					'{{WRAPPER}} .motors-elementor-search-results-wrap .next-prev-controls > div' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'nav_buttons_icon',
			array(
				'label'     => __( 'Navigation Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#000',
				'selectors' => array(
					'{{WRAPPER}} .motors-elementor-search-results-wrap .next-prev-controls > div i' => 'color: {{VALUE}};',
					'{{WRAPPER}} .motors-elementor-search-results-wrap .next-prev-controls > div svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'nav_buttons_shadow',
			array(
				'label'     => __( 'Navigation Shadow Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .motors-elementor-search-results-wrap .navigation-controls .next-prev-controls .stm-isearch-next' => 'box-shadow: 0 2px 5px {{VALUE}};',
					'{{WRAPPER}} .motors-elementor-search-results-wrap .navigation-controls .next-prev-controls .stm-isearch-prev' => 'box-shadow: 0 2px 5px {{VALUE}};',
				),
			)
		);

		$this->stm_end_control_section();

		$this->start_controls_section(
			'section_styles',
			array(
				'label'     => esc_html__( 'Styles', 'motors-car-dealership-classified-listings-pro' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array(
					'listings_grid_view_skin' => 'default',
				),
			)
		);

		$this->add_control(
			'nav_buttons_border_radius',
			array(
				'label'     => __( 'Nav Border Radius', 'motors-car-dealership-classified-listings-pro' ),
				'type'      => \Elementor\Controls_Manager::DIMENSIONS,
				'selectors' => array(
					'{{WRAPPER}} .motors-elementor-search-results-wrap .navigation-controls .next-prev-controls .stm-isearch-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .motors-elementor-search-results-wrap .navigation-controls .next-prev-controls .stm-isearch-prev' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'listing_title_typography',
				'label'    => __( 'Listing Title Typography', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .car-listing-row .listing-car-item-meta .car-title',
			)
		);

		$this->stm_end_control_section();

		do_action( 'mvl_add_listings_grid_styles_elementor_section', $this );

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Helper::stm_ew_load_template( 'elementor/widgets/single-listing/search-results', STM_LISTINGS_PRO_PATH, apply_filters( 'mvl_add_listings_skins_to_elementor_display_settings', $settings, 'grid' ) );
	}

	protected function content_template() {}
}
