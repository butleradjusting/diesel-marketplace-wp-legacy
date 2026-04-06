<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Config;

use MotorsVehiclesListing\Libs\Traits\SnakeCaseClassName;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Element;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\ElementType;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers\FieldValidator;

abstract class FormConfig extends ConfigGroup {
	use SnakeCaseClassName;

	public function data(): array {
		return array(
			'name'   => $this->name(),
			'title'  => $this->title(),
			'fields' => $this->fields(),
		);
	}

	abstract protected function name(): string;
	abstract protected function title(): string;
	abstract protected function fields(): array;

	/**
	 * Get form HTML for frontend rendering
	 *
	 * @param array $args Optional. Arguments for form rendering.
	 * @return string Form HTML
	 */
	abstract public function get_form_html( array $args = array() ): string;

	/**
	 * Render a single form field (handles zones and regular fields).
	 *
	 * @param string $field_id          Field ID.
	 * @param array  $field_config      Field configuration.
	 * @param array  $saved_values      Saved values from database.
	 * @param array  $excluded_types    Array of field types to exclude from rendering.
	 * @param array  $args              Optional. Additional arguments.
	 */
	public function render_field( string $field_id, array $field_config, array $saved_values, array $excluded_types = array( 'header', 'button' ), array $args = array() ) {
		$field_type = $field_config['type'] ?? '';

		$use_user_meta   = ! empty( $args['user_meta'] );
		$user_id         = $args['user_id'] ?? get_current_user_id();
		$user_meta_cache = $args['user_meta_cache'] ?? array();

		if ( in_array( $field_type, $excluded_types, true ) ) {
			return;
		}

		if ( 'editable_zone' === $field_type ) {
			$zone_fields = array();

			if ( isset( $saved_values[ $field_id ]['fields'] ) && is_array( $saved_values[ $field_id ]['fields'] ) ) {
				$zone_fields = $saved_values[ $field_id ]['fields'];
			} elseif ( isset( $field_config['fields'] ) && is_array( $field_config['fields'] ) ) {
				foreach ( $field_config['fields'] as $zone_field_id => $zone_field_data ) {
					$zone_field_data['id'] = $zone_field_id;
					$zone_fields[]         = $zone_field_data;
				}
			}

			$excluded_slugs = $args['excluded_slugs'] ?? array();

			foreach ( $zone_fields as $zone_field ) {
				$zone_field_id = $zone_field['id'] ?? '';

				if ( empty( $zone_field_id ) ) {
					continue;
				}

				$zone_field_slug = $zone_field['slug'] ?? '';
				if ( ! empty( $zone_field_slug ) && in_array( $zone_field_slug, $excluded_slugs, true ) ) {
					continue;
				}

				$default_field = $field_config['fields'][ $zone_field_id ] ?? array();
				$merged_field  = array_merge( $default_field, $zone_field );

				$field_slug = $merged_field['slug'] ?? '';
				$value      = $this->get_field_value( $field_slug, $merged_field, $saved_values, $zone_field_id, $use_user_meta, $user_id, $user_meta_cache );

				$merged_field['name']     = $merged_field['slug'] ?? $zone_field_id;
				$merged_field['editable'] = false;

				$field_type    = $merged_field['type'] ?? 'input';
				$value_to_pass = $value;
				if ( ( 'checkbox' === $field_type || 'file_upload' === $field_type ) && is_array( $value ) ) {
					$value_to_pass = maybe_serialize( $value );
				} elseif ( is_array( $value ) ) {
					$value_to_pass = '';
				}

				$element_args = Element::prepare_element_args( $merged_field, $zone_field_id, $value_to_pass );
				$element      = ElementType::instance()->create_element( $element_args['type'], $element_args );

				if ( $element && is_callable( array( $element, 'render_form_field_html' ) ) ) {
					echo wp_kses_post( call_user_func( array( $element, 'render_form_field_html' ) ) );
				}
			}

			return;
		}
	}

	/**
	 * Render a single form field in WordPress admin dashboard table format.
	 *
	 * @param string $field_id       Field ID.
	 * @param array  $field_config   Field configuration.
	 * @param array  $saved_values   Saved values from database.
	 * @param array  $excluded_types Array of field types to exclude from rendering.
	 * @param array  $args           Optional. Additional arguments.
	 * @return bool True if field was rendered, false otherwise.
	 */
	public function render_field_admin_table( string $field_id, array $field_config, array $saved_values, array $excluded_types = array( 'header', 'button' ), array $args = array() ) {
		$field_type = $field_config['type'] ?? '';

		$use_user_meta   = ! empty( $args['user_meta'] );
		$user_id         = $args['user_id'] ?? get_current_user_id();
		$excluded_slugs  = $args['excluded_slugs'] ?? array();
		$user_meta_cache = $args['user_meta_cache'] ?? array();

		if ( in_array( $field_type, $excluded_types, true ) ) {
			return false;
		}

		$field_slug = $field_config['slug'] ?? '';
		if ( ! empty( $field_slug ) && in_array( $field_slug, $excluded_slugs, true ) ) {
			return false;
		}

		if ( 'editable_zone' === $field_type ) {
			$zone_fields = array();

			if ( isset( $saved_values[ $field_id ]['fields'] ) && is_array( $saved_values[ $field_id ]['fields'] ) ) {
				$zone_fields = $saved_values[ $field_id ]['fields'];
			} elseif ( isset( $field_config['fields'] ) && is_array( $field_config['fields'] ) ) {
				foreach ( $field_config['fields'] as $zone_field_id => $zone_field_data ) {
					$zone_field_data['id'] = $zone_field_id;
					$zone_fields[]         = $zone_field_data;
				}
			}

			$has_rendered = false;
			foreach ( $zone_fields as $zone_field ) {
				$zone_field_id = $zone_field['id'] ?? '';

				if ( empty( $zone_field_id ) ) {
					continue;
				}

				$zone_field_slug = $zone_field['slug'] ?? '';
				if ( ! empty( $zone_field_slug ) && in_array( $zone_field_slug, $excluded_slugs, true ) ) {
					continue;
				}

				$default_field = $field_config['fields'][ $zone_field_id ] ?? array();
				$merged_field  = array_merge( $default_field, $zone_field );

				$field_slug_inner = $merged_field['slug'] ?? '';
				$value            = $this->get_field_value( $field_slug_inner, $merged_field, $saved_values, $zone_field_id, $use_user_meta, $user_id, $user_meta_cache );

				$merged_field['name']     = $merged_field['slug'] ?? $zone_field_id;
				$merged_field['editable'] = false;

				if ( ! isset( $merged_field['settings'] ) ) {
					$merged_field['settings'] = array();
				}
				$merged_field['settings']['user_id'] = $user_id;

				$field_type_inner = $merged_field['type'] ?? 'input';
				$value_to_pass    = $value;
				if ( ( 'checkbox' === $field_type_inner || 'file_upload' === $field_type_inner ) && is_array( $value ) ) {
					$value_to_pass = maybe_serialize( $value );
				} elseif ( is_array( $value ) ) {
					$value_to_pass = '';
				} elseif ( null !== $value && ! is_string( $value ) ) {
					$value_to_pass = (string) $value;
				} elseif ( null === $value ) {
					$value_to_pass = '';
				}

				$element_args = Element::prepare_element_args( $merged_field, $zone_field_id, $value_to_pass );
				$element      = ElementType::instance()->create_element( $element_args['type'], $element_args );

				if ( $element ) {
					$field_label       = $merged_field['label'] ?? '';
					$field_description = $merged_field['description'] ?? '';
					$field_id_attr     = ! empty( $merged_field['slug'] ) ? $merged_field['slug'] : $zone_field_id;

					$field_html = '';
					if ( is_callable( array( $element, 'render_user_admin_field_html' ) ) ) {
						$field_html = call_user_func( array( $element, 'render_user_admin_field_html' ) );
					} elseif ( is_callable( array( $element, 'render_form_field_html' ) ) ) {
						$full_html = call_user_func( array( $element, 'render_form_field_html' ) );
						if ( preg_match_all( '/<(input|textarea|select)[^>]*>.*?<\/(textarea|select)>|<(input|textarea|select)[^>]*\/?>/is', $full_html, $matches ) ) {
							$field_html = implode( '', $matches[0] );
						}
					} elseif ( is_callable( array( $element, 'render_field_html' ) ) ) {
						$field_html = call_user_func( array( $element, 'render_field_html' ) );
					}

					if ( ! empty( trim( $field_html ) ) ) {
						?>
						<tr>
							<th>
								<label for="<?php echo esc_attr( $field_id_attr ); ?>">
									<?php echo esc_html( $field_label ); ?>
								</label>
							</th>
							<td>
								<?php echo wp_kses_post( $field_html ); ?>
								<?php if ( ! empty( $field_description ) ) : ?>
									<p class="description"><?php echo esc_html( $field_description ); ?></p>
								<?php endif; ?>
							</td>
						</tr>
						<?php
						$has_rendered = true;
					}
				}
			}

			return $has_rendered;
		}

		$field_slug = $field_config['slug'] ?? '';
		$value      = $this->get_field_value( $field_slug, $field_config, $saved_values, $field_id, $use_user_meta, $user_id, $user_meta_cache );

		if ( ! isset( $field_config['settings'] ) ) {
			$field_config['settings'] = array();
		}
		$field_config['settings']['user_id'] = $user_id;

		$value_to_pass = $value;
		if ( ( 'checkbox' === $field_type || 'file_upload' === $field_type ) && is_array( $value ) ) {
			$value_to_pass = maybe_serialize( $value );
		} elseif ( is_array( $value ) ) {
			$value_to_pass = '';
		} elseif ( null !== $value && ! is_string( $value ) ) {
			$value_to_pass = (string) $value;
		} elseif ( null === $value ) {
			$value_to_pass = '';
		}

		$element_args = Element::prepare_element_args( $field_config, $field_id, $value_to_pass );
		$element      = ElementType::instance()->create_element( $element_args['type'], $element_args );

		if ( $element ) {
			$field_label       = $field_config['label'] ?? '';
			$field_description = $field_config['description'] ?? '';
			$field_id_attr     = ! empty( $field_slug ) ? $field_slug : $field_id;

			$field_html = '';
			if ( is_callable( array( $element, 'render_user_admin_field_html' ) ) ) {
				$field_html = call_user_func( array( $element, 'render_user_admin_field_html' ) );
			} elseif ( is_callable( array( $element, 'render_form_field_html' ) ) ) {
				$full_html = call_user_func( array( $element, 'render_form_field_html' ) );
				if ( preg_match_all( '/<(input|textarea|select)[^>]*>.*?<\/(textarea|select)>|<(input|textarea|select)[^>]*\/?>/is', $full_html, $matches ) ) {
					$field_html = implode( '', $matches[0] );
				}
			} elseif ( is_callable( array( $element, 'render_field_html' ) ) ) {
				$field_html = call_user_func( array( $element, 'render_field_html' ) );
			}

			if ( ! empty( trim( $field_html ) ) ) {
				?>
				<tr>
					<th>
						<label for="<?php echo esc_attr( $field_id_attr ); ?>">
							<?php echo esc_html( $field_label ); ?>
						</label>
					</th>
					<td>
						<?php echo wp_kses_post( $field_html ); ?>
						<?php if ( ! empty( $field_description ) ) : ?>
							<p class="description"><?php echo esc_html( $field_description ); ?></p>
						<?php endif; ?>
					</td>
				</tr>
				<?php
				return true;
			}
		}

		return false;
	}

	/**
	 * Get field value with optimization for user meta
	 *
	 * @param string $field_slug      Field slug.
	 * @param array  $field_config    Field configuration.
	 * @param array  $saved_values    Saved values from database.
	 * @param string $field_id        Field ID.
	 * @param bool   $use_user_meta   Whether to use user meta.
	 * @param int    $user_id         User ID.
	 * @param array  $user_meta_cache Pre-loaded user meta cache.
	 * @return mixed Field value
	 */
	protected function get_field_value( string $field_slug, array $field_config, array $saved_values, string $field_id, bool $use_user_meta, int $user_id, array $user_meta_cache = array() ) {
		$value = null;

		if ( $use_user_meta && ! empty( $user_id ) && ! empty( $field_slug ) ) {
			$wp_value = self::get_value_from_wp_standard_fields( $user_id, $field_slug );
			if ( null !== $wp_value && '' !== $wp_value ) {
				$value = $wp_value;
			}

			if ( null === $value || '' === $value ) {
				if ( isset( $user_meta_cache[ $field_slug ] ) ) {
					$user_meta_value = $user_meta_cache[ $field_slug ];
				} else {
					$user_meta_value = get_user_meta( $user_id, $field_slug, true );
				}

				if ( false !== $user_meta_value && '' !== $user_meta_value ) {
					if ( is_string( $user_meta_value ) && is_serialized( $user_meta_value ) ) {
						$unserialized = maybe_unserialize( $user_meta_value );
						$value        = is_array( $unserialized ) ? $unserialized : $user_meta_value;
					} else {
						$value = $user_meta_value;
					}
				}
			}
		}

		if ( null === $value ) {
			$value = $saved_values[ $field_id ] ?? ( $field_config['value'] ?? '' );

			if ( ( '' === $value || null === $value ) && $use_user_meta && ! empty( $user_id ) && ! empty( $field_slug ) ) {
				$wp_value = self::get_value_from_wp_standard_fields( $user_id, $field_slug );
				if ( null !== $wp_value && '' !== $wp_value ) {
					$value = $wp_value;
				}
			}
		}

		return $value;
	}


	/**
	 * Get value from WordPress standard user fields if slug is mapped
	 *
	 * @param int    $user_id   User ID.
	 * @param string $field_slug Field slug from form.
	 * @return mixed Value from WordPress standard field or null if not mapped
	 */
	private static function get_value_from_wp_standard_fields( int $user_id, string $field_slug ) {
		$slug_mapping = array(
			'stm_user_first_name' => 'first_name',
			'stm_user_last_name'  => 'last_name',
			'stm_user_mail'       => 'user_email',
			'stm_user_phone'      => 'stm_phone',
		);

		if ( ! isset( $slug_mapping[ $field_slug ] ) ) {
			return null;
		}

		$wp_field = $slug_mapping[ $field_slug ];
		$user     = get_userdata( $user_id );

		if ( ! $user ) {
			return null;
		}

		switch ( $wp_field ) {
			case 'first_name':
			case 'last_name':
				return $user->$wp_field ?? '';
			case 'user_email':
				return $user->user_email ?? '';
			case 'stm_phone':
				return $user->stm_phone ?? '';
			default:
				return null;
		}
	}

	/**
	 * Get form title from saved values or fallback to default.
	 *
	 * @param array  $saved_values  Saved values from database.
	 * @param array  $fields        Fields configuration.
	 * @param string $default_title Default title if not found.
	 * @return string Form title.
	 */
	public function get_title( $saved_values, $fields, $default_title = '' ) {
		$form_slug    = $this->snake_case_class_name();
		$header_field = $saved_values[ $form_slug . '_header' ] ?? array();
		$form_title   = '';

		if ( is_array( $header_field ) && isset( $header_field['value'] ) ) {
			$form_title = $header_field['value'];
		} elseif ( is_string( $header_field ) ) {
			$form_title = $header_field;
		}

		if ( empty( $form_title ) ) {
			$form_title = $fields[ $form_slug . '_header' ]['value'] ?? $default_title;
		}

		return $form_title;
	}

	/**
	 * Get form icon from saved values or fallback to default.
	 *
	 * @param array  $saved_values Saved values from database.
	 * @param array  $fields       Fields configuration.
	 * @param string $default_icon Default icon if not found.
	 * @return string Form icon class.
	 */
	public function get_icon( $saved_values, $fields, $default_icon = '' ) {
		$form_slug    = $this->snake_case_class_name();
		$header_field = $saved_values[ $form_slug . '_header' ] ?? array();
		$form_icon    = '';

		if ( is_array( $header_field ) && isset( $header_field['options'] ) ) {
			$form_icon = $header_field['options']['icon'] ?? '';
			if ( empty( $form_icon ) ) {
				$form_icon = $header_field['options']['icon-btn']['icon'] ?? '';
			}
		}

		if ( empty( $form_icon ) ) {
			$default_header = $fields[ $form_slug . '_header' ] ?? array();
			if ( is_array( $default_header ) && isset( $default_header['options'] ) ) {
				$form_icon = $default_header['options']['icon'] ?? '';
				if ( empty( $form_icon ) ) {
					$form_icon = $default_header['options']['icon-btn']['icon'] ?? $default_icon;
				}
			}
		}

		if ( empty( $form_icon ) ) {
			$form_icon = $default_icon;
		}

		return $form_icon;
	}

	/**
	 * Get button text from saved values or fallback to default.
	 *
	 * @param string $button_field_id Button field ID.
	 * @param array  $saved_values    Saved values from database.
	 * @param array  $fields          Fields configuration.
	 * @param string $default_text    Default button text if not found.
	 * @return string Button text.
	 */
	public function get_button_text( $button_field_id, $saved_values, $fields, $default_text = '' ) {
		$button_value = $saved_values[ $button_field_id ] ?? $fields[ $button_field_id ]['value'] ?? $default_text;

		if ( is_array( $button_value ) && isset( $button_value['value'] ) ) {
			return $button_value['value'];
		}

		return $button_value;
	}

	/**
	 * Return available smart tags for the form (slug => label).
	 */
	public function smart_tags(): array {
		$tags = array();

		$form_slug                  = $this->snake_case_class_name();
		$should_include_file_upload = in_array( $form_slug, array( 'sign_up', 'become_dealer' ), true );

		foreach ( $this->get_fields_with_slugs() as $slug => $field ) {
			$field_type = $field['type'] ?? '';

			if ( 'file_upload' === $field_type && ! $should_include_file_upload ) {
				continue;
			}

			$label         = $field['label'] ?? $slug;
			$tags[ $slug ] = is_string( $label ) ? wp_strip_all_tags( $label ) : $slug;
		}

		return $tags;
	}

	/**
	 * Validate submission payload and return sanitized smart tag values.
	 *
	 * @throws \InvalidArgumentException When required field is missing or invalid.
	 */
	public function handle_submission( array $data ): array {
		$smart_tags = array();

		foreach ( $this->get_fields_with_slugs() as $slug => $field ) {
			$type     = $field['type'] ?? 'input';
			$required = ! empty( $field['required'] );
			$raw      = $data[ $slug ] ?? '';

			if ( is_array( $raw ) ) {
				$raw = array_map( 'wp_unslash', $raw );
			} else {
				$raw = wp_unslash( $raw );
			}

			if ( $required && ( '' === $raw || ( is_array( $raw ) && empty( array_filter( $raw ) ) ) ) ) {
				throw new \InvalidArgumentException( sprintf( esc_html__( 'Field "%s" is required.', 'motors-car-dealership-classified-listings-pro' ), $slug ) );
			}

			if ( '' === $raw || ( is_array( $raw ) && empty( array_filter( $raw ) ) ) ) {
				continue;
			}

			$smart_tags[ $slug ] = $this->sanitize_field_value( $type, $raw );
		}

		return $smart_tags;
	}

	/**
	 * Sanitize value based on field type.
	 *
	 * @param string $type  Field type.
	 * @param mixed  $value Value to sanitize.
	 * @return mixed Sanitized value
	 * @throws \InvalidArgumentException When validation fails.
	 */
	protected function sanitize_field_value( string $type, $value ) {
		return FieldValidator::sanitize_field_value( $type, $value );
	}

	/**
	 * Collect fields that expose a slug for smart tags.
	 */
	protected function get_fields_with_slugs(): array {
		$fields       = $this->data()['fields'] ?? array();
		$saved_values = $this->get_values();
		$slugged      = array();

		foreach ( $fields as $field_id => $field_config ) {
			if ( isset( $field_config['type'] ) && 'editable_zone' === $field_config['type'] ) {
				$zone_saved_fields = $saved_values[ $field_id ]['fields'] ?? array();
				$zone_default      = $field_config['fields'] ?? array();
				$zone_fields       = is_array( $zone_saved_fields ) && ! empty( $zone_saved_fields ) ? $zone_saved_fields : $zone_default;

				foreach ( $zone_fields as $zone_field ) {
					if ( empty( $zone_field['slug'] ) ) {
						continue;
					}
					$slugged[ $zone_field['slug'] ] = $zone_field;
				}
				continue;
			}

			if ( empty( $field_config['slug'] ) ) {
				continue;
			}

			$slugged[ $field_config['slug'] ] = $field_config;
		}

		return $slugged;
	}
}
