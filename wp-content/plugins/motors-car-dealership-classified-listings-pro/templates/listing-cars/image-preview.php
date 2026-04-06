<?php
$image_size_name           = 'custom-skin-size';
$thumb_width               = $__vars['width'];
$placeholder_path          = STM_LISTINGS_URL . '/assets/images/plchldr255.png';
$gallery_hover_interaction = apply_filters( 'motors_vl_get_nuxy_mod', false, 'gallery_hover_interaction' );
$thumbs                    = ( $gallery_hover_interaction ) ? apply_filters( 'stm_get_hoverable_thumbs', array(), get_the_ID(), $image_size_name ) : array();

$img_attrs = array(
	'sizes'   => '(max-width: 767px) 100vw, ' . esc_attr( $thumb_width ) . 'px',
	'class'   => 'img-responsive',
	'alt'     => get_the_title(),
	'loading' => 'lazy',
);
?>

<?php if ( $gallery_hover_interaction && count( $thumbs['gallery'] ) > 1 ) : ?>
	<?php do_action( 'stm_listing_image_hover_gallery', $thumbs, $image_size_name, $img_attrs ); ?>

<?php elseif ( has_post_thumbnail( get_the_ID() ) ) : ?>

	<?php echo wp_kses_post( wp_get_attachment_image( get_post_thumbnail_id( get_the_ID() ), $image_size_name, false, $img_attrs ) ); ?>

<?php else : ?>

	<img src="<?php echo esc_url( $placeholder_path ); ?>" alt="<?php esc_attr_e( 'Placeholder', 'motors-car-dealership-classified-listings-pro' ); ?>" class="img-responsive" loading="lazy"/>

<?php endif; ?>
