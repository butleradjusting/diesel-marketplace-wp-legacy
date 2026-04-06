<?php
defined( 'ABSPATH' ) || exit; // Exit if accessed directly

$show_trade_in = apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_trade_in' );

if ( $show_trade_in ) :
	?>
<a href="#trade-in" data-toggle="modal" data-target="#trade-in" class="single-listing-trade-button">
	<i class="motors-icons-trade"></i>
	<span><?php esc_html_e( 'Trade in form', 'motors-car-dealership-classified-listings-pro' ); ?></span>
</a>
<?php endif; ?>
