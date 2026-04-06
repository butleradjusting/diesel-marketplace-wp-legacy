<?php
/**
 * @var $field
 * @var $field_id
 * @var $field_value
 * @var $field_label
 * @var $field_name
 * @var $section_name
 */

$all_decoders    = getAllProviders();
$options         = get_option( 'stm_vin_decoders_settings' );
$active_provider = $options['vin_decoder_api_active'];
?>

<div class="vin_decoder_general_field">
	<h2 class="vin_decoder_general_title"><?php esc_html_e( 'VIN Decoder Providers', 'motors-car-dealership-classified-listings-pro' ); ?></h2>
	<p class="vin_decoder_general_text"><?php esc_html_e( 'API Providers delivering detailed vehicle specs through VIN decoding.', 'motors-car-dealership-classified-listings-pro' ); ?> <a href="https://docs.stylemixthemes.com/motors-car-dealer-classifieds-and-listing/motors-pro-addons/vin-decoder" target="_blank"><?php esc_html_e( 'Learn more', 'motors-car-dealership-classified-listings-pro' ); ?></a></p>
	<?php if ( ! empty( $all_decoders ) ) : ?>
		<div class="vin_decoder_general_services">
			<?php
			foreach ( $all_decoders as $decoder ) :
				if ( $decoder instanceof Vin_Decoder ) :
					?>
					<div class="vin_decoder_general_service">
						<?php if ( $decoder::$logo ) : ?>
							<div class="vin_decoder_general_service_logo">
								<img src="<?php echo esc_attr( $decoder::$logo ); ?>" alt="">
							</div>
						<?php endif; ?>
						<?php if ( $decoder::$title ) : ?>
							<div class="vin_decoder_general_service_title">
								<?php echo esc_html( $decoder::$title ); ?>
							</div>
						<?php endif; ?>
						<div class="vin_decoder_general_service_bottom">
							<?php if ( ! empty( $active_provider ) && $decoder::$settings_key === $active_provider ) : ?>
								<span class="active">
									<?php esc_html_e( 'Active', 'motors-car-dealership-classified-listings-pro' ); ?>
								</span>
							<?php endif; ?>
							<a href="#" data-type="specification" data-service="vin_decoder_providers_<?php echo esc_attr( strtolower( str_replace( ' ', '-', $decoder::$title ) ) ); ?>" class="vin_decoder_general_service_link">
								<?php esc_html_e( 'Settings', 'motors-car-dealership-classified-listings-pro' ); ?>
							</a>
						</div>
					</div>
					<?php
				endif;
			endforeach;
			?>
		</div>
	<?php endif; ?>
</div>
