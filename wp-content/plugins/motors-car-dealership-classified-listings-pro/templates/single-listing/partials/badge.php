<?php
// remove "special" if the listing is sold
$sold = get_post_meta( get_the_ID(), 'car_mark_as_sold', true );

if ( $sold ) {
	delete_post_meta( get_the_ID(), 'special_car' );
}

$badge_text     = get_post_meta( get_the_ID(), 'badge_text', true );
$badge_text     = ( ! empty( $badge_text ) ) ? $badge_text : esc_html__( 'Special', 'motors-car-dealership-classified-listings-pro' );
$special_car    = get_post_meta( get_the_ID(), 'special_car', true );
$is_special     = ! $sold && ! empty( $special_car ) && 'on' === $special_car && ! empty( $badge_text );
$badge_style    = '';
$badge_bg_color = get_post_meta( get_the_ID(), 'badge_bg_color', true );
$is_sold        = apply_filters( 'stm_sold_status_enabled', true ) && $sold;
$classes        = isset( $classes ) ? $classes : array( 'single-listing-badge' );
$badge_type     = 'special';
$only_icon      = isset( $only_icon ) ? $only_icon : false;
$color_property = isset( $color_property ) ? $color_property : 'background-color';

if ( ! empty( $badge_bg_color ) && ! $is_sold && $is_special && $color_property ) {
	$badge_style = 'style=' . $color_property . ':' . $badge_bg_color . ';';
}

$hide_mobile  = isset( $hide_mobile ) ? $hide_mobile : false;
$hide_desktop = isset( $hide_desktop ) ? $hide_desktop : false;
$hide_tablet  = isset( $hide_tablet ) ? $hide_tablet : false;

if ( $is_special || $is_sold ) :
	if ( $is_sold ) {
		$badge_type = 'sold';
		$badge_text = esc_html__( 'Sold', 'motors-car-dealership-classified-listings-pro' );
	}
	?>
	<div 
	<?php if ( $hide_mobile ) : ?>
		data-mobile="hidden"
	<?php endif; ?>
	<?php if ( $hide_desktop ) : ?>
		data-desktop="hidden"
	<?php endif; ?>
	<?php if ( $hide_tablet ) : ?>
		data-tablet="hidden"
	<?php endif; ?>
	data-type="<?php echo esc_attr( $badge_type ); ?>" 
	class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" <?php echo esc_attr( $badge_style ); ?>>
		<?php if ( $is_special ) : ?>
			<i class="motors-icons-flame-skin"></i>
		<?php endif; ?>
		<?php if ( ! $only_icon && $is_special || $is_sold ) : ?>
			<span class="single-listing-badge-text">
				<?php echo esc_html( $badge_text ); ?>
			</span>
		<?php endif; ?>
	</div>
	<?php
endif;
