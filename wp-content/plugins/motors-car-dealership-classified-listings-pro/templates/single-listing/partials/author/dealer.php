<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$listing_id   = ! isset( $listing_id ) ? get_the_ID() : $listing_id;
$dealer_id    = get_post_meta( $listing_id, 'stm_car_user', true );
$user_fields  = apply_filters( 'stm_get_user_custom_fields', $dealer_id );
$user_data    = get_userdata( $dealer_id );
$rating       = \MotorsVehiclesListing\User\UserReviewsController::get_reviews( $dealer_id );
$dealer_image = get_the_author_meta( 'stm_dealer_image', $dealer_id );
$dealer_logo  = $user_fields['logo'];
?>
<a class="single-listing-dealer" href="<?php echo esc_url( apply_filters( 'stm_get_author_link', $dealer_id ) ); ?>">
	<span class="single-listing-dealer-name h3"><?php echo wp_kses_post( apply_filters( 'stm_display_user_name', $dealer_id, '', '', '' ) ); ?></span>
	<span class="single-listing-dealer-data">
		<?php if ( isset( $rating['average_width'] ) ) : ?>
		<div class="single-listing-dealer-rating-container">
		<span class="single-listing-dealer-rating-empty">
			<span class="single-listing-dealer-rating-filled" style="width:<?php echo esc_attr( $rating['average_width'] ); ?>"></span>
		</span>
			<?php if ( isset( $rating['count'] ) ) : ?>
		<div class="single-listing-dealer-rating-count">
			<span class="single-listing-dealer-rating-count-reviews">(<?php echo esc_html__( 'Reviews', 'motors-car-dealership-classified-listings-pro' ); ?></span>
			<span class="single-listing-dealer-rating-count-number"><?php echo esc_html( $rating['count'] ); ?>)</span>
		</div>
		<?php endif; ?>
		</div>
		<?php endif; ?>
		<span class="single-listing-dealer-image-outer">
		<?php if ( ! empty( $dealer_logo ) ) : ?>
			<img class="single-listing-dealer-image" src="<?php echo esc_url( $dealer_logo ); ?>"/>
		<?php else : ?>
			<img class="single-listing-dealer-image" src="<?php echo esc_url( apply_filters( 'motors_vl_dealer_logo_placeholder', '' ) ); ?>"/>
		<?php endif; ?>
		</span>
	</span>
</a>
