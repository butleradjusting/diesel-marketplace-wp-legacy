<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Components;

use MotorsVehiclesListing\Pro\Addons\EmailManager\Page;

class MenuItemPage extends Component {

	protected ?MenuItem $menu_item = null;
	protected string $title        = '';
	protected string $description  = '';
	protected string $preview_url  = '';
	protected array $fields        = array();

	public bool $is_first_page = false;

	protected function set_menu_item( MenuItem $menu_item ): void {
		$this->menu_item = $menu_item;
	}

	public function get_title(): string {
		return apply_filters( 'mvl_email_manager_' . $this->get_snake_case_class_name() . '_title', $this->title, $this );
	}

	public function the_title(): void {
		$template_path = '/addons/email-manager/page/partials/menu-item-page-title';
		do_action( 'stm_listings_load_template', $template_path, array( 'menu_item_page' => $this ) );
	}

	public function is_active(): bool {
		return apply_filters(
			'mvl_email_manager_' . $this->get_snake_case_class_name() . '_is_active',
			isset( $_GET['page'] ) && $_GET['page'] === $this->get_slug() || ( ! isset( $_GET['page'] ) || ! isset( Page::instance()->get_menu_pages()[ $_GET['page'] ] ) ) && $this->is_first_page,
			$this
		);
	}

	public function get_link(): string {
		return Page::instance()->get_link() . '?page=' . $this->get_slug();
	}

	public function has_preview(): bool {
		return apply_filters(
			'mvl_email_manager_' . $this->get_snake_case_class_name() . '_has_preview',
			'' !== $this->get_preview_url(),
			$this
		);
	}

	public function get_preview_url(): string {
		return apply_filters(
			'mvl_email_manager_' . $this->get_snake_case_class_name() . '_preview',
			$this->preview_url,
			$this
		);
	}

	public function get_fields(): array {
		return apply_filters( 'mvl_email_manager_' . $this->get_snake_case_class_name() . '_fields', $this->fields );
	}

	public function get_menu_item(): ?MenuItem {
		return $this->menu_item;
	}

	public function get_description(): string {
		return apply_filters( 'mvl_email_manager_' . $this->get_snake_case_class_name() . '_description', $this->description, $this );
	}
}
