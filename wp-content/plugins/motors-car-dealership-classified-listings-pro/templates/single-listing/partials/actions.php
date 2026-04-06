<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$cars_in_compare = apply_filters( 'stm_get_compared_items', array(), apply_filters( 'stm_listings_post_type', 'listings' ) );
$listing_id      = get_the_ID();
$actions         = array(
	'show_test_drive'   => array(
		'text'  => esc_html__( 'Schedule Test Drive', 'motors-car-dealership-classified-listings-pro' ),
		'icon'  => 'motors-icons-steering-wheel-skin',
		'attrs' => array(
			'data-toggle' => 'modal',
			'data-target' => '#test-drive',
		),
	),
	'show_calculator'   => array(
		'text'  => esc_html__( 'Loan Calculator', 'motors-car-dealership-classified-listings-pro' ),
		'icon'  => 'motors-icons-circle-check',
		'attrs' => array(
			'data-toggle' => 'modal',
			'data-target' => '#get-car-calculator',
		),
	),
	'show_compare'      => array(
		'text'      => esc_html__( 'Add to Compare', 'motors-car-dealership-classified-listings-pro' ),
		'icon'      => in_array( (string) $listing_id, $cars_in_compare, true ) ? 'motors-icons-remove' : 'motors-icons-scales-ico',
		'is_active' => in_array( (string) $listing_id, $cars_in_compare, true ),
		'attrs'     => array(
			'data-id'           => $listing_id,
			'data-post-type'    => get_post_type(),
			'data-title'        => get_the_title(),
			'data-view'         => 'single',
			'data-added-icon'   => 'motors-icons-remove',
			'data-compare-icon' => 'motors-icons-scales-ico',
			'data-remove-icon'  => 'motors-icons-remove',
			'class'             => 'single-listing-action add-to-compare',
			'title'             => in_array( (string) $listing_id, $cars_in_compare, true ) ? esc_html__( 'Remove from compare', 'motors-car-dealership-classified-listings-pro' ) : esc_html__( 'Add to compare', 'motors' ),
		),
	),
	'show_pdf'          => array(
		'text'      => esc_html__( 'Car Brochure', 'motors-car-dealership-classified-listings-pro' ),
		'icon'      => 'motors-icons-outline-brochure',
		'attach_id' => get_post_meta( $listing_id, 'car_brochure', true ),
		'attrs'     => array(
			'target' => '_blank',
		),
	),
	'show_featured_btn' => array(
		'text'  => esc_html__( 'Add to Favorites', 'motors-car-dealership-classified-listings-pro' ),
		'icon'  => 'motors-icons-star',
		'attrs' => array(
			'class'          => 'single-listing-action stm-gallery-action-unit stm-listing-favorite-action',
			'data-id'        => $listing_id,
			'data-placement' => 'bottom',
			'title'          => esc_html__( 'Add to Favorites', 'motors-car-dealership-classified-listings-pro' ),
		),
	),
	'show_share'        => array(
		'text'  => esc_html__( 'Share', 'motors-car-dealership-classified-listings-pro' ),
		'icon'  => 'motors-icons-share',
		'cb'    => function() use ( $listing_id ) {
			if ( function_exists( 'ADDTOANY_SHARE_SAVE_KIT' ) && ! get_post_meta( $listing_id, 'sharing_disabled', true ) ) {
				echo apply_filters( 'stm_add_to_any_shortcode', $listing_id ); //phpcs:ignore
			}
		},
		'attrs' => array(
			'class' => 'single-listing-action stm-gallery-action-unit',
		),
	),
	'show_print_btn'    => array(
		'text'  => esc_html__( 'Print', 'motors-car-dealership-classified-listings-pro' ),
		'icon'  => 'fas fa-print',
		'attrs' => array(
			'href' => 'javascript:window.print()',
		),
	),
);

?>
<div class="single-listing-actions">
	<?php
	foreach ( $actions as $_action => $action_data ) :
		$action_tag = 'span';
		if ( apply_filters( 'motors_vl_get_nuxy_mod', '', $_action ) ) {
			$attrs = array(
				'class'       => 'single-listing-action',
				'data-action' => str_replace( 'show_', '', $_action ),
			);

			if ( 'show_compare' === $_action ) {
				$attrs['data-action'] = in_array( (string) $listing_id, $cars_in_compare, true ) ? 'remove' : 'add';
				if ( in_array( (string) $listing_id, $cars_in_compare, true ) ) {
					$action_data['text'] = esc_html__( 'Remove from compare', 'motors-car-dealership-classified-listings-pro' );
					$action_data['icon'] = 'motors-icons-scales-ico';
				} else {
					$action_data['text'] = esc_html__( 'Add to compare', 'motors-car-dealership-classified-listings-pro' );
					$action_data['icon'] = 'motors-icons-scales-ico';
				}
			}

			if ( isset( $action_data['attrs'] ) ) {
				if ( isset( $action_data['attrs']['href'] ) ) {
					$action_tag = 'a';
				}
				$attrs = array_merge( $attrs, $action_data['attrs'] );
			}

			if ( isset( $action_data['attach_id'] ) ) {
				if ( ! $action_data['attach_id'] ) {
					continue;
				}
				$attrs['href'] = esc_url( wp_get_attachment_url( $action_data['attach_id'] ) );
				$action_tag    = 'a';
			}

			if ( isset( $action_data['is_active'] ) && $action_data['is_active'] ) {
				$attrs['class'] .= ' active';
			}
			?>
			<<?php echo esc_html( $action_tag ); ?>
			<?php
			foreach ( $attrs as $attr => $value ) :
				echo esc_html( $attr );
				?>
				="<?php echo esc_attr( $value ); ?>" <?php endforeach; ?>>
				<i class="<?php echo esc_attr( $action_data['icon'] ); ?>"></i>
				<?php
				echo esc_html( $action_data['text'] );
				if ( isset( $action_data['cb'] ) ) {
					$action_data['cb']();
				}
				?>
			</<?php echo esc_html( $action_tag ); ?>>
			<?php
		}
	endforeach;
	?>
</div>
