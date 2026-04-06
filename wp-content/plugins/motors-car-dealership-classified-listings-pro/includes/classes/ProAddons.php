<?php
namespace MotorsVehiclesListing\Pro;

class ProAddons {
	public static function init() {
		add_action( 'wp_ajax_mvl_pro_addons', array( self::class, 'save_addons' ) );
	}

	public static function update_addons_option( $addons ) {

		$addons = json_decode( $addons, true );

		update_option( 'motors_vl_addons', $addons );
	}

	public static function save_addons() {
		check_ajax_referer( 'mvl_addons_nonce', 'mvl_addons_nonce' );

		self::update_addons_option( stripcslashes( $_POST['addons'] ) );

		do_action( 'mvl_pro_addons_saved', get_option( 'motors_vl_addons', array() ) );

		wp_send_json( 'done' );
	}
}
