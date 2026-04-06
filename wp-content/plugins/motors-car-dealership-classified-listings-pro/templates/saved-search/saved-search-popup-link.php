<?php
$all_user_saved_searches = count( apply_filters( 'get_user_saved_searches', array() ) );
$new_listings_count      = apply_filters( 'get_all_new_listings_count', 0 );

?>
<li class="stm-my-favourites mvl-saved-searches-link <?php if ( $new_listings_count > 0 ) { echo esc_attr( 'new-items-exists' ); } // phpcs:ignore ?>">
	<a href="<?php echo esc_url( add_query_arg( array( 'page' => 'saved-searches' ), apply_filters( 'stm_get_author_link', '' ) ) ); ?>">
		<?php esc_html_e( 'Saved Searches', 'motors-car-dealership-classified-listings-pro' ); ?> (<span
				class="saved-searches-count"><?php echo esc_attr( $all_user_saved_searches ); ?></span>)
	</a>
</li>
