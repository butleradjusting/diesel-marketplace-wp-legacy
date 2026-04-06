<?php
$listing_options = $__vars['listing_options_list'] ?? array();
$labels          = ! empty( $listing_options ) ? apply_filters( 'mvl_get_list_listing_fields', $listing_options, get_the_ID() ) : apply_filters( 'stm_get_car_archive_listings', array() );

if ( ! empty( $labels ) ) :
	?>
	<a href="<?php echo esc_url( get_the_permalink() ); ?>">
		<div class="<?php echo esc_attr( $skin ); ?> mvl-card-listing-data mvl-card-listing-data-list">
			<ul class="mvl-card-listing-data-inner">
				<?php foreach ( $labels as $label ) : ?>
					<?php
					$label_meta = get_post_meta( get_the_id(), $label['slug'], true );
					if ( 'location' === $label['field_type'] && ! empty( $label['use_on_car_archive_listing_page'] ) ) {
						$location_meta = get_post_meta( get_the_ID(), 'stm_car_location', true );
						$label_meta    = ! empty( $location_meta ) ? $location_meta : $label_meta;
					}
					?>
					<?php if ( '' !== $label_meta && 'price' !== $label['slug'] ) : ?>
						<li>
							<?php if ( ! empty( $label['font'] ) ) : ?>
								<i class="<?php echo esc_attr( $label['font'] ); ?>"></i>
							<?php endif; ?>
							<?php
							if ( ! empty( $label['numeric'] ) && $label['numeric'] ) :
								$affix = '';
								if ( ! empty( $label['number_field_affix'] ) ) {
									$affix = $label['number_field_affix'];
								}

								if ( ! empty( $label['use_delimiter'] ) ) {
									if ( is_numeric( $label_meta ) ) {
										$label_meta = floatval( $label_meta );
										$label_meta = number_format( abs( $label_meta ), 0, '', ' ' );
									}
								}
								?>
								<span><?php echo esc_html( stripslashes( $label_meta . ' ' . $affix ) ); ?></span>
							<?php else : ?>
								<?php
								if ( 'location' === $label['field_type'] ) {
									$datas = array( $label_meta );
								} else {
									$data_meta_array = explode( ',', $label_meta );
									$datas           = array();

									if ( ! empty( $data_meta_array ) ) {
										$data_meta = get_the_terms( get_the_ID(), $label['slug'] );

										if ( ! empty( $data_meta ) && ! is_wp_error( $data_meta ) ) {
											foreach ( $data_meta as $data_metas ) {
												$datas[] = esc_attr( $data_metas->name );
											}
										}
									}
								}
								?>

								<?php if ( ! empty( $datas ) ) : ?>
									<?php if ( count( $datas ) > 1 ) : ?>
										<span
												class="stm-tooltip-link"
												data-toggle="tooltip"
												data-placement="bottom"
												title="<?php echo esc_attr( implode( ', ', $datas ) ); ?>">
															<?php echo esc_html( $datas[0] ) . '<span class="stm-dots dots-aligned">...</span>'; ?>
														</span>
									<?php else : ?>
										<span><?php echo esc_html( implode( ', ', $datas ) ); ?></span>
									<?php endif; ?>
								<?php endif; ?>
							<?php endif; ?>
						</li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
			<?php
			do_action( 'stm_listings_load_template', 'listing-cars/list/parts/certificates', $certificates );
			?>
		</div>
	</a>
	<?php
endif;
