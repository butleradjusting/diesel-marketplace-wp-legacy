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

$name          = getProviderKey( $field_name );
$all_decoders  = getAllProviders();
$test_vin      = '';
$key           = $name[0];
$vin_eu_api    = '';
$vin_eu_secret = '';
$username      = '';
$password      = '';
foreach ( $all_decoders as $decoder ) {
	if ( $decoder::$settings_key === $key && property_exists( $decoder, 'test_vin' ) ) {
		$test_vin = $decoder::$test_vin;
	}
}
if ( 'vin-eu' === $key ) {
	$vin_eu_api    = "['vin-eu_api_key']";
	$vin_eu_secret = "['vin-eu_secret_key']";
}
if ( 'vin-eu-history' === $key ) {
	$vin_eu_api    = "['vin-eu-history_api_key']";
	$vin_eu_secret = "['vin-eu-history_secret_key']";
}
if ( 'israel-vin' === $key ) {
	$vin_eu_api    = "['israel-vin_list_key']";
	$vin_eu_secret = "['israel-vin_other_key']";
}
if ( 'vin-audit-history' === $key ) {
	$vin_eu_api = "['vin-audit-history_api_key']";
	$username   = "['vin-audit-history_username']";
	$password   = "['vin-audit-history_password']";
}

wp_enqueue_script( 'motors_vindecoder_text', VIN_DECODER_PATH_URL . '/assets/admin/js/vindecoder_text.js', array( 'jquery' ), STM_LISTINGS_V, true );
?>

<vindecoder_text
	:fields="<?php echo esc_attr( $field ); ?>"
	:vin_eu_api="data['<?php echo esc_attr( $section_name ); ?>']['fields']<?php echo esc_attr( $vin_eu_api ); ?>"
	:vin_eu_secret="data['<?php echo esc_attr( $section_name ); ?>']['fields']<?php echo esc_attr( $vin_eu_secret ); ?>"
	:username="data['<?php echo esc_attr( $section_name ); ?>']['fields']<?php echo esc_attr( $username ); ?>"
	:password="data['<?php echo esc_attr( $section_name ); ?>']['fields']<?php echo esc_attr( $password ); ?>"
	:field_label="<?php echo esc_attr( $field_label ); ?>"
	:field_name="'<?php echo esc_attr( $name[0] ); ?>'"
	:api_type="'<?php echo esc_attr( $name[1] ); ?>'"
	:field_id="'<?php echo esc_attr( $field_id ); ?>'"
	:test_vin="'<?php echo esc_attr( $test_vin ); ?>'"
	:field_value="<?php echo esc_attr( $field_value ); ?>"
	:field_readonly="<?php echo esc_attr( $field_readonly ); ?>"
	:placeholder_text="'<?php echo esc_html__( 'Enter', 'motors-car-dealership-classified-listings-pro' ); ?>'"
	:copied_text="'<?php echo esc_html__( 'Copied', 'motors-car-dealership-classified-listings-pro' ); ?>'"
	@wpcfto-get-value="<?php echo esc_attr( $field_value ); ?> = $event">
</vindecoder_text>
