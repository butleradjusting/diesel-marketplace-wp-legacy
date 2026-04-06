<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class Header extends BaseElementType {

	public static function get_type_name(): string {
		return 'Header';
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
			'addons/forms-editor/page/partials/elements/header',
			array(
				'label'            => $this->get_label(),
				'name'             => $this->get_name(),
				'type'             => $this->get_type(),
				'placeholder'      => $this->get_placeholder(),
				'value'            => $this->get_value(),
				'editable'         => $this->get_editable(),
				'options'          => $this->get_options(),
				'description'      => $this->get_description(),
				'step_number'      => $this->get_step_number(),
				'separator_bottom' => $this->get_separator_bottom(),
				'separator_top'    => $this->get_separator_top(),
			)
		);

		return ob_get_clean();
	}

	public function get_form_field_html(): string {
		return $this->render_field_html();
	}
}
