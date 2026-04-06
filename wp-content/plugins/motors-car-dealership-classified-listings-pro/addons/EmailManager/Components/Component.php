<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Components;

use MotorsVehiclesListing\Libs\Traits\ArgsSetter;
use MotorsVehiclesListing\Libs\Traits\SnakeCaseClassName;

class Component {
	use ArgsSetter;
	use SnakeCaseClassName;

	protected string $icon = '';
	protected string $name = '';
	protected string $slug = '';

	public function __construct( array $args ) {
		$this->set_args( $args );
	}

	public function get_name(): string {
		return apply_filters( 'mvl_email_manager_' . $this->get_snake_case_class_name() . '_name', $this->name, $this );
	}

	public function get_slug(): string {
		return apply_filters( 'mvl_email_manager_' . $this->get_snake_case_class_name() . '_slug', $this->slug, $this );
	}

}
