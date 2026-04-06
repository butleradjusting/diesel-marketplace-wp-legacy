<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! is_user_logged_in() ) {
	wp_safe_redirect( home_url() );
	exit;
}

$saved_searches    = apply_filters( 'get_user_saved_searches', array() );
$saved_search_data = array();

foreach ( $saved_searches as $search ) {
	if ( function_exists( 'stm_is_multilisting' ) && stm_is_multilisting() ) {
		set_query_var( 'listings_type', $search['post_type'] );
	}
	$inventory_page = get_permalink( apply_filters( 'motors_vl_get_nuxy_mod', '', 'listing_archive' ) );

	if ( apply_filters( 'motors_vl_get_nuxy_mod', false, 'friendly_url' ) ) {
		$search_url = $inventory_page . '/' . $search['search_url'];
	} else {
		$search_url = $inventory_page . '?' . $search['search_url'];
	}

	$search_data = array();

	foreach ( $search['search_data'] as $data ) {
		if ( in_array( $data['category'], array( 'stm_lng', 'stm_lat' ), true ) ) {
			continue;
		}

		$category = apply_filters( 'stm_vl_get_all_by_slug', array(), $data['category'] );
		$terms    = is_array( $data['term'] ) ? $data['term'] : array( $data['term'] );

		switch ( $data['category'] ) {
			case 'stm_features':
				$category['single_name'] = esc_html__( 'Additional Features', 'motors-car-dealership-classified-listings-pro' );
				$term_names              = array();
				foreach ( $terms as $term_slug ) {
					$term_object = get_term_by( 'slug', $term_slug, 'stm_additional_features' );
					if ( $term_object ) {
						$term_names[] = $term_object->name;
					}
				}
				$term = implode( ', ', $term_names );
				break;

			case 'stm_keywords':
				$category['single_name'] = esc_html__( 'Keywords', 'motors-car-dealership-classified-listings-pro' );
				$term                    = implode( ', ', $terms );
				break;

			case 'ca_location':
				$category['single_name'] = esc_html__( 'Location', 'motors-car-dealership-classified-listings-pro' );
				$term                    = implode( ', ', $terms );
				break;

			default:
				if ( ! empty( $category ) && ! $category['numeric'] ) {
					$term_names = array();
					foreach ( $terms as $term_slug ) {
						$term_object = get_term_by( 'slug', $term_slug, $data['category'] );
						if ( $term_object ) {
							$term_names[] = $term_object->name;
						}
					}
					$term = implode( ', ', $term_names );
				} elseif ( ! empty( $category ) && $category['numeric'] ) {
					$term = implode( ', ', $terms );
				} else {
					$term = implode( ', ', $terms );
				}
				break;
		}

		$search_data[] = array(
			'category_name' => $category['single_name'],
			'term'          => $term,
		);
	}

	$saved_search_data[] = array(
		'search_url'         => $search_url,
		'query_url'          => $search['search_url'],
		'new_listings_count' => $search['new_listings_count'],
		'new_listing_ids'    => wp_json_encode( $search['new_listings_ids'] ),
		'search_data'        => $search_data,
	);

}
?>

<div class="mvl-saved-searches">
	<h4 class="stm-seller-title"><?php esc_html_e( 'Saved Searches', 'motors-car-dealership-classified-listings-pro' ); ?></h4>
	<h4 class="mvl-saved-search-empty-title"><?php esc_html_e( 'You have not saved searches yet.', 'motors-car-dealership-classified-listings-pro' ); ?></h4>

	<?php
	foreach ( $saved_search_data as $search ) :
		?>
		<div class="mvl-saved-searches-item" data-search-item="<?php echo esc_url( $search['search_url'] ); ?>">
			<div class="mvl-saved-search-data-warapper">
				<?php foreach ( $search['search_data'] as $data ) : ?>
					<span class="mvl-saved-search-data">
					<span class="mvl-saved-search-data-info"><?php echo esc_html( $data['category_name'] ); ?></span>: <span
								class="mvl-saved-search-data-value"><?php echo esc_html( $data['term'] ) . ' / '; ?></span>
				</span>
				<?php endforeach; ?>

				<?php if ( $search['new_listings_count'] > 0 ) : ?>
					<div class="mvl-saved-search-new-listings-wrap">
						<div class="mvl-saved-search-new-listings">
							<?php echo esc_html( $search['new_listings_count'] ); ?> <?php esc_html_e( 'new listings', 'motors-car-dealership-classified-listings-pro' ); ?>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<div class="mvl-saved-search-actions">
				<a class="mvl-small-btn mvl-saved-search-link" data-search-url="<?php echo esc_url( $search['query_url'] ); ?>"
				data-new-listings-ids="<?php echo esc_attr( $search['new_listing_ids'] ); ?>"
				href="<?php echo esc_url( $search['search_url'] ); ?>">
					<i class="fa-solid fa-arrow-up-right-from-square"></i>
					<?php esc_html_e( 'View', 'motors-car-dealership-classified-listings-pro' ); ?>
				</a>
				<a class="mvl-small-btn mvl-remove-saved-search" href="#" data-search-url="<?php echo esc_url( $search['query_url'] ); ?>">
					<i class="fa-solid fa-trash-can"></i>
				</a>
			</div>
		</div>
	<?php endforeach; ?>
</div>
