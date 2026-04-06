<?php
$view_details = $__vars['veiw_details_grid'];
$class        = '';
if ( isset( $grid_action_buttons ) && in_array( true, $grid_action_buttons, true ) ) {
	$class = 'has-actions';
}
?>

<div class="<?php echo esc_attr( $skin ); ?> mvl-price-grid-card <?php echo esc_attr( $class ); ?>">
	<div class="mvl-price-grid-card-inner">
		<a href="<?php echo esc_url( get_the_permalink() ); ?>">
			<div class="mvl-price-inner-wrapper">
				<div class="mvl-price">
				<div class="normal-price mvl-normal-price <?php echo esc_attr( ! empty( $sale_price ) ? 'has-sale-price' : '' ); ?>"><?php echo esc_attr( apply_filters( 'stm_filter_price_view', '', $price ) ); ?></div>
				<?php if ( ! empty( $sale_price ) && $price !== $sale_price ) : ?>
					<div class="sale-price mvl-sale-price"><?php echo esc_attr( apply_filters( 'stm_filter_price_view', '', $sale_price ) ); ?></div>
				<?php endif; ?>
				</div>
				<?php
				if ( isset( $certificates ) && ! empty( array_filter( $certificates ) ) ) {
					do_action( 'stm_listings_load_template', 'listing-cars/grid/parts/certificates', $certificates );
				}
				?>
			</div>
		</a>
		<?php if ( $view_details ) : ?>
			<div class="mvl-view-listing">
				<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="mvl_view_listing_link">
					<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_view_detail_icon_grid', 'motors-icons-arrow-top-right' ) ); ?>
					<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_view_details_title_grid' ) ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</div>
