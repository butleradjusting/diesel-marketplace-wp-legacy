<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class Description extends BaseElementType {

	public static function get_type_name(): string {
		return 'Description';
	}

	public static function get_icon(): string {
		return '';
	}

	public static function is_available_in_editor(): bool {
		return false;
	}

	protected function render_field_html(): string {
		ob_start();

		do_action(
			'stm_listings_load_template',
			'addons/forms-editor/page/partials/elements/description',
			array(
				'label'       => $this->get_label(),
				'name'        => $this->get_name(),
				'placeholder' => $this->get_placeholder(),
				'value'       => $this->get_value(),
				'description' => $this->get_description(),
				'step_number' => $this->get_step_number(),
			)
		);

		return ob_get_clean();
	}

	public function get_form_field_html(): string {
		return $this->render_field_html();
	}
}
