<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Components;

class Menu extends Component {
	protected array $items = array();

	public function get_items(): array {
		return apply_filters( 'mvl_email_manager_menu_items', $this->items );
	}

	protected function set_items( array $items ): void {
		foreach ( $items as $k => $item ) {
			$item['slug'] = $k;
			$item['menu'] = $this;
			$items[ $k ]  = new MenuItem( $item );
		}

		$this->items = $items;
	}

	public function activate_first_page(): void {
		foreach ( $this->items as $item ) {
			$item->activate_first_page();
			break;
		}
	}
}
