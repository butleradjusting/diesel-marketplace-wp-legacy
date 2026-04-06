<?php
require_once STM_LISTINGS_PRO_PATH . '/includes/licenses/freemius.php';
require_once STM_LISTINGS_PRO_PATH . '/includes/licenses/deal.php';
require_once STM_LISTINGS_PRO_PATH . '/includes/enqueue.php';

function motors_vl_plus_verify() {
	if ( function_exists( 'mp_fs' ) ) {
		return mp_fs()->is__premium_only() && mp_fs()->can_use_premium_code();
	} elseif ( function_exists( 'mvl_deal' ) ) {
		return mvl_deal()->is_activated();
	}

	return false;
}

function motors_vl_verify() {
	if ( function_exists( 'mp_fs' ) || function_exists( 'mvl_deal' ) ) {
		return motors_vl_plus_verify();
	}

	return true;
}

if ( ! is_textdomain_loaded( 'motors-car-dealership-classified-listings-pro' ) ) {
	load_plugin_textdomain( 'motors-car-dealership-classified-listings-pro', false, 'motors-car-dealership-classified-listings-pro/languages' );
}

if ( motors_vl_verify() ) {
	if ( ! get_option( 'mvl_email_manager_patch_action' ) ) {
		update_option( 'mvl_email_manager_patch_action', 'activate' );
	}
	add_action( 'plugins_loaded', 'motors_vl_pro_init' );
	function motors_vl_pro_init() {
		require_once STM_LISTINGS_PRO_INCLUDES . '/libraries/compatibility/main.php';
		if ( defined( 'STM_LISTINGS_PATH' ) && defined( 'STM_LISTINGS_PRO_PATH' ) ) {
			require_once STM_LISTINGS_PRO_INCLUDES . '/pro.php';
		}
	}
} else {
	if ( ! get_option( 'mvl_email_manager_patch_action' ) ) {
		update_option( 'mvl_email_manager_patch_action', 'disabled' );
	}
}

if ( ! function_exists( 'mvl_single_listing_template' ) ) {
	function mvl_single_listing_template( $template ) {
		$listing_template_type = apply_filters( 'motors_vl_get_nuxy_mod', 'elementor', 'listing_template_type' );
		if ( is_singular( 'listings' ) && 'motors' === $listing_template_type ) {
			$listing_motors_template = apply_filters( 'motors_vl_get_nuxy_mod', 'classic', 'listing_motors_template' );
			$template                = STM_LISTINGS_PRO_PATH . '/templates/single-listing/' . $listing_motors_template . '.php';
		}
		return $template;
	}
	add_filter( 'template_include', 'mvl_single_listing_template' );
}
