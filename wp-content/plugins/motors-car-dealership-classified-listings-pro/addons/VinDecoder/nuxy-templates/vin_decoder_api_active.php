<?php
/**
 * Text field template.
 *
 * @var $field
 * @var $field_id
 * @var $field_value
 * @var $field_label
 * @var $field_name
 * @var $section_name
 * @var $field_readonly
 *
 */

wp_enqueue_script( 'motors_vindecoder_active', VIN_DECODER_PATH_URL . '/assets/admin/js/vindecoder_active.js', array( 'jquery' ), STM_LISTINGS_V, true );
?>

<vindecoder_active
	:fields="<?php echo esc_attr( $field ); ?>"
	:field_label="<?php echo esc_attr( $field_label ); ?>"
	:field_name="'<?php echo esc_attr( $field_name ); ?>'"
	:field_id="'<?php echo esc_attr( $field_id ); ?>'"
	:field_value="<?php echo esc_attr( $field_value ); ?>"
	:field_readonly="<?php echo esc_attr( $field_readonly ); ?>"
	:placeholder_text="'<?php echo esc_html__( 'Enter', 'motors-car-dealership-classified-listings-pro' ); ?>'"
	:copied_text="'<?php echo esc_html__( 'Copied', 'motors-car-dealership-classified-listings-pro' ); ?>'"
	@wpcfto-get-value="<?php echo esc_attr( $field_value ); ?> = $event">
</vindecoder_active>
