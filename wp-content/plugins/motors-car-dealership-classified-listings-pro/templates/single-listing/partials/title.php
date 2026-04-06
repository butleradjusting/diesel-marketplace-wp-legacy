<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$title_tag = isset( $title_tag ) ? $title_tag : 'h1';

$listing_id = ! isset( $listing_id ) ? get_the_ID() : $listing_id;

$listing_title = apply_filters( 'stm_generate_title_from_slugs', get_the_title( $listing_id ), $listing_id, false );
?>
<<?php echo esc_attr( $title_tag ); ?> class="single-listing-title">
<?php echo wp_kses_post( $listing_title ); ?>
</<?php echo esc_attr( $title_tag ); ?>>
