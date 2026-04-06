<?php
$placeholder_path      = STM_LISTINGS_URL . '/assets/images/plchldr255.png';
$request_price_enabled = get_post_meta( get_the_ID(), 'car_price_form', true );
$request_price_label   = get_post_meta( get_the_ID(), 'car_price_form_label', true );
$author_id             = get_post_meta( get_the_ID(), 'stm_car_user', true );
$price                 = get_post_meta( get_the_ID(), 'price', true );
$sale_price            = get_post_meta( get_the_ID(), 'sale_price', true );
$author_exists         = $author_id && get_userdata( $author_id ) ? true : false;

if ( $sale_price ) {
	$price = $sale_price;
}

if ( ! $request_price_label ) {
	$request_price_label = esc_html__( 'Request Price', 'motors-car-dealership-classified-listings-pro' );
}

$price   = apply_filters( 'stm_filter_price_view', '', $price );
$data    = apply_filters( 'stm_get_car_listings', array() );
$mileage = array();

foreach ( $data as $item ) {
	if ( 'mileage' === $item['slug'] ) {
		$mileage = $item;
		break;
	}
}

if ( ! empty( $mileage ) ) {
	$mileage['value'] = get_post_meta( get_the_ID(), $mileage['slug'], true );
}
?>
<a href="<?php the_permalink(); ?>" class="similar-listings-card" alt="<?php echo esc_attr( get_the_title() ); ?>">
	<?php do_action( 'stm_listings_load_template', 'single-listing/partials/badge', array( 'only_icon' => true ) ); ?>
	<?php if ( has_post_thumbnail() ) : ?>
		<?php the_post_thumbnail( 'stm-img-350-356', array( 'class' => 'similar-listings-card-image' ) ); ?>
	<?php else : ?>
	<img class="similar-listings-card-image" src="<?php echo esc_url( $placeholder_path ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
	<?php endif; ?>
	<span class="similar-listings-card-content">
		<span class="similar-listings-card-title h4">
			<?php echo wp_kses_post( apply_filters( 'stm_generate_title_from_slugs', get_the_title( get_the_ID() ), get_the_ID() ) ); ?>
		</span>
		<?php if ( $author_exists ) : ?>
		<span class="similar-listings-card-author">
			<?php echo wp_kses_post( apply_filters( 'stm_display_user_name', $author_id, '', '', '' ) ); ?>
		</span>
		<?php endif; ?>
		<?php if ( $request_price_enabled && $request_price_label ) : ?>
			<span class="similar-listings-card-request-price">
				<?php echo esc_html( $request_price_label ); ?>
			</span>
		<?php elseif ( $price ) : ?>
			<span class="similar-listings-card-price"><?php echo esc_html( $price ); ?></span>
		<?php endif; ?>
		<?php if ( $mileage && $mileage['value'] ) : ?>
			<span class="similar-listings-card-meta">
				<?php if ( $mileage['font'] ) : ?>
					<i class="<?php echo esc_attr( $mileage['font'] ); ?>"></i>
				<?php endif; ?>
				<?php echo esc_html( $mileage['value'] . ' ' . $mileage['number_field_affix'] ); ?>
			</span>
		<?php endif; ?>
	</span>
</a>
