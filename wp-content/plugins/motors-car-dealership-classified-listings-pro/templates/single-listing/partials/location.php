<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$google_api_key = apply_filters( 'motors_vl_get_nuxy_mod', '', 'google_api_key' );
$address        = get_post_meta( get_the_ID(), 'stm_car_location', true );
$wrap_content   = isset( $wrap_content ) ? $wrap_content : false;
$section_title  = isset( $section_title ) ? $section_title : false;
$wrap_all       = isset( $wrap_all ) ? $wrap_all : false;

if ( $address ) :
	?>
	<?php if ( $wrap_all ) : ?>
		<section class="single-listing-location-section">
	<?php endif; ?>
	<?php if ( $section_title ) : ?>
		<h2 class="single-listing-chapter-title"><?php echo esc_html( $section_title ); ?></h2>
	<?php endif; ?>
	<?php if ( $wrap_content ) : ?>
		<div class="single-listing-location-wrap">
	<?php endif; ?>
<div class="single-listing-location-address">
	<i class="motors-icons-pin-map"></i>
	<?php echo esc_attr( $address ); ?>
</div>
	<?php
	if ( $google_api_key ) :
		wp_enqueue_script( 'google-maps-api' );
		wp_enqueue_script( 'mvl-single-listing-location' );
		?>
<div class="single-listing-location-map" data-address="<?php echo esc_attr( $address ); ?>"></div>
		<?php
	endif;
	if ( $wrap_content ) :
		?>
		</div>
	<?php endif; ?>
	<?php if ( $wrap_all ) : ?>
		</section>
	<?php endif;
endif;
?>
