<?php
if ( ! function_exists( 'mvl_deal' ) && file_exists( STM_LISTINGS_PRO_PATH . '/appsumo/main.php' ) ) {
	function mvl_deal() {
		require_once STM_LISTINGS_PRO_PATH . '/appsumo/main.php';

		return appsumo_init(
			array(
				'item'      => 'motors',
				'name'      => 'Motors – Car Dealer, Classifieds & Listing Pro',
				'main_file' => STM_LISTINGS_PRO_FILE,
			)
		);
	}
}
