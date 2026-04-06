<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers;

class FieldValidator {

	const VALID_FIELD_TYPES = array(
		'input',
		'textarea',
		'email',
		'phone',
		'dropdown',
		'radio',
		'checkbox',
		'datetime',
		'file_upload',
		'custom_html',
		'header',
		'description',
		'title',
		'button',
		'steps_wizard',
	);

	public static function sanitize_json( string $json_string ): ?array {
		if ( empty( $json_string ) ) {
			return null;
		}

		$decoded = json_decode( $json_string, true );

		if ( JSON_ERROR_NONE !== json_last_error() ) {
			return null;
		}

		if ( ! is_array( $decoded ) ) {
			return null;
		}

		return $decoded;
	}

	public static function is_valid_field_type( string $field_type ): bool {
		return in_array( $field_type, self::VALID_FIELD_TYPES, true );
	}

	public static function sanitize_field_value( string $type, $value ) {
		if ( ! self::is_valid_field_type( $type ) ) {
			throw new \InvalidArgumentException(
				sprintf(
					/* translators: %s: field type */
					esc_html__( 'Invalid field type: %s', 'motors-car-dealership-classified-listings-pro' ),
					$type
				)
			);
		}

		switch ( $type ) {
			case 'email':
				$email = sanitize_email( $value );
				if ( empty( $email ) || ! is_email( $email ) ) {
					throw new \InvalidArgumentException(
						esc_html__( 'Email is invalid.', 'motors-car-dealership-classified-listings-pro' )
					);
				}
				return $email;

			case 'textarea':
			case 'description':
				return is_array( $value )
					? implode( ', ', array_map( 'sanitize_textarea_field', $value ) )
					: sanitize_textarea_field( $value );

			case 'phone':
				return is_array( $value )
					? implode( ', ', array_map( array( __CLASS__, 'sanitize_phone' ), $value ) )
					: self::sanitize_phone( $value );

			case 'dropdown':
			case 'radio':
			case 'checkbox':
				return is_array( $value )
					? implode( ', ', array_map( 'sanitize_text_field', $value ) )
					: sanitize_text_field( $value );

			case 'datetime':
			case 'date':
			case 'time':
				return is_array( $value )
					? implode( ', ', array_map( 'sanitize_text_field', $value ) )
					: sanitize_text_field( $value );

			default:
				return is_array( $value )
					? implode( ', ', array_map( 'sanitize_text_field', $value ) )
					: sanitize_text_field( $value );
		}
	}

	protected static function sanitize_phone( string $value ): string {
		return trim( preg_replace( '/[^\d\+\-\(\)\s]/', '', $value ) );
	}

	public static function is_valid_form_slug( string $form_slug ): bool {
		return (bool) preg_match( '/^[a-z0-9_-]+$/', $form_slug );
	}

	public static function sanitize_form_slug( string $form_slug ): string {
		return sanitize_key( wp_unslash( $form_slug ) );
	}
}
