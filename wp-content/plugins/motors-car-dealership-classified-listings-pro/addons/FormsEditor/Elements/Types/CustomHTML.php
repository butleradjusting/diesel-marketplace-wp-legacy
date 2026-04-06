<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class CustomHTML extends BaseElementType {

	public static function get_type_name(): string {
		return esc_html__( 'Custom HTML', 'motors-car-dealership-classified-listings-pro' );
	}

	public static function get_icon(): string {
		return 'motors-icons-development-03';
	}

	protected function render_field_html(): string {
		return sprintf(
			'<div class="custom-html-content">%s</div>',
			wp_kses_post( $this->get_setting( 'html_code' ) )
		);
	}

	public function render_form_field_html(): string {
		$width       = $this->get_width();
		$width_class = apply_filters( 'mvl_forms_editor_width_class', $width );
		$html_code   = $this->get_setting( 'html_code' );
		$html_code   = wp_kses_post( $html_code );

		return sprintf(
			'<div class="%s field-custom-html">%s</div>',
			esc_attr( $width_class ),
			$html_code
		);
	}

	public function get_default_config(): array {
		$config = parent::get_default_config();
		$html   = $this->get_setting( 'html_code' );

		if ( ! empty( $html ) && false === strpos( $html, '<div' ) ) {
			$config['placeholder'] = '<div class="custom-html-content">' . $html . '</div>';
		}

		return $config;
	}
}
