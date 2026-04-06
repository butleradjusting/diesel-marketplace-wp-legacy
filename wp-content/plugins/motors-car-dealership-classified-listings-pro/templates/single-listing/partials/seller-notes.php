<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$listing_id = isset( $listing_id ) ? $listing_id : get_the_ID();
if ( function_exists( 'stm_get_listing_seller_note' ) ) {
	$content = apply_filters( 'stm_get_listing_seller_note', $listing_id );
} else {
	$content = get_the_content( null, null, $listing_id );
}

$wrap_all = isset( $wrap_all ) ? $wrap_all : false;

if ( trim( $content ) ) :
	if ( htmlspecialchars_decode( $content ) !== $content ) {
		$content = htmlspecialchars_decode( $content );
	}
	?>
	<?php if ( $wrap_all ) : ?>
		<section class="single-listing-seller-notes-section">
	<?php endif; ?>
<h2 class="single-listing-chapter-title"><?php echo esc_html_e( "Seller's Notes", 'motors-car-dealership-classified-listings-pro' ); ?></h2>
<div class="single-listing-seller-notes">
	<?php
	echo wp_kses( $content, mvl_wp_kses_allowed_html_in_content( wp_kses_allowed_html( 'post' ) ) );
	?>
</div>
	<?php if ( $wrap_all ) : ?>
		</section>
	<?php endif; ?>
<?php endif; ?>
