<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$class_prefix             = isset( $class_prefix ) ? $class_prefix : 'single-listing-';
$enable_actions           = isset( $enable_actions ) ? $enable_actions : true;
$enable_instant_savings   = isset( $enable_instant_savings ) ? $enable_instant_savings : true;
$enable_price_description = isset( $enable_price_description ) ? $enable_price_description : true;
$listing_id               = ! isset( $listing_id ) ? get_the_ID() : $listing_id;

$price      = get_post_meta( $listing_id, 'price', true );
$sale_price = get_post_meta( $listing_id, 'sale_price', true );

$regular_price_label       = get_post_meta( $listing_id, 'regular_price_label', true );
$regular_price_description = get_post_meta( $listing_id, 'regular_price_description', true );
$special_price_label       = get_post_meta( $listing_id, 'special_price_label', true );
$instant_savings_label     = get_post_meta( $listing_id, 'instant_savings_label', true );

//Get text price field
$car_price_form       = get_post_meta( $listing_id, 'car_price_form', true );
$car_price_form_label = get_post_meta( $listing_id, 'car_price_form_label', true );

$savings         = 0;
$show_price      = true;
$show_sale_price = true;

if ( empty( $price ) ) {
	$show_price = false;
}

if ( empty( $sale_price ) ) {
	$show_sale_price = false;
}

if ( ! empty( $price ) && empty( $sale_price ) ) {
	$show_sale_price = false;
}

if ( ! empty( $price ) && ! empty( $sale_price ) ) {
	if ( intval( $price ) === intval( $sale_price ) ) {
		$show_sale_price = false;
	}
	$savings = intval( $price ) - intval( $sale_price );
}

if ( empty( $price ) && ! empty( $sale_price ) ) {
	$price           = $sale_price;
	$show_price      = true;
	$show_sale_price = false;
}

$container_tag       = 'div';
$container_attrs     = array();
$sell_online_enabled = apply_filters( 'motors_vl_get_nuxy_mod', false, 'enable_woo_online' );
$listing_sell_online = ( $sell_online_enabled ) ? (boolean) ! empty( get_post_meta( $listing_id, 'car_mark_woo_online', true ) ) : false;//phpcs:ignore

if ( $enable_actions ) {
	if ( $listing_sell_online && ( intval( $price ) || intval( $sale_price ) ) ) {
		$container_tag   = 'a';
		$container_attrs = array(
			'id'         => 'buy-car-online',
			'href'       => '#',
			'data-id'    => $listing_id,
			'data-price' => $price,
		);
	} elseif ( ! empty( $car_price_form ) && 'on' === $car_price_form ) {
		$container_tag   = 'a';
		$container_attrs = array(
			'href'        => '#',
			'data-toggle' => 'modal',
			'data-target' => '#get-car-price',
			'class'       => 'single-listing-price-button',
			'data-id'     => $listing_id,
			'data-title'  => get_the_title( $listing_id ),
		);
	}

	if ( isset( $data_mobile ) ) {
		$container_attrs['data-mobile'] = $data_mobile;
	}
	if ( isset( $data_tablet ) ) {
		$container_attrs['data-tablet'] = $data_tablet;
	}
	if ( isset( $data_desktop ) ) {
		$container_attrs['data-desktop'] = $data_desktop;
	}
}

$container_attrs['class'] = isset( $container_attrs['class'] ) ? $container_attrs['class'] . ' single-listing-price' : 'single-listing-price';

?>
<?php if ( $enable_actions ) : ?>
	<<?php echo esc_attr( $container_tag ); ?>
	<?php
	foreach ( $container_attrs as $attr => $value ) :
		echo ' ' . esc_html( $attr );
		?>
	="<?php echo esc_attr( $value ); ?>" <?php endforeach; ?>>
	<?php if ( $listing_sell_online || ( ! empty( $car_price_form ) && 'on' === $car_price_form ) ) : ?>
		<?php if ( $listing_sell_online ) : ?>
			<span class="<?php echo esc_attr( $class_prefix ); ?>price-header">
				<i class="motors-icons-payment_listing"></i>
				<?php echo esc_html_e( 'BUY CAR ONLINE', 'motors-car-dealership-classified-listings-pro' ); ?>
			</span>
		<?php else : ?>
			<i class="motors-icons-payment_listing"></i>
			<?php echo esc_html( $car_price_form_label ); ?>
		<?php endif; ?>
	<?php endif; ?>
<?php endif; ?>
	<?php
	if ( ! $car_price_form && ( $show_price || $show_sale_price ) || ! $enable_actions && ( $show_price || $show_sale_price || $car_price_form ) ) :
		?>
		<span class="<?php echo esc_attr( $class_prefix ); ?>price-list">
			<?php if ( $car_price_form ) : ?>
				<span class="<?php echo esc_attr( $class_prefix ); ?>price-item">
					<span class="<?php echo esc_attr( $class_prefix ); ?>price-label">
						<?php echo esc_html( $car_price_form_label ); ?>
					</span>
				</span>
			<?php else : ?>
				<?php if ( $show_price ) : ?>
					<span class="<?php echo esc_attr( $class_prefix ); ?>price-item">
						<?php if ( $regular_price_label ) : ?>
						<span class="<?php echo esc_attr( $class_prefix ); ?>price-label">
							<?php echo esc_html( apply_filters( 'stm_listings_dynamic_string_translation', $regular_price_label, 'Regular Price Label' ) ); ?>
						</span>
						<?php endif; ?>
						<span class="<?php echo esc_attr( $class_prefix ); ?>price-value">
							<?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $price ) ); ?>
						</span>
						<?php if ( $regular_price_description && $enable_price_description ) : ?>
							<span class="<?php echo esc_attr( $class_prefix ); ?>price-description"><?php echo esc_html( $regular_price_description ); ?></span>
						<?php endif; ?>
					</span>
				<?php endif; ?>
				<?php if ( $show_sale_price ) : ?>
					<span class="<?php echo esc_attr( $class_prefix ); ?>price-item">
						<?php if ( $special_price_label ) : ?>
						<span class="<?php echo esc_attr( $class_prefix ); ?>price-label">
							<?php echo esc_html( $special_price_label ); ?>
						</span>
						<?php endif; ?>
						<span class="<?php echo esc_attr( $class_prefix ); ?>price-value">
							<?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $sale_price ) ); ?>
						</span>
					</span>
				<?php endif; ?>
			<?php endif; ?>
		</span>
	<?php endif; ?>
	<?php if ( $enable_instant_savings && $savings > 0 && $instant_savings_label && ! $car_price_form ) : ?>
		<span class="<?php echo esc_attr( $class_prefix ); ?>price-savings">
			<?php if ( $instant_savings_label ) : ?>
				<span class="<?php echo esc_attr( $class_prefix ); ?>price-savings-label">
					<?php echo esc_html( $instant_savings_label ); ?>:
				</span>
			<?php endif; ?>
			<span class="<?php echo esc_attr( $class_prefix ); ?>price-savings-value">
				<?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $savings ) ); ?>
			</span>
		</span>
	<?php endif; ?>
<?php if ( $enable_actions ) : ?>
</<?php echo esc_attr( $container_tag ); ?>>
<?php endif; ?>
