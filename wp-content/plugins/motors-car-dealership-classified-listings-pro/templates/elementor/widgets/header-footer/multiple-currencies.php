<?php
$current_currency = isset( $_COOKIE['stm_current_currency'] ) ? explode( '-', sanitize_text_field( $_COOKIE['stm_current_currency'] ) )[0] : '';
$currency_list    = apply_filters( 'motors_vl_get_nuxy_mod', '', 'currency_list' );
$default_currency = apply_filters( 'motors_vl_get_nuxy_mod', 'USD', 'price_currency_name' );
$default_symbol   = apply_filters( 'motors_vl_get_nuxy_mod', '$', 'price_currency' );
?>

<?php
if ( ! empty( $currency_list ) && is_array( $currency_list ) ) :
	$currency[0] = $default_currency;
	$symbol[0]   = $default_symbol;
	$to[0]       = '1';

	foreach ( $currency_list as $val ) {
		if ( ! empty( $val['currency'] ) && ! empty( $val['symbol'] ) && ! empty( $val['to'] ) ) {
			$currency[] = trim( $val['currency'] );
			$symbol[]   = $val['symbol'];
			$to[]       = trim( $val['to'] );
		}
	}

	$count_currency = count( $currency );
	?>
	<div class="currency-switcher">
		<div class="stm-multiple-currency-wrap dropdown-icon-<?php echo esc_attr( $currency_switcher_icon_enable_dropdown ); ?>">
			<select data-translate="Selected currency: %s" data-class="stm-multi-currency" data-dropdown-style="<?php echo esc_attr( $currency_switcher_style_dropdown ); ?>" name="stm-multi-currency" class="stm-multi-currency">
				<?php
				for ( $q = 0; $q < $count_currency; $q++ ) :
					$selected      = ( $symbol[ $q ] === $current_currency ) ? 'selected' : '';
					$val           = html_entity_decode( $symbol[ $q ] ) . '-' . $to[ $q ];
					$currencyTitle = apply_filters( 'motors_generate_elementor_widget_currency_title', '', $currency_switcher_style, '', $currency[ $q ], $symbol[ $q ] );
					$icon_html     = '<i class="' . esc_attr( $currency_switcher_icon['value'] ) . '"></i>';
					if ( ! empty( $currency_switcher_icon['value']['url'] ) ) {
						$icon_html = '<img src="' . esc_url( $currency_switcher_icon['value']['url'] ) . '" alt="' . esc_attr( $currencyTitle ) . '">';
					}
					?>
					<option value="<?php echo esc_attr( $val ); ?>" data-label="<?php echo esc_attr( $currency_switcher_label ); ?>" data-icon="<?php echo esc_attr( $icon_html ); ?>" <?php echo esc_attr( $selected ); ?>><?php echo wp_kses_post( $icon_html ) . ' ' . esc_html( $currencyTitle ); ?></option>
				<?php endfor; ?>
			</select>
		</div>
	</div>
<?php else : ?>
	<p><?php echo esc_html__( 'No currencies available', 'motors-car-dealership-classified-listings-pro' ); ?></p>
<?php endif; ?>
