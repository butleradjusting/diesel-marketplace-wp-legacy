<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class VindecoderWidgetVC extends WPBakeryShortCode {
	public function __construct() {
		add_action( 'init', array( $this, 'create_shortcode' ) );
		add_shortcode( 'stm_motors_vin_decoders', array( $this, 'render_shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts_and_styles' ) );
	}

	public function create_shortcode() {
		if ( function_exists( 'vc_map' ) ) {
			vc_map(
				array(
					'name'     => __( 'VIN Decoder', 'motors-car-dealership-classified-listings-pro' ),
					'base'     => 'stm_motors_vin_decoders',
					'category' => __( 'Content', 'motors-car-dealership-classified-listings-pro' ),
					'params'   => array(
						array(
							'type'       => 'checkbox',
							'heading'    => __( 'Show “Try a sample VIN”', 'motors-car-dealership-classified-listings-pro' ),
							'param_name' => 'show_vin_test',
							'value'      => array( __( 'Yes', 'motors-car-dealership-classified-listings-pro' ) => 'yes' ),
							'std'        => 'yes',
						),
						array(
							'type'       => 'textfield',
							'heading'    => __( 'Input placeholder', 'motors-car-dealership-classified-listings-pro' ),
							'param_name' => 'input_placeholder',
							'value'      => __( 'Enter your VIN to check', 'motors-car-dealership-classified-listings-pro' ),
						),
						array(
							'type'       => 'textfield',
							'heading'    => __( 'Button Text', 'motors-car-dealership-classified-listings-pro' ),
							'param_name' => 'btn_text',
							'value'      => __( 'Apply', 'motors-car-dealership-classified-listings-pro' ),
						),
						array(
							'type'        => 'colorpicker',
							'heading'     => __( 'Button Background Color', 'motors-car-dealership-classified-listings-pro' ),
							'param_name'  => 'button_bg_color',
							'value'       => '#ffce3e',
							'description' => __( 'Select background color for the button.', 'motors-car-dealership-classified-listings-pro' ),
						),
						array(
							'type'        => 'colorpicker',
							'heading'     => __( 'Button Text Color', 'motors-car-dealership-classified-listings-pro' ),
							'param_name'  => 'button_text_color',
							'value'       => '#000',
							'description' => __( 'Select text color for the button.', 'motors-car-dealership-classified-listings-pro' ),
						),
						array(
							'type'        => 'colorpicker',
							'heading'     => __( 'Input Background Color', 'motors-car-dealership-classified-listings-pro' ),
							'param_name'  => 'input_bg_color',
							'value'       => '#ffffff',
							'description' => __( 'Select background color for the input.', 'motors-car-dealership-classified-listings-pro' ),
						),
						array(
							'type'        => 'colorpicker',
							'heading'     => __( 'Input Text Color', 'motors-car-dealership-classified-listings-pro' ),
							'param_name'  => 'input_text_color',
							'value'       => '#000000',
							'description' => __( 'Select text color for the input.', 'motors-car-dealership-classified-listings-pro' ),
						),
					),
				)
			);
		}
	}

	// Render Shortcode
	public function render_shortcode( $atts, $content = null ) {
		extract(
			shortcode_atts(
				array(
					'show_vin_test'     => 'yes',
					'input_placeholder' => __( 'Enter your VIN to check', 'motors-car-dealership-classified-listings-pro' ),
					'button_bg_color'   => '#ffce3e',
					'button_text_color' => '#000',
					'btn_text'          => __( 'Apply', 'motors-car-dealership-classified-listings-pro' ),
					'input_bg_color'    => '#fff',
					'input_text_color'  => '#000',
				),
				$atts
			)
		);

		$options         = get_option( 'stm_vin_decoders_settings' );
		$active_provider = $options['vin_decoder_api_active'];

		$test_vin     = '';
		$all_decoders = getAllProviders();
		foreach ( $all_decoders as $decoder ) {
			if ( $decoder::$settings_key === $active_provider && property_exists( $decoder, 'test_vin' ) ) {
				$test_vin = $decoder::$test_vin;
			}
		}

		ob_start();
		?>
		<div id="vindecoder_widget" class="
		<?php
		if ( ! $active_provider ) {
			echo 'disabled'; }
		?>
		">
			<div class="vindecoder_widget__form">
				<input type="text" placeholder="<?php echo esc_attr( $input_placeholder ); ?>">
				<button id="vindecoder_widget_btn">
					<?php echo esc_attr( $btn_text ); ?>
				</button>
				<div class="vindecoder_widget_loading" style="display: none;"></div>
			</div>
			<?php if ( $show_vin_test && $test_vin ) : ?>
				<a href="#" class="vindecoder_widget_try_vin">
					<?php esc_html_e( 'Try a sample VIN', 'motors-car-dealership-classified-listings-pro' ); ?>
				</a>
			<?php endif; ?>
			<input type="hidden" id="active_provider" value="<?php echo esc_attr( $active_provider ); ?>">
			<input type="hidden" id="test_vin" value="<?php echo esc_attr( $test_vin ); ?>">
		</div>
		<div id="vindecoder_result"></div>
		<div id="vindecoder_error" style="display: none;"><?php esc_html_e( 'Whoops, looks like something went wrong. Please try again', 'motors-car-dealership-classified-listings-pro' ); ?></div>
		<?php
		return ob_get_clean();
	}

	public function enqueue_scripts_and_styles() {
		wp_enqueue_script( 'vindecoder_front_script' );
		wp_enqueue_style( 'vindecoder_widget_style' );
	}
}

new VindecoderWidgetVC();
