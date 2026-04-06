<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Components;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Page;

class MenuItem extends Component {
	protected array $pages = array();
	protected ?Menu $menu  = null;

	protected function set_menu( Menu $menu ): void {
		$this->menu = $menu;
	}

	public function get_link(): string {
		$first_item = reset( $this->pages );

		if ( $first_item ) {
			$link = $first_item->get_link();
		} else {
			$link = Page::instance()->get_link();
		}

		return apply_filters( 'mvl_forms_editor_' . $this->get_snake_case_class_name() . '_link', $link );
	}

	public function is_active(): bool {
		$is_active = false;

		foreach ( $this->get_pages() as $page ) {
			if ( $page->is_active() ) {
				$is_active = true;
				break;
			}
		}

		return apply_filters( 'mvl_forms_editor_' . $this->get_snake_case_class_name() . '_is_active', $is_active );
	}

	public function get_pages(): array {
		return apply_filters( 'mvl_forms_editor_' . $this->get_snake_case_class_name() . '_get_pages', $this->pages, $this );
	}

	protected function set_pages( array $pages ): void {
		foreach ( $pages as $config_name => $config ) {
			$page_data              = $config->data();
			$page_data['slug']      = $config_name;
			$page_data['menu_item'] = $this;

			$this->pages[ $page_data['slug'] ] = new MenuItemPage(
				apply_filters(
					'mvl_forms_editor_' . $this->get_snake_case_class_name() . '_page_' . $page_data['slug'],
					$page_data
				)
			);
		}
	}

	public function get_menu(): Menu {
		return $this->menu;
	}

}

