<?php
$show_favorite = apply_filters( 'motors_vl_get_nuxy_mod', false, 'enable_favorite_items' );
if ( ! empty( $show_favorite ) && $show_favorite ) :
	?>
	<div
			class="stm-listing-favorite"
			data-id="<?php echo esc_attr( get_the_ID() ); ?>"
			title="<?php esc_attr_e( 'Favorite', 'motors-car-dealership-classified-listings-pro' ); ?>"
			data-toggle="tooltip"
			data-placement="top"
			data-container="body"
			data-original-title="<?php esc_attr_e( 'Favorite', 'motors-car-dealership-classified-listings-pro' ); ?>">
		<i class="motors-icons-actions-fav-white"></i>
	</div>
<?php endif; ?>
