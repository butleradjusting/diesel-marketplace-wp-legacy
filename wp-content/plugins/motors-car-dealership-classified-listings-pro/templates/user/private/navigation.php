<?php
$current = apply_filters( 'stm_account_current_page', '' );

$nav = array(
	'inventory'       => array(
		'label' => esc_html__( 'My Inventory', 'motors-car-dealership-classified-listings-pro' ),
		'url'   => apply_filters( 'stm_get_author_link', '' ),
		'icon'  => 'motors-icons-inventory',
	),
	'favourite'       => array(
		'label' => esc_html__( 'My Favorites', 'motors-car-dealership-classified-listings-pro' ),
		'url'   => add_query_arg( array( 'page' => 'favourite' ), apply_filters( 'stm_get_author_link', '' ) ),
		'icon'  => 'motors-icons-star-o',
	),
	'dealer-settings' => array(
		'label' => esc_html__( 'Profile Settings', 'motors-car-dealership-classified-listings-pro' ),
		'url'   => add_query_arg( array( 'page' => 'dealer-settings' ), apply_filters( 'stm_get_author_link', '' ) ),
		'icon'  => 'fa fa-cog',
	),
);
?>

<div class="stm-actions-list heading-font">

	<?php do_action( 'stm_before_account_navigation' ); ?>

	<?php foreach ( $nav as $key => $item ) : ?>
		<a href="<?php echo esc_url( $item['url'] ); ?>"
		class="<?php echo esc_attr( $current ) === $key ? 'active' : ''; ?>">
			<?php if ( isset( $item['icon'] ) ) { ?>
				<i class="<?php echo esc_attr( $item['icon'] ); ?>"></i>
			<?php } ?>
			<?php echo esc_html( $item['label'] ); ?>
		</a>
	<?php endforeach; ?>

	<?php do_action( 'stm_after_account_navigation' ); ?>

</div>
