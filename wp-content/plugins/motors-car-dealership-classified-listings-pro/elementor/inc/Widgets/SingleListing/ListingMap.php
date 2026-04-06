<?php

namespace Motors_Elementor_Widgets\Widgets\SingleListing;

use Motors_Elementor_Widgets\MotorsElementorWidgets;
use Motors_Elementor_Widgets\Helpers\Helper;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\HeadingControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\IconsControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\MediaControl;
use Motors_Elementor_Widgets\Widgets\Controls\ContentControls\SwitcherControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\ColorControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\GroupTypographyControl;
use Motors_Elementor_Widgets\Widgets\Controls\StyleControls\SliderControl;
use Motors_Elementor_Widgets\Widgets\WidgetBase;

class ListingMap extends WidgetBase {

	use SwitcherControl;
	use MediaControl;
	use IconsControl;
	use ColorControl;
	use GroupTypographyControl;
	use SliderControl;
	use HeadingControl;

	public function __construct( array $data = array(), array $args = null ) {
		parent::__construct( $data, $args );

		$this->stm_ew_enqueue(
			self::get_name(),
			STM_LISTINGS_PRO_PATH,
			STM_LISTINGS_PRO_URL,
			STM_LISTINGS_PRO_V,
			array(
				'jquery',
				'stm_gmap',
				'elementor-frontend',
			)
		);
	}

	public function get_categories() {
		return array( MotorsElementorWidgets::WIDGET_CATEGORY_SINGLE );
	}

	public function get_name() {
		return MotorsElementorWidgets::STM_PREFIX . '-single-listing-map';
	}

	public function get_title() {
		return esc_html__( 'Listing Map', 'motors-car-dealership-classified-listings-pro' );
	}

	public function get_icon() {
		return 'stmew-google-map';
	}

	protected function register_controls() {
		$this->stm_start_content_controls_section( 'general', __( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_switcher(
			'show_address',
			array(
				'label'   => __( 'Address', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 'yes',
			)
		);

		$this->stm_ew_add_icons(
			'address_icon',
			array(
				'label'     => esc_html__( 'Icon', 'motors-car-dealership-classified-listings-pro' ),
				'skin'      => 'inline',
				'default'   => array(
					'library' => 'service_icons',
					'value'   => 'motors-icons-pin_2',
				),
				'condition' => array(
					'show_address' => 'yes',
				),
			)
		);

		$this->stm_ew_add_switcher(
			'show_map',
			array(
				'label'   => __( 'Map', 'motors-car-dealership-classified-listings-pro' ),
				'default' => 'yes',
			)
		);

		$this->stm_ew_add_media(
			'pin',
			array(
				'label'       => __( 'Pin Image', 'motors-car-dealership-classified-listings-pro' ),
				'label_block' => true,
				'description' => __( 'Leave empty to use default pin icon from Google', 'motors-car-dealership-classified-listings-pro' ),
				'condition'   => array(
					'show_map' => 'yes',
				),
			)
		);

		$this->stm_end_control_section();

		$this->stm_start_style_controls_section( 'section_color', esc_html__( 'General', 'motors-car-dealership-classified-listings-pro' ) );

		$this->stm_ew_add_heading(
			'heading',
			array(
				'label' => esc_html__( 'Address Settings', 'motors-car-dealership-classified-listings-pro' ),
			)
		);

		$this->stm_ew_add_color(
			'icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-single-listing-map__address svg' => 'color: {{VALUE}};fill: {{VALUE}};',
					'{{WRAPPER}} .stm-single-listing-map__address i'   => 'color: {{VALUE}};',
				),
			)
		);

		$this->stm_ew_add_color(
			'text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'motors-car-dealership-classified-listings-pro' ),
				'selectors' => array(
					'{{WRAPPER}} .stm-single-listing-map__address' => 'color: {{VALUE}}',
				),
			)
		);

		$this->stm_ew_add_slider(
			'icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'motors-car-dealership-classified-listings-pro' ),
				'size_units' => array(
					'px',
				),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 50,
						'step' => 1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .stm-single-listing-map__address > i'   => 'font-size: {{SIZE}}{{UNIT}}',
					'{{WRAPPER}} .stm-single-listing-map__address > svg' => 'width: {{SIZE}}{{UNIT}};height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->stm_ew_add_group_typography(
			'text_typography',
			array(
				'label'    => esc_html__( 'Text Typography', 'motors-car-dealership-classified-listings-pro' ),
				'exclude'  => array(
					'font_family',
					'font_style',
					'text_decoration',
					'word_spacing',
				),
				'selector' => '{{WRAPPER}} .stm-single-listing-map__address',
			)
		);

		$this->stm_end_control_section();

	}

	protected function get_listings_post_types(): array {
		$post_types = array( apply_filters( 'stm_listings_post_type', 'listings' ) );

		if ( class_exists( '\STMMultiListing' ) ) {
			$listings = \STMMultiListing::stm_get_listings();
			if ( ! empty( $listings ) ) {
				foreach ( $listings as $key => $listing ) {
					$post_types[] = $listing['slug'];
				}
			}
		}

		return $post_types;
	}

	protected function get_lat_long_address(): array {

		if ( ! is_singular( $this->get_listings_post_types() ) ) {
			return array(
				'lat'     => '51.477928',
				'long'    => '-0.001545',
				'address' => 'Prime Meridian (Greenwich)',
			);
		}

		$post_id = get_the_ID();

		$address = get_post_meta( $post_id, 'stm_car_location', true );
		$lat     = get_post_meta( $post_id, 'stm_lat_car_admin', true );
		$long    = get_post_meta( $post_id, 'stm_lng_car_admin', true );

		return compact( 'address', 'lat', 'long' );
	}

	protected function get_pin_icon( $settings ): string {
		if ( ! isset( $settings['pin'] ) || empty( $settings['pin']['url'] ) ) {
			return STM_LISTINGS_PRO_URL . '/assets/elementor/img/stm-map-marker-green.png';
		}

		return $settings['pin']['url'];
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$map_data = array(
			'icon' => $this->get_pin_icon( $settings ),
		);

		$map_data = array_merge( $this->get_lat_long_address(), $map_data );

		foreach ( $map_data as $key => $datum ) {
			$this->add_render_attribute( 'map_data', $key, $datum );
		}
		?>
		<div class="stm-single-listing-map">
			<?php if ( 'yes' === $settings['show_address'] && ! empty( $map_data['address'] ) ) : ?>
				<div class="stm-single-listing-map__address">
					<?php
					if ( ! empty( $settings['address_icon'] ) ) {
						echo wp_kses( apply_filters( 'stm_dynamic_icon_output', $settings['address_icon'] ), apply_filters( 'stm_ew_kses_svg', array() ) );
					}
					?>
					<span class="stm-single-listing-map__address_text">
						<?php echo esc_html( $map_data['address'] ); ?>
					</span>
				</div>
			<?php endif; ?>
			<?php if ( 'yes' === $settings['show_map'] ) : ?>
				<div class="stm-single-listing-map__element" <?php $this->print_render_attribute_string( 'map_data' ); ?>></div>
			<?php endif; ?>
		</div>
		<?php
	}

	protected function content_template() {
	}
}
