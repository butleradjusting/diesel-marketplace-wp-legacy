<?php
$post_type = 'listings';
if ( function_exists( 'stm_is_multilisting' ) && stm_is_multilisting() && class_exists( 'STMMultiListing' ) ) {
	$mlt_post_type = STMMultiListing::stm_get_current_listing_slug();
	if ( ! empty( $mlt_post_type ) ) {
		$post_type = $mlt_post_type;
	}
}
$mvl_save_search_button_alignment     = ( ! empty( $mvl_save_search_button_alignment ) ) ? $mvl_save_search_button_alignment : 'left';
$mvl_save_search_button_icon_position = ( ! empty( $mvl_save_search_button_icon_position ) ) ? $mvl_save_search_button_icon_position : 'left';
$icon                                 = isset( $mvl_save_search_button_icon['value'] ) ? $mvl_save_search_button_icon['value'] : 'motors-icons-bell-mvl-ico';
$mvl_save_search_button_text          = ! empty( $mvl_save_search_button_text ) ? $mvl_save_search_button_text : __( 'Save Search', 'motors-car-dealership-classified-listings-pro' );
?>

<div class="mvl-saved-search-widget mvl-saved-search-widget-alignment-<?php echo esc_attr( $mvl_save_search_button_alignment ); ?>" data-post-type="<?php echo esc_attr( $post_type ); ?>">
	<div class="mvl-saved-search-button-wrapp">
		<div class="mvl-saved-search mvl-saved-search-button mvl-save-search-btn-icon-position-<?php echo esc_attr( $mvl_save_search_button_icon_position ); ?> mvl-save-search-btn-text-alignment-<?php echo esc_attr( $mvl_save_search_button_text_alignment ); ?>">
			<i class="<?php echo esc_attr( $icon ); ?>"></i>
			<span><?php echo esc_html( $mvl_save_search_button_text ); ?></span>
		</div>
		<div class="saved-search-popup saved-search-success-popup">
			<div class="saved-search-success-popup-inner saved-search-popup-inner">
				<i class="fa-solid fa-check"></i>
				<span><?php esc_html_e( 'Saved', 'motors-car-dealership-classified-listings-pro' ); ?></span>
			</div>
		</div>
		<div class="saved-search-popup saved-search-exists-popup">
			<div class="saved-search-exists-popup-inner saved-search-popup-inner">
				<i class="fa-solid fa-circle-exclamation"></i>
				<span><?php esc_html_e( 'A search with these parameters has already been saved.', 'motors-car-dealership-classified-listings-pro' ); ?></span>
			</div>
			<span class="saved-search-close-popup-button">
				<i class="fa-solid fa-times"></i>
			</span>
		</div>
		<div class="saved-search-popup saved-search-no-inventory-popup">
			<div class="saved-search-no-inventory-popup-inner saved-search-popup-inner">
				<i class="fa-solid fa-circle-exclamation"></i>
				<span><?php esc_html_e( 'Please select search parameters!', 'motors-car-dealership-classified-listings-pro' ); ?></span>
			</div>
			<span class="saved-search-close-popup-button">
				<i class="fa-solid fa-times"></i>
			</span>
		</div>
		<div class="saved-search-popup saved-search-no-limit-popup">
			<div class="saved-search-no-limit-popup-inner saved-search-popup-inner">
				<i class="fa-solid fa-circle-exclamation"></i>
				<span><?php esc_html_e( 'You have been reached the limit.', 'motors-car-dealership-classified-listings-pro' ); ?></span>
			</div>
			<span class="saved-search-close-popup-button">
				<i class="fa-solid fa-times"></i>
			</span>
		</div>
		<?php do_action( 'stm_listings_load_template', 'partials/user/account-dropdown.php' ); ?>
	</div>
</div>
