<?php
$car_price_form_label = get_post_meta( get_the_ID(), 'car_price_form_label', true );
$placeholder_path     = STM_LISTINGS_URL . '/assets/images/plchldr255.png';
$current_vehicle_id   = get_the_ID();
$img_size             = 'stm-img-255';
$img_size_retina      = 'stm-img-398-x-2';

if ( ! empty( $args['custom_img_size'] ) ) {
	$img_size        = $args['custom_img_size'];
	$img_size_retina = ( has_image_size( $args['custom_img_size'] . '-x-2' ) ) ? $args['custom_img_size'] . '-x-2' : null;
}

$terms = get_the_terms( get_the_ID(), 'make' );
$make  = false;

if ( ! is_array( $terms ) ) {
	$terms = array();
}

foreach ( $terms as $_term ) {
	if ( 'make' === $_term->taxonomy ) {
		$make     = $_term;
		$image_id = get_term_meta( $make->term_id, 'stm_image', true );

		if ( $image_id ) {
			$make->image_url = wp_get_attachment_image_url( $image_id, 'stm-img-190-132' );
		} else {
			$make->image_url = false;
		}
		break;
	}
}

?>
<div class="compact-listing-wrap swiper-slide">
	<a href="<?php the_permalink(); ?>" class="compact-listing-card" title="<?php echo esc_attr( get_the_title() ); ?>">
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/badge' ); ?>
		<span class="compact-listing-image-wrap">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( $img_size, array( 'class' => 'compact-listing-image' ) ); ?>
			<?php else : ?>
				<img class="compact-listing-image" src="<?php echo esc_url( $placeholder_path ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
			<?php endif; ?>
			<?php
			do_action(
				'stm_listings_load_template',
				'single-listing/partials/price',
				array(
					'class_prefix'             => 'compact-listing-',
					'enable_actions'           => false,
					'enable_instant_savings'   => false,
					'enable_price_description' => false,
				)
			);
			?>
		</span>
		<span class="compact-listing-content">
			<?php if ( $make && $make->image_url ) : ?>
				<img class="compact-listing-make-image" src="<?php echo esc_url( $make->image_url ); ?>" alt="<?php echo esc_attr( $make->name ); ?>">
			<?php endif; ?>
			<span class="compact-listing-title h4">
				<?php echo wp_kses_post( apply_filters( 'stm_generate_title_from_slugs', get_the_title( get_the_ID() ), get_the_ID() ) ); ?>
			</span>
		</span>
	</a>
</div>
