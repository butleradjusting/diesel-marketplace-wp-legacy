<?php

class IsraelVin_Decoder extends Vin_Decoder {
	public static $title;

	public static $description;

	public static $logo = VIN_DECODER_PATH_URL . '/assets/img/IsraelVin-logo.png';

	public static $settings_key = 'israel-vin';
	private $api_credentials    = array( 'resource_api_for_list_items', 'resource_api_for_other_fields' );
	private static $arr         = array(
		'shnat_yitzur', /* year of manufacture */
		'degem_nm', /* Model name  */
		'degem_cd', /* Bow model */
		'tozeret_nm', /* Product name */
		'sug_degem', /* Model Type (Private / Commercial) */
		'tozeret_cd', /* R. Code */
		'mispar_rechev', /* vehicle number */
		'ramat_gimur', /* Finishing level */
		'ramat_eivzur_betihuty', /* Level of safety equipment */
		'kvutzat_zihum', /* Infection group */
		'kinuy_mishari', /* Trade nickname */
		'degem_manoa', /* With model */
		'mivchan_acharon_dt', /* Vehicle test date (test) */
		'baalut', /* Type of ownership */
		'tozeret_eretz_nm',   /*  country   */
		'tozar',   /*  Abbreviated product (without country name)   */
		'kinuy_mishari',   /*  Trade nickname   */
		'kvuzat_agra_cd',   /*  Toll group   */
		'nefah_manoa',   /*  Engine capacity   */
		'mishkal_kolel',   /*  total weight   */
		'gova',   /*  height   */
		'hanaa_cd',   /*  Motivation code   */
		'hanaa_nm',   /*  Motivation name   */
		'mazgan_ind',   /*  Air-Conditioner   */
		'abs_ind',   /*  ABS   */
		'kariot_avir_source',   /*  Source of airbags   */
		'mispar_kariot_avir',   /*  Airbag tax   */
		'hege_koah_ind',   /*  power steering   */
		'automatic_ind',   /*  automaton   */
		'halonot_hashmal_source',   /*  Source of electric windows   */
		'mispar_halonot_hashmal',   /*  Electric window tax   */
		'halon_bagg_ind',   /*  Roof window   */
		'galgaley_sagsoget_kala_ind',   /*  Light alloy wheels   */
		'argaz_ind',   /*  box   */
		'merkav',   /*  body   */
		'ramat_gimur',   /*  finish level   */
		'delek_cd',   /*  Fuel type code   */
		'delek_nm',   /*  Name of fuel type   */
		'mispar_dlatot',   /*  Door tax   */
		'koah_sus',   /*  horsepower   */
		'mispar_moshavim',   /*  Seat tax   */
		'bakarat_yatzivut_ind',   /*  Stability Control   */
		'kosher_grira_im_blamim',   /*  Towing ability with brakes   */
		'kosher_grira_bli_blamim',   /*  Towing capacity without brakes   */
		'sug_tkina_cd',   /*  Normal type code   */
		'sug_tkina_nm',   /*  Normal type name   */
		'sug_mamir_cd',   /*  Converter type code   */
		'sug_mamir_nm',   /*  Name Converter Type   */
		'technologiat_hanaa_cd',   /*  Propulsion technology code   */
		'technologiat_hanaa_nm',   /*  Name of propulsion technology   */
		'kamut_CO2',   /*  Support CO2",   */
		'kamut_NOX',   /*  Support NOX",   */
		'kamut_PM10',   /*  Support PM10",   */
		'kamut_HC',   /*  Support HC",   */
		'kamut_HC_NOX',   /*  Support HC_NOX",   */
		'kamut_CO',   /*  Support CO",   */
		'kamut_CO2_city',   /*  Support CO2_city",   */
		'kamut_NOX_city',   /*  Support NOX_city",   */
		'kamut_PM10_city',   /*  Support PM10_city",   */
		'kamut_HC_city',   /*  Support HC_city",   */
		'kamut_CO_city',   /*  Support CO_city",   */
		'kamut_CO2_hway',   /*  Support CO2_hway",   */
		'kamut_NOX_hway',   /*  Support NOX_hway",   */
		'kamut_PM10_hway',   /*  Support PM10_hway",   */
		'kamut_HC_hway',   /*  Support HC_hway",   */
		'kamut_CO_hway',   /*  Support CO_hway",   */
		'madad_yarok',   /*  Green index   */
		'bakarat_stiya_menativ_ind',   /*  Lane departure control   */
		'bakarat_stiya_menativ_makor_hatkana',
		'nitur_merhak_milfanim_ind',
		'nitur_merhak_milfanim_makor_hatkana',
		'zihuy_beshetah_nistar_ind',
		'bakarat_shyut_adaptivit_ind',
		'zihuy_holchey_regel_ind',
		'zihuy_holchey_regel_makor_hatkana',
		'maarechet_ezer_labalam_ind',
		'matzlemat_reverse_ind',
		'hayshaney_lahatz_avir_batzmigim_ind',
		'hayshaney_hagorot_ind',
		'nikud_betihut',
		'teura_automatit_benesiya_kadima_ind',
		'shlita_automatit_beorot_gvohim_ind',
		'shlita_automatit_beorot_gvohim_makor_hatkana',
		'zihuy_matzav_hitkarvut_mesukenet_ind',
		'zihuy_tamrurey_tnua_ind',
		'zihuy_tamrurey_tnua_makor_hatkana',
		'CO2_WLTP',   /*  Emitted from vehicles depending on the distance amount of carbon dioxide (g / km)   */
		'HC_WLTP',   /*  Vehicles depend on the amount of carbohydrates (mg / km) emitted   */
		'PM_WLTP',   /*  Amount of particles (mg / km) emitted from vehicles depending on distance   */
		'NOX_WLTP',   /*  Amount of nitrogen oxides (mg / km) emitted from vehicles depending on distance   */
		'CO_WLTP',   /*  Amount of carbon monoxide (mg / km) emitted from vehicles depending on distance   */
		'CO2_WLTP_NEDC',   /*  Relevant - Old test method CO2_WLTP_NEDC", 89   */
	);
	private $vin;
	public static $test_vin = 'jones';
	private $api_key;
	private $api_list_items;
	private $api_other_items;
	private $api_url;
	private $body;
	private $icon_arr = array(
		'shnat_yitzur'            => 'stm-icon-calendar', /* year of manufacture */
		'degem_nm'                => 'stm-service-icon-car-listing', /* Model name  */
		'degem_cd'                => 'stm-service-icon-car-listing', /* Bow model */
		'tozeret_nm'              => 'stm-service-icon-car-listing', /* Product name */
		'sug_degem'               => 'stm-service-icon-car-listing', /* Model Type (Private / Commercial) */
		'tozeret_cd'              => 'stm-service-icon-car-listing', /* R. Code */
		'mispar_rechev', /* vehicle number */
		'ramat_gimur', /* Finishing level */
		'ramat_eivzur_betihuty', /* Level of safety equipment */
		'kvutzat_zihum', /* Infection group */
		'kinuy_mishari', /* Trade nickname */
		'degem_manoa'             => 'stm-service-icon-car-listing', /* With model */
		'mivchan_acharon_dt'      => 'stm-icon-calendar', /*Vehicle test date (test) */
		'baalut', /* Type of ownership */
		'tozeret_eretz_nm'        => 'stm-service-icon-staricon', /*  country   */
		'tozar'                   => 'stm-service-icon-staricon', /*  Abbreviated product (without country name)   */
		'kinuy_mishari',   /*  Trade nickname   */
		'kvuzat_agra_cd',   /*  Toll group   */
		'nefah_manoa'             => 'stm-icon-engine_fill', /*  Engine capacity   */
		'mishkal_kolel',   /*  total weight   */
		'gova',   /*  height   */
		'hanaa_cd',   /*  Motivation code   */
		'hanaa_nm',   /*  Motivation name   */
		'mazgan_ind',   /*  Air-Conditioner   */
		'abs_ind'                 => 'stm-icon-Tire_Wheel_Service2', /*  ABS   */
		'kariot_avir_source',   /*  Source of airbags   */
		'mispar_kariot_avir',   /*  Airbag tax   */
		'hege_koah_ind'           => 'stm-icon-steering_wheel',   /*  power steering   */
		'automatic_ind'           => 'stm-icon-transmission_fill',   /*  automaton   */
		'halonot_hashmal_source',   /*  Source of electric windows   */
		'mispar_halonot_hashmal',   /*  Electric window tax   */
		'halon_bagg_ind',   /*  Roof window   */
		'galgaley_sagsoget_kala_ind',   /*  Light alloy wheels   */
		'argaz_ind',   /*  box   */
		'merkav',   /*  body   */
		'ramat_gimur',   /*  finish level   */
		'delek_cd',   /*  Fuel type code   */
		'delek_nm',   /*  Name of fuel type   */
		'mispar_dlatot',   /*  Door tax   */
		'koah_sus',   /*  horsepower   */
		'mispar_moshavim',   /*  Seat tax   */
		'bakarat_yatzivut_ind'    => 'stm-icon-transmission_fill',   /*  Stability Control   */
		'kosher_grira_im_blamim'  => 'stm-icon-Tire_Wheel_Service2',   /*  Towing ability with brakes   */
		'kosher_grira_bli_blamim' => 'stm-icon-Tire_Wheel_Service2',   /*  Towing capacity without brakes   */
		'sug_tkina_cd',   /*  Normal type code   */
		'sug_tkina_nm',   /*  Normal type name   */
		'sug_mamir_cd',   /*  Converter type code   */
		'sug_mamir_nm',   /*  Name Converter Type   */
		'technologiat_hanaa_cd',   /*  Propulsion technology code   */
		'technologiat_hanaa_nm',   /*  Name of propulsion technology   */
		'kamut_CO2',   /*  Support CO2",   */
		'kamut_NOX',   /*  Support NOX",   */
		'kamut_PM10',   /*  Support PM10",   */
		'kamut_HC',   /*  Support HC",   */
		'kamut_HC_NOX',   /*  Support HC_NOX",   */
		'kamut_CO',   /*  Support CO",   */
		'kamut_CO2_city',   /*  Support CO2_city",   */
		'kamut_NOX_city',   /*  Support NOX_city",   */
		'kamut_PM10_city',   /*  Support PM10_city",   */
		'kamut_HC_city',   /*  Support HC_city",   */
		'kamut_CO_city',   /*  Support CO_city",   */
		'kamut_CO2_hway',   /*  Support CO2_hway",   */
		'kamut_NOX_hway',   /*  Support NOX_hway",   */
		'kamut_PM10_hway',   /*  Support PM10_hway",   */
		'kamut_HC_hway',   /*  Support HC_hway",   */
		'kamut_CO_hway',   /*  Support CO_hway",   */
		'madad_yarok',   /*  Green index   */
		'bakarat_stiya_menativ_ind',   /*  Lane departure control   */
		'bakarat_stiya_menativ_makor_hatkana',
		'nitur_merhak_milfanim_ind',
		'nitur_merhak_milfanim_makor_hatkana',
		'zihuy_beshetah_nistar_ind',
		'bakarat_shyut_adaptivit_ind',
		'zihuy_holchey_regel_ind',
		'zihuy_holchey_regel_makor_hatkana',
		'maarechet_ezer_labalam_ind',
		'matzlemat_reverse_ind',
		'hayshaney_lahatz_avir_batzmigim_ind',
		'hayshaney_hagorot_ind',
		'nikud_betihut',
		'teura_automatit_benesiya_kadima_ind',
		'shlita_automatit_beorot_gvohim_ind',
		'shlita_automatit_beorot_gvohim_makor_hatkana',
		'zihuy_matzav_hitkarvut_mesukenet_ind',
		'zihuy_tamrurey_tnua_ind',
		'zihuy_tamrurey_tnua_makor_hatkana',
		'CO2_WLTP',   /*  Emitted from vehicles depending on the distance amount of carbon dioxide (g / km)   */
		'HC_WLTP',   /*  Vehicles depend on the amount of carbohydrates (mg / km) emitted   */
		'PM_WLTP',   /*  Amount of particles (mg / km) emitted from vehicles depending on distance   */
		'NOX_WLTP',   /*  Amount of nitrogen oxides (mg / km) emitted from vehicles depending on distance   */
		'CO_WLTP',   /*  Amount of carbon monoxide (mg / km) emitted from vehicles depending on distance   */
		'CO2_WLTP_NEDC',   /*  Relevant - Old test method CO2_WLTP_NEDC", 89   */
	);

	public static function init() {
		self::$title       = __( 'Databases of the Ministry of Transportation of Israel', 'motors-car-dealership-classified-listings-pro' );
		self::$description = __( 'Databases of the Ministry of Transportation in the areas of driving and vehicle licensing, maintenance of vehicles and transportation products, public transportation <a href="https://data.gov.il/dataset/degem-rechev-wltp">Israel Government database</a> provides FREE API Service for Products and models of private and commercial vehicles Specification .', 'motors-car-dealership-classified-listings-pro' );
	}

	public function stm_vin_check_decoder_request( $autocomplete ) {
		$responseArr = array();

		/* 1 request to info by vin*/
		$resource_id   = $this->api_other_items;
		$q             = $this->vin;
		$response_body = $this->stm_send_requests( $resource_id, $q );

		if ( isset( $response_body->result->records ) ) {

			$response = $response_body->result->records;
			/* 2 request to get model full info */
			$resource_id = $this->api_list_items;
			$fields      = array( 'tozeret_cd', 'tozeret_nm', 'degem_cd', 'degem_nm', 'shnat_yitzur' );
			$fkey        = null;

			foreach ( $fields as $field ) {
				$fkey .= '"' . $field . '":"' . $response[0]->$field . '",';
			}

			$fkey = rtrim( $fkey, ',' );

			$q = '{' . $fkey . '}';

			$response_body = $this->stm_send_requests( $resource_id, $q );
			$results       = (object) array_merge( (array) $response[0], (array) $response_body->result->records[0] );
			foreach ( $results as $key => $val ) {
				if ( null !== $val ) {
					$res_val[ $key ] = $val;
				}
			}
		}

		$responseArr['specifications'][0] = $res_val;
		if ( $autocomplete && ! empty( $results ) ) {
			$responseArr = $this->stm_vin_decoder_request( $results, $this::$settings_key );
		}

		wp_send_json( $responseArr );
	}

	public function stm_send_requests( $resource_id, $q ) {

		$this->api_url = 'https://data.gov.il/api/3/action/datastore_search';

		$this->body = array(
			'resource_id' => $resource_id,
			'q'           => $q,
			'limit'       => '1',
			'offset'      => '0',
			'sort'        => 'kinuy_mishari asc',
		);

		$response_body = $this->stm_vin_market_check_decoder_response();

		return json_decode( $response_body['body'] );
	}

	public function stm_vin_market_check_decoder_response() {
		$endpoint = $this->api_url;
		$options  = array(
			'method'      => 'POST',
			'timeout'     => 30,
			'headers'     => array(
				'Content-type' => 'application/x-www-form-urlencoded',
			),
			'httpversion' => '1.0',
			'sslverify'   => false,
			'body'        => $this->body,
		);

		return wp_remote_post( $endpoint, $options );
	}

	public function stm_vin_check_decoder_api() {
		$response      = array();
		$resource_id   = $this->api_other_items;
		$q             = $this->vin;
		$response_body = $this->stm_send_requests( $resource_id, $q );

		if ( isset( $response_body->result->records ) && $response_body->success ) {
			$resource_id   = $this->api_list_items;
			$response_body = $this->stm_send_requests( $resource_id, $q );
		}

		if ( ! $response_body->success ) {
			$response['status'] = 401;
		} else {
			$response = $response_body;
		}
		wp_send_json( $response );
	}

	public function stm_listing_vin_decoder_request() {
		/* 1 request to info by vin*/
		$resource_id   = $this->api_other_items;
		$q             = $this->vin;
		$response_body = $this->stm_send_requests( $resource_id, $q );

		if ( isset( $response_body->result->records ) ) {

			$response = $response_body->result->records;
			/* 2 request to get model full info */
			$resource_id = $this->api_list_items;
			$fields      = array( 'tozeret_cd', 'tozeret_nm', 'degem_cd', 'degem_nm', 'shnat_yitzur' );
			$fkey        = null;

			foreach ( $fields as $field ) {
				$fkey .= '"' . $field . '":"' . $response[0]->$field . '",';
			}

			$fkey          = rtrim( $fkey, ',' );
			$q             = '{' . $fkey . '}';
			$response_body = $this->stm_send_requests( $resource_id, $q );
			$results       = (object) array_merge( (array) $response[0], (array) $response_body->result->records[0] );
			$responseArr   = $this->stm_vin_decoder_request( $results, $this::$settings_key );

			$temp          = array(
				'value'         => $this->vin,
				'original_name' => 'vin',
			);
			$responseArr[] = $temp;
			wp_send_json(
				array(
					'status'  => true,
					'message' => $responseArr,
				)
			);
		} else {
			wp_send_json(
				array(
					'status'  => false,
					'message' => 'Request not found',
				)
			);
		}
	}

	public function request_set_vin( $vin ) {
		$options               = get_option( 'stm_vin_decoders_settings' );
		$this->api_list_items  = $options['israel-vin_list_key'];
		$this->api_other_items = $options['israel-vin_other_key'];
		$this->vin             = $vin;
	}

	public function get_api_terms() {
		return self::$arr;
	}

	public function request_check_vin( $api_key, $vin ) {
		$this->api_list_items  = $api_key['key'];
		$this->api_other_items = $api_key['secret'];
		$this->vin             = $vin;
	}

	public function get_authorization_key() {
		return array(
			'list_key'  => array(
				'label' => __( 'Resource API Key for list items', 'motors-car-dealership-classified-listings-pro' ),
			),
			'other_key' => array(
				'label' => __( 'Resource API for other fields', 'motors-car-dealership-classified-listings-pro' ),
			),
		);
	}

	public function set_api_credentials() {
		return $this->api_credentials;
	}
}
