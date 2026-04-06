<?php
$is_elementor_editor            = \Elementor\Plugin::$instance->editor->is_edit_mode();
$args['order']                  = 'DESC';
$args['orderby']                = 'date';
$args['meta_query']['relation'] = 'AND';
$args['post_type']              = ( $is_elementor_editor ) ? apply_filters( 'stm_listings_post_type', 'listings' ) : get_post_type();

require STM_LISTINGS_PRO_PATH . '/templates/elementor/widgets/single-listing/search-results/search-results-query.php';

$listings  = new WP_Query( $args );
$unique_id = 'elementor-inventory-search-results-' . wp_rand( 1, 99999 );

if ( stm_is_multilisting() ) {
	$back_inventory_link = apply_filters( 'stm_inventory_page_url', '', $args['post_type'] );
}
$template_args = array( 'current_vehicle_id' => get_queried_object_ID() );
if ( ! empty( $grid_thumb_img_size_size ) && has_image_size( $grid_thumb_img_size_size ) ) {
	$template_args['custom_img_size'] = $grid_thumb_img_size_size;
}
$skin                                     = isset( $listings_grid_view_skin ) && is_mvl_pro() && 'default' !== $listings_grid_view_skin ? $listings_grid_view_skin : 'default';
$template_args['listings_grid_view_skin'] = $listings_grid_view_skin;
$template_args['listings_list_view_skin'] = $listings_list_view_skin;
$skin                                     = $template_args['listings_grid_view_skin'];
$template_args['skin']                    = $skin;
$template                                 = 'default' === $skin ? 'inventory-search-results-carousel-loop' : 'listing-grid';
$template_args                            = apply_filters( 'mvl_add_grid_settings_to_array', $template_args );
$template_args['action_buttons_hover']    = false;
$template_args['grid_action_buttons']     = array(
	'listing_test_drive' => false,
	'listing_share'      => false,
	'listing_pdf'        => false,
	'listing_quote'      => false,
	'listing_trade'      => false,
);
?>
<div class="motors-elementor-search-results-wrap swiper-container" id="<?php echo esc_attr( $unique_id ); ?>">
	<div class="navigation-controls">
		<div class="back-search-results heading-font">
			<a href="<?php echo esc_url( $back_inventory_link ); ?>">
				<h4><i class="fas fa-arrow-left"></i> <?php esc_html_e( 'Search results', 'motors-car-dealership-classified-listings-pro' ); ?></h4>
			</a>
		</div>
		<div class="next-prev-controls">
			<div class="stm-isearch-prev"><i class="fas fa-angle-left"></i></div>
			<div class="stm-isearch-next"><i class="fas fa-angle-right"></i></div>
		</div>
	</div>

	<div class="stm-isearch-results-carousel car-listing-row swiper-wrapper tablet_<?php echo esc_attr( $tablet_items_count ); ?> desktop_<?php echo esc_attr( $desktop_items_count ); ?>">

		<?php

		if ( $listings->have_posts() ) :
			while ( $listings->have_posts() ) :
				$listings->the_post();
				?>

				<div class="swiper-slide">
					<?php do_action( 'stm_listings_load_template', $template, $template_args ); ?>
				</div>

				<?php
			endwhile;
		endif;

		wp_reset_postdata();

		?>

	</div>
</div>

<script>
	(function ($) {
		"use strict";
		<?php
		if ( false === $is_elementor_editor ) :
			?>
			$(window).on('elementor/frontend/init', function() {
			<?php
		else :
			?>
			if($('.brazzers-carousel').length > 0) {
				$('.brazzers-carousel').brazzersCarousel();
			}
			<?php
		endif;
		?>

		let search_results_carousel = new Swiper("#<?php echo esc_attr( $unique_id ); ?>", {
			loop: false,
			autoplay: false,
			navigation: false,
			slidesPerGroup: 1,
			<?php if ( ! empty( $transition_speed ) && is_numeric( $transition_speed ) ) : ?>
				speed: <?php echo esc_attr( $transition_speed ); ?>,
			<?php endif; ?>
			<?php if ( ! empty( $click_drag ) && 'yes' === $click_drag ) : ?>
				simulateTouch: true,
			<?php else : ?>
				simulateTouch: false,
			<?php endif; ?>
			slidesPerView: 1,
			breakpoints: {
			320: {
				width: 260,
				spaceBetween: 10,
			},
			480: {
				width: 260,
				spaceBetween: 10,
			},
			768: {
				slidesPerView: <?php echo esc_attr( $tablet_items_count ); ?>.3,
				spaceBetween: 10,
				slidesOffsetBefore: 20,
				slidesOffsetAfter: 20,
			},
			1024: {
				slidesPerView: <?php echo esc_attr( $desktop_items_count ); ?>.3,
				spaceBetween: 10,
				slidesOffsetBefore: 10,
				slidesOffsetAfter: 10,
			}
		}
		});

		$('#<?php echo esc_attr( $unique_id ); ?> .next-prev-controls .stm-isearch-prev').on('click', function(){
			$('#<?php echo esc_attr( $unique_id ); ?> .stm-isearch-next').removeClass('disabled');

			let index = search_results_carousel.activeIndex - 1;
			search_results_carousel.slideTo(index);
		});

		$('#<?php echo esc_attr( $unique_id ); ?> .next-prev-controls .stm-isearch-next').on('click', function(){
			$('#<?php echo esc_attr( $unique_id ); ?> .stm-isearch-prev').removeClass('disabled');

			let index = search_results_carousel.activeIndex + 1;
			search_results_carousel.slideTo(index);
		});

		search_results_carousel.on('reachBeginning', function(){
			$('#<?php echo esc_attr( $unique_id ); ?> .stm-isearch-prev').addClass('disabled');
		});

		search_results_carousel.on('reachEnd', function(){
			$('#<?php echo esc_attr( $unique_id ); ?> .stm-isearch-next').addClass('disabled');
		});

		var toIndex = 0;
		var count = 0;

		$('#<?php echo esc_attr( $unique_id ); ?> .stm-isearch-results-carousel .swiper-slide').each(function(){
			if($(this).find('.stm-template-front-loop').hasClass('current')) {
				toIndex = parseInt(count);
			}
			count++;
		});

		search_results_carousel.slideTo(toIndex);

		$(window).on('resize orientationchange', function(){
			search_results_carousel.update()
		});

		<?php
		if ( ! $is_elementor_editor ) :
			?>
			});
			<?php
		endif;
		?>
	})(jQuery);
</script>
