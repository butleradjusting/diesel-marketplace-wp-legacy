<?php
if ( apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_search_results' ) ) :
	if ( apply_filters( 'motors_vl_get_nuxy_mod', false, 'search_results_full_width' ) ) {
		$desktop_items = apply_filters( 'motors_vl_get_nuxy_mod', 4, 'search_results_desktop_items' );
		$tablet_items  = apply_filters( 'motors_vl_get_nuxy_mod', 3, 'search_results_tablet_items' );
	} else {
		$desktop_items = 4;
		$tablet_items  = 3;
	}

	$args['post_type']              = apply_filters( 'stm_listings_post_type', 'listings' );
	$args['order']                  = 'DESC';
	$args['orderby']                = 'date';
	$args['meta_query']['relation'] = 'AND';
	$args['post__not_in']           = array( get_the_ID() );


	$_posts = new WP_Query( $args );

	if ( $_posts->have_posts() ) :
		wp_enqueue_script( 'swiper' );
		wp_enqueue_script( 'mvl-swiper-init' );
		?>
	<a href="<?php echo esc_url( apply_filters( 'stm_filter_listing_link', '' ) ); ?>" class="compact-listings-title h3">
		<i class="fas fa-arrow-left"></i>
		<?php esc_html_e( 'Search results', 'motors-car-dealership-classified-listings-pro' ); ?>
	</a>
	<div 
	class="compact-listings" 
	data-swiper="compact-listings" 
	data-slides="<?php echo esc_attr( $desktop_items ); ?>"
	data-mobile-slides="1"
	data-tablet-slides="<?php echo esc_attr( $tablet_items ); ?>"
	>
		<div class="compact-listings-cards swiper-wrapper">
		<?php
		while ( $_posts->have_posts() ) :
			$_posts->the_post();
			do_action( 'stm_listings_load_template', 'listing-cards/cards/compact' );
		endwhile;
		wp_reset_postdata();
		?>
		</div>
		<i class="fa fa-angle-left compact-listings-prev" data-prev-of="compact-listings"></i>
		<i class="fa fa-angle-right compact-listings-next" data-next-of="compact-listings"></i>
	</div>
		<?php
	endif;
endif;
?>
