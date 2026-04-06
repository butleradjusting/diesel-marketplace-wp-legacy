<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Components;

class Menu extends Component {
	protected array $items = array();

	public function get_items(): array {
		return apply_filters( 'mvl_forms_editor_menu_items', $this->items );
	}

	protected function set_items( array $items ): void {
		foreach ( $items as $k => $item ) {
			$item['slug'] = $k;
			$item['menu'] = $this;
			$items[ $k ]  = new MenuItem( $item );
		}

		$this->items = $items;
	}
}

