<?php

namespace Motors_Elementor_Widgets\Widgets;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\TextControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SwitcherControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\GalleryControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SelectControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\GroupTypographyControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\NumberControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\SliderControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\GroupBorderControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\DimensionsControl;

class TestimonialsCarousel extends WidgetBase {

	use ColorControl;
	use TextControl;
	use SwitcherControl;
	use GalleryControl;
	use SelectControl;
	use GroupTypographyControl;
	use NumberControl;
	use SliderControl;
	use GroupBorderControl;
	use DimensionsControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_enqueue( self::get_name(), STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V, array( 'jquery', 'swiper', 'elementor-frontend' ) );
		if ( is_rtl() ) {
			$this->stm_ew_enqueue( self::get_name() . '-rtl', STM_LISTINGS_PRO_PATH, STM_LISTINGS_PRO_URL, STM_LISTINGS_PRO_V );
		}
	}

	public function get_script_depends(): array {
		$depends = parent::get_script_depends();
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
		return MotorsElementorWidgets::STM_PREFIX . '-testimonials-carousel';
	}

	public function get_title() {
		return esc_html__( 'Testimonials Carousel', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-testimonials';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'section_content', __( 'Genral', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_select(
			'view_style',
			array(
				'label'       => __( 'View Style', 'motors-car-dealership-classified-listings-pro' ),
				'default'     => 'style_1',
				'label_block' => true,
				'options'     => array(
					'style_1' => __( 'Compact', 'motors-car-dealership-classified-listings-pro' ),
					'style_2' => __( 'Classic', 'motors-car-dealership-classified-listings-pro' ),
					'style_3' => __( 'Boxed', 'motors-car-dealership-classified-listings-pro' ),
				),
			)
		);

		$this->stm_ew_add_select(
			'desktop_items',
			array(
				'label'       => __( 'Number of Items on Desktop', 'motors-car-dealership-classified-listings-pro' ),
				'description' => __( 'Minimum width: 1024px.', 'motors-car-dealership-classified-listings-pro' ),
				'default'     => 1,
				'label_block' => true,
				'options'     => array(
					3 => __( '3 items', 'motors-car-dealership-classified-listings-pro' ),
					2 => __( '2 items', 'motors-car-dealership-classified-listings-pro' ),
					1 => __( '1 item', 'motors-car-dealership-classified-listings-pro' ),
				),
			)
		);

		$this->stm_ew_add_select(
			'tablet_items',
			array(
				'label'       => __( 'Number of Items on Tablet', 'motors-car-dealership-classified-listings-pro' ),
				'description' => __( 'Minimum width: 768px.', 'motors-car-dealership-classified-listings-pro' ),
				'default'     => 1,
				'label_block' => true,
				'options'     => array(
					3 => __( '3 items', 'motors-car-dealership-classified-listings-pro' ),
					2 => __( '2 items', 'motors-car-dealership-classified-listings-pro' ),
					1 => __( '1 item', 'motors-car-dealership-classified-listings-pro' ),
				),
			)
		);

		$this->stm_ew_add_text(
			'image_size',
			array(
				'label'       => __( 'Image Size', 'motors-car-dealership-classified-listings-pro' ),
				'placeholder' => __( '213x142', 'motors-car-dealership-classified-listings-pro' ),
				'default'     => '213x142',
				'label_block' => true,
				'condition'   => array( 'view_style' => 'style_1' ),
				'description' => __( 'Enter image size. Example: thumbnail, medium, large, full or other sizes defined by current theme. Alternatively enter image size in pixels: 200x100 (Width x Height). Leave empty to use "thumbnail" size.', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_switcher(
			'loop',
			array(
				'label' => __( 'Infinite Loop', 'motors-car-dealership-classified-listings-pro' ),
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
				'label'   => __( 'Autoplay', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 'yes',
			)
		);

		$this->stm_ew_add_number(
			'transition_speed',
			array(
				'label'       => __( 'Animation Speed', 'motors-car-dealership-classified-listings-pro' ),
				'min'         => 100,
				'step'        => 100,
				'default'     => 300,
				'condition'   => array( 'autoplay' => 'yes' ),
				'description' => __( 'Speed of slide animation in milliseconds', 'motors-car-dealership-classified-listings-pro' ),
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
				'description' => __( 'Delay between transitions in milliseconds', 'motors-car-dealership-classified-listings-pro' ),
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
			'navigation',
			array(
				'label'      => __( 'Navigation', 'motors-car-dealership-classified-listings-pro' ),
				'default'    => 'yes',
				'conditions' => array(
					'relation' => 'or',
					'terms'    => array(
						array(
							'name'     => 'view_style',
							'operator' => '===',
							'value'    => 'style_1',
						),
						array(
							'name'     => 'view_style',
							'operator' => '===',
							'value'    => 'style_2',
						),
					),
				),
			)
		);

		$this->stm_ew_add_switcher(
			'pagination',
			array(
				'label'     => __( 'Pagination', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => 'yes',
				'condition' => array(
					'view_style' => 'style_3',
				),
			)
		);

		$this->stm_ew_add_select(
			'title_heading',
			array(
				'label'   => __( 'Title Heading', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 'h4',
				'options' => array(
					'h1' => __( 'Heading 1', 'motors-car-dealership-classified-listings-pro' ),
					'h2' => __( 'Heading 2', 'motors-car-dealership-classified-listings-pro' ),
					'h3' => __( 'Heading 3', 'motors-car-dealership-classified-listings-pro' ),
					'h4' => __( 'Heading 4', 'motors-car-dealership-classified-listings-pro' ),
					'h5' => __( 'Heading 5', 'motors-car-dealership-classified-listings-pro' ),
					'h6' => __( 'Heading 6', 'motors-car-dealership-classified-listings-pro' ),
				),
			)
		);

		//Repeater Style 1
		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'image',
			array(
				'label' => esc_html__( 'Image', 'motors-car-dealership-classified-listings-pro' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'motors-car-dealership-classified-listings-pro' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => 'Vestibulum laoreet eu lorem vel tempor',
			)
		);

		$repeater->add_control(
			'content',
			array(
				'label'      => esc_html__( 'Content', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::WYSIWYG,
				'show_label' => false,
				'default'    => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In fringilla, velit id laoreet hendrerit, sapien nisl varius dolor, eu consequat erat augue in eros. Fusce non orci vitae eros porta consequat non at ante. Etiam et ligula quam. In condimentum ex nec sapien luctus pulvinar. Curabitur quis leo quis ex aliquam interdum.</p>',
			)
		);

		$repeater->add_control(
			'author_name',
			array(
				'label'   => esc_html__( 'Author name', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'John Doe',
			)
		);

		$repeater->add_control(
			'vehicle_model',
			array(
				'label'   => esc_html__( 'Author Vehicle Model', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Tesla',
			)
		);

		$repeater->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Vehicle Icon', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::ICONS,
				'skin'    => 'inline',
				'default' => array(
					'value'   => 'fas fa-rocket',
					'library' => 'fa-solid',
				),
			)
		);

		$this->add_control(
			'testimonials_style_1',
			array(
				'label'       => esc_html__( 'Testimonials', 'motors-car-dealership-classified-listings-pro' ),
				'fields'      => $repeater->get_controls(),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'condition'   => array(
					'view_style' => 'style_1',
				),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array(
						'title'           => 'Vestibulum laoreet eu lorem vel tempor',
						'content'         => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In fringilla, velit id laoreet hendrerit, sapien nisl varius dolor, eu consequat erat augue in eros. Fusce non orci vitae eros porta consequat non at ante. Etiam et ligula quam. In condimentum ex nec sapien luctus pulvinar. Curabitur quis leo quis ex aliquam interdum.</p>',
						'author_name'     => 'John Doe',
						'author_position' => 'Driver',
						'vehicle_model'   => 'Toyota',
						'icon'            => array(
							'value'   => 'fas fa-layer-group',
							'library' => 'fa-solid',
						),
					),
					array(
						'title'           => 'Pellentesque non turpis ut est',
						'content'         => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In fringilla, velit id laoreet hendrerit, sapien nisl varius dolor, eu consequat erat augue in eros. Fusce non orci vitae eros porta consequat non at ante. Etiam et ligula quam. In condimentum ex nec sapien luctus pulvinar. Curabitur quis leo quis ex aliquam interdum.</p>',
						'author_name'     => 'Alice Smart',
						'author_position' => 'Manager',
						'vehicle_model'   => 'BMW',
						'icon'            => array(
							'value'   => 'fas fa-gift',
							'library' => 'fa-solid',
						),
					),
					array(
						'title'           => 'Nam condimentum pellentesque augue',
						'content'         => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In fringilla, velit id laoreet hendrerit, sapien nisl varius dolor, eu consequat erat augue in eros. Fusce non orci vitae eros porta consequat non at ante. Etiam et ligula quam. In condimentum ex nec sapien luctus pulvinar. Curabitur quis leo quis ex aliquam interdum.</p>',
						'author_name'     => 'Robert Frost',
						'author_position' => 'Teacher',
						'vehicle_model'   => 'Chevrolet',
						'icon'            => array(
							'value'   => 'fas fa-rocket',
							'library' => 'fa-solid',
						),
					),
				),
			)
		);

		//Repeater Style 2
		$repeater_style_2 = new \Elementor\Repeater();

		$repeater_style_2->add_control(
			'image',
			array(
				'label' => esc_html__( 'Image', 'motors-car-dealership-classified-listings-pro' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$repeater_style_2->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'motors-car-dealership-classified-listings-pro' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => 'Vestibulum laoreet eu lorem vel tempor',
			)
		);

		$repeater_style_2->add_control(
			'content',
			array(
				'label'      => esc_html__( 'Content', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::WYSIWYG,
				'show_label' => false,
				'default'    => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In fringilla, velit id laoreet hendrerit, sapien nisl varius dolor, eu consequat erat augue in eros. Fusce non orci vitae eros porta consequat non at ante. Etiam et ligula quam. In condimentum ex nec sapien luctus pulvinar. Curabitur quis leo quis ex aliquam interdum.</p>',
			)
		);

		$repeater_style_2->add_control(
			'author_name',
			array(
				'label'   => esc_html__( 'Author name', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'John Doe',
			)
		);

		$repeater_style_2->add_control(
			'author_position',
			array(
				'label'   => esc_html__( 'Author Position', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Driver',
			)
		);

		$repeater_style_2->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Vehicle Icon', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::ICONS,
				'skin'    => 'inline',
				'default' => array(
					'value'   => 'fas fa-rocket',
					'library' => 'fa-solid',
				),
			)
		);

		$this->add_control(
			'testimonials_style_2',
			array(
				'label'       => esc_html__( 'Testimonials', 'motors-car-dealership-classified-listings-pro' ),
				'fields'      => $repeater_style_2->get_controls(),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'condition'   => array(
					'view_style' => 'style_2',
				),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array(
						'title'           => 'Vestibulum laoreet eu lorem vel tempor',
						'content'         => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In fringilla, velit id laoreet hendrerit, sapien nisl varius dolor, eu consequat erat augue in eros. Fusce non orci vitae eros porta consequat non at ante. Etiam et ligula quam. In condimentum ex nec sapien luctus pulvinar. Curabitur quis leo quis ex aliquam interdum.</p>',
						'author_name'     => 'John Doe',
						'author_position' => 'Driver',
						'vehicle_model'   => 'Toyota',
						'icon'            => array(
							'value'   => 'fas fa-layer-group',
							'library' => 'fa-solid',
						),
					),
					array(
						'title'           => 'Pellentesque non turpis ut est',
						'content'         => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In fringilla, velit id laoreet hendrerit, sapien nisl varius dolor, eu consequat erat augue in eros. Fusce non orci vitae eros porta consequat non at ante. Etiam et ligula quam. In condimentum ex nec sapien luctus pulvinar. Curabitur quis leo quis ex aliquam interdum.</p>',
						'author_name'     => 'Alice Smart',
						'author_position' => 'Manager',
						'vehicle_model'   => 'BMW',
						'icon'            => array(
							'value'   => 'fas fa-gift',
							'library' => 'fa-solid',
						),
					),
					array(
						'title'           => 'Nam condimentum pellentesque augue',
						'content'         => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In fringilla, velit id laoreet hendrerit, sapien nisl varius dolor, eu consequat erat augue in eros. Fusce non orci vitae eros porta consequat non at ante. Etiam et ligula quam. In condimentum ex nec sapien luctus pulvinar. Curabitur quis leo quis ex aliquam interdum.</p>',
						'author_name'     => 'Robert Frost',
						'author_position' => 'Teacher',
						'vehicle_model'   => 'Chevrolet',
						'icon'            => array(
							'value'   => 'fas fa-rocket',
							'library' => 'fa-solid',
						),
					),
				),
			)
		);

		//Repeater Style 3
		$repeater_style_3 = new \Elementor\Repeater();

		$repeater_style_3->add_control(
			'image',
			array(
				'label' => esc_html__( 'Image', 'motors-car-dealership-classified-listings-pro' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$repeater_style_3->add_control(
			'content',
			array(
				'label'      => esc_html__( 'Content', 'motors-car-dealership-classified-listings-pro' ),
				'type'       => \Elementor\Controls_Manager::WYSIWYG,
				'show_label' => false,
				'default'    => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In fringilla, velit id laoreet hendrerit, sapien nisl varius dolor, eu consequat erat augue in eros. Fusce non orci vitae eros porta consequat non at ante. Etiam et ligula quam. In condimentum ex nec sapien luctus pulvinar. Curabitur quis leo quis ex aliquam interdum.</p>',
			)
		);

		$repeater_style_3->add_control(
			'author_name',
			array(
				'label'   => esc_html__( 'Author name', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'John Doe',
			)
		);

		$repeater_style_3->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Vehicle Icon', 'motors-car-dealership-classified-listings-pro' ),
				'type'    => \Elementor\Controls_Manager::ICONS,
				'skin'    => 'inline',
				'default' => array(
					'value'   => 'fas fa-rocket',
					'library' => 'fa-solid',
				),
			)
		);

		$this->add_control(
			'testimonials_style_3',
			array(
				'label'       => esc_html__( 'Testimonials', 'motors-car-dealership-classified-listings-pro' ),
				'fields'      => $repeater_style_3->get_controls(),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'title_field' => '{{{ title }}}',
				'condition'   => array(
					'view_style' => 'style_3',
				),
				'default'     => array(
					array(
						'title'           => 'Vestibulum laoreet eu lorem vel tempor',
						'content'         => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In fringilla, velit id laoreet hendrerit, sapien nisl varius dolor, eu consequat erat augue in eros. Fusce non orci vitae eros porta consequat non at ante. Etiam et ligula quam. In condimentum ex nec sapien luctus pulvinar. Curabitur quis leo quis ex aliquam interdum.</p>',
						'author_name'     => 'John Doe',
						'author_position' => 'Driver',
						'vehicle_model'   => 'Toyota',
						'icon'            => array(
							'value'   => 'fas fa-layer-group',
							'library' => 'fa-solid',
						),
					),
					array(
						'title'           => 'Pellentesque non turpis ut est',
						'content'         => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In fringilla, velit id laoreet hendrerit, sapien nisl varius dolor, eu consequat erat augue in eros. Fusce non orci vitae eros porta consequat non at ante. Etiam et ligula quam. In condimentum ex nec sapien luctus pulvinar. Curabitur quis leo quis ex aliquam interdum.</p>',
						'author_name'     => 'Alice Smart',
						'author_position' => 'Manager',
						'vehicle_model'   => 'BMW',
						'icon'            => array(
							'value'   => 'fas fa-gift',
							'library' => 'fa-solid',
						),
					),
					array(
						'title'           => 'Nam condimentum pellentesque augue',
						'content'         => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In fringilla, velit id laoreet hendrerit, sapien nisl varius dolor, eu consequat erat augue in eros. Fusce non orci vitae eros porta consequat non at ante. Etiam et ligula quam. In condimentum ex nec sapien luctus pulvinar. Curabitur quis leo quis ex aliquam interdum.</p>',
						'author_name'     => 'Robert Frost',
						'author_position' => 'Teacher',
						'vehicle_model'   => 'Chevrolet',
						'icon'            => array(
							'value'   => 'fas fa-rocket',
							'library' => 'fa-solid',
						),
					),
				),
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'section_styles', __( 'Styles', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_slider(
			'border_top_size',
			array(
				'label'      => __( 'Top border size', 'motors-car-dealership-classified-listings-pro' ),
				'size_units' => array(
					'px',
				),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 1,
				),
				'selectors'  => array(
					'{{WRAPPER}} .stm-testimonials-carousel-wrapper' => 'border-top-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'border_top_color',
			array(
				'label'     => __( 'Top border color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#ddd',
				'selectors' => array(
					'{{WRAPPER}} .stm-testimonials-carousel-wrapper' => 'border-top-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_slider(
			'border_bottom_size',
			array(
				'label'      => __( 'Bottom border size', 'motors-car-dealership-classified-listings-pro' ),
				'size_units' => array(
					'px',
				),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 1,
				),
				'selectors'  => array(
					'{{WRAPPER}} .stm-testimonials-carousel-wrapper' => 'border-bottom-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'border_bottom_color',
			array(
				'label'     => __( 'Bottom border color', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => '#ddd',
				'selectors' => array(
					'{{WRAPPER}} .stm-testimonials-carousel-wrapper' => 'border-bottom-color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_border(
			'testimonials_item_border',
			array(
				'label'          => __( 'Border', 'motors-car-dealership-classified-listings-pro' ),
				'condition'      => array(
					'view_style' => 'style_3',
				),
				'fields_options' => array(
					'border' => array(
						'default' => 'dashed',
					),
					'width'  => array(
						'default' => array(
							'top'      => '1',
							'right'    => '1',
							'bottom'   => '1',
							'left'     => '1',
							'isLinked' => true,
						),
					),
					'color'  => array(
						'default' => '#bec5c7',
					),
				),
				'selector'       => '{{WRAPPER}} .stm-testimonials-carousel-wrapper.style_3 .elementor-testimonials-carousel .testimonial-unit .clearfix',
			)
		);

		$this->stm_ew_add_dimensions(
			'testimonials_item_padding',
			array(
				'label'     => __( 'Item Paddings', 'motors-car-dealership-classified-listings-pro' ),
				'default'   => array(
					'top'      => '30',
					'right'    => '35',
					'bottom'   => '58',
					'left'     => '30',
					'isLinked' => false,
				),
				'condition' => array(
					'view_style' => 'style_3',
				),
				'selectors' => array(
					'{{WRAPPER}} .stm-testimonials-carousel-wrapper.style_3 .elementor-testimonials-carousel .testimonial-unit .clearfix' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'testimonials_title_color',
			array(
				'label'     => __( 'Title Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .elementor-testimonials-carousel .testimonial-unit .content .title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'testimonials_content_color',
			array(
				'label'     => __( 'Content Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .elementor-testimonials-carousel .testimonial-unit .content' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'testimonials_author_color',
			array(
				'label'     => __( 'Author Name Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .elementor-testimonials-carousel .testimonial-unit .author_name,
					{{WRAPPER}} .elementor-testimonials-carousel .testimonial-unit .testimonial-meta .author' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'testimonials_author_position_color',
			array(
				'label'     => __( 'Author Position Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .elementor-testimonials-carousel .testimonial-unit .author_position' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'testimonials_icon_color',
			array(
				'label'     => __( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .elementor-testimonials-carousel .testimonial-unit i.stm-testimonial-icon' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'testimonials_navigation_color',
			array(
				'label'     => __( 'Navigation Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-testimonials-carousel-wrapper .stm-swiper-controls .stm-swiper-next,
					{{WRAPPER}} .stm-testimonials-carousel-wrapper .stm-swiper-controls .stm-swiper-prev' => 'color: {{VALUE}}',
				),
			)
		);

		$this->stm_ew_add_color(
			'testimonials_navigation_hover_color',
			array(
				'label'     => __( 'Navigation Hover Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-testimonials-carousel-wrapper .stm-swiper-controls .stm-swiper-next:hover,
					{{WRAPPER}} .stm-testimonials-carousel-wrapper .stm-swiper-controls .stm-swiper-prev:hover' => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'testimonials_pagination_active_color',
			array(
				'label'     => __( 'Pagination Active Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-testimonials-carousel-wrapper .swiper-pagination .swiper-pagination-bullet-active' => 'background-color: {{VALUE}}',
				),
				'condition' => array(
					'view_style' => 'style_3',
				),
			)
		);

		$this->stm_ew_add_color(
			'testimonials_pagination_active_border_color',
			array(
				'label'     => __( 'Pagination Active Border Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-testimonials-carousel-wrapper .swiper-pagination .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'border-color: {{VALUE}}',
				),
				'condition' => array(
					'view_style' => 'style_3',
				),
			)
		);

		$this->stm_ew_add_color(
			'testimonials_pagination_color',
			array(
				'label'     => __( 'Pagination Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-testimonials-carousel-wrapper .swiper-pagination .swiper-pagination-bullet' => 'border-color: {{VALUE}}',
				),
				'condition' => array(
					'view_style' => 'style_3',
				),
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'section_typography', __( 'Typography', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_group_typography(
			'testimonials_title_typography',
			array(
				'label'    => __( 'Title Text Style', 'motors-car-dealership-classified-listings-pro' ),
				'exclude'  => array(
					'font_style',
					'text_decoration',
				),
				'selector' => '{{WRAPPER}} .elementor-testimonials-carousel .testimonial-unit .content .title',
			)
		);

		$this->stm_ew_add_group_typography(
			'testimonials_content_typography',
			array(
				'label'    => __( 'Content Text Style', 'motors-car-dealership-classified-listings-pro' ),
				'exclude'  => array(
					'font_style',
					'text_decoration',
				),
				'selector' => '{{WRAPPER}} .elementor-testimonials-carousel .testimonial-unit .content',
			)
		);

		$this->stm_ew_add_group_typography(
			'testimonials_author_typography',
			array(
				'label'    => __( 'Author Name Text Style', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .elementor-testimonials-carousel .testimonial-unit .author_name,
				{{WRAPPER}} .elementor-testimonials-carousel .testimonial-unit .testimonial-meta .author',
			)
		);

		$this->stm_ew_add_group_typography(
			'testimonials_author_position_typography',
			array(
				'label'    => __( 'Author Position Text Style', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .elementor-testimonials-carousel .testimonial-unit .author_position',
			)
		);

		$this->stm_ew_add_group_typography(
			'testimonials_author_vehicle_typography',
			array(
				'label'    => __( 'Author Vehicle Model Text Style', 'motors-car-dealership-classified-listings-pro' ),
				'selector' => '{{WRAPPER}} .elementor-testimonials-carousel .author-car > span',
			)
		);

		$this->stm_end_control_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		Helper::stm_ew_load_template( 'elementor/widgets/testimonials-carousel', STM_LISTINGS_PRO_PATH, $settings );
	}

	protected function content_template() {}
}
