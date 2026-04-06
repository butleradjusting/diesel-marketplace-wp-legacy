<?php
function register_custom_elementor_widgets() {
	if ( did_action( 'elementor/loaded' ) ) {
		require_once __DIR__ . '/includes/SavedSearchWidget.php';
		\Elementor\Plugin::instance()->widgets_manager->register( new \Elementor\SavedSearchWidget() );
	}
}

add_action( 'elementor/widgets/widgets_registered', 'register_custom_elementor_widgets' );

function mvl_save_search_enqueue_scripts() {
	wp_enqueue_style( 'mvl-save-search-icons', SAVED_SEARCH_URL . '/assets/icons/style.css', array(), '1.0' );
}

add_action( 'elementor/editor/before_enqueue_scripts', 'mvl_save_search_enqueue_scripts' );

function get_saved_search( $user_id ) {
	$user_meta      = get_user_meta( $user_id );
	$saved_searches = array_filter(
		$user_meta,
		function ( $key ) {
			return strpos( $key, 'saved_search_' ) === 0;
		},
		ARRAY_FILTER_USE_KEY
	);

	return $saved_searches;
}

add_filter( 'get_saved_search', 'get_saved_search', 10, 1 );

function get_tax_by_term_slug( $slug, $post_type = '' ) {
	$taxonomies = get_object_taxonomies( $post_type, 'objects' );
	$taxonomies = array_filter(
		$taxonomies,
		function ( $taxonomy ) {
			return $taxonomy->public;
		}
	);
	$taxonomies = array_keys( $taxonomies );

	$tax_query = array();
	foreach ( $taxonomies as $taxonomy ) {
		$term = get_term_by( 'slug', $slug, $taxonomy );
		if ( $term ) {
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $slug,
			);
		}
	}

	return $tax_query;
}

add_filter( 'get_tax_by_term_slug', 'get_tax_by_term_slug', 10, 2 );

function get_data_url_from_friendly_url( $friendly_url_path, $excluded_url ) {
	$seo_url_data         = array();
	$url_without_excluded = str_replace( $excluded_url, '', $friendly_url_path );
	$parsed_url           = wp_parse_url( $url_without_excluded );

	$trimmed_url                    = isset( $parsed_url['path'] ) ? trim( $parsed_url['path'], '/' ) : '';
	$terms                          = explode( '/', $trimmed_url );
	$seo_url_data['terms']          = $terms;
	$seo_url_data['seo_search_url'] = $trimmed_url;

	if ( isset( $parsed_url['query'] ) ) {
		$query_str = urldecode( $parsed_url['query'] );
		parse_str( $query_str, $query_params );
		$seo_url_data['query_params'] = $query_params;
	}

	return $seo_url_data;
}

add_filter( 'get_data_url_from_friendly_url', 'get_data_url_from_friendly_url', 10, 2 );

function get_number_fields( $number_fields, $post_type ) {
	$all_categories = get_object_taxonomies( $post_type, 'objects' );

	foreach ( $all_categories as $category ) {
		if ( function_exists( 'stm_is_multilisting' ) && stm_is_multilisting() ) {
			HooksMultiListing::stm_listings_attributes_filter( array( 'slug' => $post_type ) );
			set_query_var( 'listings_type', $post_type );
		}
		$category = apply_filters( 'stm_vl_get_all_by_slug', array(), $category->name );
		if ( ! empty( $category ) && $category['numeric'] ) {
			$number_fields[] = $category['slug'];
		}
	}

	return $number_fields;
}

add_filter( 'get_number_fields', 'get_number_fields', 10, 2 );

function process_terms( $url_query_data, $terms, $post_type ) {
	foreach ( $terms as $term ) {
		$category = apply_filters( 'get_tax_by_term_slug', $term, $post_type );
		if ( ! empty( $category[0]['taxonomy'] ) ) {
			$url_query_data[] = array(
				'category' => $category[0]['taxonomy'],
				'term'     => $term,
			);
		}
	}

	return $url_query_data;
}

add_filter( 'process_terms', 'process_terms', 10, 3 );

function remove_not_found_params( $query_params, $post_type ) {
	$excluded_keys = array( 'ca_location', 'max_price', 'min_price' );

	foreach ( $query_params as $key => $value ) {
		if ( function_exists( 'stm_is_multilisting' ) && stm_is_multilisting() ) {
			HooksMultiListing::stm_listings_attributes_filter( array( 'slug' => $post_type ) );
			set_query_var( 'listings_type', $post_type );
		}

		if ( strpos( $key, 'min_' ) === 0 || strpos( $key, 'max_' ) === 0 ) {
			$clean_key  = str_replace( array( 'min_', 'max_' ), '', $key );
			$field_data = apply_filters( 'stm_vl_get_all_by_slug', array(), $clean_key );
			if ( ! empty( $field_data ) && isset( $field_data['numeric'] ) && $field_data['numeric'] ) {
				continue;
			}
		}

		if ( in_array( $key, $excluded_keys, true ) ) {
			continue;
		}

		$is_tax     = apply_filters( 'stm_vl_get_all_by_slug', array(), $key );
		$is_numeric = ! empty( $is_tax ) && isset( $is_tax['numeric'] ) && $is_tax['numeric'];

		if ( is_array( $value ) ) {
			$has_valid_terms = false;
			foreach ( $value as $term_value ) {
				$category = apply_filters( 'get_tax_by_term_slug', $term_value, $post_type );
				if ( ! empty( $category[0]['taxonomy'] ) ) {
					$has_valid_terms = true;
					break;
				}
			}
			if ( ! $has_valid_terms && 'stm_keywords' !== $key && ! $is_numeric ) {
				unset( $query_params[ $key ] );
			}
		} else {
			$category = apply_filters( 'get_tax_by_term_slug', $value, $post_type );
			if ( empty( $category ) && 'stm_keywords' !== $key && ! $is_numeric ) {
				unset( $query_params[ $key ] );
			}
		}
	}

	return $query_params;
}

add_filter( 'remove_not_found_params', 'remove_not_found_params', 10, 2 );

function remove_min_max_params( $tax ) {
	$numeric_field = '';
	if ( strpos( $tax, 'min_' ) === 0 || strpos( $tax, 'max_' ) === 0 ) {
		$numeric_field = str_replace( array( 'min_', 'max_' ), '', $tax );
	}

	return $numeric_field;
}

add_filter( 'remove_min_max_params', 'remove_min_max_params', 10, 1 );

function process_query_params( $url_query_data, $query_params, $number_fields, $post_type ) {
	$range_fields = array();
	$grouped_data = array();

	foreach ( $query_params as $key => $value ) {
		if ( in_array( $key, array( 'stm_keywords', 'ca_location' ), true ) ) {
			$url_query_data[] = array(
				'category' => $key,
				'term'     => $value,
			);
			continue;
		}
		$clean_key = apply_filters( 'remove_min_max_params', $key );

		if ( in_array( $clean_key, $number_fields, true ) ) {
			if ( strpos( $key, 'min_' ) === 0 ) {
				$range_fields[ $clean_key ]['min'] = floatval( $value );
			} elseif ( strpos( $key, 'max_' ) === 0 ) {
				$range_fields[ $clean_key ]['max'] = floatval( $value );
			}
		} else {
			if ( is_array( $value ) ) {
				foreach ( $value as $term_value ) {
					$category = apply_filters( 'get_tax_by_term_slug', $term_value, $post_type );
					if ( ! empty( $category[0]['taxonomy'] ) ) {
						$taxonomy = $category[0]['taxonomy'];
						if ( ! isset( $grouped_data[ $taxonomy ] ) ) {
							$grouped_data[ $taxonomy ] = array();
						}
						$grouped_data[ $taxonomy ][] = $term_value;
					}
				}
			} else {
				$category = apply_filters( 'get_tax_by_term_slug', $value, $post_type );
				if ( ! empty( $category[0]['taxonomy'] ) ) {
					$taxonomy = $category[0]['taxonomy'];
					if ( ! isset( $grouped_data[ $taxonomy ] ) ) {
						$grouped_data[ $taxonomy ] = array();
					}
					$grouped_data[ $taxonomy ][] = $value;
				}
			}

			$category = apply_filters( 'stm_vl_get_all_by_slug', array(), $key );

			if ( ! empty( $category ) && $category['numeric'] && ! $category['slider'] ) {
				if ( strpos( $value, '<' ) !== false ) {
					$range_fields[ $key ]['min'] = 0;
					$range_fields[ $key ]['max'] = floatval( str_replace( '<', '', $value ) );
				} elseif ( strpos( $value, '>' ) !== false ) {
					$range_fields[ $key ]['min'] = floatval( str_replace( '>', '', $value ) );
					$range_fields[ $key ]['max'] = __( 'No limit', 'motors-car-dealership-classified-listings-pro' );
				} elseif ( strpos( $value, '-' ) !== false ) {
					$range_fields[ $key ]['min'] = floatval( explode( '-', $value )[0] );
					$range_fields[ $key ]['max'] = floatval( explode( '-', $value )[1] );
				} else {
					$range_fields[ $key ]['min'] = 0;
					$range_fields[ $key ]['max'] = floatval( $value );
				}
			}
		}
	}

	foreach ( $grouped_data as $taxonomy => $terms ) {
		$url_query_data[] = array(
			'category' => $taxonomy,
			'term'     => $terms,
		);
	}

	foreach ( $range_fields as $field => $range ) {
		$min = isset( $range['min'] ) ? $range['min'] : 0;
		$max = isset( $range['max'] ) ? $range['max'] : 0;

		$url_query_data[] = array(
			'category' => $field,
			'term'     => $min . '-' . $max,
		);
	}

	return $url_query_data;
}

add_filter( 'process_query_params', 'process_query_params', 10, 4 );

function build_url( $url, $url_query_data, $query_params, $post_type ) {
	$friendly_url  = apply_filters( 'motors_vl_get_nuxy_mod', false, 'friendly_url' );
	$number_fields = apply_filters( 'get_number_fields', array(), $post_type );

	$base_url_parts    = array_filter(
		array_map(
			function ( $data ) use ( $number_fields ) {
				if ( 'stm_keywords' === $data['category'] || 'ca_location' === $data['category'] || 'stm_lat' === $data['category'] || 'stm_lng' === $data['category'] ) {
					return null;
				}

				if ( ! in_array( $data['category'], $number_fields, true ) ) {
					if ( is_array( $data['term'] ) ) {
						return rawurlencode( implode( ',', $data['term'] ) );
					} else {
						return rawurlencode( $data['term'] );
					}
				}

				return null;
			},
			$url_query_data
		)
	);
	$friendly_url_path = $friendly_url ? implode( '/', $base_url_parts ) : '';
	$query_string      = http_build_query( $query_params );

	return $friendly_url ? $friendly_url_path . ( ! empty( $query_string ) ? '?' . $query_string : '' ) : $query_string;
}

add_filter( 'build_url', 'build_url', 10, 4 );

function save_search_callback() {
	if ( ! isset( $_POST['_ajax_nonce'] ) || ! wp_verify_nonce( $_POST['_ajax_nonce'], 'save_search_nonce' ) ) {
		wp_send_json_error(
			array(
				'message' => 'Invalid nonce',
				'status'  => 'nonce_error',
			)
		);

		return;
	}

	if ( ! is_user_logged_in() ) {
		wp_send_json_error(
			array(
				'message' => 'Please Log in',
				'status'  => 'guest',
			)
		);

		return;
	}

	if ( ! isset( $_POST['search_url'] ) ) {
		wp_send_json_error( array( 'message' => 'Error on saving search!', 'status' => 'missing_url' ) ); // phpcs:ignore

		return;
	}

	$blog_id                 = get_current_blog_id();
	$search_url              = sanitize_url( $_POST['search_url'], '' ); // phpcs:ignore
	$search_url              = preg_replace( '/^https?:\/\//', '', $search_url );
	$user_id                 = get_current_user_id();
	$post_type               = sanitize_text_field( $_POST['post_type'] ) ?? 'listings';
	$mlt_post_type           = '';
	if ( function_exists( 'stm_is_multilisting' ) && stm_is_multilisting() && class_exists( 'STMMultiListing' ) ) {
		$mlt_post_type = STMMultiListing::stm_get_current_listing_slug();
		if ( ( empty( $post_type ) || 'listings' === $post_type ) && ! empty( $mlt_post_type ) ) {
			$post_type = $mlt_post_type;
		}
	}
	$custom_listings_ids     = json_decode( stripslashes( $_POST['listings_ids'] ), true );
	$inventory_page          = get_permalink( apply_filters( 'motors_vl_get_nuxy_mod', '', 'listing_archive' ) );
	$url_components          = wp_parse_url( $search_url );
	$number_fields           = apply_filters( 'get_number_fields', array(), $post_type );
	$seo_url_data            = apply_filters( 'get_data_url_from_friendly_url', $search_url, $inventory_page );
	$url_query_data          = apply_filters( 'process_terms', array(), $seo_url_data['terms'], $post_type );
	$url_query_data          = apply_filters( 'process_query_params', $url_query_data, $seo_url_data['query_params'], $number_fields, $post_type );
	$query_params            = isset( $seo_url_data['query_params'] ) ? $seo_url_data['query_params'] : array();
	$query_params            = apply_filters( 'remove_not_found_params', $query_params, $post_type );
	$url_components['query'] = apply_filters( 'build_url', '', $url_query_data, $query_params, $post_type );

	$unique_key        = 'saved_search_' . md5( $url_components['query'] );
	$existing_search   = get_user_meta( $user_id, $unique_key, true );
	$saved_search_data = array(
		'user_id'            => $user_id,
		'search_url'         => $url_components['query'],
		'search_data'        => $url_query_data,
		'post_type'          => $post_type,
		'added_date'         => current_time( 'mysql' ),
		'new_listings_ids'   => array(),
		'new_listings_count' => 0,
		'blog_id'            => $blog_id,
	);

	$saved_search_count = count( apply_filters( 'get_saved_search', $user_id ) );
	$max_saved_searches = apply_filters( 'motors_vl_get_nuxy_mod', 5, 'saved_searches_amount' );

	if ( $saved_search_count > $max_saved_searches ) {
		wp_send_json_error(
			array(
				'message' => 'You have reached the limit of saved searches!',
				'status'  => 'no_limit',
			)
		);

		return;
	}

	$search_url_trimmed     = rtrim( $search_url, '/' );
	$inventory_page_trimmed = rtrim( $inventory_page, '/' );
	if ( 0 === strpos( $search_url_trimmed, $inventory_page_trimmed ) && $search_url_trimmed === $inventory_page_trimmed || empty( $url_components['query'] ) ) {
		wp_send_json_error(
			array(
				'message' => 'Empty search parameters',
				'status'  => 'no_inventory',
			)
		);

		return;
	}
	if ( ! empty( $existing_search ) ) {
		wp_send_json_error(
			array(
				'message' => 'Already saved search!',
				'status'  => 'exists',
			)
		);
	} else {
		update_user_meta( $user_id, $unique_key, $saved_search_data );
		wp_send_json_success(
			array(
				'message' => 'Saved search successfully!',
				'data'    => $saved_search_data,
				'status'  => 'added',
			)
		);
	}
}

add_action( 'wp_ajax_save_search', 'save_search_callback' );
add_action( 'wp_ajax_nopriv_save_search', 'save_search_callback' );

function remove_search_callback() {
	if ( ! isset( $_POST['_ajax_nonce'] ) || ! wp_verify_nonce( $_POST['_ajax_nonce'], 'remove_search_nonce' ) ) {
		wp_send_json_error( array( 'message' => 'Invalid nonce!' ) );

		return;
	}

	if ( isset( $_POST['search_url'] ) && is_user_logged_in() ) {
		$search_url = esc_url_raw( $_POST['search_url'] );
		$search_url = preg_replace( '/^https?:\/\//', '', $search_url );
		$user_id    = get_current_user_id();

		$unique_key      = 'saved_search_' . md5( $search_url );
		$existing_search = get_user_meta( $user_id, $unique_key, true );

		if ( ! empty( $existing_search ) ) {
			delete_user_meta( $user_id, $unique_key );

			$notify_me = get_user_meta( $user_id, 'notify_me', true ) ?? array();
			if ( is_array( $notify_me ) ) {
				foreach ( $notify_me as $key => $match ) {
					if ( $match['search_url'] === $search_url ) {
						unset( $notify_me[ $key ] );
						break;
					}
				}
				update_user_meta( $user_id, 'notify_me', array_values( $notify_me ) );
				if ( empty( $notify_me ) ) {
					delete_user_meta( $user_id, 'notify_me' );
				}
			}

			wp_send_json_success( array( 'message' => 'Search removed successfully!' ) );
		} else {
			wp_send_json_error( array( 'message' => 'Search not found!' ) );
		}
	} else {
		wp_send_json_error( array( 'message' => 'Error on removing search!' ) );
	}
}

add_action( 'wp_ajax_remove_search', 'remove_search_callback' );
add_action( 'wp_ajax_nopriv_remove_search', 'remove_search_callback' );

function extract_saved_searches( $saved_searches, $user_id ) {
	$filtered_meta   = apply_filters( 'get_saved_search', $user_id );
	$current_blog_id = get_current_blog_id();

	foreach ( $filtered_meta as $value ) {
		if ( isset( $value[0] ) ) {
			$unserialized_value = maybe_unserialize( $value[0] );
			if ( is_array( $unserialized_value ) && isset( $unserialized_value['blog_id'] ) && $unserialized_value['blog_id'] === $current_blog_id ) {
				$saved_searches[] = $unserialized_value;
			}
		}
	}

	return $saved_searches;
}

add_filter( 'extract_saved_searches', 'extract_saved_searches', 10, 2 );

function get_user_saved_searches() {
	if ( is_user_logged_in() ) {
		$user_id = get_current_user_id();

		return apply_filters( 'extract_saved_searches', array(), $user_id );
	}

	return array();
}

add_filter( 'get_user_saved_searches', 'get_user_saved_searches' );

function get_all_user_saved_searches() {
	global $wpdb;
	$saved_searches = array();
	$user_ids       = $wpdb->get_col( "SELECT ID FROM $wpdb->users" );

	foreach ( $user_ids as $user_id ) {
		$user_saved_searches = apply_filters( 'extract_saved_searches', array(), $user_id );
		$saved_searches      = array_merge( $saved_searches, $user_saved_searches );
	}

	return $saved_searches;
}

add_filter( 'get_all_user_saved_searches', 'get_all_user_saved_searches' );

function handle_get_all_saved_searches() {
	$saved_searches = count( apply_filters( 'get_user_saved_searches', array() ) );
	wp_send_json_success( array( 'saved_searches' => $saved_searches ) );
}

add_action( 'wp_ajax_get_all_saved_searches', 'handle_get_all_saved_searches' );

function check_for_new_listings() {
	$send_email = intval( apply_filters( 'motors_vl_get_nuxy_mod', '', 'saved_search_send_email' ) );
	$users      = get_users(
		array(
			'meta_key'     => 'notify_me',
			'meta_compare' => 'EXISTS',
		)
	);

	foreach ( $users as $user ) {
		$user_id        = $user->ID;
		$notify_me_meta = get_user_meta( $user_id, 'notify_me', true );

		if ( ! empty( $notify_me_meta ) && is_array( $notify_me_meta ) ) {
			foreach ( $notify_me_meta as $upd_meta ) {
				$saved_search_key = 'saved_search_' . md5( $upd_meta['search_url'] );
				$saved_search     = get_user_meta( $user_id, $saved_search_key, true );

				if ( ! empty( $saved_search ) && is_array( $saved_search ) ) {
					$new_listing_ids = $saved_search['new_listings_ids'] ?? array();
					$post_id         = $upd_meta['post_id'];

					if ( ! in_array( $post_id, $new_listing_ids ) ) { //phpcs:ignore
						$new_listing_ids[]                  = $post_id;
						$saved_search['new_listings_ids']   = $new_listing_ids;
						$saved_search['new_listings_count'] = count( $new_listing_ids );
						update_user_meta( $user_id, $saved_search_key, $saved_search );
						if ( $send_email >= 0 ) {
							send_new_listings_notification( $user_id, $saved_search, $new_listing_ids );
						}
					}
				}
			}
			delete_user_meta( $user_id, 'notify_me' );
		}
	}
};

add_filter( 'check_for_new_listings_event', 'check_for_new_listings' );

function check_if_in_range( $value, $range ) {
	$range_parts = explode( '-', $range );
	if ( 2 !== count( $range_parts ) ) {
		return false;
	}

	$min = floatval( $range_parts[0] );
	$max = floatval( $range_parts[1] );

	return ( $value >= $min && $value <= $max );
}

add_filter( 'check_if_in_range', 'check_if_in_range', 10, 2 );

function check_saved_search_on_post_save( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	$post_status = get_post_status( $post_id );
	if ( 'publish' !== $post_status ) {
		return;
	}

	$saved_searches = apply_filters( 'get_all_user_saved_searches', array() );
	$listing_meta   = get_post_meta( $post_id );
	$post_title     = get_the_title( $post_id );

	foreach ( $saved_searches as $saved_search ) {
		$number_fields = apply_filters( 'get_number_fields', array(), $saved_search['post_type'] );
		$is_match      = true;

		foreach ( $saved_search['search_data'] as $search_criteria ) {
			$category = $search_criteria['category'];
			$term     = $search_criteria['term'];
			$is_num   = in_array( $category, $number_fields, true );

			$ss_price = $saved_search['post_type'] . '-price';

			if ( $category === $ss_price ) {
				$category = 'price';
			}

			if ( 'ca_location' === $category ) {
				$category = 'stm_car_location';
			}

			if ( 'stm_keywords' === $category ) {
				$keywords_matched = false;

				$keywords_array = is_array( $term ) ? $term : array( $term );

				foreach ( $keywords_array as $keyword_term ) {
					$keywords = explode( ' ', $keyword_term );
					foreach ( $keywords as $keyword ) {
						if ( stripos( $post_title, $keyword ) !== false ) {
							$keywords_matched = true;
							break 2;
						}

						foreach ( $listing_meta as $meta_key => $meta_values ) {
							foreach ( $meta_values as $meta_value ) {
								if ( stripos( $meta_value, $keyword ) !== false ) {
									$keywords_matched = true;
									break 3;
								}
							}
						}
					}
				}

				if ( ! $keywords_matched ) {
					$is_match = false;
					break;
				}
			} else {
				$listing_value = $listing_meta[ $category ][0] ?? null;

				if ( $is_num ) {
					$range_matched = false;
					$terms_array   = is_array( $term ) ? $term : array( $term );

					foreach ( $terms_array as $range_term ) {
						if ( apply_filters( 'check_if_in_range', floatval( $listing_value ), $range_term ) ) {
							$range_matched = true;
							break;
						}
					}
					if ( ! $range_matched ) {
						$is_match = false;
						break;
					}
				} else {
					$term_matched = false;
					$terms_array  = is_array( $term ) ? $term : array( $term );

					foreach ( $terms_array as $search_term ) {
						if ( $listing_value === $search_term ) {
							$term_matched = true;
							break;
						}
					}
					if ( ! $term_matched ) {
						$is_match = false;
						break;
					}
				}
			}
		}

		if ( $is_match ) {
			$matched_data = array(
				'post_id'     => $post_id,
				'search_url'  => $saved_search['search_url'],
				'search_data' => $saved_search['search_data'],
				'user_id'     => $saved_search['user_id'],
				'post_type'   => $saved_search['post_type'],
			);

			$current_matches = get_user_meta( $saved_search['user_id'], 'notify_me', true ) ?? array();

			if ( ! is_array( $current_matches ) ) {
				$current_matches = array();
			}

			$already_exists = false;
			foreach ( $current_matches as $match ) {
				if ( $match['post_id'] === $post_id && $match['search_url'] === $saved_search['search_url'] ) {
					$already_exists = true;
					break;
				}
			}

			if ( ! $already_exists ) {
				$current_matches[] = $matched_data;
				update_user_meta( $saved_search['user_id'], 'notify_me', $current_matches );
			}
		}
	}
}

add_action( 'wp_insert_post', 'check_saved_search_on_post_save', 10, 3 );

function send_new_listings_notification( $user_id, $search, $new_listing_ids ) {
	$url         = get_permalink( apply_filters( 'motors_vl_get_nuxy_mod', '', 'listing_archive' ) );
	$trimmed_url = rtrim( $url, '/' );

	if ( apply_filters( 'motors_vl_get_nuxy_mod', false, 'friendly_url' ) ) {
		$url = $trimmed_url . '/';
	} else {
		$url = $trimmed_url . '?';
	}

	$user                = get_user_by( 'id', $user_id );
	$user_email          = $user->user_email;
	$user_name           = $user->display_name;
	$new_listing_ids_str = implode( '%2C', $new_listing_ids );
	$search_url          = $url . $search['search_url'] . '&new-saved-search-listings=' . $new_listing_ids_str;
	$search_data         = $search['search_data'];
	$search_data_str     = '';

	foreach ( $search_data as $data ) {
		if ( function_exists( 'stm_is_multilisting' ) && stm_is_multilisting() ) {
			HooksMultiListing::stm_listings_attributes_filter( array( 'slug' => $search['post_type'] ) );
			set_query_var( 'listings_type', $search['post_type'] );
		}

		$terms = is_array( $data['term'] ) ? $data['term'] : array( $data['term'] );

		switch ( $data['category'] ) {
			case 'stm_keywords':
				$category_name = __( 'Keyword', 'motors-car-dealership-classified-listings-pro' );
				$term          = esc_html( implode( ', ', $terms ) );
				break;

			case 'ca_location':
				$category_name = __( 'Location', 'motors-car-dealership-classified-listings-pro' );
				$term          = esc_html( implode( ', ', $terms ) );
				break;

			default:
				$category = apply_filters( 'stm_vl_get_all_by_slug', array(), $data['category'] );
				if ( ! empty( $category ) && ! $category['numeric'] ) {
					$term_names = array();
					foreach ( $terms as $term_slug ) {
						$term_object = get_term_by( 'slug', $term_slug, $data['category'] );
						if ( $term_object ) {
							$term_names[] = $term_object->name;
						}
					}
					$term = esc_html( implode( ', ', $term_names ) );
				} else {
					$term = esc_html( implode( ', ', $terms ) ) . ' ' . $category['number_field_affix'];
				}

				$category_name = stm_get_name_by_slug( $data['category'], 'listings' );
				break;
		}

		$search_data_str .= $category_name . ': ' . $term . '<br>';
	}

	do_action(
		'mvl_send_email',
		array(
			'to'              => $user_email,
			'config'          => 'saved_search',
			'smart_tags_args' => array(
				'search_data'  => $search_data_str,
				'listings_ids' => $new_listing_ids,
				'search_url'   => $search_url,
				'user_id'      => $user_id,
			),
		)
	);
}

add_filter( 'send_new_listings_notification', 'send_new_listings_notification', 10, 3 );

function reset_new_listing_count() {
	if ( ! isset( $_POST['_ajax_nonce'] ) || ! wp_verify_nonce( $_POST['_ajax_nonce'], 'reset_search_count_nonce' ) ) {
		wp_send_json_error( array( 'message' => 'Invalid nonce!' ) );

		return;
	}

	if ( isset( $_POST['search_url'] ) && is_user_logged_in() ) {
		$search_url      = esc_url_raw( $_POST['search_url'] );
		$search_url      = preg_replace( '/^https?:\/\//', '', $search_url );
		$user_id         = get_current_user_id();
		$unique_key      = 'saved_search_' . md5( $search_url );
		$existing_search = get_user_meta( $user_id, $unique_key, true );
	}

	if ( ! empty( $existing_search ) ) {
		$existing_search['new_listings_count'] = 0;
		$existing_search['new_listings_ids']   = array();
		update_user_meta( $user_id, $unique_key, $existing_search );
		wp_send_json_success( array( 'message' => 'New listings count reset successfully!' ) );
	} else {
		wp_send_json_error( array( 'message' => 'Search not found!' ) );
	}
}

add_action( 'wp_ajax_reset_new_listing_count', 'reset_new_listing_count' );
add_action( 'wp_ajax_nopriv_reset_new_listing_count', 'reset_new_listing_count' );

function get_new_listings_count() {
	$new_listings_count = get_all_new_listings_count();
	wp_send_json_success( array( 'new_listings_count' => $new_listings_count ) );
}

add_action( 'wp_ajax_get_new_listings_count', 'get_new_listings_count' );
add_action( 'wp_ajax_nopriv_get_new_listings_count', 'get_new_listings_count' );

function get_all_new_listings_count() {
	$new_listings_count = 0;
	$saved_searches     = apply_filters( 'get_user_saved_searches', array() );
	foreach ( $saved_searches as $search ) {
		$new_listings_count += intval( $search['new_listings_count'] );
	}

	return $new_listings_count;
}

add_filter( 'get_all_new_listings_count', 'get_all_new_listings_count' );

//saved search Cron job
function register_check_for_new_listings_cron() {
	wp_clear_scheduled_hook( 'check_for_new_listings_event' );
	if ( ! wp_next_scheduled( 'check_for_new_listings_event' ) ) {
		wp_schedule_event( time(), 'mvl_check_listings_interval', 'check_for_new_listings_event' );
	}
}

add_action( 'wp_ajax_wpcfto_save_settings', 'register_check_for_new_listings_cron' );

function mvl_check_listings_interval() {
	$send_email_days = apply_filters( 'motors_vl_get_nuxy_mod', '', 'saved_search_send_email' );
	$interval        = ( is_numeric( $send_email_days ) && $send_email_days > 0 ) ? $send_email_days * 86400 : 86400;

	return $interval;
}

add_filter( 'mvl_check_listings_interval', 'mvl_check_listings_interval' );

function mvl_check_listings_cron_schedule( $schedules ) {
	$interval                                 = apply_filters( 'mvl_check_listings_interval', 86400 );
	$schedules['mvl_check_listings_interval'] = array(
		'interval' => $interval,
		'display'  => __( 'MLV Check Listings Interval' ),
	);

	return $schedules;
}

add_filter( 'cron_schedules', 'mvl_check_listings_cron_schedule', 10, 1 ); // phpcs:ignore

function get_saved_searches_page( $page ) {
	if ( ! empty( $_GET['saved-searches'] ) ) {
		$page = 'saved-searches';
	}

	return $page;
}

add_filter( 'get_saved_searches_page', 'get_saved_searches_page' );

function load_saved_search_template_content( $template_path, $args = array() ) {
	ob_start();
	do_action( 'stm_listings_load_template', $template_path, $args );
	$template_content = ob_get_clean();
	echo wp_kses_post( $template_content );
}

function load_saved_searches_page() {
	load_saved_search_template_content( 'saved-search/saved-searches' );
}

add_action( 'load_saved_searches_page', 'load_saved_searches_page' );

function saved_search_navigation( $current_page ) {
	load_saved_search_template_content( 'saved-search/saved-search-user-navigation', array( 'current_page' => $current_page ) );
}

add_action( 'saved_search_navigation', 'saved_search_navigation', 10, 1 );

function load_saved_searches_popup_link() {
	load_saved_search_template_content( 'saved-search/saved-search-popup-link' );
}

add_action( 'load_saved_searches_popup_link', 'load_saved_searches_popup_link' );

function render_ew_save_search_button_template( $__vars = array() ) {
	extract( $__vars );
	include STM_LISTINGS_PRO_PATH . '/templates/saved-search/saved-search-button.php';
}

add_action( 'render_ew_save_search_button_template', 'render_ew_save_search_button_template', 10, 1 );
