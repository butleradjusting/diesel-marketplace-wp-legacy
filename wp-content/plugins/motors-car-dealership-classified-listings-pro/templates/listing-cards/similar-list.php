<?php
$post_type          = get_query_var( 'post_type' );
$similar_taxonomies = apply_filters( 'motors_vl_get_nuxy_mod', '', 'stm_similar_query' );
if ( function_exists( 'stm_is_multilisting' ) && stm_is_multilisting() && apply_filters( 'stm_listings_post_type', 'listings' ) !== $post_type ) {
	$ml                 = new STMMultiListing();
	$similar_taxonomies = (string) $ml->stm_get_listing_type_settings( 'stm_similar_query', $post_type );
}
$similar_taxonomies = ! empty( $similar_taxonomies ) ? explode( ',', $similar_taxonomies ) : array();

$query         = apply_filters( 'stm_similar_cars', null, $similar_taxonomies );
$similar_title = esc_html__( 'Similar listings', 'motors-car-dealership-classified-listings-pro' );

?>
<div class="similar-listings-cards-title h3">
	<?php echo esc_html( $similar_title ); ?>
</div>
<div class="similar-listings-cards">
	<?php
	if ( $query->have_posts() ) :
		while ( $query->have_posts() ) :
			$query->the_post();
			do_action( 'stm_listings_load_template', 'listing-cards/cards/similar' );
		endwhile;
		wp_reset_postdata();
	endif;
	?>
</div>
