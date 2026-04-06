<?php
if ( empty( $listing_types ) ) {
	$listing_types = apply_filters( 'stm_listings_post_type', 'listings' );
}

if ( empty( $listings_number ) ) {
	$listings_number = - 1;
}

$args = array(
	'post_type'      => $listing_types,
	'post_status'    => 'publish',
	'posts_per_page' => $listings_number,
);

$args['meta_query'] = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query

if ( ! empty( $only_featured ) && 'yes' === $only_featured ) {
	$args['meta_query'][] = array(
		'key'     => 'special_car',
		'value'   => 'on',
		'compare' => '=',
	);
}

if ( empty( $include_sold ) || 'yes' !== $include_sold ) {
	$args['meta_query'][] = array(
		'key'     => 'car_mark_as_sold',
		'value'   => '',
		'compare' => '=',
	);
}

if ( empty( $link_text ) ) {
	$link_text = __( 'View all', 'motors-car-dealership-classified-listings-pro' );
}

$special_query             = new WP_Query( $args );
$gallery_hover_interaction = apply_filters( 'motors_vl_get_nuxy_mod', false, 'gallery_hover_interaction' );
$unique_id                 = 'selg-' . wp_rand( 1, 99999 );
$image_size                = 'stm-img-350';
$class                     = 'listing-cars-grid';
$sell_online               = apply_filters( 'motors_vl_get_nuxy_mod', false, 'enable_woo_online' );
$placeholder_path          = 'plchldr255.png';

if ( ! empty( $grid_thumb_img_size ) && has_image_size( $grid_thumb_img_size ) ) {
	$image_size = $grid_thumb_img_size;
}
$img_attrs = array(
	'sizes'   => '(max-width: 500px) 100vw, (max-width: 767px) 50vw, (max-width: 1160px) 33vw, 350px',
	'class'   => 'img-responsive',
	'alt'     => get_the_title(),
	'loading' => 'lazy',
);


?>

<div class="stm-elementor_listings_grid view_type_grid <?php echo esc_attr( $view_style ); ?>">
	<?php if ( ! empty( $grid_title ) || ( ! empty( $show_all_link ) && 'yes' === $show_all_link && ! empty( $search_results_link ) ) ) : ?>
		<div class="title heading-font">
			<?php
			if ( ! empty( $grid_title ) ) {
				echo esc_html( $grid_title );
			}

			if ( ! empty( $show_all_link ) && 'yes' === $show_all_link && ! empty( $search_results_link ) ) :
				?>
				<a href="<?php echo esc_url( $search_results_link ); ?>" class="all-listings">
					<?php
					if ( ! empty( $link_icon ) && ! empty( $link_icon['value'] ) ) :
						if ( 'svg' === $link_icon['library'] && ! empty( $link_icon['value']['url'] ) ) :
							?>
							<img src="<?php echo esc_url( $link_icon['value']['url'] ); ?>" class="svg-icon" alt="<?php esc_html_e( 'SVG icon', 'motors-car-dealership-classified-listings-pro' ); ?>">
							<?php
						else :
							?>
							<i class="stm-elementor-icon <?php echo esc_attr( $link_icon['value'] ); ?>"></i>
							<?php
						endif;
					endif;
					?>
					<span><?php echo esc_html( $link_text ); ?></span>
				</a>
				<?php
			endif;
			?>
		</div>
		<div class="colored-separator">
			<div class="first-long stm-base-background-color"></div>
			<div class="last-short stm-base-background-color"></div>
		</div>
	<?php endif; ?>
	<?php
	if ( $special_query->have_posts() ) :
		?>
		<div class="listing-car-items-units" id="<?php echo esc_attr( $unique_id ); ?>">
			<div class="listing-car-items <?php echo esc_attr( $class ); ?> text-center clearfix">
				<?php
				while ( $special_query->have_posts() ) :
					$special_query->the_post();
					if ( isset( $listings_grid_view_skin ) && $listings_grid_view_skin && 'default' !== $listings_grid_view_skin ) {
						$template_path = 'listing-grid';
						do_action(
							'stm_listings_load_template',
							$template_path,
							apply_filters(
								'mvl_add_grid_settings_to_array',
								array(
									'skin' => $listings_grid_view_skin,
								)
							)
						);
						continue;
					}
					$spec_banner = get_post_meta( get_the_id(), 'special_image', true );
					if ( empty( $spec_banner ) ) :
						$car_price_form_label = get_post_meta( get_the_ID(), 'car_price_form_label', true );
						$price                = get_post_meta( get_the_id(), 'price', true );
						$sale_price           = get_post_meta( get_the_id(), 'sale_price', true );
						if ( function_exists( 'stm_get_listings_filter' ) ) {
							$labels = apply_filters( 'stm_get_listings_filter', array(), get_post_type( get_the_ID() ), array( 'where' => array( 'use_on_car_listing_page' => true ) ), false );
						} else {
							$labels = apply_filters( 'stm_get_car_listings', array() );
						}
						$is_sell_online = ( true === $sell_online ) ? ! empty( get_post_meta( get_the_ID(), 'car_mark_woo_online', true ) ) : false;
						$thumbs         = apply_filters( 'stm_get_hoverable_thumbs', array(), get_the_ID(), $image_size );

						?>
						<div class="dp-in">
							<div class="listing-car-item">
								<div class="listing-car-item-inner">
									<a href="<?php the_permalink(); ?>" class="rmv_txt_drctn" title="
										<?php
										esc_attr_e( 'View full information about', 'motors-car-dealership-classified-listings-pro' );
										echo esc_attr( ' ' . get_the_title() );
										?>
									">
										<?php if ( has_post_thumbnail() ) : ?>
											<div class="text-center">

												<div class="image dp-in">

													<?php if ( ! $gallery_hover_interaction || 1 === count( $thumbs['gallery'] ) || wp_is_mobile() ) : ?>

														<?php echo wp_kses_post( wp_get_attachment_image( get_post_thumbnail_id( get_the_ID() ), $image_size, false, $img_attrs ) ); ?>

														<?php

														do_action( 'stm_listings_load_template', 'listing-cars/listing-directory-badges' );

														if ( 'style_2' === $view_style ) :
															if ( ! empty( $car_price_form_label ) ) :
																?>
																<div class="price heading-font">
																	<div class="normal-price"><?php echo wp_kses_post( $car_price_form_label ); ?></div>
																</div>
																<?php
															else :
																?>
																<?php
																if ( ! empty( $price ) && ! empty( $sale_price ) ) :
																	?>
																	<div class="price heading-font discounted-price">
																		<div class="regular-price">
																			<?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $price ) ); ?>
																		</div>
																		<div class="sale-price">
																			<?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $sale_price ) ); ?>
																		</div>
																	</div>
																	<?php
																elseif ( ! empty( $price ) ) :
																	?>
																	<div class="price heading-font">
																		<div class="normal-price">
																			<?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $price ) ); ?>
																		</div>
																	</div>
																	<?php
																endif;
															endif;
														endif;

													else :
														$array_keys    = array_keys( $thumbs['gallery'] );
														$last_item_key = array_pop( $array_keys );
														?>

														<div class="interactive-hoverable">
															<div class="hoverable-wrap">
																<?php
																foreach ( $thumbs['gallery'] as $key => $img_url ) :
																	?>
																	<div class="hoverable-unit <?php echo ( 0 === $key ) ? 'active' : ''; ?>">
																		<div class="thumb">
																			<?php if ( $key === $last_item_key && 5 === count( $thumbs['gallery'] ) && 0 < $thumbs['remaining'] ) : ?>
																				<div class="remaining">
																					<i class="motors-icons-album"></i>
																					<p>
																						<?php
																						/* translators: number of remaining photos */
																						echo esc_html( sprintf( _n( '%d more photo', '%d more photos', $thumbs['remaining'], 'motors-car-dealership-classified-listings-pro' ), $thumbs['remaining'] ) );
																						?>
																					</p>
																				</div>
																			<?php endif; ?>
																			<?php echo wp_kses_post( wp_get_attachment_image( $thumbs['ids'][ $key ], $image_size, false, $img_attrs ) ); ?>
																		</div>
																	</div>
																	<?php
																endforeach;

																do_action( 'stm_listings_load_template', 'listing-cars/listing-directory-badges' );

																if ( 'style_2' === $view_style ) :
																	if ( ! empty( $car_price_form_label ) ) :
																		?>
																		<div class="price heading-font">
																			<div class="normal-price"><?php echo wp_kses_post( $car_price_form_label ); ?></div>
																		</div>
																		<?php
																	else :
																		?>
																		<?php
																		if ( ! empty( $price ) && ! empty( $sale_price ) ) :
																			?>
																			<div class="price heading-font discounted-price">
																				<div class="regular-price">
																					<?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $price ) ); ?>
																				</div>
																				<div class="sale-price">
																					<?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $sale_price ) ); ?>
																				</div>
																			</div>
																			<?php
																		elseif ( ! empty( $price ) ) :
																			?>
																			<div class="price heading-font">
																				<div class="normal-price">
																					<?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $price ) ); ?>
																				</div>
																			</div>
																			<?php
																		endif;
																	endif;
																endif;
																?>
															</div>
															<div class="hoverable-indicators">
																<?php
																$first = true;
																foreach ( $thumbs['gallery'] as $thumb ) :
																	?>
																	<div class="indicator <?php echo ( $first ) ? 'active' : ''; ?>"></div>
																	<?php
																	$first = false;
																endforeach;
																?>
															</div>
														</div>

													<?php endif; ?>

												</div>
											</div>
											<?php
										else :
											?>
											<div class="image dp-in">
												<img src="<?php echo esc_url( STM_LISTINGS_PRO_URL . '/assets/elementor/img/' . $placeholder_path ); ?>" class="img-responsive">
												<?php do_action( 'stm_listings_load_template', 'listing-cars/listing-directory-badges' ); ?>
											</div>
											<?php

										endif;
										?>
										<div class="listing-car-item-meta">
											<div class="car-meta-top heading-font clearfix">
												<?php
												if ( 'style_1' === $view_style || 'style_3' === $view_style ) :
													if ( $is_sell_online ) :
														if ( ! empty( $sale_price ) ) {
															$price = $sale_price;
														}
														?>
														<div class="sell-online-wrap price">
															<div class="normal-price">
																<span class="normal_font"><?php echo esc_html__( 'BUY ONLINE', 'motors-car-dealership-classified-listings-pro' ); ?></span>
																<span class="heading-font"><?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $price ) ); ?></span>
															</div>
														</div>
														<?php
													else :
														if ( ! empty( $car_price_form_label ) ) :
															?>
															<div class="price">
																<div class="normal-price"><?php echo wp_kses_post( $car_price_form_label ); ?></div>
															</div>
															<?php
														else :
															if ( ! empty( $price ) && ! empty( $sale_price ) ) :
																?>
																<div class="price discounted-price">
																	<div class="regular-price">
																		<?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $price ) ); ?>
																	</div>
																	<div class="sale-price">
																		<?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $sale_price ) ); ?>
																	</div>
																</div>
															<?php elseif ( ! empty( $price ) ) : ?>
																<div class="price">
																	<div class="normal-price">
																		<?php echo wp_kses_post( apply_filters( 'stm_filter_price_view', '', $price ) ); ?>
																	</div>
																</div>
															<?php endif; ?>
														<?php endif; ?>
													<?php endif; ?>
												<?php endif; ?>
												<?php
												if ( 'style_2' === $view_style || 'style_3' === $view_style ) :
													$subtitle = '';
													$car_uear = wp_get_post_terms( get_the_ID(), 'ca-year', array( 'fields' => 'names' ) );
													$body     = wp_get_post_terms( get_the_ID(), 'body', array( 'fields' => 'names' ) );

													if ( ! is_wp_error( $car_uear ) && is_array( $car_uear ) ) {
														$subtitle .= ( $car_uear ) ? '<span>' . $car_uear[0] . '</span> ' : '';
													}

													if ( ! is_wp_error( $body ) && is_array( $body ) ) {
														$subtitle .= ( $body ) ? '<span>' . $body[0] . '</span>' : '';
													}
													?>
													<div class="car-subtitle heading-font">
														<?php echo wp_kses_post( $subtitle ); ?>
													</div>
												<?php endif; ?>
												<?php
												$title_max_length = apply_filters( 'motors_vl_get_nuxy_mod', 44, 'grid_title_max_length' );
												$title            = apply_filters( 'stm_generate_title_from_slugs', get_the_title( get_the_ID() ), get_the_ID() );
												?>
												<div class="car-title" data-max-char="<?php echo esc_attr( $title_max_length ); ?>">
													<?php echo wp_kses_post( trim( preg_replace( '/\s+/', ' ', substr( get_the_title(), 0, intval( $title_max_length ) ) ) ) ); ?>
													<?php
													if ( strlen( get_the_title() ) > intval( $title_max_length ) ) {
														echo esc_html( '...' );
													}
													?>
												</div>
											</div>
											<div class="car-meta-bottom">
												<?php $special_text = get_post_meta( get_the_ID(), 'special_text', true ); ?>
												<?php if ( empty( $special_text ) ) : ?>
													<?php if ( ! empty( $labels ) ) : ?>
														<ul>
															<?php foreach ( $labels as $label ) : ?>
																<?php $label_meta = get_post_meta( get_the_ID(), $label['slug'], true ); ?>
																<?php if ( ! apply_filters( 'is_empty_value', $label_meta ) && '' !== $label_meta ) : ?>
																	<li>
																		<?php if ( ! empty( $label['font'] ) ) : ?>
																			<i class="<?php echo esc_attr( $label['font'] ); ?>"></i>
																		<?php endif; ?>

																		<?php if ( ! empty( $label['numeric'] ) && $label['numeric'] ) : ?>
																			<span><?php echo esc_html( $label_meta ); ?></span>
																			<?php if ( isset( $label['number_field_affix'] ) && ! empty( $label['number_field_affix'] ) ) : ?>
																				<span><?php echo esc_html( $label['number_field_affix'] ); ?></span>
																			<?php endif; ?>
																		<?php else : ?>

																			<?php
																			$data_meta_array = explode( ',', $label_meta );
																			$datas           = array();

																			if ( ! empty( $data_meta_array ) ) {
																				foreach ( $data_meta_array as $data_meta_single ) {
																					$data_meta = get_term_by( 'slug', $data_meta_single, $label['slug'] );
																					if ( ! empty( $data_meta->name ) ) {
																						$datas[] = esc_attr( $data_meta->name );
																					}
																				}
																			}

																			if ( ! empty( $datas ) ) :
																				if ( count( $datas ) > 1 ) {
																					?>

																					<span
																							class="stm-tooltip-link"
																							data-toggle="tooltip"
																							data-placement="top"
																							title="<?php echo esc_attr( implode( ', ', $datas ) ); ?>">
																						<?php echo esc_html( $datas[0] ) . '<span class="stm-dots dots-aligned">...</span>'; ?>
																					</span>

																				<?php } else { ?>
																					<span><?php echo esc_html( implode( ', ', $datas ) ); ?></span>
																					<?php
																				}
																			endif;
																			?>

																		<?php endif; ?>
																	</li>
																<?php endif; ?>
															<?php endforeach; ?>
														</ul>
													<?php endif; ?>
												<?php else : ?>
													<ul>
														<li>
															<div class="special-text">
																<?php echo esc_html( apply_filters( 'stm_dynamic_string_translation', $special_text, 'Special Text' ) ); ?>
															</div>
														</li>
													</ul>
												<?php endif; ?>
											</div>
										</div>
									</a>
								</div>
							</div>
						</div>
					<?php else : ?>
						<div class="dp-in swiper-slide">
							<div class="listing-car-item">
								<div class="listing-car-item-inner">
									<?php $banner_src = wp_get_attachment_image_src( $spec_banner, 'stm-img-350-356' ); ?>
									<?php $banner_src_retina = wp_get_attachment_image_src( $spec_banner, 'full' ); ?>
									<a href="<?php the_permalink(); ?>">
										<img class="img-responsive" src="<?php echo esc_url( $banner_src[0] ); ?>" data-retina="<?php echo esc_url( $banner_src_retina[0] ); ?>" alt="<?php the_title(); ?>"/>
									</a>
								</div>
							</div>
						</div>
					<?php endif; ?>
				<?php endwhile; ?>
			</div>
		</div>
		<?php
		wp_reset_postdata();

	endif;
	?>
</div>
