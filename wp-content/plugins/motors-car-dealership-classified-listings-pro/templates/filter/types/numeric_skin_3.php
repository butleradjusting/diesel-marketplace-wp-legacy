<?php
/**
 * Numeric Skin 3 template
 *
 * @package Motors\Classified
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$min_value   = isset( $field['min_value'] ) ? $field['min_value'] : '';
$max_value   = isset( $field['max_value'] ) ? $field['max_value'] : '';
$step        = isset( $field['step'] ) ? $field['step'] : 1;
$prefix      = isset( $field['prefix'] ) ? $field['prefix'] : '';
$suffix      = isset( $field['suffix'] ) ? $field['suffix'] : '';
$current_min = isset( $_GET[ 'min_' . $field['slug'] ] ) ? sanitize_text_field( wp_unslash( $_GET[ 'min_' . $field['slug'] ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$current_max = isset( $_GET[ 'max_' . $field['slug'] ] ) ? sanitize_text_field( wp_unslash( $_GET[ 'max_' . $field['slug'] ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>

<div class="stm-filter-numeric-skin-3">
	<div class="stm-filter-numeric-inputs">
		<div class="stm-filter-numeric-input">
			<label><?php esc_html_e( 'From', 'motors-car-dealership-classified-listings-pro' ); ?></label>
			<div class="stm-filter-numeric-input-wrapper">
				<?php if ( ! empty( $prefix ) ) : ?>
					<span class="stm-filter-numeric-prefix"><?php echo esc_html( $prefix ); ?></span>
				<?php endif; ?>
				<input type="number"
					name="min_<?php echo esc_attr( $field['slug'] ); ?>"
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
			<label><?php esc_html_e( 'To', 'motors-car-dealership-classified-listings-pro' ); ?></label>
			<div class="stm-filter-numeric-input-wrapper">
				<?php if ( ! empty( $prefix ) ) : ?>
					<span class="stm-filter-numeric-prefix"><?php echo esc_html( $prefix ); ?></span>
				<?php endif; ?>
				<input type="number"
					name="max_<?php echo esc_attr( $field['slug'] ); ?>"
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
</div>
