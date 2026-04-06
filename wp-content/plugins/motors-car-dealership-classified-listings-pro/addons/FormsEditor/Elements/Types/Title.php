<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class Title extends BaseElementType {
	public static function get_type_name(): string {
		return 'Title';
	}

	public static function get_icon(): string {
		return 'fa-solid fa-heading';
	}

	public static function is_available_in_editor(): bool {
		return false;
	}

	protected function render_field_html(): string {
		ob_start();

		do_action(
			'stm_listings_load_template',
			'addons/forms-editor/page/partials/elements/title',
			array(
				'label' => $this->get_label(),
				'name'  => $this->get_name(),
				'type'  => $this->get_type(),
			)
		);

		return ob_get_clean();
	}

	public function get_form_field_html(): string {
		return $this->render_field_html();
	}
}
