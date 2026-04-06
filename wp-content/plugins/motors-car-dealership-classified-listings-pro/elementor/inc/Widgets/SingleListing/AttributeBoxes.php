<?php

namespace Motors_Elementor_Widgets\Widgets\SingleListing;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\HeadingControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\Select2Control;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\IconsControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\SliderControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\GroupBorderControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\DimensionsControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\GroupTypographyControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class AttributeBoxes extends WidgetBase {

	use HeadingControl;
	use Select2Control;
	use SliderControl;
	use GroupTypographyControl;
	use GroupBorderControl;
	use DimensionsControl;
	use ColorControl;
	use IconsControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_admin_register_ss( $this->get_admin_name(), self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery' ) );
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY_SINGLE );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-single-listing-attribute-boxes';
	}

	public function get_title() {
		return esc_html__( 'Attribute Boxes', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-grid-view';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'attr_boxes_content', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		if ( function_exists( 'stm_is_multilisting' ) && stm_is_multilisting() ) {

			$this->stm_ew_add_heading(
				'listing_type_heading',
				array(
					'label'     => esc_html__( 'Default Listing type', 'motors-car-dealership-classified-listings-pro' ),
					'separator' => 'before',
				)
			);

		}

		$this->stm_ew_add_select_2(
			'attr_boxes_taxonomies',
			array(
				'label'       => __( 'Categories', 'motors-car-dealership-classified-listings-pro' ),
				'description' => __( 'Enter slug of listing category', 'motors-car-dealership-classified-listings-pro' ),
				'options'     => $this->motors_get_listing_taxonomies(),
				'multiple'    => true,
			)
		);

		$this->stm_ew_add_icons(
			'attr_boxes_default_icon',
			array(
				'label'            => esc_html__( 'Default Icon', 'motors-car-dealership-classified-listings-pro' ),
				'description'      => __( 'Displays when selected category has no icon', 'motors-car-dealership-classified-listings-pro' ),
				'skin'             => 'inline',
				'fa4compatibility' => 'icon',
				'default'          => array(
					'value' => 'fas fa-car',
				),
			),
		);

		if ( function_exists( 'stm_is_multilisting' ) && stm_is_multilisting() ) {

			$listing_types = Helper::stm_ew_get_multilisting_types();

			if ( $listing_types ) {
				foreach ( $listing_types as $slug => $typename ) {
					if ( apply_filters( 'stm_listings_post_type', 'listings' ) !== $slug ) {

						$this->stm_ew_add_heading(
							'listing_type_' . $slug . '_heading',
							array(
								'label'     => esc_html( $typename ),
								'separator' => 'before',
							)
						);

						$this->stm_ew_add_select_2(
							'attr_boxes_taxonomies_' . $slug,
							array(
								'label'       => __( 'Categories', 'motors-car-dealership-classified-listings-pro' ),
								'description' => __( 'Enter slug of listing category', 'motors-car-dealership-classified-listings-pro' ),
								'options'     => Helper::stm_ew_multi_listing_search_filter_fields( $slug ),
								'multiple'    => true,
							)
						);

						$this->stm_ew_add_icons(
							'attr_boxes_default_icon_' . $slug,
							array(
								'label'            => esc_html__( 'Default Icon', 'motors-car-dealership-classified-listings-pro' ),
								'description'      => __( 'Displays when selected category has no icon', 'motors-car-dealership-classified-listings-pro' ),
								'skin'             => 'inline',
								'fa4compatibility' => 'icon',
								'default'          => array(
									'value' => 'fas fa-box',
								),
							),
						);

					}
				}
			}
		}

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'section_styles', esc_html__( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_slider(
			'attr_boxes_items_gap',
			array(
				'label'      => esc_html__( 'Items gap', 'motors-car-dealership-classified-listings-pro' ),
				'size_units' => array(
					'px',
				),
				'range'      => array(
					'px'      => array(
						'min'  => 0,
						'max'  => 40,
						'step' => 1,
					),
					'default' => array(
						'unit' => 'px',
						'size' => 20,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .single-listing-attribute-boxes' => 'gap: {{SIZE}}{{UNIT}};',
				),
			),
		);

		$this->stm_ew_add_heading(
			'attr_boxes_icon_heading',
			array(
				'label' => __( 'Icon', 'stm-elementor-widgets' ),
			),
		);

		$this->stm_ew_add_slider(
			'attr_boxes_icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'motors-car-dealership-classified-listings-pro' ),
				'size_units' => array(
					'px',
				),
				'range'      => array(
					'px' => array(
						'min'  => 5,
						'max'  => 45,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 25,
				),
				'selectors'  => array(
					'{{WRAPPER}} .single-listing-attribute-boxes .item .icon' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			),
		);

		$this->stm_ew_add_color(
			'attr_boxes_icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-listing-attribute-boxes .item .icon' => 'color: {{VALUE}};',
				),
			),
		);

		$this->stm_ew_add_heading(
			'attr_boxes_heading_heading',
			array(
				'label' => __( 'Heading', 'stm-elementor-widgets' ),
			),
		);

		$this->stm_ew_add_color(
			'attr_boxes_heading_color',
			array(
				'label'     => esc_html__( 'Heading color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-listing-attribute-boxes .item .label-text' => 'color: {{VALUE}};',
				),
			),
		);

		$this->stm_ew_add_group_typography(
			'attr_boxes_heading_typography',
			array(
				'label'    => esc_html__( 'Heading typography', 'motors-car-dealership-classified-listings-pro' ),
				'exclude'  => array(
					'font_style',
					'text_decoration',
					'word_spacing',
				),
				'selector' => '{{WRAPPER}} .single-listing-attribute-boxes .item .label-text',
			),
		);

		$this->stm_ew_add_dimensions(
			'attr_boxes_heading_margin',
			array(
				'label'     => esc_html__( 'Heading margin', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => array(
					'top'      => '0',
					'right'    => '0',
					'bottom'   => '0',
					'left'     => '0',
				),
				'selectors' => array(
					'{{WRAPPER}} .single-listing-attribute-boxes .item .label-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			),
		);

		$this->stm_ew_add_heading(
			'attr_boxes_value_heading',
			array(
				'label' => __( 'Value', 'stm-elementor-widgets' ),
			),
		);

		$this->stm_ew_add_color(
			'attr_boxes_value_color',
			array(
				'label'     => esc_html__( 'Value color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-listing-attribute-boxes .item .value-text' => 'color: {{VALUE}};',
				),
			),
		);

		$this->stm_ew_add_group_typography(
			'attr_boxes_value_typography',
			array(
				'label'    => esc_html__( 'Value typography', 'motors-car-dealership-classified-listings-pro' ),
				'exclude'  => array(
					'font_style',
					'text_decoration',
					'word_spacing',
				),
				'selector' => '{{WRAPPER}} .single-listing-attribute-boxes .item .value-text',
			),
		);

		$this->stm_ew_add_heading(
			'attr_boxes_item_heading',
			array(
				'label' => __( 'Item Box', 'stm-elementor-widgets' ),
			),
		);

		$this->stm_ew_add_dimensions(
			'attr_boxes_item_padding',
			array(
				'label'     => esc_html__( 'Item Box padding', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => array(
					'top'      => '10',
					'right'    => '10',
					'bottom'   => '10',
					'left'     => '10',
				),
				'selectors' => array(
					'{{WRAPPER}} .single-listing-attribute-boxes .item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			),
		);

		$this->stm_ew_add_dimensions(
			'attr_boxes_item_border_radius',
			array(
				'label'     => __( 'Item Box border radius', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => array(
					'top'      => '10',
					'right'    => '10',
					'bottom'   => '10',
					'left'     => '10',
					'isLinked' => true,
				),
				'selectors' => array(
					'{{WRAPPER}} .single-listing-attribute-boxes .item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'attr_boxes_item_background',
			array(
				'label'     => esc_html__( 'Item Box background', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-listing-attribute-boxes .item' => 'background-color: {{VALUE}};',
				),
			),
		);

		$this->stm_end_control_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		Helper::stm_ew_load_template( 'elementor/widgets/single-listing/attribute-boxes', STM_LISTINGS_PRO_PATH, $settings );
	}

	private function motors_get_listing_taxonomies() {
		$filters = stm_listings_attributes(
			array(
				'key_by' => 'slug',
			)
		);

		$filter_fields = array();

		foreach ( $filters as $filter ) {
			$filter_fields[ $filter['slug'] ] = $filter['slug'];
		}

		return $filter_fields;
	}

}
