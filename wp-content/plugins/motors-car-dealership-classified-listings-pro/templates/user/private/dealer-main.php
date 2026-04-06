<?php
$current = apply_filters( 'stm_account_current_page', '' );

mvl_enqueue_header_scripts_styles( array( 'jquery.countdown.js', 'chart-js' ) );

if ( 'inventory' === $current || stm_is_multilisting() ) {
	mvl_enqueue_header_scripts_styles( array( 'stmselect2', 'app-select2' ) );
}

if ( 'settings' === $current || 'become-dealer' === $current ) {
	do_action( 'stm_google_places_script', 'enqueue' );
}

$user    = wp_get_current_user();
$user_id = $user->ID;
$path    = 'user/private/';
$tpl     = 'inventory';

if ( ! empty( $_GET['page'] ) ) {
	$tpl = sanitize_file_name( $_GET['page'] );
}
?>

<div class="stm-user-private-main">
	<?php
	if ( isset( $_GET['page'] ) ) {
		if ( apply_filters( 'get_saved_searches_page', sanitize_text_field( $_GET['page'] ) ) === 'saved-searches' ) {
			do_action( 'load_saved_searches_page' );
		} else {
			do_action( 'stm_listings_load_template', $path . $_GET['page'], array( 'user_id' => $user_id ) );
		}
	} else {
		do_action( 'stm_listings_load_template', $path . $tpl, array( 'user_id' => $user_id ) );
	}

	if ( class_exists( 'STMMultiListing' ) ) {
		do_action( 'stm_account_custom_page', $current );
	}
	?>
	<!-- Show "Site is on demo mode" modal alert -->
	<?php get_template_part( 'partials/user/private/demo-alert' ); ?>
</div>
