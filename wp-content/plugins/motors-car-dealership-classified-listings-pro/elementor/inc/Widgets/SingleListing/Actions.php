<?php

namespace Motors_Elementor_Widgets\Widgets\SingleListing;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\HeadingControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SelectControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\IconsControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SwitcherControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\TextControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\SliderControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class Actions extends WidgetBase {

	use SwitcherControl;
	use IconsControl;
	use TextControl;
	use ColorControl;
	use SliderControl;
	use SelectControl;
	use HeadingControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_admin_register_ss( $this->get_admin_name(), self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery' ) );
		if ( is_rtl() ) {
			$this->stm_ew_enqueue( self::get_name() . '-rtl', STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		}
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
		return MotorsElementorWidgets::STM_PREFIX . '-single-listing-actions';
	}

	public function get_title() {
		return esc_html__( 'Actions', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-tab-list';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'actions_content', esc_html__( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_select(
			'actions_style',
			array(
				'label'   => esc_html__( 'Style', 'motors-car-dealership-classified-listings-pro' ),
				'options' => array(
					'default'    => esc_html__( 'Default', 'motors-car-dealership-classified-listings-pro' ),
					'buttons'    => esc_html__( 'Buttons', 'motors-car-dealership-classified-listings-pro' ),
					'delimiters' => esc_html__( 'Links with delimiters', 'motors-car-dealership-classified-listings-pro' ),
				),
				'default' => 'default',
			),
		);

		$this->stm_ew_add_switcher(
			'show_added_date',
			array(
				'label' => esc_html__( 'Published Date', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'show_print_btn',
			array(
				'label' => esc_html__( 'Print Button', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'show_stock',
			array(
				'label' => esc_html__( 'Stock', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'show_calculator',
			array(
				'label' => esc_html__( 'Loan Calculator', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		if ( defined( 'STM_MOTORS_VIN_DECODERS_PATH' ) ) {
			$this->stm_ew_add_switcher(
				'show_vin',
				array(
					'label' => esc_html__( 'Show VIN', 'motors-car-dealership-classified-listings-pro' ),
				)
			);
		}

		$this->stm_ew_add_switcher(
			'show_test_drive',
			array(
				'label' => esc_html__( 'Test Drive Schedule', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'show_compare',
			array(
				'label' => esc_html__( 'Comparison', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'show_share',
			array(
				'label' => esc_html__( 'Sharing', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'show_pdf',
			array(
				'label' => esc_html__( 'PDF Brochure', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'section_styles', esc_html__( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_heading(
			'clickable_items_title',
			array(
				'label'     => esc_html__( 'Clickable items', 'motors-car-dealership-classified-listings-pro' ),
				'condition' => array(
					'actions_style' => array( 'buttons', 'delimiters' ),
				),
			),
		);

		$this->stm_start_ctrl_tabs( 'tabs_style' );

		$this->stm_start_ctrl_tab(
			'tabs_normal',
			array(
				'label'     => esc_html__( 'Normal', 'motors-car-dealership-classified-listings-pro' ),
				'condition' => array(
					'actions_style' => array( 'buttons', 'delimiters' ),
				),
			)
		);

		$this->stm_ew_add_color(
			'clickable_items_color',
			array(
				'label'     => esc_html__( 'Label color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-car-actions-buttons ul.list-unstyled li > a.actions-item' => 'color: {{VALUE}};',
				),
				'default'   => '#ffffff',
				'condition' => array(
					'actions_style' => 'buttons',
				),
			),
		);

		$this->stm_ew_add_color(
			'clickable_inline_items_color',
			array(
				'label'     => esc_html__( 'Text color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-car-actions-delimiters ul.list-unstyled li > a.actions-item' => 'color: {{VALUE}};',
				),
				'default'   => '#121e24',
				'condition' => array(
					'actions_style' => 'delimiters',
				),
			),
		);

		$this->stm_ew_add_color(
			'clickable_items_bg_color',
			array(
				'label'     => esc_html__( 'Background color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-car-actions-buttons ul.list-unstyled li > a.actions-item' => 'background-color: {{VALUE}};',
				),
				'condition' => array(
					'actions_style' => 'buttons',
				),
			),
		);

		$this->stm_end_ctrl_tab();

		$this->stm_start_ctrl_tab(
			'tabs_hover',
			array(
				'label'     => esc_html__( 'Hover', 'motors-car-dealership-classified-listings-pro' ),
				'condition' => array(
					'actions_style' => array( 'buttons', 'delimiters' ),
				),
			)
		);

		$this->stm_ew_add_color(
			'clickable_items_color_hover',
			array(
				'label'     => esc_html__( 'Label color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-car-actions-buttons ul.list-unstyled li > a.actions-item:hover' => 'color: {{VALUE}};',
				),
				'default'   => '#ffffff',
				'condition' => array(
					'actions_style' => 'buttons',
				),
			),
		);

		$this->stm_ew_add_color(
			'clickable_inline_items_color_hover',
			array(
				'label'     => esc_html__( 'Text color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-car-actions-delimiters ul.list-unstyled li > a.actions-item:hover' => 'color: {{VALUE}};',
				),
				'condition' => array(
					'actions_style' => 'delimiters',
				),
			),
		);

		$this->stm_ew_add_color(
			'clickable_items_bg_color_hover',
			array(
				'label'     => esc_html__( 'Background color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-car-actions-buttons ul.list-unstyled li > a.actions-item:hover' => 'background-color: {{VALUE}};',
				),
				'condition' => array(
					'actions_style' => 'buttons',
				),
			),
		);

		$this->stm_end_ctrl_tab();

		$this->stm_end_ctrl_tabs();

		$this->stm_ew_add_heading(
			'unclickable_items_title',
			array(
				'label'     => esc_html__( 'Unclickable items', 'motors-car-dealership-classified-listings-pro' ),
				'condition' => array(
					'actions_style' => array( 'buttons', 'delimiters' ),
				),
			),
		);

		$this->stm_ew_add_color(
			'unclickable_items_color',
			array(
				'label'     => esc_html__( 'Label color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-car-actions-buttons ul.list-unstyled li span.added_date_style_button' => 'color: {{VALUE}};',
					'{{WRAPPER}} .single-car-actions-buttons ul.list-unstyled li div.stock-num'                => 'color: {{VALUE}};',
				),
				'default'   => '#121e24',
				'condition' => array(
					'actions_style' => 'buttons',
				),
			),
		);

		$this->stm_ew_add_color(
			'unclickable_inline_items_color',
			array(
				'label'     => esc_html__( 'Text color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-car-actions-delimiters ul.list-unstyled li span.added_date_style_button' => 'color: {{VALUE}};',
					'{{WRAPPER}} .single-car-actions-delimiters ul.list-unstyled li div.stock-num'                => 'color: {{VALUE}};',
				),
				'default'   => '#ababab',
				'condition' => array(
					'actions_style' => 'delimiters',
				),
			),
		);

		$this->stm_ew_add_color(
			'unclickable_items_bg_color',
			array(
				'label'     => esc_html__( 'Background color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-car-actions-buttons ul.list-unstyled li span.added_date_style_button' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .single-car-actions-buttons ul.list-unstyled li div.stock-num'                => 'background-color: {{VALUE}};',
				),
				'condition' => array(
					'actions_style' => 'buttons',
				),
			),
		);

		$this->stm_ew_add_color(
			'delimiter_color',
			array(
				'label'     => esc_html__( 'Delimiter color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .single-car-actions-delimiters ul.list-unstyled .delimiter:before' => 'background-color: {{VALUE}};',
				),
				'default'   => '#dddddd',
				'condition' => array(
					'actions_style' => 'delimiters',
				),
				'separator' => 'before',
			),
		);

		$this->stm_end_control_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		Helper::stm_ew_load_template( 'elementor/widgets/single-listing/actions', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {
	}
}
