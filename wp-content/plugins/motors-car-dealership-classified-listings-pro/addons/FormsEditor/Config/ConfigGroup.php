<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Config;

use MotorsVehiclesListing\Libs\Traits\Instance;
use MotorsVehiclesListing\Libs\Traits\SnakeCaseClassName;

abstract class ConfigGroup {
	use Instance;
	use SnakeCaseClassName;

	protected $values = array();

	abstract public function data(): array;

	public function has_value( string $key ): bool {
		if ( empty( $this->values ) ) {
			$this->values = get_option( $this->option_name(), array() );
		}

		return isset( $this->values[ $key ] );
	}

	public function get_value( string $key ) {
		if ( ! $this->has_value( $key ) ) {
			$this->values[ $key ] = isset( $this->data()['fields'][ $key ]['value'] ) ? $this->data()['fields'][ $key ]['value'] : '';
		}

		$value        = $this->values[ $key ];
		$value_method = 'get_' . $key . '_value';

		if ( method_exists( $this, $value_method ) ) {
			$value = $this->$value_method( $value );
		}

		return $value;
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

	public function handle_submission( array $data ): array {
		return array();
	}

	public function get_values(): array {
		if ( empty( $this->values ) ) {
			$this->values = get_option( $this->option_name(), array() );
		}

		return $this->values;
	}

	protected function option_name(): string {
		return 'forms_editor_' . $this->snake_case_class_name() . '_settings';
	}

	public function get_frontend_config(): array {
		$editor_config   = $this->get_values();
		$frontend_config = array();

		$default_config = $this->data();
		$default_fields = $default_config['fields'] ?? array();

		foreach ( $default_fields as $field_id => $field_config ) {
			if ( isset( $field_config['type'] ) && 'editable_zone' === $field_config['type'] ) {
				if ( isset( $editor_config[ $field_id ] ) && isset( $editor_config[ $field_id ]['fields'] ) && is_array( $editor_config[ $field_id ]['fields'] ) ) {
					foreach ( $editor_config[ $field_id ]['fields'] as $zone_field ) {
						$frontend_config[ $zone_field['id'] ] = $zone_field;
					}
				} elseif ( isset( $field_config['fields'] ) && is_array( $field_config['fields'] ) ) {
					foreach ( $field_config['fields'] as $zone_field ) {
						$frontend_config[ $zone_field['id'] ] = $zone_field;
					}
				}
			} else {
				if ( isset( $editor_config[ $field_id ] ) ) {
					$frontend_config[ $field_id ] = $editor_config[ $field_id ];
				} else {
					$frontend_config[ $field_id ] = $field_config;
				}
			}
		}

		return $frontend_config;
	}

	public function update_editable_zone( string $zone_id, array $fields ): void {
		if ( empty( $this->values ) ) {
			$this->values = get_option( $this->option_name(), array() );
		}

		if ( isset( $this->values[ $zone_id ] ) && is_array( $this->values[ $zone_id ] ) ) {
			$this->values[ $zone_id ]['fields'] = $fields;
		} else {
			$this->values[ $zone_id ] = array(
				'type'      => 'editable_zone',
				'zone_name' => $zone_id,
				'fields'    => $fields,
			);
		}

		update_option( $this->option_name(), $this->values );
	}

	public function update_temp( string $key, $value ): void {
		if ( empty( $this->values ) ) {
			$this->values = get_option( $this->option_name(), array() );
		}

		$this->values[ $key ] = $value;
	}

	public function update_editable_zone_temp( string $zone_id, array $fields ): void {
		if ( empty( $this->values ) ) {
			$this->values = get_option( $this->option_name(), array() );
		}

		if ( isset( $this->values[ $zone_id ] ) && is_array( $this->values[ $zone_id ] ) ) {
			$this->values[ $zone_id ]['fields'] = $fields;
		} else {
			$this->values[ $zone_id ] = array(
				'type'      => 'editable_zone',
				'zone_name' => $zone_id,
				'fields'    => $fields,
			);
		}
	}
}
