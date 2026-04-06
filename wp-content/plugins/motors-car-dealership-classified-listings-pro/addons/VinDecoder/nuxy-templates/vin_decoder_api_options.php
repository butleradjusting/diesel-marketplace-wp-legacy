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
$field_name   = getProviderKey( $field_name )[0];

foreach ( $all_decoders as $decoder ) {
	if ( $decoder::$settings_key === $field_name ) {
		$title = $decoder::$title;
	}
}
?>

<div class="vin_decoder_api_options_title">
	<h2>
		<?php echo esc_html( $title ); ?>
		<?php esc_html_e( 'API Options', 'motors-car-dealership-classified-listings-pro' ); ?>
	</h2>
	<p>
		<?php esc_html_e( 'API integrations select listing categories to autofill.', 'motors-car-dealership-classified-listings-pro' ); ?>
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=listing_categories' ) ); ?>" target="_blank">
			<?php esc_html_e( 'Custom Fields', 'motors-car-dealership-classified-listings-pro' ); ?>
		</a>
	</p>
</div>
<div class="vin_decoder_api_selects">
