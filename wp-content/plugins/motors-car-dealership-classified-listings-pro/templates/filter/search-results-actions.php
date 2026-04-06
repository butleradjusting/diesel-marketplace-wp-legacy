<?php
mvl_pro_enqueue_header_scripts_styles( 'search-results-actions', 'inventory/filter' );
if ( function_exists( 'mvl_enqueue_header_scripts_styles' ) ) {
	mvl_enqueue_header_scripts_styles( 'items-per-page' );
}
$total                   = isset( $__vars['total'] ) ? $__vars['total'] : 0;
$is_saved_search_enabled = is_mvl_addon_enabled( 'saved_search' );
?>
<div class="search-results-actions">
	<div class="search-results-actions-breadcrumbs">
		<ul class="mvl-simple-breadcrumbs">
			<li class="mvl-breadcrumbs-item">
				<a href="<?php echo esc_url( home_url() ); ?>"><?php esc_html_e( 'Home', 'motors-car-dealership-classified-listings-pro' ); ?></a>
				<i class="fas fa-chevron-right"></i>
			</li>
			<li class="mvl-breadcrumbs-item current-link"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></li>
		</ul>
	</div>
	<div class="search-results-actions-heading">
		<h4><?php esc_html_e( 'Cars for sale', 'motors-car-dealership-classified-listings-pro' ); ?></h4>
		<div class="mvl-total-results">
			<span class="mvl-total-results-label">(<span class="mvl-total-count"><?php echo esc_html( $total ); ?></span> <?php esc_html_e( 'results', 'motors-car-dealership-classified-listings-pro' ); ?>)</span>
		</div>
	</div>
	<div class="search-results-actions-result">
		<div class="search-results-actions-tags-cloud">
			<?php do_action( 'stm_listings_load_template', 'filter/badges' ); ?>
		</div>
		<div class="search-results-actions-btn-wrapp">
			<div class="search-results-actions-reset-all">
				<a href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Reset all', 'motors-car-dealership-classified-listings-pro' ); ?></a>
			</div>
			<?php if ( $is_saved_search_enabled ) : ?>
				<?php do_action( 'stm_listings_load_template', 'saved-search/saved-search-button' ); ?>
			<?php endif; ?>
		</div>
	</div>
	<div class="search-results-actions-triggers">
		<?php do_action( 'stm_listings_load_template', 'compare/compare-button' ); ?>
		<div class="search-results-actions-triggers-sorting">
			<?php do_action( 'stm_listings_load_template', 'filter/view-type' ); ?>
			<?php do_action( 'stm_listings_load_template', 'filter/sort-by' ); ?>
		</div>
	</div>
</div>
