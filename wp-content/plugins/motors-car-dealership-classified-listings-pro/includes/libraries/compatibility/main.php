<?php
if ( is_admin() ) {

	if ( ! function_exists( 'get_plugin_data' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	require_once STM_LISTINGS_PRO_INCLUDES . '/libraries/admin-notices/admin-notices.php';

	function motors_vl_pro_compatibility_check() {
		$init_data = array(
			'install-free',
			'compatible',
		);

		if ( ! defined( 'STM_LISTINGS_PATH' ) ) {
			require_once STM_LISTINGS_PRO_INCLUDES . '/install_plugin/install_plugin.php';

			$init_data['install-free'] = array(
				'notice_type'          => 'animate-triangle-notice',
				'notice_logo'          => 'attent_triangle.svg',
				'notice_title'         => esc_html__( 'Please install Motors WordPress Plugin!', 'motors-car-dealership-classified-listings-pro' ),
				'notice_desc'          => esc_html__( 'Motors – Car Dealer, Classifieds & Listing from WordPress.org', 'motors-car-dealership-classified-listings-pro' ),
				'notice_btn_one_title' => esc_html__( 'Install', 'motors-car-dealership-classified-listings-pro' ),
				'notice_btn_one'       => 'https://downloads.wordpress.org/plugin/motors-car-dealership-classified-listings.zip',
				'notice_btn_one_class' => 'motors_vl_install_button',
			);
		} else {
			$has_pro = defined( 'STM_LISTINGS_FILE' );
			if ( ! $has_pro ) {
				return false;
			}

			$plugin_data = get_plugin_data( STM_LISTINGS_FILE );
			if ( version_compare( STM_LISTINGS_FREE_V_NEED, $plugin_data['Version'] ) > 0 ) {
				$init_data['compatible'] = array(
					'notice_type'          => 'animate-triangle-notice',
					'notice_logo'          => 'attent_triangle.svg',
					'notice_title'         => sprintf( esc_html__( 'Please update the Motors - Car Dealer, Classifieds & Listing plugin to version %s', 'motors-car-dealership-classified-listings-pro' ), STM_LISTINGS_FREE_V_NEED ),
					'notice_desc'          => esc_html__( 'The current version of Motors Pro is incompatible with older Motors plugin versions, which may cause some functionalities to work incorrectly or stop working altogether.', 'motors-car-dealership-classified-listings-pro' ),
					'notice_btn_one_title' => esc_html__( 'Update', 'motors-car-dealership-classified-listings-pro' ),
					'notice_btn_one'       => admin_url( 'plugins.php' ),
				);
			}
		}

		foreach ( $init_data as $item ) {
			stm_admin_notices_init( $item );
		}
	}

	add_action( 'admin_init', 'motors_vl_pro_compatibility_check' );
}

function motors_vl_pro_compatibility_header(): string {
	return 'Motors Pro tested up to';
}

add_filter(
	'extra_plugin_headers',
	function ( array $headers ) {
		$header = motors_vl_pro_compatibility_header();
		return $headers + array(
			$header => $header,
		);
	}
);

/**
 * @param array{update: bool, new_version: string} $plugin_data
 */
function motors_pro_compatibility_message( $plugin_data ) {
	if ( ! defined( 'STM_LISTINGS_FILE' ) ) {
		return;
	}

	if ( ! isset( $plugin_data['update'] ) && false === $plugin_data['update'] ) {
		return;
	}

	require_once __DIR__ . '/PluginVersion.php';

	$free_plugin_data = get_plugin_data( STM_LISTINGS_FILE );
	$new_version      = \MotorsVehiclesListing\Pro\Libs\Compatibility\PluginVersion::from_string(
		$plugin_data['new_version'] ?? ''
	);
	$tested_version   = \MotorsVehiclesListing\Pro\Libs\Compatibility\PluginVersion::from_string(
		$free_plugin_data[ motors_vl_pro_compatibility_header() ] ?? ''
	);

	// ignore patch version
	$new_version->patch    = '0';
	$tested_version->patch = '0';

	if ( version_compare( $tested_version, $new_version, '>=' ) ) {
		return;
	}

	do_action(
		'stm_listings_load_template',
		'admin/notices/compatibility',
		array(
			'new_version' => $plugin_data['new_version'],
		),
	);
}

add_action(
	'in_plugin_update_message-' . plugin_basename( STM_LISTINGS_PRO_FILE ),
	'motors_pro_compatibility_message',
	100
);
