<?php
mvl_pro_enqueue_header_scripts_styles( 'inventory-modern', 'inventory' );
$filter = apply_filters( 'stm_listings_filter_func', null, false, true );
$listings_grid_view_skin = apply_filters( 'motors_vl_get_nuxy_mod', 'default', 'grid_card_skin' );
$listings_list_view_skin = apply_filters( 'motors_vl_get_nuxy_mod', 'default', 'list_card_skin' );

$listing_grid_choices = array_map( 'intval', explode( ',', apply_filters( 'motors_vl_get_nuxy_mod', '9,12,18,27', 'listing_grid_choices' ) ) );
$default_ppp          = max( 1, intval( get_option( 'posts_per_page' ) ) );
$posts_per_page       = ! empty( $listing_grid_choices[0] ) ? $listing_grid_choices[0] : $default_ppp;
if ( ! empty( $_GET['posts_per_page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$posts_per_page = max( 1, intval( $_GET['posts_per_page'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
} else {
	$listings_per_page = apply_filters( 'motors_vl_get_nuxy_mod', '9', 'listings_per_page' );
	$posts_per_page    = ! empty( $listings_per_page ) ? max( 1, intval( $listings_per_page ) ) : $posts_per_page;
}
?>
<div class="stm-pro-layout stm-inventory-pro stm-inventory-pro--col-left stm-pro-layout--inventory-modern">
	<div class="stm-inventory-pro-maincol">
		<?php do_action( 'stm_inventory_pro_filter_mobile_apparent' ); ?>

		<div class="stm-inventory-pro-filter-mobile-apparent">
			<div class="search-field">
				<div class="stm-filter-item-search-input">
					<?php
					$searched = apply_filters( 'stm_listings_input', null, 'stm_keywords' );
					if ( ! empty( $searched ) ) {
						$searched = sanitize_text_field( $searched );
					}
					?>
					<input type="text"
						class="form-control"
						name="stm_keywords"
						placeholder="<?php echo esc_attr__( 'Search', 'motors-car-dealership-classified-listings-pro' ); ?>"
						value="<?php echo esc_attr( $searched ); ?>"
						aria-label="<?php esc_attr_e( 'Search by keywords in listings', 'motors-car-dealership-classified-listings-pro' ); ?>"
					/>
					<i class="motors-icons-mvl-search"></i>
				</div>
			</div>
			<div class="filter-handle-wrapper">
				<div class="filter-handle">
					<i class="motors-icons-mvl-slider-vertical"></i>
					<?php echo esc_html__( 'Filter', 'motors-car-dealership-classified-listings-pro' ); ?>
				</div>
			</div>
		</div>

		<?php do_action( 'stm_listings_load_template', 'filter/search-results-actions', $filter ); ?>

		<div id="listings-result"
			data-listings-grid-view-skin="<?php echo esc_attr( $listings_grid_view_skin ); ?>"
			data-listings-list-view-skin="<?php echo esc_attr( $listings_list_view_skin ); ?>"
			data-custom-img-size="">
			<?php
			do_action(
				'stm_listings_load_results',
				array(
					'posts_per_page'          => $posts_per_page,
					'listings_grid_view_skin' => $listings_grid_view_skin,
					'listings_list_view_skin' => $listings_list_view_skin,
				)
			);
			wp_reset_query(); //phpcs:ignore
			?>
		</div>
		<?php
		if ( function_exists( 'mvl_enqueue_header_scripts_styles' ) ) {
			mvl_enqueue_header_scripts_styles( 'items-per-page' );
		}
		do_action( 'stm_listings_load_template', 'filter/inventory/items-per-page', array( 'posts_per_page' => $posts_per_page ) );
		?>
	</div>
	<div class="stm-inventory-pro-sidebar">
		<div class="stm-inventory-pro-filter stm-inventory-pro-filter--solid">

			<div class="stm-inventory-pro-filter-header">
				<h3 class="heading"><?php echo esc_html__( 'Filter', 'stm_vehicles_listing' ); ?></h3>
			</div>

			<div class="stm-inventory-pro-filter-mobile-header">
				<span class="filter-close"></span>
				<span class="filter-heading"><?php echo esc_html__( 'Filter', 'stm_vehicles_listing' ); ?>(<span class="mvl-total-count"><?php echo esc_html( $filter['total'] ); ?></span>)</span>
				<span class="filter-reset mvl-reset-all"><?php echo esc_html__( 'Reset All', 'stm_vehicles_listing' ); ?></span>
			</div>

			<div class="stm-inventory-pro-filter-fields">
				<form class="search-filter-form" action="<?php echo esc_url( apply_filters( 'stm_listings_current_url', '' ) ); ?>" method="get" data-trigger="filter">

					<?php
					/**
					 * Hook: stm_listings_filter_before.
					 *
					 * @hooked stm_listings_parent_list_response - 10
					 * @hooked stm_listings_filter_nonce_response - 15
					 */
					do_action( 'stm_listings_filter_before' );
					?>

					<?php
					$enable_keywords_search = apply_filters( 'motors_vl_get_nuxy_mod', true, 'enable_keywords_search', false );
					if ( $enable_keywords_search ) :
						$searched = apply_filters( 'stm_listings_input', null, 'stm_keywords' );
						if ( ! empty( $searched ) ) {
							$searched = sanitize_text_field( $searched );
						}
						?>
						<div class="stm-filter-item stm-filter-item-search stm-filter-item-advanced">
							<?php $placeholder = __( 'Search', 'motors-car-dealership-classified-listings-pro' ); ?>
							<div class="stm-filter-item-search-input">
								<input type="text" class="form-control" name="stm_keywords" placeholder="<?php echo esc_attr( $placeholder ); ?>" id="stm_keywords" value="<?php echo esc_attr( $searched ); ?>" aria-label="<?php esc_attr_e( 'Search by keywords in listings', 'motors-car-dealership-classified-listings-pro' ); ?>">
									<i class="motors-icons-mvl-search"></i>
							</div>
						</div>
					<?php endif; ?>
					<?php
					$parent_list = apply_filters( 'stm_listings_parent_list', false );
					if ( ! is_array( $parent_list ) ) {
						$parent_list = array();
					}
					foreach ( $filter['filters'] as $attribute => $config ) :
						$field_type = ( isset( $config['field_type'] ) && ! empty( $config['field_type'] ) ) ? $config['field_type'] : 'default';
						$field_skin = ( isset( $config['field_type'] ) && ! empty( $config[ $config['field_type'] . '_skins' ] ) ) ? $config[ $config['field_type'] . '_skins' ] : 'skin_default';
						$simplified = ( in_array( $field_type, array( 'dropdown', 'default', 'toggle' ), true ) || ( 'numeric' === $field_type && 'skin_2' !== $field_skin ) ) ? 'stm-filter-item-simplified' : 'stm-filter-item-advanced';
						$item_class = array(
							'stm-filter-item',
							'stm-filter-item-' . $attribute,
							$field_type,
							$field_type . '-' . $field_skin,
							$simplified,
						);

						if ( ! empty( $config['slider'] ) ) {
							$item_class[] = 'mvl-number-slider-field';
						}

						$class_attr = implode( ' ', $item_class );
						?>
						<div class="<?php echo esc_attr( $class_attr ); ?>">

							<?php if ( isset( $config['field_type'] ) && isset( $config[ $config['field_type'] . '_skins' ] ) && apply_filters( 'mvl_filter_field_template', false, $config['field_type'], $config[ $config['field_type'] . '_skins' ] . '.php' ) ) : ?>

								<div class="stm-filter-pro-item-heading static">
									<div class="heading-title"><?php echo esc_html( $config['single_name'] ); ?></div>
									<div class="heading-action">
										<span class="action action-reset">Reset All</span>
									</div>
								</div>

								<div class="stm-filter-pro-item-content static">
									<?php
										do_action(
											'stm_listings_load_template',
											'inventory/filter/' . $config['field_type'] . '/' . $config[ $config['field_type'] . '_skins' ] . '.php',
											array(
												'taxonomy' => $config,
												'options'  => isset( $filter['options'][ $attribute ] ) ? $filter['options'][ $attribute ] : array(),
												'name'     => $attribute,
												'is_parent' => in_array( $attribute, $parent_list, true ),
												'multiple' => array_key_exists( 'is_multiple_select', $config ) ? $config['is_multiple_select'] : false,
											)
										);
									?>
								</div>
								<?php
							elseif ( ! empty( $filter['options'][ $attribute ] ) ) :
								if ( ! empty( $config['slider'] ) && ! empty( $config['numeric'] ) ) :
									do_action(
										'stm_listings_load_template',
										'filter/types/slider',
										array(
											'taxonomy' => $config,
											'options'  => $filter['options'][ $attribute ],
										)
									);
								else :
									do_action(
										'stm_listings_load_template',
										'filter/types/select',
										array(
											'options'   => $filter['options'][ $attribute ],
											'name'      => $attribute,
											'theme'     => 'pro',
											'is_parent' => in_array( $attribute, $parent_list, true ),
											'multiple'  => array_key_exists( 'is_multiple_select', $config ) ? $config['is_multiple_select'] : false,
										),
									);
								endif;
							endif;
							?>
						</div>
						<?php
					endforeach;
					?>
					<input type="hidden" name="sort_order"
					value="<?php echo esc_attr( apply_filters( 'stm_listings_input', null, 'sort_order' ) ); ?>"/>
					<?php do_action( 'stm_listings_filter_after' ); ?>
				</form>
			</div>
			<div class="stm-inventory-pro-filter-footer">
				<div class="actions">
					<div class="actions-button">
						<?php if ( wp_is_mobile() ) : ?>
							<button class="button button-secondary show-results"><span class="mvl-total-count"><?php echo esc_html( $filter['total'] ); ?></span></span> <?php esc_html_e( ' Results', 'motors-car-dealership-classified-listings-pro' ); ?></button>
						<?php endif; ?>
						<button class="button button-secondary reset-btn mvl-reset-all"><?php echo esc_html__( 'Reset All', 'motors-car-dealership-classified-listings-pro' ); ?></button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
