<?php
defined( 'ABSPATH' ) || exit; // Exit if accessed directly

$show_offer_price = apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_offer_price' );

if ( $show_offer_price ) :
	?>
<a href="#trade-offer" data-toggle="modal" data-target="#trade-offer" class="single-listing-offer-button">
	<i class="motors-icons-cash"></i>
	<span><?php esc_html_e( 'Make an offer price', 'motors-car-dealership-classified-listings-pro' ); ?></span>
</a>
<?php endif; ?>
