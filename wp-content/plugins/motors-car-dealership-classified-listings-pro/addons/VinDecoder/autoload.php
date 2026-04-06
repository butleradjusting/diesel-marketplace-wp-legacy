<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once VIN_DECODER_PATH . '/classes/Vin_Decoder.php';
require_once VIN_DECODER_PATH . '/classes/Vin_History_Decoder.php';
require_once VIN_DECODER_PATH . '/functions.php';

if ( ( class_exists( 'Vin_Decoder' ) ) ) {

	require_once VIN_DECODER_PATH . '/providers/Nhtsa_Check_Decoder.php';
	require_once VIN_DECODER_PATH . '/providers/Market_Check_Decoder.php';
	require_once VIN_DECODER_PATH . '/providers/Vin_Audit_Decoder.php';
	require_once VIN_DECODER_PATH . '/providers/Vin_Eu_Decoder.php';
	require_once VIN_DECODER_PATH . '/providers/Israel_Vin_Decoder.php';

	/* Init */
	Nhtsa_Decoder::init();
	MarketCheck_Decoder::init();
	VinAudit_Decoder::init();
	VinEu_Decoder::init();
	IsraelVin_Decoder::init();

	function getAllProviders() {
		$decoders = array(
			new Nhtsa_Decoder(),
			new MarketCheck_Decoder(),
			new VinAudit_Decoder(),
			new VinEu_Decoder(),
			new IsraelVin_Decoder(),
		);

		return $decoders;
	}
}


