<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$author_id        = get_post_meta( get_the_ID(), 'stm_car_user', true );
$show_whatsapp    = apply_filters( 'motors_vl_get_nuxy_mod', false, 'stm_show_seller_whatsapp' );
$whatsapp_message = apply_filters( 'motors_vl_get_nuxy_mod', '', 'stm_whatsapp_massage' );
$user_fields      = apply_filters( 'stm_get_user_custom_fields', $author_id );
$phone            = isset( $user_fields['phone'] ) && $user_fields['phone'] ? $user_fields['phone'] : '';
$whatsapp_number  = isset( $user_fields['stm_whatsapp_number'] ) && $user_fields['stm_whatsapp_number'] ? $phone : '';
$whatsapp_message = strtr(
	$whatsapp_message,
	array(
		'{{listing_url}}'   => get_the_permalink( get_the_ID() ),
		'{{listing_title}}' => get_the_title( get_the_ID() ),
	)
);
$whatsapp_link    = $whatsapp_number ? 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode( $whatsapp_message ) : '';


if ( $show_whatsapp && $whatsapp_link ) :
	?>
<a class="single-listing-whatsapp-button" href="<?php echo esc_url( $whatsapp_link ); ?>" target="_blank">
	<i class="motors-icons-whatsapp"></i>
	<?php echo esc_html__( 'Chat via WhatsApp', 'motors-car-dealership-classified-listings-pro' ); ?>
</a>
	<?php
endif;
