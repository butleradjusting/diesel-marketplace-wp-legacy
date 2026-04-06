<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Element;

abstract class BaseElementType extends Element {

	abstract public static function get_type_name(): string;
	abstract public static function get_icon(): string;

	public static function is_available_in_editor(): bool {
		return true;
	}

	public function get_default_config(): array {
		return array(
			'type'        => $this->get_type(),
			'name'        => $this->get_name(),
			'label'       => $this->get_label(),
			'placeholder' => $this->get_placeholder(),
			'required'    => $this->is_required(),
			'options'     => $this->get_options(),
			'validation'  => $this->get_validation(),
			'width'       => $this->get_width(),
			'alignment'   => $this->get_alignment(),
			'slug'        => $this->get_slug(),
			'steps'       => $this->get_steps(),
		);
	}

	public function get_form_field_html(): string {
		$required         = $this->is_required() ? ' required' : '';
		$placeholder      = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$editable_attr    = ' data-editable="' . ( $this->get_editable() ? 'true' : 'false' ) . '"';
		$separator_bottom = $this->get_separator_bottom() ? 'mvl-separator-bottom' : '';
		$separator_top    = $this->get_separator_top() ? 'mvl-separator-top' : '';

		return sprintf(
			'<div class="form-field %s %s"%s>
				<label for="%s">%s%s</label>
				%s
			</div>',
			$separator_bottom,
			$separator_top,
			$editable_attr,
			esc_attr( $this->get_name() ),
			esc_html( $this->get_label() ),
			$required ? ' <span class="required">*</span>' : '',
			$this->render_field_html()
		);
	}

	abstract protected function render_field_html(): string;

	/**
	 * Get field name for form attributes (name and id).
	 * Uses slug if available, otherwise falls back to name.
	 *
	 * @return string Field name for form mvl-form-field field-full-width  field-checkboxattributes.
	 */
	protected function get_field_name(): string {
		return ! empty( $this->get_slug() ) ? $this->get_slug() : $this->get_name();
	}

	/**
	 * Render field HTML for WordPress admin dashboard table format.
	 * Returns only the form element HTML without wrappers.
	 * Override this method in child classes for specific field types.
	 *
	 * @return string Field HTML for admin table
	 */
	public function render_user_admin_field_html(): string {
		return '';
	}
}
