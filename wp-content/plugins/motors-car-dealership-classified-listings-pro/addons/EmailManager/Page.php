<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager;

use MotorsVehiclesListing\Libs\Traits\Instance;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Components\Menu;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Config\Config;
use MotorsVehiclesListing\Pro\Addons\EmailManager\Components\MenuItemPage;
use MotorsVehiclesListing\MagicKit\MagicKit;

class Page {
	use Instance;

	protected array $menus = array();

	public function get_meta_title(): string {
		return apply_filters( 'mvl_email_manager_meta_title', $this->get_title() );
	}

	public function get_title(): string {
		return apply_filters( 'mvl_email_manager_title', esc_html__( 'Email Template Manager', 'motors-car-dealership-classified-listings-pro' ) );
	}

	public function get_endpoint(): string {
		return apply_filters( 'mvl_email_manager_endpoint', 'motors/email-manager' );
	}

	public function get_layout_path(): string {
		return apply_filters( 'mvl_email_manager_layout', STM_LISTINGS_PRO_PATH . '/templates/addons/email-manager/page/layout.php' );
	}

	public function body_class(): void {
		body_class( apply_filters( 'mvl_email_manager_body_class', 'mvl-email-manager-body wp-admin wp-core-ui no-js' ) );
	}

	public function is_user_has_access( int $user_id = 0 ): bool {
		$user_id           = 0 === $user_id && is_user_logged_in() ? get_current_user_id() : $user_id;
		$can_edit_settings = false;

		if ( $user_id ) {
			if ( is_super_admin( $user_id ) || in_array( 'adiministrator', get_user( $user_id )->roles, true ) ) {
				$can_edit_settings = true;
			}
		}

		return apply_filters( 'mvl_email_manager_is_user_has_access', $can_edit_settings );
	}

	public function is_current(): bool {
		return get_query_var( $this->get_endpoint() );
	}

	public function get_scripts(): array {
		$scripts = array(
			'email-manager' => STM_LISTINGS_PRO_URL . '/addons/EmailManager/assets/js/MotorsEmailManager.js',
		);

		$magic_kit_scripts = MagicKit::js_files();
		unset( $magic_kit_scripts['magic-kit-search'] );

		return array_merge( $magic_kit_scripts, $scripts );
	}

	public function get_styles(): array {
		$styles = array(
			'font-awesome'  => STM_LISTINGS_URL . '/nuxy/metaboxes/assets/vendors/font-awesome.min.css',
			'motors-icons'  => STM_LISTINGS_URL . '/assets/css/frontend/icons.css',
			'google-fonts'  => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
			'email-manager' => STM_LISTINGS_PRO_URL . '/addons/EmailManager/assets/css/email-manager.css',
		);

		return array_merge( MagicKit::css_files(), $styles );
	}

	public function get_back_link(): string {
		return admin_url( 'admin.php?page=mvl_plugin_settings' );
	}

	public function get_link(): string {
		return apply_filters( 'mvl_email_manager_link', home_url( $this->get_endpoint() ) );
	}

	public function get_menus(): array {
		if ( empty( $this->menus ) ) {
			$menus = array(
				'main'     => array(
					'name'  => esc_html__( 'Main', 'motors-car-dealership-classified-listings-pro' ),
					'items' => array(
						'user'    => array(
							'name'  => esc_html__( 'User Emails', 'motors-car-dealership-classified-listings-pro' ),
							'icon'  => 'motors-icons-user-stroked',
							'pages' => Config::of( 'user' ),
						),
						'listing' => array(
							'name'  => esc_html__( 'Listing Emails', 'motors-car-dealership-classified-listings-pro' ),
							'icon'  => 'motors-icons-mini-track',
							'pages' => Config::of( 'listing' ),
						),
						'dealer'  => array(
							'name'  => esc_html__( 'Dealer Emails', 'motors-car-dealership-classified-listings-pro' ),
							'icon'  => 'motors-icons-chat-2',
							'pages' => Config::of( 'dealer' ),
						),
						'system'  => array(
							'name'  => esc_html__( 'System Emails', 'motors-car-dealership-classified-listings-pro' ),
							'icon'  => 'motors-icons-mvl-info',
							'pages' => Config::of( 'system' ),
						),
					),
				),
				'settings' => array(
					'name'  => 'Settings',
					'items' => array(
						'settings' => array(
							'name'  => esc_html__( 'Settings', 'motors-car-dealership-classified-listings-pro' ),
							'icon'  => 'motors-icons-mvl-settings',
							'pages' => Config::of( 'settings' ),
						),
					),
				),
			);

			foreach ( $menus as $slug => $menu ) {
				$menu['slug']         = $slug;
				$this->menus[ $slug ] = new Menu( $menu );
			}

			foreach ( $this->menus as $menu ) {
				$menu->activate_first_page();
				break;
			}
		}

		return apply_filters( 'mvl_email_manager_menus', $this->menus );
	}

	public function get_menu_pages(): array {
		$pages = array();

		foreach ( $this->get_menus() as $menu ) {
			foreach ( $menu->get_items() as $item ) {
				if ( ! empty( $item->get_pages() ) ) {
					$pages = array_merge( $pages, $item->get_pages() );
				}
			}
		}

		return apply_filters( 'mvl_email_manager_pages', $pages );
	}

	public function get_active_page(): MenuItemPage {
		$pages       = $this->get_menu_pages();
		$active_page = null;

		foreach ( $pages as $page ) {
			if ( $page->is_active() ) {
				$active_page = $page;
			}
		}

		return $active_page ? $active_page : $this->get_first_page();
	}

	public function get_first_page(): MenuItemPage {
		$pages = $this->get_menu_pages();
		return $pages[ array_key_first( $pages ) ];
	}

	public function get_config(): array {
		$config = array();

		foreach ( $this->get_menu_pages() as $menu_item_page ) {
			$config_group = Config::instance_of( $menu_item_page->get_slug() );
			$data         = $config_group->data();
			$data['id']   = $menu_item_page->get_slug();

			foreach ( $data['fields'] as $field_id => $field ) {
				$data['fields'][ $field_id ]['value'] = $config_group->get_value( $field_id );
			}

			$data['items'] = $data['fields'];
			unset( $data['fields'] );

			$config[ $menu_item_page->get_slug() ] = $data;
		}

		return $config;
	}
}
