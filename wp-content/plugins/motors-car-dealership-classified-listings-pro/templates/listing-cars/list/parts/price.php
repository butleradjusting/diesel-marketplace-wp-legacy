<?php
$class = '';
if ( isset( $list_action_buttons ) && $list_action_buttons ) {
	$class = 'has-actions';
}
$certificates['skin'] = $skin;
?>

<div class="<?php echo esc_attr( $skin ); ?> mvl-price-list-card">
	<div class="mvl-price-list-card-inner <?php echo esc_attr( $class ); ?>">
		<a href="<?php echo esc_url( get_the_permalink() ); ?>">
			<div class="mvl-price <?php echo esc_attr( ! empty( $sale_price ) ? 'has-sale-price' : '' ); ?>">
				<div class="normal-price mvl-normal-price <?php echo esc_attr( ! empty( $sale_price ) ? 'has-sale-price' : '' ); ?>"><?php echo esc_attr( apply_filters( 'stm_filter_price_view', '', $price ) ); ?></div>
				<?php if ( ! empty( $sale_price ) && $price !== $sale_price ) : ?>
						<div class="sale-price mvl-sale-price"><?php echo esc_attr( apply_filters( 'stm_filter_price_view', '', $sale_price ) ); ?></div>
					<?php endif; ?>
			</div>
		</a>
		<?php
		if ( 'skin_1' === $skin && ( ! empty( array_filter( $certificates ) ) ) ) {
			do_action( 'stm_listings_load_template', 'listing-cars/list/parts/certificates', $certificates );
		}
		?>
		<?php if ( 'skin_1' === $skin && apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_view_details_button_list' ) ) : ?>
			<div class="mvl-view-listing">
				<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="mvl_view_listing_link">
					<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_view_detail_icon_grid', 'motors-icons-arrow-top-right' ) ); ?>
					<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_view_details_title_list' ) ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</div>
