<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor;

use MotorsVehiclesListing\Addons\Addons as AddonsConfig;
use MotorsVehiclesListing\Libs\Traits\ProtectedHooks;
use MotorsVehiclesListing\Libs\Traits\ProtectedActivationHook;
use MotorsVehiclesListing\Libs\Traits\Instance;

class Bootstrap {
	use Instance;
	use ProtectedHooks;
	use ProtectedActivationHook;

	protected function __construct() {
		if ( mvl_is_addon_enabled( false, 'forms_editor' ) ) {
			$this->add_action( 'init' );
			$this->add_filter( 'template_include' );
			$this->add_filter( 'query_vars' );
			$this->register_activation_hook( STM_LISTINGS_FILE );
			$this->register_update_hook( STM_LISTINGS_FILE );
			$this->add_action( 'wpcfto_screen_motors_vehicles_listing_plugin_settings_added' );
			$this->add_filter( 'mvl_forms_editor_width_class' );
			$this->add_filter( 'mvl_forms_editor_date_time_mode' );
			$this->add_filter( 'mvl_get_form_html', 10, 3 );
			$this->add_action( 'wp_enqueue_scripts', 20 );
			$this->add_action( 'admin_enqueue_scripts' );

			Ajax::load();

			Page::load();
		}
	}

	protected function init(): void {
		if ( ! $this->is_rules_rewritten() ) {
			flush_rewrite_rules();
			update_option( 'mvl_forms_editor_updated_endpoint', Page::instance()->get_endpoint() );
		}
		add_rewrite_rule(
			'^' . Page::instance()->get_endpoint() . '/?$',
			'index.php?' . Page::instance()->get_endpoint() . '=1',
			'top'
		);
	}

	protected function query_vars( array $vars ): array {
		$vars[] = Page::instance()->get_endpoint();
		return $vars;
	}

	protected function template_include( string $template ): string {
		if ( Page::instance()->is_current() ) {
			if ( Page::instance()->is_user_has_access() ) {
				$template = Page::instance()->get_layout_path();
			} else {
				global $wp_query;
				$wp_query->set_404();
				status_header( 404 );
				$template = get_query_template( '404' );
			}
		}

		return $template;
	}

	protected function wpcfto_screen_motors_vehicles_listing_plugin_settings_added(): void {
		$page_title = Page::instance()->get_title();
		$addon      = AddonsConfig::list()[ AddonsConfig::FORMS_EDITOR ] ?? array();
		$menu_title = $page_title . AddonsConfig::get_menu_badge_html( $addon );

		add_submenu_page(
			'mvl_plugin_settings',
			$page_title,
			$menu_title,
			'manage_options',
			Page::instance()->get_link(),
			''
		);

		add_filter(
			'mvl_submenu_positions',
			function ( $positions ) {
				$positions[ Page::instance()->get_link() ] = 105;
				return $positions;
			}
		);
	}

	protected function on_activation(): void {
		$this->init();
	}

	protected function is_rules_rewritten(): bool {
		return get_option( 'mvl_forms_editor_updated_endpoint', false ) === Page::instance()->get_endpoint();
	}

	protected function mvl_forms_editor_width_class( string $width ): string {
		if ( '1/2' === $width ) {
			$width_class = 'field-half-width';
		} elseif ( '1/3' === $width ) {
			$width_class = 'field-one-third-width';
		} elseif ( '2/3' === $width ) {
			$width_class = 'field-two-thirds-width';
		} else {
			$width_class = 'field-full-width';
		}
		return $width_class;
	}

	protected function mvl_forms_editor_date_time_mode( $mode ): string {
		$mode = is_string( $mode ) ? $mode : '';

		if ( 'date' === $mode ) {
			return 'date';
		} elseif ( 'time' === $mode ) {
			return 'time';
		}
		return 'datetime-local';
	}

	protected function wp_enqueue_scripts(): void {
		wp_register_style(
			'mvl-forms',
			STM_LISTINGS_PRO_URL . '/addons/FormsEditor/assets/css/mvl-forms.css',
			array( 'stmselect2' ),
			STM_LISTINGS_PRO_V,
			'all'
		);

		wp_register_script(
			'mvl-forms',
			STM_LISTINGS_PRO_URL . '/addons/FormsEditor/assets/js/mvl-forms.js',
			array( 'jquery', 'stmselect2' ),
			STM_LISTINGS_PRO_V,
			true
		);

		wp_localize_script(
			'mvl-forms',
			'mvlFormsSettings',
			array(
				'errors'     => array(
					'singleFile'          => esc_html__( 'Only one file can be uploaded.', 'motors-car-dealership-classified-listings-pro' ),
					'maxFiles'            => esc_html__( 'You can upload up to %s files.', 'motors-car-dealership-classified-listings-pro' ),
					'maxSize'             => esc_html__( '"%1$s" exceeds the maximum size of %2$s MB.', 'motors-car-dealership-classified-listings-pro' ),
					'invalidType'         => esc_html__( '"%1$s" has an unsupported format. Accepted: %2$s.', 'motors-car-dealership-classified-listings-pro' ),
					'fillRequiredFields'  => esc_html__( 'Please fill required fields', 'motors-car-dealership-classified-listings-pro' ),
					'fillForm'            => esc_html__( 'Please fill the form', 'motors-car-dealership-classified-listings-pro' ),
					'acceptPrivacyPolicy' => esc_html__( 'Please accept privacy policy', 'motors-car-dealership-classified-listings-pro' ),
					'invalidPhone'        => esc_html__( 'Please enter a valid phone number', 'motors-car-dealership-classified-listings-pro' ),
				),
				'bytesLabel' => array(
					'kb' => esc_html__( 'KB', 'motors-car-dealership-classified-listings-pro' ),
					'mb' => esc_html__( 'MB', 'motors-car-dealership-classified-listings-pro' ),
				),
				'labels'     => array(
					'removeFile' => esc_html__( 'Remove %s', 'motors-car-dealership-classified-listings-pro' ),
				),
				'success'    => array(
					'mailSent' => esc_html__( 'Mail successfully sent', 'motors-car-dealership-classified-listings-pro' ),
				),
				'ajax'       => array(
					'url'   => admin_url( 'admin-ajax.php' ),
					'nonce' => wp_create_nonce( 'mvl_forms_submit' ),
				),
			)
		);
	}

	protected function admin_enqueue_scripts( string $hook ): void {
		if ( ! in_array( $hook, array( 'user-edit.php', 'profile.php' ), true ) ) {
			return;
		}

		wp_enqueue_style(
			'mvl-forms-editor-admin-file-upload',
			STM_LISTINGS_PRO_URL . '/addons/FormsEditor/assets/css/forms-editor-admin-file-upload.css',
			array(),
			STM_LISTINGS_PRO_V,
			'all'
		);

		wp_enqueue_script(
			'mvl-forms-editor-admin-file-upload',
			STM_LISTINGS_PRO_URL . '/addons/FormsEditor/assets/js/forms-editor-admin-file-upload.js',
			array( 'jquery' ),
			STM_LISTINGS_PRO_V,
			true
		);

		wp_localize_script(
			'mvl-forms-editor-admin-file-upload',
			'mvlAdminFileUpload',
			array(
				'labels' => array(
					'remove'        => esc_html__( 'Remove', 'motors-car-dealership-classified-listings-pro' ),
					'confirmRemove' => esc_html__( 'Are you sure you want to remove this file?', 'motors-car-dealership-classified-listings-pro' ),
				),
			)
		);
	}

	protected function mvl_get_form_html( string $form_html, string $form_slug = '', array $args = array() ): string {
		if ( ! empty( $form_html ) || empty( $form_slug ) ) {
			return $form_html;
		}

		try {
			$form_html = Page::instance()->get_form_html( $form_slug, $args );
		} catch ( \Exception $e ) {
			$form_html = '';
		}

		return $form_html;
	}
}
