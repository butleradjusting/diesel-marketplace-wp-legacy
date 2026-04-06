<?php
defined( 'ABSPATH' ) || exit; // Exit if accessed directly

$listing_id         = get_the_ID();
$vin_num            = get_post_meta( $listing_id, 'vin_number', true );
$show_certificate_1 = apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_certified_logo_1' );
$show_certificate_2 = apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_certified_logo_2' );
$certificates       = apply_filters( 'mvl_get_listing_certificates', array(), $listing_id );

if ( isset( $certificates[0] ) && ( ! $show_certificate_1 || ! $certificates[0]['image'] || ! wp_get_attachment_url( $certificates[0]['image'] ) ) ) {
	unset( $certificates[0] );
}

if ( isset( $certificates[1] ) && ( ! $show_certificate_2 || ! $certificates[1]['image'] || ! wp_get_attachment_url( $certificates[1]['image'] ) ) ) {
	unset( $certificates[1] );
}

if ( count( $certificates ) > 0 ) : ?>
<div class="single-listing-certificates">
	<?php
	foreach ( $certificates as $certificate ) :
		$ctag  = $certificate['link'] ? 'a' : 'span';
		$attrs = array(
			'class=single-listing-certificate',
		);

		if ( $certificate['link'] ) {
			$attrs[] = 'href=' . esc_url( $certificate['link'] );
			$attrs[] = 'target=_blank';
		}

		if ( $certificate['name'] ) {
			$attrs[] = 'title=' . esc_attr( $certificate['name'] );
		}
		?>
		<<?php echo esc_html( $ctag ); ?> <?php echo esc_attr( implode( ' ', $attrs ) ); ?>>
			<?php echo wp_get_attachment_image( $certificate['image'], 'stm-img-255', false, array( 'class' => 'single-listing-certificate-image' ) ); ?>
		</<?php echo esc_html( $ctag ); ?>>
	<?php endforeach; ?>
</div>
<?php endif; ?>
