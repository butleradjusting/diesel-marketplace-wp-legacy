<?php
$special_class = '';
if ( isset( $special_car_data['special_car'] ) && ! empty( $special_car_data['special_car'] ) ) {
	$special_class = 'special_car';
}
?>
<div class="mvl-card-skins <?php echo esc_attr( $special_class ); ?> listing-list-loop stm-isotope-listing-item stm-listing-directory-list-loop mvl-list-card-skin <?php echo esc_attr( $skin ); ?>" data-listing-id="<?php echo esc_attr( $listing_id ); ?>" data-post-type="<?php echo esc_attr( $post_type ); ?>">
