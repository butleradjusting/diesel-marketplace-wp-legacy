<?php
$listing_id       = get_the_ID();
$history_link_1   = get_post_meta( $listing_id, 'history_link', true );
$certified_logo_1 = wp_get_attachment_url( get_post_meta( $listing_id, 'certified_logo_1', true ) );
$history_link_2   = get_post_meta( $listing_id, 'certified_logo_2_link', true );
$certified_logo_2 = wp_get_attachment_url( get_post_meta( $listing_id, 'certified_logo_2', true ) );
$skin             = isset( $__vars['skin'] ) ? $__vars['skin'] : apply_filters( 'motors_vl_get_nuxy_mod', 'default', 'list_card_skin' );
?>
<?php if ( ! empty( $certified_logo_1 ) || ! empty( $certified_logo_2 ) ) : ?>
	<div class="mvl-card-certificates <?php echo esc_attr( $skin ); ?>">
		<?php if ( ! empty( $certificate_1 ) ) : ?>
			<div class="mvl-card-certificate">
				<a href="<?php echo esc_url( $history_link_1 ); ?>" target="_blank">
					<img src="<?php echo esc_url( $certified_logo_1 ); ?>" alt="<?php esc_attr_e( 'Certified', 'motors-car-dealership-classified-listings-pro' ); ?>"/>
				</a>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $certificate_2 ) ) : ?>
			<div class="mvl-card-certificate">
				<a href="<?php echo esc_url( $history_link_2 ); ?>" target="_blank">
					<img src="<?php echo esc_url( $certified_logo_2 ); ?>" alt="<?php esc_attr_e( 'Certified', 'motors-car-dealership-classified-listings-pro' ); ?>"/>
				</a>
			</div>
		<?php endif; ?>
	</div>
<?php endif; ?>
