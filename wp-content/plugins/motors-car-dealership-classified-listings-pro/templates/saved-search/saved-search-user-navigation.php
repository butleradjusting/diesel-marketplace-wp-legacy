<?php
$new_listings_count = apply_filters( 'get_all_new_listings_count', 0 );
?>
<a class="saved-search-nav <?php echo esc_attr( 'saved-searches' === $current_page ) ? 'active' : ''; ?>" href="<?php echo esc_url( add_query_arg( array( 'page' => 'saved-searches' ), apply_filters( 'stm_get_author_link', '' ) ) ); ?>">
	<i class="fa-solid fa-magnifying-glass"></i>
	<?php esc_html_e( 'Saved Searches', 'motors-car-dealership-classified-listings-pro' ); ?>
	<span class="mvl-saved-search-new-listing-count-wrapper">
		<span class="mvl-saved-search-new-listing-count"><?php echo esc_html( $new_listings_count ); ?></span>
		<?php if ( ! empty( $new_listings_count ) ) : ?>
			<span class="save-search-count-tooltip mvl-tooltip"><?php esc_html_e( 'New listings matching your saved search are available.', 'motors-car-dealership-classified-listings-pro' ); ?></span>
		<?php endif; ?>
	</span>
</a>
