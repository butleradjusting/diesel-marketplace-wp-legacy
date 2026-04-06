<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig;

class FormSubmission {

	/**
	 * Build smart tags and attachments from POST/FILES using FormsEditor config.
	 *
	 * @param string $form_slug  Form slug.
	 * @param array  $post       Raw $_POST.
	 * @param array  $files      Raw $_FILES.
	 * @param array  $base_tags  Predefined smart tags.
	 *
	 * @return array{smart_tags: array, files: array, attachment_ids: array, used_form_config: bool}
	 */
	public static function build( string $form_slug, array $post, array $files, array $base_tags = array() ): array {
		$smart_tags       = $base_tags;
		$attachments      = array();
		$attachment_ids   = array();
		$used_form_config = false;

		if ( ! class_exists( Config::class ) ) {
			return compact( 'smart_tags', 'attachments', 'attachment_ids', 'used_form_config' );
		}

		$form_config = Config::instance_of( $form_slug );
		if ( ! ( $form_config instanceof FormConfig ) ) {
			return compact( 'smart_tags', 'attachments', 'attachment_ids', 'used_form_config' );
		}

		$used_form_config = true;
		$form_tags        = $form_config->smart_tags();

		$should_create_file_links = in_array( $form_slug, array( 'sign_up', 'become_dealer' ), true );

		foreach ( $form_tags as $slug => $label ) {
			if ( ! isset( $post[ $slug ] ) ) {
				continue;
			}

			$value = wp_unslash( $post[ $slug ] );

			if ( is_array( $value ) ) {
				$sanitized           = array_map( 'sanitize_text_field', $value );
				$smart_tags[ $slug ] = implode( ', ', $sanitized );
			} else {
				$smart_tags[ $slug ] = sanitize_text_field( $value );
			}
		}

		if ( ! empty( $files ) && is_array( $files ) ) {
			$files_links = array();

			foreach ( $files as $slug => $file ) {
				if ( empty( $file['tmp_name'] ) ) {
					continue;
				}

				$file_entries = array();
				if ( is_array( $file['tmp_name'] ) ) {
					foreach ( $file['tmp_name'] as $idx => $tmp_name ) {
						if ( empty( $tmp_name ) ) {
							continue;
						}
						$file_entries[] = array(
							'name'     => $file['name'][ $idx ] ?? '',
							'type'     => $file['type'][ $idx ] ?? '',
							'tmp_name' => $tmp_name,
							'error'    => $file['error'][ $idx ] ?? 0,
							'size'     => $file['size'][ $idx ] ?? 0,
						);
					}
				} else {
					$file_entries[] = $file;
				}

				foreach ( $file_entries as $single_file ) {
					$attachment_id = apply_filters( 'stm_upload_user_file', false, $single_file );
					if ( ! $attachment_id ) {
						continue;
					}

					$attachment_ids[] = $attachment_id;

					$file_path = get_attached_file( $attachment_id );
					if ( $file_path && file_exists( $file_path ) ) {
						$attachments[] = $file_path;
					}

					if ( $should_create_file_links ) {
						$url  = wp_get_attachment_url( $attachment_id );
						$name = isset( $single_file['name'] ) ? basename( $single_file['name'] ) : '';
						$link = $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a>' : esc_html( $name );

						$smart_tags[ $slug ] = isset( $smart_tags[ $slug ] ) && $smart_tags[ $slug ]
							? $smart_tags[ $slug ] . '<br/>' . $link
							: $link;

						$files_links[] = $link;
					}
				}
			}

			if ( $should_create_file_links && ! empty( $files_links ) ) {
				$smart_tags['share_files'] = implode( '<br/>', $files_links );
			}
		}

		return compact( 'smart_tags', 'attachments', 'attachment_ids', 'used_form_config' );
	}
}
