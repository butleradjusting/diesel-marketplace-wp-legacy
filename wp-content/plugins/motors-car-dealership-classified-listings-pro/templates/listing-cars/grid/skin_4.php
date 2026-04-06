<?php
wp_enqueue_style( 'motors-listing-card-action-buttons-popup' );
wp_enqueue_style( 'motors-listing-card-special_label' );
wp_enqueue_style( 'motors-listing-card-certificates' );
wp_enqueue_style( 'motors-listing-card-label' );
do_action( 'stm_listings_load_template', 'listing-cars/grid/parts/card-start', $__vars ); ?>
<?php do_action( 'stm_listings_load_template', 'listing-cars/grid/parts/image', $__vars ); ?>
<?php do_action( 'stm_listings_load_template', 'listing-cars/grid/parts/title', $__vars ); ?>
<?php do_action( 'stm_listings_load_template', 'listing-cars/grid/parts/data', $__vars ); ?>
<?php do_action( 'stm_listings_load_template', 'listing-cars/grid/parts/price-with-logo', $__vars ); ?>
<?php
$__vars['grid_action_buttons']['listing_view'] = $__vars['veiw_details_grid'];
if ( ! empty( array_filter( $__vars['grid_action_buttons'] ) ) ) {
	do_action( 'stm_listings_load_template', 'listing-cars/grid/parts/actions-buttons-with-view', $__vars );
}
?>
</div>
</div>
