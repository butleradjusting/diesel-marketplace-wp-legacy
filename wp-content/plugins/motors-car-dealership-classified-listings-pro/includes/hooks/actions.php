<?php
// Adding user role.
add_action( 'init', 'mvl_pro_add_user_role' );

if ( ! function_exists( 'mvl_pro_add_user_role' ) ) {
	function mvl_pro_add_user_role() {
		$exist_dealer_role = get_role( 'stm_dealer' );
		if ( empty( $exist_dealer_role ) ) {
			add_role(
				'stm_dealer',
				'STM Dealer',
				array(
					'read'    => true,
					'level_0' => true,
				)
			);
		}

		remove_action( 'template_redirect', 'wc_disable_author_archives_for_customers' );
	}
}

if ( ! function_exists( 'mvl_submit_review' ) ) {
	function mvl_submit_review() {
		check_ajax_referer( 'stm_security_nonce', 'security' );

		$response            = array();
		$response['message'] = '';
		$error               = false;
		$user_id             = 0;

		$demo = apply_filters( 'stm_site_demo_mode', false );

		if ( $demo ) {
			$error               = true;
			$response['message'] = esc_html__( 'Site is on demo mode.', 'motors-car-dealership-classified-listings-pro' );
		}

		/*Post parts*/
		$title     = '';
		$content   = '';
		$recommend = 'yes';
		$ratings   = array();

		if ( ! empty( $_GET['stm_title'] ) ) {
			$title = sanitize_text_field( $_GET['stm_title'] );
		} else {
			$error               = true;
			$response['message'] = esc_html__( 'Please, enter review title.', 'motors-car-dealership-classified-listings-pro' );
		}

		if ( empty( $_GET['stm_user_on'] ) ) {
			$error               = true;
			$response['message'] = esc_html__( 'Do not cheat!', 'motors-car-dealership-classified-listings-pro' );
		} else {
			$user_on = intval( $_GET['stm_user_on'] );
		}

		if ( ! empty( $_GET['stm_content'] ) ) {
			$content = sanitize_text_field( $_GET['stm_content'] );
		} else {
			$error               = true;
			$response['message'] = esc_html__( 'Please, enter review text.', 'motors-car-dealership-classified-listings-pro' );
		}

		if ( empty( $_GET['stm_required'] ) ) {
			$error               = true;
			$response['message'] = esc_html__( 'Please, check you are not a dealer.', 'motors-car-dealership-classified-listings-pro' );
		} else {
			if ( 'on' !== $_GET['stm_required'] ) {
				$error               = true;
				$response['message'] = esc_html__( 'Please, check you are not a dealer.', 'motors-car-dealership-classified-listings-pro' );
			}
		}

		if ( ! empty( $_GET['recommend'] ) && 'no' === $_GET['recommend'] ) {
			$recommend = 'no';
		}

		foreach ( $_GET as $get_key => $get_value ) {
			if ( strpos( $get_key, 'stm_rate' ) !== false ) {
				if ( empty( $get_value ) ) {
					$error               = true;
					$response['message'] = esc_html__( 'Please add rating', 'motors-car-dealership-classified-listings-pro' );
				} else {
					if ( $get_value < 6 && $get_value > 0 ) {
						$ratings[ esc_attr( $get_key ) ] = intval( $get_value );
					}
				}
			}
		}

		/*Check if user already added comment*/
		$current_user = wp_get_current_user();
		if ( is_wp_error( $current_user ) ) {
			$error               = true;
			$response['message'] = esc_html__( 'You are not logged in', 'motors-car-dealership-classified-listings-pro' );
		} else {
			if ( ! empty( $user_on ) ) {
				$user_id          = $current_user->ID;
				$get_user_reviews = \MotorsVehiclesListing\User\UserReviewsController::get_dealer_reviews( $user_on, $user_id );

				$response['q'] = $get_user_reviews;

				if ( ! empty( $get_user_reviews->posts ) ) {
					foreach ( $get_user_reviews->posts as $user_post ) {
						wp_delete_post( $user_post->ID, true );
					}
				}
			} else {
				$error               = true;
				$response['message'] = esc_html__( 'Do not cheat', 'motors-car-dealership-classified-listings-pro' );
			}
		}

		if ( ! $error ) {

			if ( apply_filters( 'motors_vl_get_nuxy_mod', false, 'dealer_review_moderation' ) ) {
				$post_status         = 'pending';
				$response['message'] = esc_html__( 'Your review has been sent for moderation', 'motors-car-dealership-classified-listings-pro' );
			} else {
				$post_status = 'publish';
			}

			$post_data = array(
				'post_type'    => 'dealer_review',
				'post_title'   => sanitize_text_field( $title ),
				'post_content' => sanitize_text_field( $content ),
				'post_status'  => $post_status,
			);

			$insert_post = wp_insert_post( $post_data, true );

			if ( is_wp_error( $insert_post ) ) {
				$response['message'] = $insert_post->get_error_message();
			} else {

				/*Ratings*/
				if ( ! empty( $ratings['stm_rate_1'] ) ) {
					update_post_meta( $insert_post, 'stm_rate_1', intval( $ratings['stm_rate_1'] ) );
				}
				if ( ! empty( $ratings['stm_rate_2'] ) ) {
					update_post_meta( $insert_post, 'stm_rate_2', intval( $ratings['stm_rate_2'] ) );
				}
				if ( ! empty( $ratings['stm_rate_3'] ) ) {
					update_post_meta( $insert_post, 'stm_rate_3', intval( $ratings['stm_rate_3'] ) );
				}

				/*Recommended*/
				update_post_meta( $insert_post, 'stm_recommended', $recommend );

				update_post_meta( $insert_post, 'stm_review_added_by', $user_id );
				update_post_meta( $insert_post, 'stm_review_added_on', $user_on );

				$response['updated'] = apply_filters( 'stm_get_author_link', $user_on );
			}
		}

		wp_send_json( $response );
		exit;
	}
}

add_action( 'wp_ajax_mvl_submit_review', 'mvl_submit_review' );
add_action( 'wp_ajax_nopriv_mvl_submit_review', 'mvl_submit_review' );

if ( ! function_exists( 'mvl_report_review' ) ) {
	function mvl_report_review() {

		check_ajax_referer( 'stm_security_nonce', 'security' );

		$response = array();

		if ( ! empty( $_POST['id'] ) ) {
			$report_id = intval( filter_var( $_POST['id'], FILTER_SANITIZE_NUMBER_INT ) );

			$user_added_on = get_post_meta( $report_id, 'stm_review_added_on', true );
			if ( ! empty( $user_added_on ) ) {
				$user_added_on = get_user_by( 'id', $user_added_on );
			}

			$title = get_the_title( $report_id );

			if ( ! empty( $title ) && ! empty( $user_added_on ) ) {

				$send_to = array(
					get_bloginfo( 'admin_email' ),
					$user_added_on->data->user_email,
				);

				foreach ( $send_to as $to ) {
					do_action(
						'mvl_send_email',
						array(
							'config'          => 'report_review',
							'to'              => $to,
							'smart_tags_args' => array(
								'report_id'      => $report_id,
								'review_content' => get_post_field( 'post_content', $report_id ),
							),
						)
					);
				}

				$response['message'] = esc_html__( 'Reported', 'motors-car-dealership-classified-listings-pro' );
			}
		}

		wp_send_json( $response );
		exit;
	}
}

add_action( 'wp_ajax_mvl_report_review', 'mvl_report_review' );
add_action( 'wp_ajax_nopriv_mvl_report_review', 'mvl_report_review' );

function mvl_ajax_dealer_load_reviews() {
	check_ajax_referer( 'stm_security_nonce', 'security' );

	$response = array();
	$user_id  = intval( filter_var( $_POST['user_id'], FILTER_SANITIZE_NUMBER_INT ) );
	$offset   = intval( filter_var( $_POST['offset'], FILTER_SANITIZE_NUMBER_INT ) );
	if ( empty( $_GET['stm_user_on'] ) ) {
		$response['message'] = esc_html__( 'Do not cheat!', 'motors-car-dealership-classified-listings-pro' );
	} else {
		$user_on = intval( $_GET['stm_user_on'] );
	}

	$response['offset'] = $offset;

	$new_offset = 6 + $offset;

	$query = \MotorsVehiclesListing\User\UserReviewsController::get_dealer_reviews( $user_id, '', 6, $offset );

	$html = '';
	if ( $query->have_posts() ) {
		ob_start();
		while ( $query->have_posts() ) {
			$query->the_post();
			do_action( 'stm_listings_load_template', 'user/dealer-single-review' );
		}
		$html = ob_get_clean();
	}

	$response['html'] = $html;

	$button = 'show';
	if ( $query->found_posts <= $new_offset ) {
		$button = 'hide';
	} else {
		$response['new_offset'] = $new_offset;
	}

	$response['button'] = $button;

	wp_send_json( $response );
	exit;
}

add_action( 'wp_ajax_mvl_ajax_dealer_load_reviews', 'mvl_ajax_dealer_load_reviews' );
add_action( 'wp_ajax_nopriv_mvl_ajax_dealer_load_reviews', 'mvl_ajax_dealer_load_reviews' );

function mvl_handle_inventory_skin_migration( $id, $settings ) {
	if ( false !== strpos( (string) $id, 'stm_motors_listing_types' ) ) {
		$inventory_skins_by_slug = array();
		$mlt_inventory_migration = get_option( 'mvl_mlt_inventory_skin_migration', array() );

		if ( ! is_array( $mlt_inventory_migration ) ) {
			$mlt_inventory_migration = array();
		}

		foreach ( $settings as $key => $value ) {
			if ( false !== strpos( $key, '_inventory_skin' ) ) {
				$slug = str_replace( '_inventory_skin', '', $key );
				if ( ! empty( $slug ) ) {
					$inventory_skins_by_slug[ $slug ] = $value;
				}
			}
		}

		if ( ! empty( $settings['multilisting_repeater'] ) && is_array( $settings['multilisting_repeater'] ) ) {
			foreach ( $settings['multilisting_repeater'] as $item ) {
				if ( empty( $item['slug'] ) ) {
					continue;
				}
				$slug = $item['slug'];
				if ( isset( $item[ $slug . '_inventory_skin' ] ) ) {
					$inventory_skins_by_slug[ $slug ] = $item[ $slug . '_inventory_skin' ];
				} elseif ( isset( $item['inventory_skin'] ) ) {
					$inventory_skins_by_slug[ $slug ] = $item['inventory_skin'];
				}
			}
		}

		if ( empty( $inventory_skins_by_slug ) ) {
			return;
		}

		$mlt_options  = get_option( 'stm_motors_listing_types', array() );
		$default_skin = 'skin_1';

		foreach ( $inventory_skins_by_slug as $slug => $inventory_skin ) {
			if ( empty( $inventory_skin ) || 'default' === $inventory_skin ) {
				continue;
			}
			if ( in_array( $slug, $mlt_inventory_migration, true ) ) {
				continue;
			}

			$grid_key = $slug . '_grid_card_skin';
			$list_key = isset( $mlt_options[ $slug . '_list_card_skin' ] ) ? $slug . '_list_card_skin' : 'list_card_skin';

			if ( ! isset( $mlt_options[ $grid_key ] ) || 'default' === $mlt_options[ $grid_key ] ) {
				$mlt_options[ $grid_key ] = $default_skin;
			}

			if ( ! isset( $mlt_options[ $list_key ] ) || 'default' === $mlt_options[ $list_key ] ) {
				$mlt_options[ $list_key ] = $default_skin;
			}

			$mlt_inventory_migration[] = $slug;
		}

		update_option( 'stm_motors_listing_types', $mlt_options );
		update_option( 'mvl_mlt_inventory_skin_migration', array_unique( $mlt_inventory_migration ) );

		return;
	}

	$search_results_settings = get_option( 'mvl_search_results_settings' );
	$migration_done          = get_option( 'mvl_change_inventory_skin', false );
	if ( $migration_done && apply_filters( 'is_mvl_pro', false ) ) {
		return;
	}

	if ( isset( $settings['inventory_skin'] ) && 'default' !== $settings['inventory_skin'] ) {
		$search_results_settings = get_option( 'mvl_search_results_settings', array() );
		$default_skin            = 'skin_1';

		$skins = array( 'grid_card_skin', 'list_card_skin' );
		foreach ( $skins as $skin ) {
			if ( ! isset( $search_results_settings[ $skin ] ) || 'default' === $search_results_settings[ $skin ] ) {
				$search_results_settings[ $skin ] = $default_skin;
			}
		}

		update_option( 'mvl_search_results_settings', $search_results_settings );
		update_option( 'mvl_change_inventory_skin', true );
	}
}

add_action( 'wpcfto_settings_saved', 'mvl_handle_inventory_skin_migration', 10, 2 );

// Handle inventory skin change field type skin
function mvl_handle_inventory_skin_change_field_type_skin( $id, $settings ) {
	$options        = get_option( 'stm_vehicle_listing_options' );
	$migration_done = get_option( 'mlv_options_skin_migration', false );

	if ( false !== strpos( (string) $id, 'stm_motors_listing_types' ) ) {
		$inventory_skins_by_slug = array();
		$mlt_field_migration     = get_option( 'mvl_mlt_field_skin_migration', array() );

		if ( ! is_array( $mlt_field_migration ) ) {
			$mlt_field_migration = array();
		}

		foreach ( $settings as $key => $value ) {
			if ( false !== strpos( $key, '_inventory_skin' ) ) {
				$slug = str_replace( '_inventory_skin', '', $key );
				if ( ! empty( $slug ) ) {
					$inventory_skins_by_slug[ $slug ] = $value;
				}
			}
		}

		if ( ! empty( $settings['multilisting_repeater'] ) && is_array( $settings['multilisting_repeater'] ) ) {
			foreach ( $settings['multilisting_repeater'] as $item ) {
				if ( empty( $item['slug'] ) ) {
					continue;
				}
				$slug = $item['slug'];
				if ( isset( $item[ $slug . '_inventory_skin' ] ) ) {
					$inventory_skins_by_slug[ $slug ] = $item[ $slug . '_inventory_skin' ];
				} elseif ( isset( $item['inventory_skin'] ) ) {
					$inventory_skins_by_slug[ $slug ] = $item['inventory_skin'];
				}
			}
		}

		if ( empty( $inventory_skins_by_slug ) ) {
			return;
		}

		foreach ( $inventory_skins_by_slug as $slug => $inventory_skin ) {
			if ( empty( $inventory_skin ) || 'default' === $inventory_skin ) {
				continue;
			}
			if ( in_array( $slug, $mlt_field_migration, true ) ) {
				continue;
			}

			$mlt_options = get_option( 'stm_' . $slug . '_options', array() );
			if ( empty( $mlt_options ) || ! is_array( $mlt_options ) ) {
				continue;
			}

			foreach ( $mlt_options as $key => $option ) {
				if ( ! isset( $option['field_type'] ) ) {
					if ( isset( $option['slug'] ) && false !== strpos( $option['slug'], 'price' ) ) {
						$mlt_options[ $key ]['field_type'] = 'price';
					} else {
						$mlt_options[ $key ]['field_type'] = empty( $option['numeric'] ) ? 'dropdown' : 'numeric';
					}
				}

				if ( 'dropdown' === $mlt_options[ $key ]['field_type'] ) {
					$mlt_options[ $key ]['dropdown_skins'] = 'skin_2';
				} elseif ( 'numeric' === $mlt_options[ $key ]['field_type'] ) {
					$mlt_options[ $key ]['numeric_skins'] = 'skin_2';
					$mlt_options[ $key ]['slider']        = 1;
				} elseif ( isset( $option['slug'] ) && false !== strpos( $option['slug'], 'price' ) ) {
					$mlt_options[ $key ]['field_type']  = 'price';
					$mlt_options[ $key ]['price_skins'] = 'skin_2';
					$mlt_options[ $key ]['slider']      = 1;
				}
			}

			update_option( 'stm_' . $slug . '_options', $mlt_options );
			$mlt_field_migration[] = $slug;
		}

		update_option( 'mvl_mlt_field_skin_migration', array_unique( $mlt_field_migration ) );

		return;
	}

	if ( $migration_done && apply_filters( 'is_mvl_pro', false ) ) {
		return;
	}

	if ( isset( $settings['inventory_skin'] ) && 'default' !== $settings['inventory_skin'] ) {
		foreach ( $options as $key => $option ) {
			if ( ! isset( $option['field_type'] ) ) {
				if ( isset( $option['slug'] ) && 'price' === $option['slug'] ) {
					$options[ $key ]['field_type'] = 'price';
				} else {
					$options[ $key ]['field_type'] = empty( $option['numeric'] ) ? 'dropdown' : 'numeric';
				}
			}

			if ( 'dropdown' === $options[ $key ]['field_type'] ) {
				$options[ $key ]['dropdown_skins'] = 'skin_2';
			} elseif ( 'numeric' === $options[ $key ]['field_type'] ) {
				$options[ $key ]['numeric_skins'] = 'skin_2';
				$options[ $key ]['slider']        = 1;
			} elseif ( 'price' === $option['slug'] ) {
				$options[ $key ]['field_type']  = 'price';
				$options[ $key ]['price_skins'] = 'skin_2';
				$options[ $key ]['slider']      = 1;
			}
		}
		update_option( 'mlv_options_skin_migration', true );
		update_option( 'stm_vehicle_listing_options', $options );
	}
}

add_action( 'wpcfto_settings_saved', 'mvl_handle_inventory_skin_change_field_type_skin', 10, 2 );

if ( ! function_exists( 'mvl_single_listing_template' ) ) {
	function mvl_single_listing_template( $template ) {
		$listing_template_type = apply_filters( 'motors_vl_get_nuxy_mod', 'elementor', 'listing_template_type' );
		if ( is_singular( 'listings' ) && 'motors' === $listing_template_type ) {
			$listing_motors_template = apply_filters( 'motors_vl_get_nuxy_mod', 'classic', 'listing_motors_template' );
			$template                = STM_LISTINGS_PRO_PATH . '/templates/single-listing/' . $listing_motors_template . '.php';
		}
		return $template;
	}
	add_filter( 'template_include', 'mvl_single_listing_template' );
}
