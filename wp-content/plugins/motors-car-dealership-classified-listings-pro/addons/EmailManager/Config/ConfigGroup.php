<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\Config;

use MotorsVehiclesListing\Libs\Traits\Instance;
use MotorsVehiclesListing\Libs\Traits\SnakeCaseClassName;
use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;

abstract class ConfigGroup {
	use Instance;
	use SnakeCaseClassName;

	protected string $base_smart_tags_class = 'SmartTags';
	protected array $values                 = array();

	abstract public function data(): array;

	public function has_value( string $key ): bool {
		if ( empty( $this->values ) ) {
			$this->values = get_option( $this->option_name(), array() );
		}

		return isset( $this->values[ $key ] );
	}

	public function get_value( string $key, array $smart_tags_args = array() ) {
		if ( ! $this->has_value( $key ) ) {
			$this->values[ $key ] = isset( $this->data()['fields'][ $key ]['value'] ) ? $this->data()['fields'][ $key ]['value'] : '';
		}

		$value        = $this->values[ $key ];
		$value_method = 'get_' . str_replace( $this->snake_case_class_name() . '_', '', $key ) . '_value';
		$context      = 'template';

		if ( method_exists( $this, $value_method ) ) {
			$value = $this->$value_method( $value );
		}

		if ( isset( $smart_tags_args['context'] ) ) {
			$context = $smart_tags_args['context'];
			unset( $smart_tags_args['context'] );
		}

		if ( ! empty( $smart_tags_args ) ) {
			$value = $this->smart_tags_object( $smart_tags_args )->apply( $value, $context );
		}

		return $value;
	}


	public function smart_tags( string $context = '' ): array {
		$smart_tags_classname = $this->smart_tags_classname();
		return $smart_tags_classname::list( $context, $this->snake_case_class_name() );
	}

	public function smart_tags_classname(): string {
		$smart_tags_classname = str_replace( '\\Config\\', '\\SmartTags\\', static::class );

		if ( ! class_exists( $smart_tags_classname ) ) {
			$smart_tags_classname = 'MotorsVehiclesListing\\Pro\\Addons\\EmailManager\\SmartTags\\' . $this->base_smart_tags_class;
		}
		return $smart_tags_classname;
	}

	public function smart_tags_object( array $args = array() ): SmartTags {
		$smart_tags_classname = $this->smart_tags_classname();
		return new $smart_tags_classname(
			array_merge(
				array(
					'config_group' => $this,
				),
				$args
			)
		);
	}

	public function save( array $data ): void {
		$config_data = $this->data();
		$fields      = $config_data['fields'];

		foreach ( $data as $key => $value ) {
			if ( isset( $fields[ $key ] ) ) {
				$this->values[ $key ] = $value;
			}
		}

		update_option( $this->option_name(), $this->values );
	}

	public function update( string $key, $value ) {
		$this->values[ $key ] = $value;
		update_option( $this->option_name(), $this->values );
	}

	public function reset(): void {
		foreach ( $this->data()['fields'] as $key => $field ) {
			$this->values[ $key ] = $field['value'];
		}
		update_option( $this->option_name(), $this->values );
	}

	public function get_values(): array {
		return $this->values;
	}

	protected function option_name(): string {
		return 'email_manager_' . $this->snake_case_class_name() . '_settings';
	}
}
