<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$listing_id  = ! isset( $listing_id ) ? get_the_ID() : $listing_id;
$author_id   = get_post_meta( $listing_id, 'stm_car_user', true );
$user_fields = apply_filters( 'stm_get_user_custom_fields', $author_id );
$user_data   = get_userdata( $author_id );
?>
<a class="single-listing-author" href="<?php echo esc_url( apply_filters( 'stm_get_author_link', $author_id ) ); ?>">
	<?php if ( ! empty( $user_fields['image'] ) ) : ?>
		<img class="single-listing-author-avatar" src="<?php echo esc_url( $user_fields['image'] ); ?>"/>
	<?php else : ?>
		<i class="motors-icons-user single-listing-author-icon"></i>
	<?php endif; ?>
	<span class="single-listing-author-data">
		<span class="single-listing-author-name h3"><?php echo wp_kses_post( apply_filters( 'stm_display_user_name', $author_id, '', '', '' ) ); ?></span>
		<span class="single-listing-author-role"><?php esc_html_e( 'Private Seller', 'motors-car-dealership-classified-listings-pro' ); ?></span>
	</span>
</a>
