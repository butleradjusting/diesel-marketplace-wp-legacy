<?php
mvl_pro_enqueue_header_scripts_styles( 'labels', 'listing-card' );
?>
<div class="mvl-sold-label mvl-label" style="background: <?php echo esc_attr( $__vars['sold_badge_color'] ); ?>;">
	<span>
		<?php echo esc_html__( 'Sold', 'motors-car-dealership-classified-listings-pro' ); ?>
	</span>
</div>
