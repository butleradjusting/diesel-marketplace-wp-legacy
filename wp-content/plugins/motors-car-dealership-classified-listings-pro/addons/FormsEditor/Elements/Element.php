<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements;

use MotorsVehiclesListing\Libs\Traits\ArgsSetter;
use MotorsVehiclesListing\Libs\Traits\SnakeCaseClassName;

class Element {
	use ArgsSetter;
	use SnakeCaseClassName;

	protected $type             = '';
	protected $name             = '';
	protected $label            = '';
	protected $placeholder      = '';
	protected $value            = '';
	protected $required         = false;
	protected $editable         = true;
	protected $deleteable       = true;
	protected $options          = array();
	protected $validation       = array();
	protected $description      = '';
	protected $width            = '';
	protected $alignment        = '';
	protected $slug             = '';
	protected $settings         = array();
	protected $steps            = array();
	protected $step_number      = null;
	protected $title            = '';
	protected $template         = '';
	protected $separator_bottom = false;
	protected $separator_top    = false;
	protected $hide_parametrs   = array();

	public function __construct( array $args ) {
		$this->set_args( $args );
	}

	public function get_type(): string {
		return $this->type;
	}

	public function get_name(): string {
		return $this->name;
	}

	public function get_label(): string {
		return $this->label;
	}

	public function get_title(): string {
		return $this->title;
	}

	public function get_separator_bottom(): bool {
		return $this->separator_bottom;
	}

	public function get_separator_top(): bool {
		return $this->separator_top;
	}

	public function get_placeholder(): string {
		return $this->placeholder;
	}

	public function get_value(): string {
		return $this->value;
	}

	public function is_required(): bool {
		return $this->required;
	}

	public function get_template(): string {
		return $this->template;
	}

	public function get_editable(): bool {
		return $this->editable;
	}

	public function get_deleteable(): bool {
		return $this->deleteable;
	}

	public function get_options(): array {
		return $this->options;
	}

	public function get_validation(): array {
		return $this->validation;
	}

	public function get_width(): string {
		return $this->width;
	}

	public function get_description(): string {
		return $this->description;
	}

	public function get_alignment(): string {
		return $this->alignment;
	}

	public function get_slug(): string {
		return $this->slug;
	}

	public function get_settings(): array {
		return $this->settings;
	}

	public function get_setting( string $key, $default = null ) {
		return $this->settings[ $key ] ?? $default;
	}

	public function get_steps(): array {
		return $this->steps;
	}

	public function get_step_number() {
		return $this->step_number;
	}

	public function get_hide_parametrs(): array {
		return $this->hide_parametrs;
	}

	public function to_array(): array {
		return array(
			'type'             => $this->get_type(),
			'name'             => $this->get_name(),
			'label'            => $this->get_label(),
			'placeholder'      => $this->get_placeholder(),
			'required'         => $this->is_required(),
			'deleteable'       => $this->get_deleteable(),
			'options'          => $this->get_options(),
			'validation'       => $this->get_validation(),
			'description'      => $this->get_description(),
			'width'            => $this->get_width(),
			'alignment'        => $this->get_alignment(),
			'slug'             => $this->get_slug(),
			'settings'         => $this->get_settings(),
			'steps'            => $this->get_steps(),
			'template'         => $this->get_template(),
			'separator_bottom' => $this->get_separator_bottom(),
			'separator_top'    => $this->get_separator_top(),
			'hide_parametrs'   => $this->get_hide_parametrs(),
		);
	}

	public static function prepare_element_args( array $field_config, string $field_id = '', $value = null ): array {
		return array(
			'type'             => $field_config['type'] ?? 'input',
			'name'             => ! empty( $field_id ) ? $field_id : ( $field_config['id'] ?? $field_config['slug'] ?? '' ),
			'label'            => $field_config['label'] ?? '',
			'value'            => null !== $value ? $value : ( $field_config['value'] ?? '' ),
			'placeholder'      => $field_config['placeholder'] ?? '',
			'required'         => $field_config['required'] ?? false,
			'editable'         => $field_config['editable'] ?? true,
			'deleteable'       => $field_config['deleteable'] ?? true,
			'options'          => $field_config['options'] ?? array(),
			'validation'       => $field_config['validation'] ?? array(),
			'description'      => $field_config['description'] ?? '',
			'width'            => $field_config['width'] ?? '1/1',
			'alignment'        => $field_config['alignment'] ?? 'start',
			'slug'             => $field_config['slug'] ?? '',
			'settings'         => $field_config['settings'] ?? array(),
			'steps'            => $field_config['steps'] ?? array(),
			'step_number'      => $field_config['step_number'] ?? null,
			'template'         => $field_config['template'] ?? '',
			'title'            => $field_config['title'] ?? '',
			'separator_bottom' => $field_config['separator_bottom'] ?? false,
			'separator_top'    => $field_config['separator_top'] ?? false,
			'hide_parametrs'   => $field_config['hide_parametrs'] ?? array(),
		);
	}

	public function get_editor_field_html(): string {
		$field_type = $this->get_type();
		$field_name = $this->get_label() ? $this->get_label() : $this->get_type();
		$field_icon = ElementType::instance()->get_type_info( $field_type )['icon'] ?? '';
		$field_id   = $this->get_name() ? $this->get_name() : 'field_' . uniqid();
		$width      = $this->get_width();
		$alignment  = $this->get_alignment();
		$slug       = $this->get_slug();

		$template_vars = array(
			'field_type'       => $field_type,
			'field_name'       => $field_name,
			'field_icon'       => $field_icon,
			'field_id'         => $field_id,
			'field_data'       => array(
				'value'   => $this->get_value(),
				'options' => $this->get_options(),
			),
			'width'            => $width,
			'alignment'        => $alignment,
			'field_slug'       => $slug,
			'deleteable'       => $this->get_deleteable(),
			'all_field_config' => $this->to_array(),
			'separator_bottom' => $this->get_separator_bottom(),
			'separator_top'    => $this->get_separator_top(),
		);

		$template_name = ( 'button' === $field_type ) ? 'addons/forms-editor/page/partials/elements/button' : 'addons/forms-editor/page/partials/elements/field';

		ob_start();
		do_action( 'stm_listings_load_template', $template_name, $template_vars );
		return ob_get_clean();
	}

	public function get_form_field_html(): string {
		$required    = $this->is_required() ? ' required' : '';
		$placeholder = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';

		return sprintf(
			'<div class="form-field">
				<label for="%s">%s%s</label>
				<input type="text" name="%s" id="%s" class="form-control"%s%s>
			</div>',
			esc_attr( $this->get_name() ),
			esc_html( $this->get_label() ),
			$required ? ' <span class="required">*</span>' : '',
			esc_attr( $this->get_name() ),
			esc_attr( $this->get_name() ),
			$required,
			$placeholder
		);
	}
}
