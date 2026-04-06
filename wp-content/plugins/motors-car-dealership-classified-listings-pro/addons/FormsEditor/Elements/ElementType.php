<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements;

use MotorsVehiclesListing\Libs\Traits\Instance;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\Title;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\Input;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\Textarea;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\Dropdown;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\Radio;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\Checkbox;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\Email;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\Phone;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\DateTime;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\FileUpload;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\CustomHTML;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\Header;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\Description;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\Button;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types\StepsWizard;

class ElementType {
	use Instance;

	protected $types = array();

	protected function __construct() {
		$this->types = array(
			'title'        => Title::class,
			'input'        => Input::class,
			'textarea'     => Textarea::class,
			'dropdown'     => Dropdown::class,
			'radio'        => Radio::class,
			'checkbox'     => Checkbox::class,
			'email'        => Email::class,
			'phone'        => Phone::class,
			'datetime'     => DateTime::class,
			'file_upload'  => FileUpload::class,
			'custom_html'  => CustomHTML::class,
			'header'       => Header::class,
			'description'  => Description::class,
			'button'       => Button::class,
			'steps_wizard' => StepsWizard::class,
		);
	}

	public function get_types(): array {
		return apply_filters( 'mvl_forms_editor_element_types', $this->types );
	}

	public function get_type_class( string $type ): ?string {
		$types = $this->get_types();
		return isset( $types[ $type ] ) ? $types[ $type ] : null;
	}

	public function create_element( string $type, array $args = array() ): ?Element {
		$class = $this->get_type_class( $type );
		return $class ? new $class( $args ) : null;
	}

	public function get_type_info( string $type ): array {
		$class = $this->get_type_class( $type );
		if ( ! $class ) {
			return array();
		}

		return array(
			'name' => $class::get_type_name(),
			'icon' => $class::get_icon(),
		);
	}
}
