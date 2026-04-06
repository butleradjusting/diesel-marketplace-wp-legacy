<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$author_id   = get_post_meta( get_the_ID(), 'stm_car_user', true );
$user_fields = apply_filters( 'stm_get_user_custom_fields', $author_id );
$show_number = apply_filters( 'motors_vl_get_nuxy_mod', false, 'stm_show_number' );
$unique_id   = 'single-listing-show-phone-' . wp_rand( 1000, 9999 );

if ( $user_fields['phone'] ) : ?>
	<?php if ( ! $show_number ) : ?>
	<input data-uniform="false" type="checkbox" class="single-listing-phone-show-checkbox" id="<?php echo esc_attr( $unique_id ); ?>">
	<?php endif; ?>
	<a class="single-listing-phone-button" href="tel:<?php echo esc_attr( $user_fields['phone'] ); ?>">
		<i class="motors-icons-sales_phone"></i>
		<span class="single-listing-phone-number">
			<?php echo esc_html( $user_fields['phone'] ); ?>
		</span>
		<?php if ( ! $show_number ) : ?>
		<span class="single-listing-hidden-phone-number">
			<?php echo esc_html( substr_replace( $user_fields['phone'], '*******', 3, strlen( $user_fields['phone'] ) ) ); ?>
		</span>
		<label data-id="<?php echo esc_attr( $author_id ); ?>" data-listing-id="<?php echo esc_attr( get_the_ID() ); ?>" for="<?php echo esc_attr( $unique_id ); ?>" class="single-listing-phone-show"><?php echo esc_html__( 'Show number', 'motors-car-dealership-classified-listings-pro' ); ?></label>
		<?php endif; ?>
	</a>
<?php endif; ?>
