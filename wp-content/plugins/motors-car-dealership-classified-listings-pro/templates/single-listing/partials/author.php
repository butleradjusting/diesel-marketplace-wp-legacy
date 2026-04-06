<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$author_id = get_post_meta( get_the_ID(), 'stm_car_user', true );
$user_data = get_userdata( $author_id );

if ( $author_id && $user_data ) {
	$template = in_array( 'stm_dealer', $user_data->roles, true ) ? 'dealer' : 'user';
	do_action( 'stm_listings_load_template', "single-listing/partials/author/{$template}" );
}
