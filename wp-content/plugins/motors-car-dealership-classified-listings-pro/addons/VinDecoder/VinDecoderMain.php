<?php

class VinDecoderMain {
	private $provider;
	private $service;
	private $history_provider;
	private $history_service;

	public function __construct() {
		$this->check_provider_options();
		$this->service         = get_option( 'stm_vin_method_name' );
		$this->history_service = get_option( 'stm_vin_method_name_history' );
		$className             = $this->stm_vin_decoder_generate_class_name( $this->service );

		if ( class_exists( $className ) ) {
			$this->provider = new $className();
		}

		$historyClassName = $this->stm_vin_decoder_generate_class_name( $this->history_service );
		if ( class_exists( $historyClassName ) ) {
			$this->history_provider = new $historyClassName();
		}

		$this->autoload();
		$this->init();
	}

	public function check_provider_options() {
		$options = get_option( 'stm_vin_decoders_settings' );
		if ( empty( $options['vin_decoder_api_active'] ) ) {
			$options['vin_decoder_api_active'] = 'nhtsa';
			update_option( 'stm_vin_decoders_settings', $options );
		}
	}

	public static function stm_vin_decoder_generate_class_name( $string ) {
		return str_replace( '-', '', ucwords( $string, '-' ) ) . '_Decoder';
	}

	public function init() {
		//add_action( 'init', array( $this, 'mvl_vin_decoder_listing_callback' ), 1 ); //phpcs:ignore

		add_action( 'mvl_vin_decoder_auto_complete', array( $this, 'mvl_vin_decoder_auto_complete' ), 9, 1 );
		//add_action( 'mvl_vin_auto_complete_require_template', array( $this, 'mvl_vin_auto_complete_require_template_callback' ), 9, 1 );//phpcs:ignore

		//add_action( 'wp_ajax_mvl_admin_listing_auto_complete_action', array( $this, 'mvl_admin_listing_auto_complete_callback' ), 90, 1 );//phpcs:ignore

		add_action( 'wp_ajax_mvl_vin_decoder_ajax_callback', array( $this, 'mvl_vin_decoder_ajax_callback' ), 90, 1 );
		add_action( 'wp_ajax_nopriv_mvl_vin_decoder_ajax_callback', array( $this, 'mvl_vin_decoder_ajax_callback' ), 90, 1 );

		add_action( 'wp_ajax_mvl_vin_decoder_check_keys', array( $this, 'mvl_vin_decoder_check_keys' ), 90, 1 );
		add_action( 'wp_ajax_nopriv_mvl_vin_decoder_check_keys', array( $this, 'mvl_vin_decoder_check_keys' ), 90, 1 );

		add_action( 'admin_enqueue_scripts', array( $this, 'mvl_vin_enqueue_style_admin' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'mvl_vin_enqueue_style_scripts' ) );
		add_action( 'elementor/editor/before_enqueue_styles', array( $this, 'mvl_vin_enqueue_editor_style' ) );

		add_filter( 'wpcfto_options_page_setup', array( $this, 'mvl_vin_decoder_add_admin_page' ) );

		add_action( 'elementor/widgets/register', array( $this, 'mvl_vin_decoder_register_elementor_widgets' ) );
		if ( defined( 'WPB_VC_VERSION' ) ) {
			require_once VIN_DECODER_PATH . '/widgets/vindecoder-vc-widget.php';
		}

		add_filter( 'wpcfto_field_vin_decoder_general', array( $this, 'mvl_vin_decoder_general_field' ) );
		add_filter( 'wpcfto_field_vin_providers_title', array( $this, 'mvl_vin_decoder_providers_title' ) );
		add_filter( 'wpcfto_field_vin_decoder_api_options', array( $this, 'mvl_vin_decoder_api_options' ) );
		add_filter( 'wpcfto_field_vin_decoder_api_select', array( $this, 'mvl_vin_decoder_api_select' ) );
		add_filter( 'wpcfto_field_vin_decoder_api_inputs', array( $this, 'mvl_vin_decoder_api_inputs' ) );
		add_filter( 'wpcfto_field_vin_decoder_api_status', array( $this, 'mvl_vin_decoder_api_status' ) );
		add_filter( 'wpcfto_field_vin_decoder_api_active', array( $this, 'mvl_vin_decoder_api_active' ) );
		add_filter( 'wpcfto_field_vin_decoder_installation', array( $this, 'mvl_vin_decoder_installation' ) );
		add_filter( 'wpcfto_field_vin_decoder_elementor_wpbakery', array( $this, 'mvl_vin_decoder_elementor_wpbakery' ) );

		add_filter( 'me_car_settings_conf', array( $this, 'mvl_vin_decoder_add_listing' ), 90, 1 );
	}

	public function autoload() {
		require_once VIN_DECODER_PATH . '/autoload.php';
	}

	public function mvl_vin_decoder_add_admin_page( $setups ) {
		$setups[] = array(
			'option_name' => 'stm_vin_decoders_settings',
			'title'       => 'VIN Decoder',
			'sub_title'   => 'VIN Decoder',
			'page'        => array(
				'parent_slug' => 'mvl_plugin_settings',
				'page_title'  => 'VIN Decoder',
				'menu_title'  => 'VIN Decoder',
				'menu_slug'   => 'vin_decoders_settings',
				'position'    => 7,
			),
			'fields'      => $this->mvl_vin_decoder_settings(),
		);

		add_filter(
			'mvl_submenu_positions',
			function ( $positions ) {
				$positions['vin_decoders_settings'] = 110;

				return $positions;
			}
		);

		return $setups;
	}

	public function mvl_vin_decoder_settings() {
		$all_providers     = $this->mvl_vin_get_nuxy_all_decoders( false );
		$history_providers = $this->mvl_vin_get_nuxy_all_decoders( true );

		return apply_filters(
			'vin_decoders_settings',
			array(
				'vin_decoder_general'                => array(
					'name'   => esc_html__( 'General', 'motors-car-dealership-classified-listings-pro' ),
					'fields' => array(
						'vin_decoder_general'    => array(
							'type' => 'vin_decoder_general',
						),
						'vin_decoder_api_active' => array(
							'type' => 'vin_decoder_api_active',
						),
					),
				),
				'vin_decoder_providers'              => array(
					'name'   => esc_html__( 'Providers', 'motors-car-dealership-classified-listings-pro' ),
					'fields' => $all_providers,
				),
			),
		);
	}

	public function mvl_vin_decoder_general_field() {
		return VIN_DECODER_PATH . '/nuxy-templates/vin_decoder_general_field.php';
	}

	public function mvl_vin_decoder_providers_title() {
		return VIN_DECODER_PATH . '/nuxy-templates/vin_decoder_providers_title.php';
	}

	public function mvl_vin_decoder_api_options() {
		return VIN_DECODER_PATH . '/nuxy-templates/vin_decoder_api_options.php';
	}

	public function mvl_vin_decoder_api_select() {
		return VIN_DECODER_PATH . '/nuxy-templates/vin_decoder_api_select.php';
	}

	public function mvl_vin_decoder_api_inputs() {
		return VIN_DECODER_PATH . '/nuxy-templates/vin_decoder_api_inputs.php';
	}

	public function mvl_vin_decoder_api_status() {
		return VIN_DECODER_PATH . '/nuxy-templates/vin_decoder_api_status.php';
	}

	public function mvl_vin_decoder_api_active() {
		return VIN_DECODER_PATH . '/nuxy-templates/vin_decoder_api_active.php';
	}

	public function mvl_vin_decoder_installation() {
		return VIN_DECODER_PATH . '/nuxy-templates/vin_decoder_installation.php';
	}

	public function mvl_vin_decoder_elementor_wpbakery() {
		return VIN_DECODER_PATH . '/nuxy-templates/mvl_vin_decoder_elementor_wpbakery.php';
	}

	public function mvl_vin_decoder_register_elementor_widgets( $widgets_manager ) {
		require_once VIN_DECODER_PATH . '/widgets/vindecoder-elementor-widget.php';
		$widgets_manager->register( new \VindecoderWidget() );
	}

	public function mvl_vin_auto_complete_require_template_callback() {
		require_once VIN_DECODER_PATH . '/templates/stm_auto_complete_template.php';
	}

	public function mvl_vin_decoder_listing_callback() {
		add_action( 'add_meta_boxes', array( $this, 'mvl_vin_decoder_add_custom_box' ) );
	}

	public function mvl_vin_decoder_add_custom_box() {
		$screens = array( 'listings' );
		add_meta_box( 'auto_complete_wrapper', 'VIN Decoder', array( $this, 'mvl_vin_decoder_meta_box_callback' ), $screens, 'normal', 'high' );
	}

	public function mvl_vin_decoder_meta_box_callback() {
		require_once VIN_DECODER_PATH . '/templates/stm_auto_complete_admin_page.php';
	}

	public function mvl_vin_enqueue_style_scripts() {
		wp_register_style( 'vindecoder_widget_style', VIN_DECODER_PATH_URL . '/assets/css/vindecoder_widget_style.css', array(), STM_LISTINGS_V );
		wp_register_style( 'vindecoder_autocomplete', VIN_DECODER_PATH_URL . '/assets/css/vindecoder_autocomplete.css', array(), STM_LISTINGS_V );
		wp_register_script( 'vindecoder_front_script', VIN_DECODER_PATH_URL . '/assets/js/vindecoder_front_script.js', array( 'jquery' ), STM_LISTINGS_V, true );
		wp_enqueue_script( 'jquery' );
	}

	public function mvl_vin_enqueue_editor_style() {
		wp_enqueue_style( 'vindecoder_editor_style', VIN_DECODER_PATH_URL . '/assets/css/vindecoder_editor.css', array(), STM_LISTINGS_V );
	}

	public function mvl_vin_enqueue_style_admin() {
		wp_enqueue_style( 'motors_vindecoder_admin_style', VIN_DECODER_PATH_URL . '/assets/admin/css/style.css', array(), STM_LISTINGS_V );
		wp_enqueue_style( 'motors_vindecoder_lm_style', VIN_DECODER_PATH_URL . '/assets/admin/css/listing-manager-style.css', array(), STM_LISTINGS_V );
		wp_enqueue_script( 'jquery' );
		wp_enqueue_script( 'motors_vindecoder_admin', VIN_DECODER_PATH_URL . '/assets/admin/js/admin.js', array(), STM_LISTINGS_V, true );
	}

	public function mvl_vin_decoder_ajax_callback() {
		check_ajax_referer( 'vindecoder_security_nonce', 'nonce' );
		$autocomplete = ( ! empty( $_POST['autocomplete'] ) ) ? $_POST['autocomplete'] : false;
		$vin          = sanitize_text_field( $_POST['vin'] );
		$key          = sanitize_text_field( $_POST['active_provider'] );
		if ( ! empty( $key ) ) {
			self::setProviderByKey( $key );
		}
		$this->provider->request_set_vin( $vin );
		$this->provider->stm_vin_check_decoder_request( $autocomplete );
	}

	public function mvl_admin_listing_auto_complete_callback() {
		$vin       = sanitize_text_field( $_POST['vin'] );
		$shortcode = isset( $_POST['shortcode'] ) ? sanitize_text_field( $_POST['shortcode'] ) : '';
		$this->provider->request_set_vin( $vin, $shortcode );
		$this->provider->stm_listing_vin_decoder_request();
	}

	public function mvl_vin_decoder_check_keys() {
		check_ajax_referer( 'vindecoder_security_nonce', 'nonce' );
		$vin = sanitize_text_field( $_POST['vin'] );
		$key = sanitize_text_field( $_POST['key'] );
		if ( isset( $_POST['api'] ) && is_array( $_POST['api'] ) ) {
			$api = array_map( 'sanitize_text_field', $_POST['api'] );
		} else {
			$api = sanitize_text_field( $_POST['api'] );
		}
		if ( ! empty( $key ) ) {
			self::setProviderByKey( $key );
		}
		$this->provider->request_check_vin( $api, $vin );
		$this->provider->stm_vin_check_decoder_api();
	}

	public function mvl_vin_get_nuxy_all_decoders( $history ) {
		$all_decoders  = getAllProviders();
		$all_providers = array();
		if ( ! empty( $all_decoders ) ) {
			foreach ( $all_decoders as $decoder ) {
				$decoder_class = $history ? 'Vin_History_Decoder' : 'Vin_Decoder';
				if ( $decoder instanceof $decoder_class ) {
					$all_providers[ $decoder::$settings_key ] = array(
						'label'   => esc_html( $decoder::$title ),
						'type'    => 'vin_providers_title',
						'submenu' => esc_html( $decoder::$title ),
						'group'   => 'started',
					);
					if ( method_exists( $decoder, 'get_authorization_key' ) && ! empty( $decoder->get_authorization_key() ) ) {
						$decoder_inputs = $decoder->get_authorization_key();
						foreach ( $decoder_inputs as $key => $input ) {
							$all_providers[ $decoder::$settings_key . '_' . $key ] = array(
								'type'    => 'vin_decoder_api_inputs',
								'label'   => esc_html( $input['label'] ),
								'submenu' => esc_html( $decoder::$title ),
							);
						}
						$all_providers[ $decoder::$settings_key . '_status' ] = array(
							'type'    => 'vin_decoder_api_status',
							'label'   => esc_html__( 'Api Status', 'motors-car-dealership-classified-listings-pro' ),
							'submenu' => esc_html( $decoder::$title ),
							'group'   => 'ended',
						);
					} else {
						$all_providers[ $decoder::$settings_key . '_make_api_active' ]['type']  = 'group_title';
						$all_providers[ $decoder::$settings_key . '_make_api_active' ]['group'] = 'ended';
					}
				}
			}
		}

		return $all_providers;
	}

	private function setProviderByKey( $key ) {
		$className = $this->stm_vin_decoder_generate_class_name( $key );

		if ( class_exists( $className ) ) {
			$this->provider = new $className();
		}
	}

	public function mvl_vin_decoder_add_listing( $conf ) {
		if ( ! empty( $conf['sorted_steps'] ) && $conf['sorted_steps']['options'][0]['options'] ) {
			array_unshift(
				$conf['sorted_steps']['options'][0]['options'],
				array(
					'id'    => 'item_vindecoder',
					'label' => 'VIN Decoder',
					'icon'  => 'fa mvl_pro',
				)
			);
		}
		return $conf;
	}

	public function mvl_vin_decoder_auto_complete() {
		require_once VIN_DECODER_PATH . '/templates/stm_auto_complete_template.php';
	}
}

new VinDecoderMain();
