<?php
$data_price   = $__vars['sale_price'] ? $__vars['sale_price'] : ( $__vars['price'] ? $__vars['price'] : 0 );
$listing_id   = $__vars['listing_id'];
$car_brochure = get_post_meta( get_the_ID(), 'car_brochure', true );
mvl_pro_enqueue_header_scripts_styles( 'actions-popup', 'listing-card' );

?>
<div class="mvl-actions-popup grid-view">
	<div class="<?php echo esc_attr( $skin ); ?> mvl-actions-popup-button">
		<i class="motors-icons-dots-vertical"></i>
	</div>
	<div class="mvl-actions-popup-content">
		<div class="mvl-actions-popup-inner">
			<?php if ( ! empty( $grid_action_popup_btns['listing_test_drive'] ) && empty( $grid_action_buttons['listing_test_drive'] ) ) : ?>
				<a href="" class="mvl-action-button stm-schedule" data-toggle="modal" data-target="#test-drive" onclick="stm_test_drive_car_title(<?php echo esc_js( get_the_ID() ); ?>, '<?php echo esc_js( get_the_title( get_the_ID() ) ); ?>')">
					<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_listing_test_drive_grid_icon', 'motors-icons-steering-wheel-skin' ) ); ?>
					<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', '', 'show_listing_test_drive_grid_title' ) ); ?>
				</a>
			<?php endif; ?>
			<?php if ( ! empty( $grid_action_popup_btns['listing_trade'] ) && empty( $grid_action_buttons['listing_trade'] ) ) : ?>
				<a href="#trade-offer" class="mvl-action-button set-vehicle-info" data-toggle="modal" data-target="#trade-offer" data-id="<?php echo esc_attr( $listing_id ); ?>" data-title="<?php echo esc_attr( apply_filters( 'stm_generate_title_from_slugs', get_the_title( $listing_id ), $listing_id, false ) ); ?>">
					<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_listing_trade_grid_icon', 'motors-icons-switch-horizontal-skin' ) ); ?>
					<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', '', 'show_listing_trade_grid_title' ) ); ?>
				</a>
			<?php endif; ?>
			<?php if ( ! empty( $grid_action_popup_btns['listing_quote'] ) && empty( $grid_action_buttons['listing_quote'] ) ) : ?>
				<a href="" class="mvl-action-button set-vehicle-info" data-toggle="modal" data-target="#get-car-price" data-id="<?php echo esc_attr( $listing_id ); ?>" data-title="<?php echo esc_attr( apply_filters( 'stm_generate_title_from_slugs', get_the_title( $listing_id ), $listing_id, false ) ); ?>" data-price="<?php echo esc_attr( $data_price ); ?>">
					<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_listing_quote_grid_icon', 'motors-icons-phone-call-skin' ) ); ?>
					<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', '', 'show_listing_quote_grid_title' ) ); ?>
				</a>
			<?php endif; ?>
			<?php if ( ! empty( $grid_action_popup_btns['listing_pdf'] ) && empty( $grid_action_buttons['listing_pdf'] ) ) : ?>
				<a href="<?php echo esc_url( wp_get_attachment_url( $car_brochure ) ); ?>" class="mvl-action-button stm-brochure" title="<?php esc_attr_e( 'Download brochure', 'motors-car-dealership-classified-listings-pro' ); ?>" download>
					<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_listing_pdf_grid_icon', 'far fa-fa fa-file-pdf' ) ); ?>
					<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', '', 'show_listing_pdf_grid_title' ) ); ?>
				</a>
			<?php endif; ?>
			<?php if ( ! empty( $grid_action_popup_btns['listing_share'] ) && empty( $grid_action_buttons['listing_share'] ) ) : ?>
				<div class="mvl-share-button stm-shareble">
					<a href="" class="mvl-action-button stm-share">
						<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_listing_share_grid_icon', 'motors-icons-share-skin' ) ); ?>
						<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', '', 'show_listing_share_grid_title' ) ); ?>
					</a>
					<?php if ( function_exists( 'ADDTOANY_SHARE_SAVE_KIT' ) ) : ?>
						<div class="stm-a2a-popup">
							<?php echo wp_kses_post( apply_filters( 'stm_add_to_any_shortcode', get_the_ID() ) ); ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
