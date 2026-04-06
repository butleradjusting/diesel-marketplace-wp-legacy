<?php
global $listing_id;

$listing_id = isset( $listing_id ) ? $listing_id : get_the_ID();

$city_mpg    = get_post_meta( $listing_id, 'city_mpg', true );
$highway_mpg = get_post_meta( $listing_id, 'highway_mpg', true );

if ( $city_mpg || $highway_mpg ) : ?>
	<div class="single-listing-mpg">
		<div class="single-listing-mpg-item">
			<div class="single-listing-mpg-value"><?php echo ( ! empty( $city_mpg ) ) ? esc_attr( $city_mpg ) : '-'; ?></div>
			<div class="single-listing-mpg-label"><?php esc_html_e( 'City MPG', 'motors-car-dealership-classified-listings-pro' ); ?></div>
		</div>
		<i class="single-listing-mpg-icon motors-icons-gas-pump"></i>
		<div class="single-listing-mpg-item">
			<div class="single-listing-mpg-value"><?php echo ( ! empty( $highway_mpg ) ) ? esc_attr( $highway_mpg ) : '-'; ?></div>
			<div class="single-listing-mpg-label"><?php esc_html_e( 'HWY MPG', 'motors-car-dealership-classified-listings-pro' ); ?></div>
		</div>
	</div>
<?php endif; ?>
