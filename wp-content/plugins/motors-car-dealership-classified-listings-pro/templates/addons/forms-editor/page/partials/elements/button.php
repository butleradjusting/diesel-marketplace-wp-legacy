<?php
$field_type       = isset( $field_type ) ? $field_type : 'button';
$field_name       = isset( $field_name ) ? $field_name : 'Button';
$field_icon       = isset( $field_icon ) ? $field_icon : '';
$field_id         = isset( $field_id ) ? $field_id : 'field_' . uniqid();
$field_data       = isset( $field_data ) ? $field_data : array();
$all_field_config = isset( $all_field_config ) ? $all_field_config : array();
$field_slug       = isset( $field_slug ) ? $field_slug : '';

$button_text  = isset( $field_data['value'] ) ? $field_data['value'] : $field_name;
$button_type  = isset( $field_data['options']['button_type'] ) ? $field_data['options']['button_type'] : 'submit';
$button_class = isset( $field_data['options']['button_class'] ) ? $field_data['options']['button_class'] : 'btn btn-primary';

$alignment = isset( $alignment ) ? 'align-item-' . $alignment : 'align-item-start';
$width     = isset( $width ) ? $width : '1/1';

if ( '1/2' === $width ) {
	$width_class = 'field-half-width';
} elseif ( '1/3' === $width ) {
	$width_class = 'field-one-third-width';
} elseif ( '2/3' === $width ) {
	$width_class = 'field-two-thirds-width';
} else {
	$width_class = 'field-full-width';
}

?>
<div class="form-editable-field <?php echo esc_attr( $width_class ); ?> <?php echo esc_attr( $alignment ); ?>" data-field-type="<?php echo esc_attr( $field_type ); ?>" data-field-slug="<?php echo esc_attr( $field_slug ); ?>">
	<div class="form-editable-field-inner">
		<div class="form-editable-field-header">
			<div class="form-editable-title">
				<?php if ( ! empty( $field_icon ) ) : ?>
					<i class="<?php echo esc_attr( $field_icon ); ?>"></i>
				<?php endif; ?>
				<?php echo esc_html__( 'Button', 'motors-car-dealership-classified-listings-pro' ); ?>
			</div>
			<div class="form-editable-controls">
				<button id="edit-field" type="button" class="form-editable-edit-btn mvl-simple-btn"><i class="motors-icons-mvl-pencil"></i></button>
			</div>
		</div>
		<div class="form-editable-content">
			<div class="form-editable-content-inner">
				<button type="<?php echo esc_attr( $button_type ); ?>" id="<?php echo esc_attr( $field_id ); ?>" disabled class="mvl-primary-btn <?php echo esc_attr( $button_class ); ?>">
					<?php echo esc_html( $button_text ); ?>
				</button>
			</div>
		</div>
	</div>
	<input type="hidden" name="<?php echo esc_attr( $field_id ); ?>_config" value="<?php echo esc_attr( wp_json_encode( $all_field_config ) ); ?>">
</div>
