<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
if ( apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_added_date' ) ) : ?>
<time class="single-listing-date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>">
	<i class="far fa-clock"></i>
	<?php
	// translators: %s: Added date.
	printf( esc_html__( 'Added: %s', 'motors-car-dealership-classified-listings-pro' ), wp_kses_post( get_the_date( 'F d, Y' ) ) );
	?>
</time>
<?php endif; ?>
