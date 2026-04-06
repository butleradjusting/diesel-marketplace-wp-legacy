<?php
global $listing_id;
$listing_id = ( is_null( $listing_id ) ) ? get_the_ID() : $listing_id;
$sellOnline = apply_filters( 'motors_vl_get_nuxy_mod', false, 'enable_woo_online' );
$price      = get_post_meta( $listing_id, 'price', true );
$sale_price = get_post_meta( $listing_id, 'sale_price', true );
if ( ! empty( $sale_price ) ) {
	$price = $sale_price;
}
$stock_qnty = get_post_meta( $listing_id, 'stm_car_stock', true );
?>

<?php if ( $sellOnline ) : ?>
	<div class="buy-car-online">
		<a id="buy-car-online" class="buy-car-online-btn <?php echo ! empty( $stock_qnty ) ? esc_attr( 'in_stock' ) : esc_attr( 'out_stock' ); ?> <?php echo esc_attr( $sell_online_button_icon_position ); ?> <?php echo esc_attr( $sell_online_button_alignment ); ?>" href="#" data-id="<?php echo esc_attr( $listing_id ); ?>" data-price="<?php echo ! empty( $stock_qnty ) ? esc_attr( $price ) : ''; ?>" >
			<?php echo wp_kses( apply_filters( 'stm_dynamic_icon_output', $sell_online_button_icon ), apply_filters( 'stm_ew_kses_svg', array() ) ); ?>
			<?php echo esc_html( $sell_online_button_text ); ?>
		</a>
		<?php if ( ! empty( $sell_online_show_stock_number ) ) : ?>
			<p class="buy-car-online-stock <?php echo ! empty( $stock_qnty ) ? esc_attr( 'in_stock' ) : esc_attr( 'out_stock' ); ?> <?php echo esc_attr( $sell_online_stock_alignment ); ?>">
				<?php if ( ! empty( $stock_qnty ) ) : ?>
					<?php echo esc_html( $stock_qnty . ' ' . $sell_online_stock_text ); ?>
				<?php else : ?>
					<?php echo esc_html( $sell_online_out_of_stock_text ); ?>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
<?php else : ?>
	<div class="buy-car-online">
		<a id="buy-car-online" class="buy-car-online-btn out_stock" href="#">
			<?php echo wp_kses( apply_filters( 'stm_dynamic_icon_output', $sell_online_button_icon ), apply_filters( 'stm_ew_kses_svg', array() ) ); ?>
			<?php esc_html_e( 'Please Turn On Sell Online', 'motors-car-dealership-classified-listings-pro' ); ?>
		</a>
	</div>
<?php endif; ?>
