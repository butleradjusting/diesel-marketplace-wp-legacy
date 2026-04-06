<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config;

/**
 * Handles saving form editor fields to user meta for any form
 */
class FormFieldsHandler {

	/**
	 * Process form editor fields from any form and save to user meta
	 *
	 * @param int    $user_id   User ID
	 * @param string $form_slug Form slug (e.g., 'sign_up', 'become_dealer')
	 * @param array  $options   Optional. Additional options:
	 *                          - 'skip_fields' (array): Field slugs to skip
	 *                          - 'preserve_existing_files' (bool): Whether to preserve existing files from POST data (for dealer-settings)
	 * @return void
	 */
	public static function save_form_fields_to_user_meta( int $user_id, string $form_slug, array $options = array() ): void {
		if ( empty( $user_id ) || ! class_exists( Config::class ) ) {
			return;
		}

		/** @var \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig|null $form_config */
		$form_config = Config::instance_of( $form_slug );
		if ( ! $form_config ) {
			return;
		}

		$skip_fields             = $options['skip_fields'] ?? array();
		$preserve_existing_files = $options['preserve_existing_files'] ?? false;

		$form_data        = $form_config->data();
		$saved_values     = $form_config->get_values();
		$form_data_fields = $form_data['fields'] ?? array();

		$save_field_to_user_meta = function( $field_config, $slug ) use ( $user_id, $skip_fields, $preserve_existing_files ) {
			if ( empty( $slug ) ) {
				return;
			}

			$field_type = $field_config['type'] ?? 'input';

			if ( in_array( $field_type, array( 'header', 'button', 'title', 'description', 'steps_wizard' ), true ) ) {
				return;
			}

			if ( in_array( $slug, $skip_fields, true ) ) {
				return;
			}

			if ( 'location' === ( $field_config['settings']['input_type'] ?? '' ) || 'location' === $field_type ) {
				if ( isset( $_POST[ $slug ] ) && ! empty( $_POST[ $slug ] ) ) {
					$location_value = sanitize_text_field( wp_unslash( $_POST[ $slug ] ) );
					update_user_meta( $user_id, $slug, $location_value );

					$lat_key = $slug . '_lat';
					$lng_key = $slug . '_lng';
					if ( ! empty( $_POST[ $lat_key ] ) ) {
						update_user_meta( $user_id, $lat_key, floatval( sanitize_text_field( $_POST[ $lat_key ] ) ) );
					} elseif ( ! empty( $_POST['stm_lat'] ) ) {
						update_user_meta( $user_id, $lat_key, floatval( sanitize_text_field( $_POST['stm_lat'] ) ) );
					}
					if ( ! empty( $_POST[ $lng_key ] ) ) {
						update_user_meta( $user_id, $lng_key, floatval( sanitize_text_field( $_POST[ $lng_key ] ) ) );
					} elseif ( ! empty( $_POST['stm_lng'] ) ) {
						update_user_meta( $user_id, $lng_key, floatval( sanitize_text_field( $_POST['stm_lng'] ) ) );
					}
				}
				return;
			}

			if ( 'checkbox' === $field_type ) {
				if ( isset( $_POST[ $slug ] ) && is_array( $_POST[ $slug ] ) ) {
					$checkbox_values = array_map( 'sanitize_text_field', wp_unslash( $_POST[ $slug ] ) );
					update_user_meta( $user_id, $slug, $checkbox_values );
				} elseif ( isset( $_POST[ $slug ] ) ) {
					$checkbox_value = sanitize_text_field( wp_unslash( $_POST[ $slug ] ) );
					update_user_meta( $user_id, $slug, $checkbox_value );
				}
				return;
			}

			if ( 'textarea' === $field_type ) {
				if ( isset( $_POST[ $slug ] ) && ! empty( $_POST[ $slug ] ) ) {
					$textarea_value = sanitize_textarea_field( wp_unslash( $_POST[ $slug ] ) );
					update_user_meta( $user_id, $slug, $textarea_value );
				}
				return;
			}

			if ( 'email' === $field_type ) {
				if ( isset( $_POST[ $slug ] ) && ! empty( $_POST[ $slug ] ) ) {
					$email_value = sanitize_email( wp_unslash( $_POST[ $slug ] ) );
					if ( ! empty( $email_value ) && is_email( $email_value ) ) {
						update_user_meta( $user_id, $slug, $email_value );
					}
				}
				return;
			}

			if ( 'phone' === $field_type ) {
				if ( isset( $_POST[ $slug ] ) && ! empty( $_POST[ $slug ] ) ) {
					$phone_value = preg_replace( '/[^0-9+\-\(\)\s]/', '', wp_unslash( $_POST[ $slug ] ) );
					update_user_meta( $user_id, $slug, $phone_value );
				}
				return;
			}

			if ( in_array( $field_type, array( 'datetime', 'date', 'time' ), true ) ) {
				if ( isset( $_POST[ $slug ] ) && ! empty( $_POST[ $slug ] ) ) {
					$datetime_value = sanitize_text_field( wp_unslash( $_POST[ $slug ] ) );
					update_user_meta( $user_id, $slug, $datetime_value );
				}
				return;
			}

			if ( 'file_upload' === $field_type ) {
				self::handle_file_upload_field( $user_id, $slug, $preserve_existing_files );
				return;
			}

			if ( 'dropdown' === $field_type ) {
				if ( isset( $_POST[ $slug ] ) ) {
					$dropdown_value = sanitize_text_field( wp_unslash( $_POST[ $slug ] ) );
					update_user_meta( $user_id, $slug, $dropdown_value );
				}
				return;
			}

			if ( isset( $_POST[ $slug ] ) && ! empty( $_POST[ $slug ] ) ) {
				$field_value = sanitize_text_field( wp_unslash( $_POST[ $slug ] ) );
				update_user_meta( $user_id, $slug, $field_value );
			}
		};

		foreach ( $form_data_fields as $field_id => $field_config ) {
			if ( isset( $field_config['type'] ) && 'editable_zone' === $field_config['type'] ) {
				$zone_fields = $saved_values[ $field_id ]['fields'] ?? $field_config['fields'] ?? array();

				if ( ! empty( $zone_fields ) && ! isset( $zone_fields[0] ) ) {
					$normalized_fields = array();
					foreach ( $zone_fields as $zone_field_key => $zone_field_data ) {
						$zone_field_data['id'] = $zone_field_key;
						$normalized_fields[]   = $zone_field_data;
					}
					$zone_fields = $normalized_fields;
				}

				foreach ( $zone_fields as $zone_field ) {
					$zone_slug = $zone_field['slug'] ?? '';
					if ( ! empty( $zone_slug ) ) {
						$save_field_to_user_meta( $zone_field, $zone_slug );
					}
				}
			} else {
				$field_slug = $field_config['slug'] ?? '';
				if ( ! empty( $field_slug ) ) {
					$save_field_to_user_meta( $field_config, $field_slug );
				}
			}
		}
	}

	/**
	 * Handle file upload field - process and save to user meta
	 *
	 * @param int    $user_id                User ID
	 * @param string $slug                   Field slug
	 * @param bool   $preserve_existing_files Whether to preserve existing files from POST
	 * @return void
	 */
	private static function handle_file_upload_field( int $user_id, string $slug, bool $preserve_existing_files ): void {
		$saved_files_to_keep = array();
		if ( $preserve_existing_files ) {
			$saved_files_key = $slug . '_saved_files';
			if ( isset( $_POST[ $saved_files_key ] ) && ! empty( $_POST[ $saved_files_key ] ) ) {
				$saved_files_json = wp_unslash( $_POST[ $saved_files_key ] );
				$saved_files_data = json_decode( $saved_files_json, true );
				if ( is_array( $saved_files_data ) ) {
					$saved_files_to_keep = $saved_files_data;
				}
			}
		}

		$file = self::get_uploaded_file( $slug );
		if ( empty( $file ) ) {
			if ( $preserve_existing_files && ! empty( $saved_files_to_keep ) ) {
				update_user_meta( $user_id, $slug, $saved_files_to_keep );
			}
			return;
		}

		self::load_wp_upload_functions();

		$uploaded_files = self::process_uploaded_files( $file );

		if ( $preserve_existing_files && ! empty( $saved_files_to_keep ) ) {
			$all_files = array_merge( $saved_files_to_keep, $uploaded_files );
		} elseif ( ! empty( $uploaded_files ) ) {
			$existing_files = get_user_meta( $user_id, $slug, true );
			$existing_files = is_array( $existing_files ) ? $existing_files : array();
			$all_files      = array_merge( $existing_files, $uploaded_files );
		} else {
			if ( $preserve_existing_files && ! empty( $saved_files_to_keep ) ) {
				$all_files = $saved_files_to_keep;
			} else {
				return;
			}
		}

		update_user_meta( $user_id, $slug, $all_files );
	}

	/**
	 * Get uploaded file from $_FILES array
	 *
	 * @param string $slug Field slug
	 * @return array|null File array or null if not found
	 */
	private static function get_uploaded_file( string $slug ): ?array {
		$possible_keys = array( $slug, $slug . '[]' );

		if ( strpos( $slug, 'sign_up_' ) !== 0 && strpos( $slug, 'become_dealer_' ) !== 0 ) {
			$possible_keys[] = 'sign_up_' . $slug;
			$possible_keys[] = 'sign_up_' . $slug . '[]';
			$possible_keys[] = 'become_dealer_' . $slug;
			$possible_keys[] = 'become_dealer_' . $slug . '[]';
		}

		foreach ( $possible_keys as $key ) {
			if ( isset( $_FILES[ $key ] ) && ! empty( $_FILES[ $key ]['name'] ) ) {
				$name = $_FILES[ $key ]['name'];
				if ( is_array( $name ) ) {
					$name = array_filter( $name );
				}
				if ( ! empty( $name ) ) {
					return $_FILES[ $key ];
				}
			}
		}
		return null;
	}

	/**
	 * Load WordPress upload functions if not already loaded
	 *
	 * @return void
	 */
	private static function load_wp_upload_functions(): void {
		if ( ! function_exists( 'wp_handle_upload' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}
		if ( ! function_exists( 'wp_insert_attachment' ) ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
		}
	}

	/**
	 * Process uploaded files and create attachments
	 *
	 * @param array $file File array from $_FILES
	 * @return array Array of uploaded file data
	 */
	private static function process_uploaded_files( array $file ): array {
		$uploaded_files = array();

		if ( is_array( $file['name'] ) ) {
			$file_count = count( $file['name'] );
			for ( $i = 0; $i < $file_count; $i++ ) {
				if ( empty( $file['name'][ $i ] ) || UPLOAD_ERR_OK !== $file['error'][ $i ] ) {
					continue;
				}

				$single_file = array(
					'name'     => $file['name'][ $i ],
					'type'     => $file['type'][ $i ],
					'tmp_name' => $file['tmp_name'][ $i ],
					'error'    => $file['error'][ $i ],
					'size'     => $file['size'][ $i ],
				);

				$file_data = self::create_attachment_from_upload( $single_file );
				if ( ! empty( $file_data ) ) {
					$uploaded_files[] = $file_data;
				}
			}
		} else {
			if ( UPLOAD_ERR_OK !== $file['error'] ) {
				return array();
			}

			$file_data = self::create_attachment_from_upload( $file );
			if ( ! empty( $file_data ) ) {
				$uploaded_files[] = $file_data;
			}
		}

		return $uploaded_files;
	}

	/**
	 * Create attachment in media library from uploaded file
	 *
	 * @param array $file Single file array
	 * @return array|null File data array or null on failure
	 */
	private static function create_attachment_from_upload( array $file ): ?array {
		$upload_result = wp_handle_upload( $file, array( 'test_form' => false ) );

		if ( is_wp_error( $upload_result ) || empty( $upload_result['file'] ) ) {
			return null;
		}

		$attachment = array(
			'post_mime_type' => $upload_result['type'],
			'post_title'     => preg_replace( '/\.[^.]+$/', '', basename( $upload_result['file'] ) ),
			'post_content'   => '',
			'post_status'    => 'inherit',
			'guid'           => $upload_result['url'],
		);

		$attachment_id = wp_insert_attachment( $attachment, $upload_result['file'], 0 );
		if ( ! is_wp_error( $attachment_id ) ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$attachment_data = wp_generate_attachment_metadata( $attachment_id, $upload_result['file'] );
			wp_update_attachment_metadata( $attachment_id, $attachment_data );

			return array(
				'id'   => $attachment_id,
				'url'  => wp_get_attachment_url( $attachment_id ),
				'name' => basename( $upload_result['file'] ),
				'size' => $file['size'],
			);
		}

		return array(
			'url'  => $upload_result['url'],
			'name' => basename( $upload_result['file'] ),
			'size' => $file['size'],
		);
	}
}
