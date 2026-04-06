<?php
$data_price   = $__vars['sale_price'] ? $__vars['sale_price'] : ( $__vars['price'] ? $__vars['price'] : 0 );
$listing_id   = $__vars['listing_id'];
$class        = '';
$car_brochure = get_post_meta( get_the_ID(), 'car_brochure', true );
$hover        = ( ! empty( $action_buttons_hover ) ) ? 'actions_hover' : '';
$view_details = $__vars['veiw_details_list'];
mvl_pro_enqueue_header_scripts_styles( 'actions-buttons', 'listing-card/list' );
?>
<div class="mvl-action-buttons <?php echo esc_attr( $hover ); ?>">
	<div class="mvl-action-buttons-inner <?php echo esc_attr( $class ); ?>">
		<?php if ( ! empty( $list_action_buttons['listing_test_drive'] ) ) : ?>
			<a href="" class="mvl-action-button stm-schedule" data-toggle="modal" data-target="#test-drive" onclick="stm_test_drive_car_title(<?php echo esc_js( get_the_ID() ); ?>, '<?php echo esc_js( get_the_title( get_the_ID() ) ); ?>')">
				<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_listing_test_drive_icon', 'motors-icons-steering-wheel-skin' ) ); ?>
				<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', '', 'show_listing_test_drive_title' ) ); ?>
			</a>
		<?php endif; ?>
		<?php if ( ! empty( $list_action_buttons['listing_trade'] ) ) : ?>
			<a href="#trade-offer" class="mvl-action-button set-vehicle-info" data-toggle="modal" data-target="#trade-offer" data-id="<?php echo esc_attr( $listing_id ); ?>" data-title="<?php echo esc_attr( apply_filters( 'stm_generate_title_from_slugs', get_the_title( $listing_id ), $listing_id, false ) ); ?>">
				<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_listing_trade_icon', 'motors-icons-switch-horizontal-skin' ) ); ?>
				</i><?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', '', 'show_listing_trade_title' ) ); ?>
			</a>
		<?php endif; ?>
		<?php if ( ! empty( $list_action_buttons['listing_quote'] ) ) : ?>
			<a href="" class="mvl-action-button set-vehicle-info" data-toggle="modal" data-target="#get-car-price" data-id="<?php echo esc_attr( $listing_id ); ?>" data-title="<?php echo esc_attr( apply_filters( 'stm_generate_title_from_slugs', get_the_title( $listing_id ), $listing_id, false ) ); ?>" data-price="<?php echo esc_attr( $data_price ); ?>">
				<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_listing_quote_icon', 'motors-icons-phone-call-skin' ) ); ?>
				<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', '', 'show_listing_quote_title' ) ); ?>
			</a>
		<?php endif; ?>
		<?php if ( ! empty( $list_action_buttons['listing_pdf'] ) ) : ?>
			<a href="<?php echo esc_url( wp_get_attachment_url( $car_brochure ) ); ?>" class="mvl-action-button stm-brochure" title="<?php esc_attr_e( 'Download brochure', 'motors-car-dealership-classified-listings-pro' ); ?>" download>
				<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_listing_pdf_icon', 'far fa-fa fa-file-pdf' ) ); ?>
				<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', '', 'show_listing_pdf_title' ) ); ?>
			</a>
		<?php endif; ?>
		<?php if ( $view_details ) : ?>
			<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="mvl_view_listing_link mvl-action-button">
				<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_view_detail_icon', 'motors-icons-arrow-top-right' ) ); ?>
				<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_view_details_title' ) ); ?>
			</a>
		<?php endif; ?>
		<?php if ( ! empty( $list_action_buttons['listing_share'] ) ) : ?>
			<div class="mvl-share-button stm-shareble">
				<a href="" class="mvl-action-button stm-share">
					<?php echo wp_kses_post( apply_filters( 'mvl_get_nuxy_icon', 'show_listing_share_icon', 'motors-icons-share-skin' ) ); ?>
					<?php echo esc_html( apply_filters( 'motors_vl_get_nuxy_mod', '', 'show_listing_share_title' ) ); ?>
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
