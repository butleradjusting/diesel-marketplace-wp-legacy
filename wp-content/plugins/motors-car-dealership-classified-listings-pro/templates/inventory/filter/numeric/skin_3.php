<?php
/**
 * Numeric Skin 3 template
 *
 * @package Motors\Classified
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$start_value = null;

foreach ( $options as $v => $k ) {
	if ( empty( $start_value ) && ( 0 === $v || ! empty( $v ) ) ) {
		$start_value = $v;
		break;
	}
}

end( $options );
$end_value = key( $options );

$slider      = isset( $taxonomy['slider'] ) ? $taxonomy['slider'] : false;
$min_value   = $start_value ?? '';
$max_value   = $end_value ?? '';
$step        = isset( $taxonomy['step'] ) ? $taxonomy['step'] : 1;
$prefix      = isset( $taxonomy['prefix'] ) ? $taxonomy['prefix'] : '';
$suffix      = isset( $taxonomy['suffix'] ) ? $taxonomy['suffix'] : '';
$current_min = isset( $_GET[ 'min_' . $taxonomy['slug'] ] ) ? sanitize_text_field( wp_unslash( $_GET[ 'min_' . $taxonomy['slug'] ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$current_max = isset( $_GET[ 'max_' . $taxonomy['slug'] ] ) ? sanitize_text_field( wp_unslash( $_GET[ 'max_' . $taxonomy['slug'] ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$vars        = array(
	'slug'        => $taxonomy['slug'],
	'js_slug'     => str_replace( '-', 'stmdash', $taxonomy['slug'] ),
	'start_value' => $min_value,
	'end_value'   => $max_value,
	'min_value'   => $min_value,
	'max_value'   => $max_value,
	'slider_step' => $step,
);
?>
<div class="stm-pro-filter-field">
	<div class="stm-filter-numeric-skin-3  <?php echo $slider ? 'stm-filter-numeric-inputs-slider' : ''; ?>">
		<div class="stm-filter-numeric-inputs">
			<div class="stm-filter-numeric-input">
				<div class="stm-filter-numeric-input-wrapper">
					<?php if ( ! empty( $prefix ) ) : ?>
						<span class="stm-filter-numeric-prefix"><?php echo esc_html( $prefix ); ?></span>
					<?php endif; ?>
					<input type="number" 
						name="min_<?php echo esc_attr( $taxonomy['slug'] ); ?>" 
						id="stm_filter_min_<?php echo esc_attr( $taxonomy['slug'] ); ?>"
						value="<?php echo esc_attr( $current_min ); ?>"
						min="<?php echo esc_attr( $min_value ); ?>"
						max="<?php echo esc_attr( $max_value ); ?>"
						step="<?php echo esc_attr( $step ); ?>"
						class="stm-filter-numeric-min"
						placeholder="<?php esc_attr_e( 'From', 'motors-car-dealership-classified-listings-pro' ); ?>">
					<?php if ( ! empty( $suffix ) ) : ?>
						<span class="stm-filter-numeric-suffix"><?php echo esc_html( $suffix ); ?></span>
					<?php endif; ?>
				</div>
			</div>
			<div class="stm-filter-numeric-input">
				<div class="stm-filter-numeric-input-wrapper">
					<?php if ( ! empty( $prefix ) ) : ?>
						<span class="stm-filter-numeric-prefix"><?php echo esc_html( $prefix ); ?></span>
					<?php endif; ?>
					<input type="number" 
						name="max_<?php echo esc_attr( $taxonomy['slug'] ); ?>" 
						id="stm_filter_max_<?php echo esc_attr( $taxonomy['slug'] ); ?>"
						value="<?php echo esc_attr( $current_max ); ?>"
						min="<?php echo esc_attr( $min_value ); ?>"
						max="<?php echo esc_attr( $max_value ); ?>"
						step="<?php echo esc_attr( $step ); ?>"
						class="stm-filter-numeric-max"
						placeholder="<?php esc_attr_e( 'To', 'motors-car-dealership-classified-listings-pro' ); ?>">
					<?php if ( ! empty( $suffix ) ) : ?>
						<span class="stm-filter-numeric-suffix"><?php echo esc_html( $suffix ); ?></span>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php if ( $slider ) : ?>
		<div class="stm-price-range-unit stm-number-range-unit">
			<div class="stm-<?php echo esc_attr( $taxonomy['slug'] ); ?>-range" data-min="<?php echo esc_attr( $min_value ); ?>" data-max="<?php echo esc_attr( $max_value ); ?>"></div>
		</div>
			<?php do_action( 'stm_listings_load_template', 'filter/types/slider-js', $vars ); ?>
		<?php endif; ?>
	</div>
</div>
