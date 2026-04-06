<?php
defined( 'ABSPATH' ) || exit;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig;

mvl_enqueue_header_scripts_styles( array( 'mvl-forms' ) );

/** @var FormConfig $form_config */
$form_config = Config::instance_of( $form_slug );

$listing_id    = get_queried_object_id();
$listing_title = apply_filters( 'stm_generate_title_from_slugs', get_the_title( $listing_id ), $listing_id );
if ( empty( $listing_title ) ) {
	$listing_title = 'Ferrari F40 1990';
}

$form_title = $form_config->get_title( $saved_values, $fields, esc_html__( 'Request Car Price', 'motors-car-dealership-classified-listings-pro' ) );
$form_icon  = $form_config->get_icon( $saved_values, $fields, 'motors-icons-steering-wheel-skin' );

$recaptcha_enabled    = apply_filters( 'motors_vl_get_nuxy_mod', 0, 'enable_recaptcha' );
$recaptcha_public_key = apply_filters( 'motors_vl_get_nuxy_mod', '', 'recaptcha_public_key' );
$recaptcha_secret_key = apply_filters( 'motors_vl_get_nuxy_mod', '', 'recaptcha_secret_key' );

if ( ! empty( $recaptcha_enabled ) && $recaptcha_enabled && ! empty( $recaptcha_public_key ) && ! empty( $recaptcha_secret_key ) ) {
	wp_enqueue_script( 'google-recaptcha' );
}
?>
<div class="modal mvl-modal-form mvl-fe-form-request-car-price" id="get-car-price" tabindex="-1" role="dialog" aria-labelledby="myModalLabelGetCarPrice">
	<div class="modal-dialog" role="document">
		<div class="modal-content mvl-modal-form-content">
			<div id="request-car-price" class="mvl-fe-form">
				<div id="mvl-modal-form-header" class="mvl-modal-form-header">
					<div class="modal-header-info">
						<div class="modal-header-title">
							<?php if ( ! empty( $form_icon ) ) : ?>
								<i class="<?php echo esc_attr( $form_icon ); ?>"></i>
							<?php endif; ?>
							<div class="modal-header-title-content">
								<h3 class="modal-title" id="myModalLabelGetCarPrice">
									<?php echo wp_kses_post( $form_title ); ?>
								</h3>
								<div class="test-drive-car-name">
									<?php echo wp_kses_post( $listing_title ); ?>
								</div>
							</div>
						</div>
					</div>
					<i class="modal-close motors-icons-close-times" data-dismiss="modal"></i>
				</div>
				<div class="modal-body mvl-modal-form-body">
					<div class="mvl-request-car-price-form mvl-fe-form-request-car-price" data-form-slug="<?php echo esc_attr( $form_slug ); ?>">
						<form class="mvl-form" method="post" enctype="multipart/form-data">
							<div class="mvl-form-wrapper">
								<div class="mvl-form-inner">
									<?php
									foreach ( $fields as $field_id => $field_config ) {
										$form_config->render_field( $field_id, $field_config, $saved_values, array( 'header', 'button' ) );
									}
									?>
								</div>

								<div class="mvl-form-button-wrapper">
									<?php
									$button_field_id = $form_slug . '_request';
									$button_config   = $fields[ $button_field_id ] ?? array();

									$button_text_to_show = $form_config->get_button_text(
										$button_field_id,
										$saved_values,
										$fields
									);

									$button_settings  = $button_config['settings'] ?? array();
									$button_type_attr = $button_settings['button_type'] ?? 'submit';
									$button_style     = $button_settings['button_style'] ?? 'primary';
									?>
									<div class="mvl-form-field">
										<?php if ( ! empty( $recaptcha_enabled ) && $recaptcha_enabled && ! empty( $recaptcha_public_key ) && ! empty( $recaptcha_secret_key ) ) : ?>
											<script>
												window.onSubmitRequestCarPrice = function(token) {
													jQuery('.mvl-request-car-price-form form').submit();
												};
											</script>
											<button type="submit" class="g-recaptcha mvl-btn mvl-<?php echo esc_attr( $button_style ); ?>-btn" 
												data-sitekey="<?php echo esc_attr( $recaptcha_public_key ); ?>"
												data-callback="onSubmitRequestCarPrice">
												<?php echo esc_html( $button_text_to_show ); ?>
											</button>
										<?php else : ?>
											<button type="<?php echo esc_attr( $button_type_attr ); ?>" class="mvl-btn mvl-<?php echo esc_attr( $button_style ); ?>-btn">
												<?php echo esc_html( $button_text_to_show ); ?>
											</button>
										<?php endif; ?>
									</div>
								</div>
							</div>
							<input name="vehicle_id" type="hidden" value="<?php echo esc_attr( $listing_id ); ?>"/>
							<input name="vehicle_name" type="hidden" value="<?php echo esc_attr( $listing_title ); ?>"/>
							<input type="hidden" name="form_slug" value="<?php echo esc_attr( $form_slug ); ?>"/>
							<?php wp_nonce_field( 'stm_car_price_nonce', 'security' ); ?>
						</form>
					</div>
					<div class="stm-sell-a-car-loader">
						<div class="stm-loader">
							<div class="stm-loader-inner">
								<div class="stm-loader circle">
									<div></div>
									<div></div>
								</div>
							</div>
						</div>
					</div>
					<div class="mvl-form-error hidden"></div>
					<div class="mvl-form-success hidden"></div>
				</div>
			</div>
		</div>
	</div>
</div>
