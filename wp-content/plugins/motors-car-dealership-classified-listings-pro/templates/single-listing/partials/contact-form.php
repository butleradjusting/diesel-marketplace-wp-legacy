<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
wp_enqueue_script( 'mvl-pro-contact-form' );
$terms_service      = apply_filters( 'motors_vl_get_nuxy_mod', '', 'terms_service' );
$terms_service_text = __( 'Terms of Service', 'motors-car-dealership-classified-listings-pro' );
$terms_service_link = $terms_service ? get_the_permalink( $terms_service ) : '';
$inputs_names       = array(
	'name'           => __( 'Name', 'motors-car-dealership-classified-listings-pro' ),
	'email'          => __( 'Email', 'motors-car-dealership-classified-listings-pro' ),
	'phone'          => __( 'Phone', 'motors-car-dealership-classified-listings-pro' ),
	'message'        => __( 'Message', 'motors-car-dealership-classified-listings-pro' ),
	'privacy_policy' => __( 'Privacy Policy', 'motors-car-dealership-classified-listings-pro' ),
);

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config;

$form_slug     = 'contact_dealer';
$form_config   = Config::instance_of( $form_slug );
$form_data     = $form_config ? $form_config->data() : array();
$saved_values  = $form_config ? $form_config->get_values() : array();
$fields        = $form_data['fields'] ?? array();
$addon_enabled = apply_filters( 'mvl_is_addon_enabled', false, 'forms_editor' );

if ( $form_config && ! empty( $fields ) && $addon_enabled ) :
	do_action(
		'stm_listings_load_template',
		'addons/forms-editor/page/partials/forms/contact-dealer',
		array(
			'form_slug'    => $form_slug,
			'fields'       => $fields,
			'saved_values' => $saved_values,
		)
	);
else :
	?>
<div class="single-listing-contact-form-title h2" id="contact-form-title">
	<?php esc_html_e( 'Message to Dealer', 'motors-car-dealership-classified-listings-pro' ); ?>
</div>
<form class="single-listing-contact-form" method="post">
	<textarea data-name="Message" name="contact_form[message]" placeholder="<?php esc_html_e( 'Enter text', 'motors-car-dealership-classified-listings-pro' ); ?>"></textarea>
	<div class="single-listing-contact-form-content">
		<label class="single-listing-contact-form-label h5" for="contact-form-name">
			<?php echo esc_html( $inputs_names['name'] ); ?>
			<input data-name="<?php echo esc_html( $inputs_names['name'] ); ?>" type="text" required name="contact_form[name]" id="contact-form-name" placeholder="<?php esc_html_e( 'Enter name', 'motors-car-dealership-classified-listings-pro' ); ?>">
		</label>
		<label class="single-listing-contact-form-label h5" for="contact-form-email">
			<?php echo esc_html( $inputs_names['email'] ); ?>
			<input data-name="<?php echo esc_html( $inputs_names['email'] ); ?>" type="email" required name="contact_form[email]" id="contact-form-email" placeholder="<?php esc_html_e( 'Enter email', 'motors-car-dealership-classified-listings-pro' ); ?>">
		</label>
		<label class="single-listing-contact-form-label h5" for="contact-form-phone">
			<?php echo esc_html( $inputs_names['phone'] ); ?>
			<input data-name="<?php echo esc_html( $inputs_names['phone'] ); ?>" type="tel" inputmode="numeric" pattern="\d*" required name="contact_form[phone]" id="contact-form-phone" placeholder="<?php esc_html_e( 'Enter phone', 'motors-car-dealership-classified-listings-pro' ); ?>">
		</label>
	</div>
	<label class="single-listing-contact-policy-label" for="contact-form-privacy-policy">
		<input data-uniform="false" data-name="<?php echo esc_html( $inputs_names['privacy_policy'] ); ?>" class="single-listing-contact-form-policy" type="checkbox" name="contact_form[privacy_policy]" id="contact-form-privacy-policy">
		<span class="single-listing-contact-form-unchecked"></span>
		<span class="single-listing-contact-form-checked"></span>
		<?php esc_html_e( 'I agree to the ', 'motors-car-dealership-classified-listings-pro' ); ?>
		<?php if ( $terms_service_link ) : ?>
			<a href="<?php echo esc_url( $terms_service_link ); ?>" target="_blank" title="<?php echo esc_attr( $terms_service_text ); ?>">
				<?php echo esc_html( $terms_service_text ); ?>
			</a>
		<?php endif ?>
	</label>
	<button class="single-listing-contact-form-button" type="submit">
		<?php esc_html_e( 'Send message', 'motors-car-dealership-classified-listings-pro' ); ?>
	</button>
	<input type="hidden" name="contact_form[listing_id]" value="<?php echo esc_attr( get_the_ID() ); ?>">
	<input type="hidden" name="contact_form[listing_title]" value="<?php the_title(); ?>">
</form>
<?php endif; ?>
