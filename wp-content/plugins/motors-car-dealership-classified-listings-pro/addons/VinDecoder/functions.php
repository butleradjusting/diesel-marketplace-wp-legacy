<?php
function stm_listings_attributes_autoComplete_1( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'where'  => array(),
			'key_by' => '',
		)
	);

	$result = array();
	$data   = array_filter( (array) get_option( 'stm_vehicle_listing_options' ) );

	foreach ( $data as $key => $_data ) {
		$passed = true;
		foreach ( $args['where'] as $_field => $_val ) {
			if ( array_key_exists( $_field, $_data ) && $_data[ $_field ] !== $_val ) {
				$passed = false;
				break;
			}
		}

		if ( $passed ) {
			if ( $args['key_by'] ) {
				$result[ $_data[ $args['key_by'] ] ] = $_data;
			} else {
				$result[] = $_data;
			}
		}
	}

	return apply_filters( 'stm_listings_attributes', $result, $args );
}

function getProviderKey( $inputString ) {
	return explode( '_', $inputString );
}

function getTermsOptions() {
	$options = array( '' => 'Keep empty' );
	$terms   = stm_listings_attributes_autoComplete_1();
	if ( ! empty( $terms ) ) {
		foreach ( $terms as $term ) {
			$options[ $term['slug'] ] = $term['single_name'];
		}
	}

	return $options;
}

add_action( 'wp_footer', 'vindecoder_frontend_javascript_variables' );
add_action( 'admin_footer', 'vindecoder_frontend_javascript_variables' );
function vindecoder_frontend_javascript_variables() {
	$vindecoder_security_nonce       = wp_create_nonce( 'vindecoder_security_nonce' );
	$vindecoder_ajax_url             = admin_url( 'admin-ajax.php' );
	$vindecoder_api_status_error_msg = esc_html__( 'API error connection, invalid key', 'motors-car-dealership-classified-listings-pro' );
	$recheck_text                    = esc_html__( 'Recheck', 'motors-car-dealership-classified-listings-pro' );
	?>
	<script>
		var vindecoder_security_nonce = '<?php echo esc_js( $vindecoder_security_nonce ); ?>';
		var vindecoder_ajax_url = '<?php echo esc_url( $vindecoder_ajax_url ); ?>';
		var vindecoder_api_status_error_msg = '<?php echo esc_html( $vindecoder_api_status_error_msg ); ?>';
		var recheck_text = '<?php echo esc_html( $recheck_text ); ?>';
	</script>
	<?php
}
