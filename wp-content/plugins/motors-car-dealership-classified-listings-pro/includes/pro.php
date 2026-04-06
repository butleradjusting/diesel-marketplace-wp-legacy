<?php
use Motors_Elementor_Widgets\MotorsElementorWidgets;

require_once STM_LISTINGS_PRO_PATH . '/includes/nuxy-settings.php';
require_once STM_LISTINGS_PRO_PATH . '/includes/butterbean-settings.php';
require_once STM_LISTINGS_PRO_PATH . '/includes/hooks/actions.php';
require_once STM_LISTINGS_PRO_PATH . '/includes/hooks/filters.php';
require_once STM_LISTINGS_PRO_PATH . '/includes/hooks/templates.php';

MotorsVehiclesListing\Pro\ProAddons::init();

if ( defined( 'STM_LISTINGS_PATH' ) ) {
	MotorsVehiclesListing\Pro\ContactForm::load();
}

if ( class_exists( 'Elementor\Plugin' ) ) {
	new MotorsElementorWidgets();
}

if ( class_exists( 'MotorsVehiclesListing\Features\EmailManagerCompatibility' ) && class_exists( 'MotorsVehiclesListing\Pro\Addons\EmailManager\Bootstrap' ) ) {
	MotorsVehiclesListing\Pro\Addons\EmailManager\Bootstrap::load();
}

if ( class_exists( 'MotorsVehiclesListing\Pro\Addons\FormsEditor\Bootstrap' ) ) {
	MotorsVehiclesListing\Pro\Addons\FormsEditor\Bootstrap::load();
}

if ( ! function_exists( 'mvl_single_listing_template' ) ) {
	function mvl_single_listing_template( $template ) {
		$listing_types         = (array) apply_filters( 'stm_get_multilisting_types', array( 'listings' ) );
		$listing_template_type = apply_filters( 'motors_vl_get_nuxy_mod', 'elementor', 'listing_template_type' );
		if ( is_single() && in_array( get_post_type(), $listing_types, true ) && 'motors' === $listing_template_type ) {
			$listing_motors_template = apply_filters( 'motors_vl_get_nuxy_mod', 'classic', 'listing_motors_template' );
			$template                = STM_LISTINGS_PRO_PATH . '/templates/single-listing/' . $listing_motors_template . '.php';
		}
		return $template;
	}
	add_filter( 'template_include', 'mvl_single_listing_template' );
}
