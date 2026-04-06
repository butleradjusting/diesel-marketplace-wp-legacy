<?php
/**
 * @var $field
 * @var $field_id
 * @var $field_value
 * @var $field_label
 * @var $field_name
 * @var $section_name
 */

$all_decoders = getAllProviders();
$title        = '';
$logo         = '';
$description  = '';
$allowed_html = array(
	'a' => array(
		'href'  => array(),
		'title' => array(),
	),
);

foreach ( $all_decoders as $decoder ) {
	if ( $decoder::$settings_key === $field_name ) {
		$title       = $decoder::$title;
		$logo        = $decoder::$logo;
		$description = $decoder::$description;
	}
}
$options         = get_option( 'stm_vin_decoders_settings' );
$active_provider = $options['vin_decoder_api_active'];
$active_class    = '';
if ( $field_name === $active_provider ) {
	$active_class = 'active';
}
?>
	<div>
		<div class="vin-decoder-providers-title">
			<div class="left">
				<h2>
					<?php echo esc_html( $title ); ?>
				</h2>
				<p>
					<?php echo wp_kses( $description, $allowed_html ); ?>
				</p>
			</div>
			<div class="logo">
				<img src="<?php echo esc_attr( $logo ); ?>" alt="<?php echo esc_html( $title ); ?>">
			</div>
		</div>
		<div class="wpcfto_generic_field wpcfto_generic_checkbox">
			<div class="wpcfto-field-aside">
				<label class="wpcfto-field-aside__label">
					<?php esc_html_e( 'Activate API Method', 'motors-car-dealership-classified-listings-pro' ); ?>
				</label>
				<div class="wpcfto-field-description wpcfto-field-description__before description">
					<?php esc_html_e( 'Set this method as the default choice for seamless integration.', 'motors-car-dealership-classified-listings-pro' ); ?>
				</div>
			</div>
			<div class="wpcfto-field-content">
				<div class="wpcfto-admin-checkbox">
					<label>
						<div class="wpcfto-admin-checkbox-wrapper is_toggle <?php echo esc_attr( $active_class ); ?>">
							<div class="wpcfto-checkbox-switcher"></div>
							<input class="vin_decoder_active_api" type="checkbox" value="<?php echo esc_attr( $field_name ); ?>"/>
						</div>
					</label>
				</div>
			</div>
		</div>
	</div>
