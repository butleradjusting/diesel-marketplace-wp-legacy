<?php
wp_enqueue_style( 'motors-listing-card-action-buttons-popup' );
wp_enqueue_style( 'motors-listing-card-special_label' );
wp_enqueue_style( 'motors-listing-card-certificates' );
wp_enqueue_style( 'motors-listing-card-label' );
$view_details = $__vars['veiw_details_list'];
if ( ! empty( $list_action_buttons ) ) {
	$data_price['list_action_buttons'] = true;
}
?>

<?php do_action( 'stm_listings_load_template', 'listing-cars/list/parts/card-start', $__vars ); ?>
<?php do_action( 'stm_listings_load_template', 'listing-cars/list/parts/image', $__vars ); ?>
<div class="mvl-list-content <?php echo esc_attr( $__vars['skin'] ); ?> content">
<?php do_action( 'stm_listings_load_template', 'listing-cars/list/parts/title-with-logo', $__vars ); ?>
<?php do_action( 'stm_listings_load_template', 'listing-cars/list/parts/price', $__vars ); ?>
<?php do_action( 'stm_listings_load_template', 'listing-cars/list/parts/data', $__vars ); ?>
<?php
if ( ! empty( $__vars['list_action_buttons'] ) && is_array( $__vars['list_action_buttons'] ) && ! empty( array_filter( $__vars['list_action_buttons'] ) ) || $view_details ) {
	do_action( 'stm_listings_load_template', 'listing-cars/list/parts/actions-buttons', $__vars );
}
?>
</div>
</div>
