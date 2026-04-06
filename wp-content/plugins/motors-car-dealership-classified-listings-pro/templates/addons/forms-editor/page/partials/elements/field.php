<?php
defined( 'ABSPATH' ) || exit;

$field_type       = isset( $field_type ) ? $field_type : 'input';
$field_name       = isset( $field_name ) ? $field_name : 'Input';
$field_icon       = isset( $field_icon ) ? $field_icon : '';
$width            = isset( $width ) ? $width : '1/1';
$field_id         = 'field_' . uniqid();
$all_field_config = isset( $all_field_config ) ? $all_field_config : array();
$field_slug       = isset( $field_slug ) ? $field_slug : '';

$width_class = apply_filters( 'mvl_forms_editor_width_class', $width );
?>
<div class="form-editable-field <?php echo esc_attr( $width_class ); ?>" data-field-type="<?php echo esc_attr( $field_type ); ?>" data-field-slug="<?php echo esc_attr( $field_slug ); ?>">
	<div class="form-editable-field-inner">
		<div class="form-editable-field-header">
			<div class="form-editable-title">
				<?php if ( ! empty( $field_icon ) ) : ?>
					<i class="<?php echo esc_attr( $field_icon ); ?>"></i>
				<?php endif; ?>
				<?php echo esc_html( $field_name ); ?>
			</div>
			<div class="form-editable-controls">
				<button id="edit-field" type="button" class="form-editable-edit-btn mvl-simple-btn"><i class="motors-icons-mvl-pencil"></i></button>
				<?php if ( $deleteable ) : ?>
					<button id="delete-field" type="button" class="form-editable-delete-btn mvl-simple-btn" 
						data-confirmation-title="<?php esc_attr_e( 'Delete Field', 'motors-car-dealership-classified-listings-pro' ); ?>"
						data-confirmation-message="<?php esc_attr_e( 'Are you sure you want to delete this field? This action cannot be undone.', 'motors-car-dealership-classified-listings-pro' ); ?>"
						data-confirmation-accept="<?php esc_attr_e( 'Cancel', 'motors-car-dealership-classified-listings-pro' ); ?>"
						data-confirmation-cancel="<?php esc_attr_e( 'Delete', 'motors-car-dealership-classified-listings-pro' ); ?>"
						data-confirmation-delete-btn-icon="">
						<i class="motors-icons-mvl-trash"></i>
					</button>
				<?php endif; ?>
			</div>
		</div>
		<div class="form-editable-content">
			<div class="form-editable-content-inner">
				<input type="text" id="<?php echo esc_attr( $field_id ); ?>" disabled readonly placeholder="<?php echo esc_attr( $field_name ); ?>" data-field-slug="<?php echo esc_attr( $field_slug ); ?>">
			</div>
		</div>
	</div>
	<input type="hidden" name="<?php echo esc_attr( $field_id ); ?>_config" value="<?php echo esc_attr( wp_json_encode( $all_field_config ) ); ?>">
</div>
