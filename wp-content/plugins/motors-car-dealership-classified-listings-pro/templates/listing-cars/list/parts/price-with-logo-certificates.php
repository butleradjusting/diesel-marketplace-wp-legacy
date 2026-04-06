<?php
$show_logo = apply_filters( 'motors_vl_get_nuxy_mod', '', 'list_skin_show_logo' );
$terms     = get_the_terms( $listing_id, $show_logo );

if ( ! empty( $terms ) ) {
	foreach ( $terms as $term ) {
		$term_id    = $term->term_id;
		$term_image = get_term_meta( $term_id, 'stm_image', true );
		$metadata   = wp_get_attachment_metadata( $term_image );
		$image_url  = wp_get_attachment_image_url( $term_image, 'medium' );
	}
}
$class = '';
if ( isset( $list_action_buttons ) && $list_action_buttons ) {
	$class = 'has-actions';
}
$certificates['skin'] = $skin;
?>

<div class="<?php echo esc_attr( $skin ); ?> mvl-price-list-card">
	<div class="mvl-price-list-card-inner <?php echo esc_attr( $class ); ?>">
		<a href="<?php echo esc_url( get_the_permalink() ); ?>">
			<div class="mvl-price-wrapp">
				<div class="mvl-price <?php echo esc_attr( ! empty( $sale_price ) ? 'has-sale-price' : '' ); ?>">
					<div class="normal-price mvl-normal-price <?php echo esc_attr( ! empty( $sale_price ) ? 'has-sale-price' : '' ); ?>"><?php echo esc_attr( apply_filters( 'stm_filter_price_view', '', $price ) ); ?></div>
					<?php if ( ! empty( $sale_price ) && $price !== $sale_price ) : ?>
							<div class="sale-price mvl-sale-price"><?php echo esc_attr( apply_filters( 'stm_filter_price_view', '', $sale_price ) ); ?></div>
					<?php endif; ?>
				</div>
				<?php if ( ! empty( $show_logo ) && ! empty( $image_url ) ) : ?>
					<div class="mvl_listing_logo">
						<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( get_the_title( get_the_ID() ) ); ?>"/>
					</div>
				<?php endif; ?>
			</div>
		</a>
		<?php
		if ( ( ! empty( array_filter( $certificates ) ) ) ) {
			do_action( 'stm_listings_load_template', 'listing-cars/list/parts/certificates', $certificates );
		}
		?>
		<?php if ( apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_view_details_button_list' ) ) : ?>
			<div class="mvl-view-listing">
				<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="mvl_view_listing_link">
					<i class="motors-icons-arrow-top-right"></i>
					<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_view_details_title_list' ) ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</div>
