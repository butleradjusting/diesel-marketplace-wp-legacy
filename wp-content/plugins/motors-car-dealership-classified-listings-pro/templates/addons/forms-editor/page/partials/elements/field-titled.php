<?php
defined( 'ABSPATH' ) || exit;

$field_type        = isset( $field_type ) ? $field_type : 'input';
$field_name        = isset( $field_name ) ? $field_name : 'Input';
$field_icon        = isset( $field_icon ) ? $field_icon : '';
$width             = isset( $width ) ? $width : '1/1';
$field_id          = 'field_' . uniqid();
$all_field_config  = isset( $all_field_config ) ? $all_field_config : array();
$field_slug        = isset( $field_slug ) ? $field_slug : '';
$field_placeholder = isset( $field_placeholder ) ? $field_placeholder : '';
$width_class       = apply_filters( 'mvl_forms_editor_width_class', $width );
?>
<div class="form-field-wrapped <?php echo esc_attr( $width_class ); ?>" data-field-type="<?php echo esc_attr( $field_type ); ?>" data-field-slug="<?php echo esc_attr( $field_slug ); ?>">
	<div class="form-field-wrapped-inner">
		<div class="form-field-wrapped-header">
			<div class="form-field-wrapped-title">
				<?php if ( ! empty( $field_icon ) ) : ?>
					<i class="<?php echo esc_attr( $field_icon ); ?>"></i>
				<?php endif; ?>
				<?php echo esc_html( $field_name ); ?>
			</div>
		</div>
		<div class="form-field-wrapped-content">
			<div class="form-field-wrapped-content-inner">
				<input type="text" id="<?php echo esc_attr( $field_id ); ?>" disabled readonly placeholder="<?php echo esc_attr( $field_name ); ?>" data-field-slug="<?php echo esc_attr( $field_slug ); ?>">
			</div>
		</div>
	</div>
	<input type="hidden" name="<?php echo esc_attr( $field_id ); ?>_config" value="<?php echo esc_attr( wp_json_encode( $all_field_config ) ); ?>">
</div>
