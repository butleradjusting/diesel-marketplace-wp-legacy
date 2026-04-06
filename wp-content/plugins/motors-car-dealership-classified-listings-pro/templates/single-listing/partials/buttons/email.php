<?php
defined( 'ABSPATH' ) || exit; // Exit if accessed directly
global $listing_id;

$listing_id    = ( is_null( $listing_id ) ) ? get_the_ID() : $listing_id;
$user_added_by = get_post_meta( $listing_id, 'stm_car_user', true );
$user_fields   = apply_filters( 'stm_get_user_custom_fields', $user_added_by );
$email_enabled = apply_filters( 'motors_vl_get_nuxy_mod', false, 'stm_show_seller_email' );

if ( $email_enabled ) :
	?>
<a class="single-listing-email-button" href="#contact-form-title">
	<i aria-hidden="true" class="fas fa-envelope"></i>
	<?php echo esc_html__( 'Message us', 'motors-car-dealership-classified-listings-pro' ); ?>
</a>
<?php endif; ?>
