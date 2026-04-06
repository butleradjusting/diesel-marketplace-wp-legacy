<?php
defined( 'ABSPATH' ) || exit;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig;

$form_config = Config::instance_of( $form_slug );

$button_text = $form_config->get_button_text(
	$form_slug . '_send_message',
	$saved_values,
	$fields
);

$listing_id    = get_queried_object_id();
$listing_title = apply_filters( 'stm_generate_title_from_slugs', get_the_title( $listing_id ), $listing_id );
if ( empty( $listing_title ) ) {
	$listing_title = get_the_title( $listing_id );
}

$terms_service      = apply_filters( 'motors_vl_get_nuxy_mod', '', 'terms_service' );
$terms_service_text = __( 'Terms of Service', 'motors-car-dealership-classified-listings-pro' );
$terms_service_link = $terms_service ? get_the_permalink( $terms_service ) : '';

$recaptcha_enabled    = apply_filters( 'motors_vl_get_nuxy_mod', 0, 'enable_recaptcha' );
$recaptcha_public_key = apply_filters( 'motors_vl_get_nuxy_mod', '', 'recaptcha_public_key' );
$recaptcha_secret_key = apply_filters( 'motors_vl_get_nuxy_mod', '', 'recaptcha_secret_key' );

mvl_enqueue_header_scripts_styles( array( 'mvl-forms' ) );

if ( ! empty( $recaptcha_enabled ) && $recaptcha_enabled && ! empty( $recaptcha_public_key ) && ! empty( $recaptcha_secret_key ) ) {
	wp_enqueue_script( 'google-recaptcha' );
}

?>
<div class="single-listing-contact-form-title h2" id="contact-form-title">
	<?php esc_html_e( 'Message to Dealer', 'motors-car-dealership-classified-listings-pro' ); ?>
</div>
<div class="mvl-fe-form-container">
	<div class="mvl-contact-dealer-form mvl-fe-form-contact-dealer" data-form-slug="<?php echo esc_attr( $form_slug ); ?>">
		<form class="mvl-contact-dealer-form mvl-form" method="post">
			<div class="mvl-form-inner">
				<?php
				foreach ( $fields as $field_id => $field_config ) {
					$form_config->render_field( $field_id, $field_config, $saved_values );
				}
				?>
			</div>
			<input type="hidden" name="contact_form[listing_id]" value="<?php echo esc_attr( $listing_id ); ?>"/>
			<input type="hidden" name="contact_form[listing_title]" value="<?php echo esc_attr( $listing_title ); ?>"/>
			<input type="hidden" name="form_slug" value="<?php echo esc_attr( $form_slug ); ?>"/>
			<?php wp_nonce_field( 'stm_security_nonce', 'security' ); ?>
			<div class="single-listing-contact-form-button-wrapper">
				<label class="single-listing-contact-policy-label form-checker" for="contact-form-privacy-policy">
					<input data-uniform="false" data-name="<?php echo esc_html__( 'Privacy Policy', 'motors-car-dealership-classified-listings-pro' ); ?>" class="single-listing-contact-form-policy" type="checkbox" name="contact_form[privacy_policy]" id="contact-form-privacy-policy">
					<span class="single-listing-contact-form-unchecked"></span>
					<span class="single-listing-contact-form-checked"></span>
					<?php esc_html_e( 'I agree to the ', 'motors-car-dealership-classified-listings-pro' ); ?>
					<?php if ( $terms_service_link ) : ?>
						<a href="<?php echo esc_url( $terms_service_link ); ?>" target="_blank" title="<?php echo esc_attr( $terms_service_text ); ?>">
							<?php echo esc_html( $terms_service_text ); ?>
						</a>
					<?php endif; ?>
				</label>
				<?php if ( ! empty( $recaptcha_enabled ) && $recaptcha_enabled && ! empty( $recaptcha_public_key ) && ! empty( $recaptcha_secret_key ) ) : ?>
					<script>
						window.onSubmitContactDealer = function(token) {
							jQuery('.mvl-contact-dealer-form form').submit();
						};
					</script>
					<button type="submit" class="g-recaptcha mvl-primary-btn mvl-btn" 
						data-sitekey="<?php echo esc_attr( $recaptcha_public_key ); ?>"
						data-callback="onSubmitContactDealer">
						<?php echo esc_html( $button_text ); ?>
					</button>
				<?php else : ?>
					<button type="submit" class="mvl-primary-btn mvl-btn">
						<?php echo esc_html( $button_text ); ?>
					</button>
				<?php endif; ?>
			</div>
		</form>
	</div>
	<div class="mvl-form-error hidden"></div>
	<div class="mvl-form-success hidden"></div>
</div>
