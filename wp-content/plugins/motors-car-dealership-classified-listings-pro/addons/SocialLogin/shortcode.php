<?php
function motors_social_login_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'action' => 'sign-in' ), $atts, 'motors_social_login' );
	if ( ! is_user_logged_in() || class_exists( 'Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
		do_action( 'motors_social_login_shortcode' );
		ob_start();
		?>
		<div class="motors-socials-head">
			<p class="motors-socials-head-text">
				<?php echo esc_html( ( 'sign-up' === $atts['action'] ) ? __( 'or sign up with socials', 'motors-car-dealership-classified-listings-pro' ) : __( 'or sign in with socials', 'motors-car-dealership-classified-listings-pro' ) ); ?>
			</p>
		</div>
		<div class="motors-socials">
			<div class="motors-socials-inner">
				<?php
				$providers = apply_filters( 'motors_vl_social_login_providers', array() );

				foreach ( $providers as $provider ) {
					if ( $provider->is_connected() ) {
						echo wp_kses_post( $provider->provider_button() );
					}
				}
				?>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}
}

add_shortcode( 'motors_social_login', 'motors_social_login_shortcode' );
