<?php

namespace Motors_Elementor_Widgets\Widgets;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\TextControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SelectControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SwitcherControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\Select2Control;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\IconsControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\NumberControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\SliderControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class ListingsGrid extends WidgetBase {

	use ColorControl;
	use TextControl;
	use SelectControl;
	use SwitcherControl;
	use Select2Control;
	use IconsControl;
	use NumberControl;
	use SliderControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery' ) );
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-listings-grid';
	}

	public function get_title() {
		return esc_html__( 'Listings Grid', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-grid-view';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'section_content', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_text(
			'grid_title',
			array(
				'label'       => __( 'Title', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => __( 'Grid title', 'motors-car-dealership-classified-listings-pro' ),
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

		do_action(
			'mvl_add_listings_grid_skins_elementor_control',
			$this,
			array(
				'id'      => 'view_style',
				'options' => apply_filters(
					'mvl_add_listings_grid_skins_to_elementor_control_options',
					array(
						'style_1' => __( 'Old Style 1', 'motors-car-dealership-classified-listings-pro' ),
						'style_2' => __( 'Old Style 2', 'motors-car-dealership-classified-listings-pro' ),
						'style_3' => __( 'Old Style 3', 'motors-car-dealership-classified-listings-pro' ),
					)
				),
				'default' => 'style_1',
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
				'condition' => array( 'view_style' => array( 'style_1', 'style_2', 'style_3' ) ),
			)
		);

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
					'{{WRAPPER}} .stm-elementor_listings_grid .all-listings i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .stm-elementor_listings_grid .all-listings svg' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'slc_title_color',
			array(
				'label'     => __( 'Title Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_grid .title' => 'color: {{VALUE}}',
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
					'{{WRAPPER}} .stm-elementor_listings_grid a.all-listings > span' => 'color: {{VALUE}}',
				),
			)
		);

		$this->stm_ew_add_color(
			'all_listings_link_icon_color',
			array(
				'label'     => __( 'Redirect Link Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_grid a.all-listings > i' => 'color: {{VALUE}};',
					'{{WRAPPER}} .stm-elementor_listings_grid a.all-listings > svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_meta_bg',
			array(
				'label'     => __( 'Listing Meta Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_grid .listing-car-item-meta' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_meta_line',
			array(
				'label'     => __( 'Listing Meta Line Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_grid .listing-car-item-meta .car-meta-top' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_price_bg',
			array(
				'label'     => __( 'Listing Price Background Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_grid .price, {{WRAPPER}} .stm-elementor_listings_grid .price:before' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_normal_price_text',
			array(
				'label'     => __( 'Listing Normal Price Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_grid .price .sale-price, {{WRAPPER}} .stm-elementor_listings_grid .price .normal-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_regular_price_text',
			array(
				'label'     => __( 'Listing Regular Price Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_grid .price.discounted-price .regular-price' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_listing_title',
			array(
				'label'     => __( 'Listing Title Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_grid .car-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_title_label',
			array(
				'label'     => __( 'Listing Title Label Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_grid .listing-car-item-meta .car-subtitle' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_categorie_icons',
			array(
				'label'     => __( 'Listing Category Icons Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_grid .listing-car-item-meta .car-meta-bottom i' => 'color: {{VALUE}};',
					'{{WRAPPER}} .stm-elementor_listings_grid .listing-car-item-meta .car-meta-bottom svg' => 'fill: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'listing_categorie_name',
			array(
				'label'     => __( 'Listing Category Name Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-elementor_listings_grid .listing-car-item-meta .car-meta-bottom li > span' => 'color: {{VALUE}};',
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
					'{{WRAPPER}} .stm-elementor_listings_grid .listing-car-item .image img'                        => 'height: {{SIZE}}{{UNIT}}',
					'{{WRAPPER}} .stm-elementor_listings_grid .interactive-hoverable'                              => 'min-height: {{SIZE}}{{UNIT}}',
					'{{WRAPPER}} .stm-elementor_listings_grid .listing-car-item .image .interactive-hoverable img' => 'height: 100%',
				),
			)
		);

		$this->stm_end_control_section();

		do_action( 'mvl_add_listings_grid_styles_elementor_section', $this, array( 'condition' => array( 'view_style!' => array( 'style_1', 'style_2', 'style_3' ) ) ) );
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( ! isset( $settings['view_style'] ) ) {
			$settings['view_style']              = 'style_1';
			$settings['listings_grid_view_skin'] = 'default';
		} else {
			if ( is_mvl_pro() && ! in_array( $settings['view_style'], array( 'style_1', 'style_2', 'style_3' ), true ) ) {
				$settings['view_style']              = $settings['view_style'];
				$settings['listings_grid_view_skin'] = $settings['view_style'];
			} else {
				$settings['listings_grid_view_skin'] = 'default';
			}
		}

		Helper::stm_ew_load_template( 'elementor/widgets/listings-grid', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {}
}
