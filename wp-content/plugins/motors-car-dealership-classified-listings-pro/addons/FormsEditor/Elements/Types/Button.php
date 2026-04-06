<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class Button extends BaseElementType {

	public static function get_type_name(): string {
		return esc_html__( 'Button', 'motors-car-dealership-classified-listings-pro' );
	}

	public static function get_icon(): string {
		return '';
	}

	public static function is_available_in_editor(): bool {
		return false;
	}

	protected function needs_label(): bool {
		return false;
	}

	protected function render_field_html(): string {
		$template_vars = array(
			'field_type' => 'button',
			'field_name' => ! empty( $this->get_label() ) ? $this->get_label() : esc_html__( 'Button', 'motors-car-dealership-classified-listings-pro' ),
			'field_icon' => $this->get_icon(),
			'field_id'   => ! empty( $this->get_name() ) ? $this->get_name() : 'button_' . uniqid(),
			'field_data' => array(
				'value'   => ! empty( $this->get_value() ) ? $this->get_value() : ( ! empty( $this->get_label() ) ? $this->get_label() : esc_html__( 'Button', 'motors-car-dealership-classified-listings-pro' ) ),
				'options' => array(
					'button_type'  => $this->get_options()['button_type'] ?? 'button',
					'button_class' => $this->get_options()['button_class'] ?? 'btn btn-primary',
				),
			),
			'width'      => $this->get_width(),
			'alignment'  => $this->get_alignment(),
		);

		ob_start();
		do_action( 'stm_listings_load_template', 'addons/forms-editor/page/partials/elements/button', $template_vars );
		return ob_get_clean();
	}
}

