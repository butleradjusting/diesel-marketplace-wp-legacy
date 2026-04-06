<div class="<?php echo esc_attr( $skin ); ?> mvl_listing_title_wrapper skin-list-title <?php echo esc_attr( $skin ); ?>">
	<div class="mvl_listing_title_wrapper-inner">
		<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="mvl_listing_title">
			<div class="mvl_listing_title car-title" data-max-char="<?php echo esc_attr( apply_filters( 'motors_vl_get_nuxy_mod', 44, 'list_title_max_length' ) ); ?>">
				<?php echo wp_kses_post( trim( apply_filters( 'stm_generate_title_from_slugs', get_the_title( get_the_ID() ), get_the_ID(), false ) ) ); ?>
			</div>
		</a>
		<?php
		$should_load_template = false;
		foreach ( $__vars['list_action_popup_btns'] as $key => $popup_value ) {
			if ( true === $popup_value && ( ! isset( $__vars['list_action_buttons'][ $key ] ) || true !== $__vars['list_action_buttons'][ $key ] ) ) {
				$should_load_template = true;
				break;
			}
		}
		if ( $should_load_template ) {
			do_action( 'stm_listings_load_template', 'listing-cars/list/parts/actions-popup', $__vars );
		}
		?>
	</div>
</div>
