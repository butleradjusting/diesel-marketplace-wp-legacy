<?php
namespace MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\Dealer;

use MotorsVehiclesListing\Pro\Addons\EmailManager\SmartTags\SmartTags;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config as FormsConfig;

class BecomeDealerRequest extends SmartTags {
	protected static $custom_tags = array(
		'company_logo'     => 'Company Logo',
		'stm_company_name' => 'Company Name',
		'stm_licence'      => 'License Number',
		'stm_location'     => 'Location',
		'stm_sales_hours'  => 'Sales Hours',
		'stm_notes'        => 'Notes',
	);

	protected static function tags_list( string $context = '', string $config_slug = '' ): array {
		$tags = static::$custom_tags;

		/** @var \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig|null $form_config */
		$form_config = FormsConfig::instance_of( 'become_dealer' );
		if ( $form_config && method_exists( $form_config, 'smart_tags' ) ) {
			$form_tags = $form_config->smart_tags();
			if ( ! empty( $form_tags ) ) {
				$tags = $form_tags;
			}
		}

		return $tags;
	}

	/**
	 * Get values for smart tags, including file upload fields from user meta
	 */
	public function values( string $context = 'template' ): array {
		$values        = array();
		$parent_values = parent::values( $context );
		$values        = array_merge( $values, $parent_values );
		$user_id       = $this->user_id ?? ( $this->payload['user_id'] ?? 0 );

		if ( empty( $user_id ) ) {
			return $values;
		}

		$all_tags = static::list( $context );

		foreach ( $all_tags as $smart_tag_slug => $smart_tag_label ) {
			$placeholder = '{{' . $smart_tag_slug . '}}';

			if ( isset( $values[ $placeholder ] ) ) {
				continue;
			}

			if ( isset( $this->payload[ $smart_tag_slug ] ) ) {
				$raw_value              = $this->payload[ $smart_tag_slug ];
				$values[ $placeholder ] = is_array( $raw_value ) ? implode( ', ', $raw_value ) : (string) $raw_value;
				continue;
			}

			$user_meta_value = get_user_meta( $user_id, $smart_tag_slug, true );

			if ( '' === $user_meta_value || false === $user_meta_value ) {
				continue;
			}

			if ( is_array( $user_meta_value ) ) {
				$file_links = self::format_file_upload_array( $user_meta_value );
				if ( ! empty( $file_links ) ) {
					$values[ $placeholder ] = implode( '<br />', $file_links );
				} else {
					$values[ $placeholder ] = implode( ', ', array_map( 'sanitize_text_field', $user_meta_value ) );
				}
			} else {
				$values[ $placeholder ] = (string) $user_meta_value;
			}
		}

		return $values;
	}

	/**
	 * Format file upload array as HTML links
	 *
	 * @param array $file_array Array of file data (can be array of files or single file object)
	 * @return array Array of HTML links
	 */
	private static function format_file_upload_array( array $file_array ): array {
		$file_links = array();

		$is_single_file = isset( $file_array['id'] ) || isset( $file_array['url'] );

		if ( $is_single_file ) {
			$file_array = array( $file_array );
		}

		foreach ( $file_array as $item ) {
			$file_url  = '';
			$file_name = '';

			if ( is_array( $item ) ) {
				$file_id  = $item['id'] ?? 0;
				$file_url = $item['url'] ?? '';

				if ( ! empty( $file_id ) ) {
					$file_url = wp_get_attachment_url( $file_id );
				}

				$file_name = $item['name'] ?? basename( $file_url );
			} elseif ( is_string( $item ) && ! empty( $item ) ) {
				$file_url  = $item;
				$file_name = basename( $file_url );
			}

			if ( ! empty( $file_url ) ) {
				$file_links[] = sprintf( '<a href="%s">%s</a>', esc_url( $file_url ), esc_html( $file_name ) );
			}
		}

		return $file_links;
	}
}

