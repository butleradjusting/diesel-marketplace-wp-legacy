<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\BaseElementType;

class StepsWizard extends BaseElementType {
	public static function get_type_name(): string {
		return 'StepsWizard';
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
			'addons/forms-editor/page/partials/elements/steps-wizard',
			array(
				'steps' => $this->get_steps(),
			)
		);
		return ob_get_clean();
	}

	public function get_form_field_html(): string {
		return $this->render_field_html();
	}
}
