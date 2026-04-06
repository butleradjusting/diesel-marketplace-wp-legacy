<?php

namespace Motors_Elementor_Widgets\Widgets;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\TextControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\NumberControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SelectControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\Select2Control;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SwitcherControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\IconsControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\SliderControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\DimensionsControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class ListingsCarousel extends WidgetBase {

	use ColorControl;
	use TextControl;
	use NumberControl;
	use SelectControl;
	use Select2Control;
	use SwitcherControl;
	use IconsControl;
	use SliderControl;
	use DimensionsControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery' ) );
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
		$widget_styles[] = self::get_name() . '-rtl';
		$widget_styles[] = 'swiper';

		return $widget_styles;
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-listings-carousel';
	}

	public function get_title() {
		return esc_html__( 'Listings Carousel', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-listings-carousel';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'section_content', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_text(
			'carousel_title',
			array(
				'label'       => __( 'Title', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => __( 'Carousel title', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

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
			'show_all_link',
			array(
				'label' => __( 'Redirect Link to Search Results', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_icons(
			'link_icon',
			array(
				'label'            => __( 'Link Icon', 'motors-car-dealership-classified-listings-pro' ),
				'skin'             => 'inline',
				'fa4compatibility' => 'icon',
				'condition'        => array( 'show_all_link' => 'yes' ),
			)
		);

		$this->stm_ew_add_text(
			'link_text',
			array(
				'label'       => __( 'Search Results Link Label', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => __( 'Link label', 'motors-car-dealership-classified-listings-pro' ),
				'default'     => __( 'View all', 'motors-car-dealership-classified-listings-pro' ),
				'condition'   => array( 'show_all_link' => 'yes' ),
			)
		);

		$this->stm_ew_add_text(
			'search_results_link',
			array(
				'label'       => __( 'Search Results Link', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => __( 'Link URL', 'motors-car-dealership-classified-listings-pro' ),
				'condition'   => array( 'show_all_link' => 'yes' ),
			)
		);

		$this->stm_ew_add_select(
			'grid_thumb_img_size',
			array(
				'label'   => __( 'Image size', 'motors-car-dealership-classified-listings-pro' ),
				'options' => Helper::stm_ew_get_image_sizes( true, true, true ),
			),
		);

		$this->stm_ew_add_number(
			'items_per_view',
			array(
				'label'   => __( 'Listings Per View', 'motors-car-dealership-classified-listings-pro' ),
				'min'     => 3,
				'max'     => 4,
				'step'    => 1,
				'default' => 3,
			)
		);

		$this->stm_ew_add_number(
			'slides_per_transition',
			array(
				'label'       => __( 'Slides Per Transition', 'motors-car-dealership-classified-listings-pro' ),
				'min'         => 1,
				'step'        => 1,
				'default'     => 1,
				'description' => __( 'Set numbers of slides to define and enable group sliding', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'click_drag',
			array(
				'label'       => __( 'Click & Drag', 'motors-car-dealership-classified-listings-pro' ),
				'description' => __( 'Accept mouse events like touch events (click and drag to change slides)', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'autoplay',
			array(
				'label' => __( 'Autoplay', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'loop',
			array(
				'label'     => __( 'Infinite Loop', 'motors-car-dealership-classified-listings-pro' ),
				'condition' => array( 'autoplay' => 'yes' ),
			)
		);

		$this->stm_ew_add_number(
			'transition_speed',
			array(
				'label'       => __( 'Transition Speed', 'motors-car-dealership-classified-listings-pro' ),
				'min'         => 100,
				'step'        => 100,
				'default'     => 300,
				'condition'   => array( 'autoplay' => 'yes' ),
				'description' => __( 'Duration of transition between slides (in ms)', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_number(
			'delay',
			array(
				'label'       => __( 'Slide Duration', 'motors-car-dealership-classified-listings-pro' ),
				'min'         => 100,
				'step'        => 100,
				'default'     => 3000,
				'condition'   => array( 'autoplay' => 'yes' ),
				'description' => __( 'Delay between transitions (in ms)', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'pause',
			array(
				'label'       => __( 'Pause on Mouseover', 'motors-car-dealership-classified-listings-pro' ),
				'condition'   => array( 'autoplay' => 'yes' ),
				'description' => __( 'When enabled autoplay will be paused on mouse enter over carousel container', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'reverse',
			array(
				'label'       => __( 'Reverse Direction', 'motors-car-dealership-classified-listings-pro' ),
				'condition'   => array( 'autoplay' => 'yes' ),
				'description' => __( 'Enables autoplay in reverse direction', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'pagination',
			array(
				'label' => __( 'Pagination', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'navigation',
			array(
				'label' => __( 'Navigation', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		do_action(
			'mvl_add_listings_grid_skins_elementor_control',
			$this,
			array(
				'label'   => __( 'View Style', 'motors-car-dealership-classified-listings-pro' ),
				'id'      => 'view_style',
				'options' => apply_filters(
					'mvl_add_listings_grid_skins_to_elementor_control_options',
					array(
						'style_1' => __( 'Old Style 1', 'motors-car-dealership-classified-listings-pro' ),
						'style_2' => __( 'Old Style 2', 'motors-car-dealership-classified-listings-pro' ),
					)
				),
				'default' => 'style_1',
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'section_styles', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_slider(
			'svg_width',
			array(
				'label'      => __( 'Link Icon Size', 'motors-car-dealership-classified-listings-pro' ),
				'size_units' => array(
					'px',
				),
				'range'      => array(
					'px' => array(
						'min'  => 8,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 27,
				),
				'selectors'  => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .all-listings i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .stm-elementor_listings_carousel .all-listings svg' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'slc_title_color',
			array(
				'label'     => __( 'Title Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .title' => 'color: {{VALUE}}',
				),
			)
		);

		$this->stm_ew_add_color(
			'slc_title_line_color',
			array(
				'label'     => __( 'Title Line Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .colored-separator div' => 'background-color: {{VALUE}}',
				),
			)
		);

		$this->stm_ew_add_color(
			'all_listings_link_text_color',
			array(
				'label'     => __( 'Redirect Link Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel a.all-listings > span' => 'color: {{VALUE}}',
				),
			)
		);

		$this->stm_ew_add_color(
			'all_listings_link_icon_color',
			array(
				'label'     => __( 'Redirect Link Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel a.all-listings > i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .stm-elementor_listings_carousel a.all-listings > svg' => 'fill: {{VALUE}}',
				),
			)
		);

		$this->stm_end_control_section();

		$this->start_controls_section(
			'section_style_card',
			array(
				'label'     => __( 'Listing Card', 'motors-car-dealership-classified-listings-pro' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'view_style' => array( 'style_1', 'style_2' ) ),
			)
		);

		$this->stm_ew_add_color(
			'listing_listing_title',
			array(
				'label'     => __( 'Title Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .car-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_title_label',
			array(
				'label'     => __( 'Title Label Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .listing-car-item-meta .car-subtitle' => 'color: {{VALUE}};',
				),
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
					'{{WRAPPER}} .stm-elementor_listings_carousel .image img'                        => 'height: {{SIZE}}{{UNIT}}; max-height: 100%;',
					'{{WRAPPER}} .stm-elementor_listings_carousel .image .interactive-hoverable'     => 'min-height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .stm-elementor_listings_carousel .image .interactive-hoverable img' => 'height: 100%;',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_price_bg',
			array(
				'label'     => __( 'Price Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .swiper-slide .price, {{WRAPPER}} .stm-elementor_listings_carousel .swiper-slide .price:before' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_dimensions(
			'listing_price_box_padding',
			array(
				'label'       => __( 'Price Box Padding', 'motors-car-dealership-classified-listings-pro' ),
				'label_block' => true,
				'default'     => array(
					'top'    => '',
					'right'  => '',
					'bottom' => '',
					'left'   => '',
				),
				'selectors'   => array(
					'{{WRAPPER}} .listing-car-items .listing-car-item .price' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			),
		);

		$this->stm_ew_add_color(
			'listing_normal_price_text',
			array(
				'label'     => __( 'Normal Price Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .swiper-slide .price .sale-price, {{WRAPPER}} .stm-elementor_listings_carousel .swiper-slide .price .normal-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_regular_price_text',
			array(
				'label'     => __( 'Regular Price Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .swiper-slide .price.discounted-price .regular-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_meta_bg',
			array(
				'label'     => __( 'Meta Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .listing-car-item-meta' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_meta_line',
			array(
				'label'     => __( 'Meta Line Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .listing-car-item-meta .car-meta-top' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_dimensions(
			'listing_meta_box_padding',
			array(
				'label'       => __( 'Meta Box Padding', 'motors-car-dealership-classified-listings-pro' ),
				'label_block' => true,
				'default'     => array(
					'top'    => '',
					'right'  => '',
					'bottom' => '',
					'left'   => '',
				),
				'selectors'   => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .listing-car-items .listing-car-item .listing-car-item-meta' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			),
		);

		$this->stm_ew_add_dimensions(
			'listing_meta_item_margin',
			array(
				'label'       => __( 'Category Margins', 'motors-car-dealership-classified-listings-pro' ),
				'label_block' => true,
				'default'     => array(
					'top'    => '',
					'right'  => '',
					'bottom' => '',
					'left'   => '',
				),
				'selectors'   => array(
					'{{WRAPPER}} .listing-car-items .listing-car-item .listing-car-item-meta .car-meta-bottom ul li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			),
		);

		$this->stm_ew_add_color(
			'listing_categorie_icons',
			array(
				'label'     => __( 'Category Icons Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .listing-car-item-meta .car-meta-bottom i' => 'color: {{VALUE}};',
					'{{WRAPPER}} .stm-elementor_listings_carousel .listing-car-item-meta .car-meta-bottom svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_select(
			'listing_meta_icon_position',
			array(
				'label'   => __( 'Category Icons Position', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 'left',
				'options' => array(
					'left'  => __( 'Left', 'motors-car-dealership-classified-listings-pro' ),
					'right' => __( 'Right', 'motors-car-dealership-classified-listings-pro' ),
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_categorie_name',
			array(
				'label'     => __( 'Category Name Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .listing-car-item-meta .car-meta-bottom li > span' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_slider(
			'listing_meta_label_font',
			array(
				'label'      => __( 'Category Name Font Size', 'motors-car-dealership-classified-listings-pro' ),
				'size_units' => array(
					'px',
				),
				'range'      => array(
					'px' => array(
						'min'  => 5,
						'max'  => 40,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 14,
				),
				'selectors'  => array(
					'{{WRAPPER}} .listing-car-items .listing-car-item .listing-car-item-meta .car-meta-bottom ul li span' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'section_styles_nav', __( 'Navigation', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_color(
			'slc_navigation_color',
			array(
				'label'     => __( 'Navigation Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .stm-swiper-controls .stm-swiper-next,
					{{WRAPPER}} .stm-elementor_listings_carousel .stm-swiper-controls .stm-swiper-prev' => 'color: {{VALUE}}',
				),
			)
		);

		$this->stm_ew_add_color(
			'slc_navigation_hover_color',
			array(
				'label'     => __( 'Navigation Hover Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .stm-swiper-controls .stm-swiper-next:hover,
					{{WRAPPER}} .stm-elementor_listings_carousel .stm-swiper-controls .stm-swiper-prev:hover' => 'color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'slc_pagination_color',
			array(
				'label'     => __( 'Pagination Bullets Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .stm-swiper-controls .swiper-pagination-bullet:not(.swiper-pagination-bullet-active)' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'slc_pagination_active_color',
			array(
				'label'     => __( 'Pagination Active Bullet Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_carousel .stm-swiper-controls .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->stm_end_control_section();

		do_action(
			'mvl_add_listings_grid_styles_elementor_section',
			$this,
			array(
				'condition' => array(
					'view_style!' => array( 'style_1', 'style_2' ),
				),
			),
		);

	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( ! isset( $settings['view_style'] ) ) {
			$settings['view_style']              = 'style_1';
			$settings['listings_grid_view_skin'] = 'default';
		} else {
			if ( is_mvl_pro() && ! in_array( $settings['view_style'], array( 'style_1', 'style_2' ), true ) ) {
				$settings['view_style']              = $settings['view_style'];
				$settings['listings_grid_view_skin'] = $settings['view_style'];
			} else {
				$settings['listings_grid_view_skin'] = 'default';
			}
		}

		Helper::stm_ew_load_template( 'elementor/widgets/listings-carousel', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {}
}
