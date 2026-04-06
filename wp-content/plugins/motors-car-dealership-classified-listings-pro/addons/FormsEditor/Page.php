<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor;

use MotorsVehiclesListing\Libs\Traits\Instance;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Components\Menu;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Components\MenuItemPage;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Element;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\ElementType;

class Page {
	use Instance;

	protected $menus = array();

	public function get_meta_title(): string {
		return apply_filters( 'mvl_forms_editor_meta_title', $this->get_title() );
	}

	public function get_title(): string {
		return apply_filters( 'mvl_forms_editor_title', esc_html__( 'Form Builder', 'motors-car-dealership-classified-listings-pro' ) );
	}

	public function get_endpoint(): string {
		return apply_filters( 'mvl_forms_editor_endpoint', 'motors/forms-editor' );
	}

	public function get_layout_path(): string {
		return apply_filters( 'mvl_forms_editor_layout', STM_LISTINGS_PRO_PATH . '/templates/addons/forms-editor/page/layout.php' );
	}

	public function body_class(): void {
		body_class( apply_filters( 'mvl_forms_editor_body_class', 'mvl-forms-editor-body wp-admin wp-core-ui no-js' ) );
	}

	public function is_user_has_access( int $user_id = 0 ): bool {
		$user_id           = 0 === $user_id && is_user_logged_in() ? get_current_user_id() : $user_id;
		$can_edit_settings = false;

		if ( $user_id ) {
			$user = get_user_by( 'id', $user_id );
			if ( $user && ( is_super_admin( $user_id ) || in_array( 'administrator', $user->roles, true ) ) ) {
				$can_edit_settings = true;
			}
		}

		return apply_filters( 'mvl_forms_editor_is_user_has_access', $can_edit_settings );
	}

	public function is_current(): bool {
		return get_query_var( $this->get_endpoint() );
	}

	public function get_scripts(): array {
		$scripts = array(
			'jquery'                 => includes_url( 'js/jquery/jquery.js' ),
			'forms-editor'           => STM_LISTINGS_PRO_URL . '/addons/FormsEditor/assets/js/forms-editor.js',
			'mvl-select2'            => STM_LISTINGS_URL . '/assets/js/frontend/select2.full.min.js',
			'mvl-tooltip'            => STM_LISTINGS_URL . '/assets/js/listing-manager/libs/tooltip.js',
			'mvl-confirmation-popup' => STM_LISTINGS_URL . '/assets/js/listing-manager/libs/confirmation-popup.js',
		);
		return apply_filters( 'mvl_forms_editor_scripts', $scripts );
	}

	public function get_styles(): array {
		$styles = array(
			'motors-icons' => STM_LISTINGS_URL . '/assets/css/frontend/icons.css',
			'forms-editor' => STM_LISTINGS_PRO_URL . '/addons/FormsEditor/assets/css/forms-editor.css',
			'font-awesome' => STM_LISTINGS_URL . '/nuxy/metaboxes/assets/vendors/font-awesome.min.css',
			'google-fonts' => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
			'select2'      => STM_LISTINGS_URL . '/assets/css/frontend/select2.min.css',
		);
		return apply_filters( 'mvl_forms_editor_styles', $styles );
	}

	public function get_back_link(): string {
		return admin_url();
	}

	public function get_link(): string {
		return apply_filters( 'mvl_forms_editor_link', home_url( $this->get_endpoint() ) );
	}

	public function get_menus(): array {
		if ( empty( $this->menus ) ) {
			$items = array();

			foreach ( Config::of( 'forms' ) as $form_slug => $form_config ) {
				$items[ $form_slug ] = array(
					'name'  => $form_config->name(),
					'icon'  => 'motors-icons-mvl-settings',
					'pages' => array( $form_slug => $form_config ),
				);
			}

			$menus = array(
				'main' => array(
					'name'  => '',
					'items' => $items,
				),
			);

			foreach ( $menus as $slug => $menu ) {
				$menu['slug']         = $slug;
				$this->menus[ $slug ] = new Menu( $menu );
			}

			$this->set_first_page_flag();
		}

		return apply_filters( 'mvl_forms_editor_menus', $this->menus );
	}

	protected function set_first_page_flag(): void {
		$first_menu = reset( $this->menus );
		if ( ! $first_menu ) {
			return;
		}
		$items = $first_menu->get_items();
		$first_item = reset( $items );
		if ( ! $first_item ) {
			return;
		}
		$pages = $first_item->get_pages();
		$first_page = reset( $pages );
		if ( $first_page ) {
			$first_page->is_first_page = true;
		}
	}

	public function get_menu_pages(): array {
		$pages = array();

		foreach ( $this->get_menus() as $menu ) {
			foreach ( $menu->get_items() as $item ) {
				if ( ! empty( $item->get_pages() ) ) {
					$pages = array_merge( $pages, $item->get_pages() );
				}
			}
		}

		return apply_filters( 'mvl_forms_editor_pages', $pages );
	}

	public function get_active_page(): ?MenuItemPage {
		$pages       = $this->get_menu_pages();
		$active_page = null;

		foreach ( $pages as $page ) {
			if ( $page->is_active() ) {
				$active_page = $page;
			}
		}

		return $active_page ? $active_page : $this->get_first_page();
	}

	public function get_first_page(): ?MenuItemPage {
		$pages = $this->get_menu_pages();
		return ! empty( $pages ) ? $pages[ array_key_first( $pages ) ] : null;
	}

	public function get_config(): array {
		$config = array();

		foreach ( $this->get_menu_pages() as $menu_item_page ) {
			$config_group = Config::instance_of( $menu_item_page->get_slug() );
			$data         = $config_group->data();
			$data['id']   = $menu_item_page->get_slug();

			foreach ( $data['fields'] as $field_id => $field ) {
				$data['fields'][ $field_id ]['value'] = $config_group->get_value( $field_id );
			}

			$data['items'] = $data['fields'];
			unset( $data['fields'] );

			$config[ $menu_item_page->get_slug() ] = $data;
		}

		return $config;
	}

	public function get_available_elements(): array {
		$element_types  = ElementType::instance()->get_types();
		$elements       = array();
		$excluded_types = array();

		foreach ( $element_types as $type => $class ) {
			if ( in_array( $type, $excluded_types, true ) ) {
				continue;
			}
			if ( method_exists( $class, 'is_available_in_editor' ) && ! $class::is_available_in_editor() ) {
				continue;
			}
			$elements[ $type ] = ElementType::instance()->get_type_info( $type );
		}

		return apply_filters( 'mvl_forms_editor_available_elements', $elements );
	}

	public function render_form_fields( string $form_slug ): void {
		$config_group = Config::instance_of( $form_slug );

		if ( ! $config_group ) {
			return;
		}

		$form_data = $config_group->data();
		$fields    = $form_data['fields'] ?? array();

		foreach ( $fields as $field_id => $field_config ) {
			if ( 'editable_zone' === $field_config['type'] ) {
				$this->render_editable_zone( $field_id, $field_config, $config_group );
			} else {
				$this->render_editor_field( $field_id, $field_config, $config_group );
			}
		}
	}

	protected function render_editor_field( string $field_id, array $field_config, $config_group ): void {
		$type          = $field_config['type'] ?? 'input';
		$saved_value   = $config_group->get_value( $field_id );
		$editable      = $field_config['editable'] ?? true;
		$value         = $saved_value;
		$saved_options = $field_config['options'] ?? array();
		$saved_steps   = $field_config['steps'] ?? array();

		if ( 'header' === $type && is_array( $saved_value ) && isset( $saved_value['value'] ) && isset( $saved_value['options'] ) ) {
			$value         = $saved_value['value'];
			$saved_options = array_merge( $field_config['options'] ?? array(), $saved_value['options'] );
		} elseif ( 'header' === $type && is_array( $saved_value ) ) {
			$value = is_string( $saved_value ) ? $saved_value : ( isset( $saved_value['value'] ) ? $saved_value['value'] : '' );
		} elseif ( 'steps_wizard' === $type ) {
			$form_slug     = $config_group->snake_case_class_name();
			$saved_values  = $config_group->get_values();
			$updated_steps = array();
			$step_index    = 0;

			foreach ( $saved_steps as $step_key => $step_data ) {
				$step_index++;
				$header_field_id      = $form_slug . '_step_' . $step_index . '_header';
				$description_field_id = $form_slug . '_step_' . $step_index . '_description';

				$header_value = $saved_values[ $header_field_id ] ?? null;
				if ( is_array( $header_value ) && isset( $header_value['value'] ) ) {
					$step_title = $header_value['value'];
				} elseif ( is_string( $header_value ) && ! empty( $header_value ) ) {
					$step_title = $header_value;
				} else {
					$step_title = $step_data['title'] ?? '';
				}

				$description_value = $saved_values[ $description_field_id ] ?? null;
				if ( is_array( $description_value ) && isset( $description_value['value'] ) ) {
					$step_description = $description_value['value'];
				} elseif ( is_string( $description_value ) && ! empty( $description_value ) ) {
					$step_description = $description_value;
				} else {
					$step_description = $step_data['description'] ?? '';
				}

				$updated_steps[ $step_key ] = array(
					'title'       => $step_title,
					'description' => $step_description,
				);
			}

			$saved_steps = $updated_steps;
			$value       = '';
		} else {
			$value = is_array( $saved_value ) ? '' : $saved_value;
		}

		$step_number = null;
		if ( preg_match( '/_step_(\d+)_(header|description)$/', $field_id, $matches ) ) {
			$step_number = (int) $matches[1];
		}

		$field_config_with_overrides = array_merge(
			$field_config,
			array(
				'type'        => $type,
				'editable'    => $editable,
				'options'     => $saved_options,
				'step_number' => $step_number,
				'steps'       => $saved_steps,
			)
		);

		$element_args = Element::prepare_element_args( $field_config_with_overrides, $field_id, $value );
		$element      = ElementType::instance()->create_element( $type, $element_args );

		if ( $element ) {
			if ( $editable ) {
				echo wp_kses_post( $element->get_editor_field_html() );
			} else {
				echo wp_kses_post( $element->get_form_field_html() );
			}
		}
	}

	protected function render_field( string $field_id, array $field_config, $config_group ): void {
		$type  = $field_config['type'] ?? 'input';
		$value = $config_group->get_value( $field_id );

		$element_args = array(
			'type'        => $type,
			'name'        => $field_id,
			'label'       => $field_config['label'] ?? $value,
			'value'       => $value,
			'placeholder' => $field_config['placeholder'] ?? '',
			'required'    => $field_config['required'] ?? false,
			'editable'    => $field_config['editable'] ?? true,
			'options'     => $field_config['options'] ?? array(),
			'validation'  => $field_config['validation'] ?? array(),
			'description' => $field_config['description'] ?? '',
			'width'       => $field_config['width'] ?? '1/1',
			'alignment'   => $field_config['alignment'] ?? 'start',
			'slug'        => $field_config['slug'] ?? '',
		);

		$element = ElementType::instance()->create_element( $type, $element_args );

		if ( $element ) {
			echo wp_kses_post( $element->get_form_field_html() );
		}
	}

	protected function render_editable_zone( string $zone_id, array $zone_config, $config_group ): void {
		$saved_values = $config_group->get_values();
		$zone_name    = $zone_config['zone_name'] ?? $zone_id;
		$fields       = $zone_config['fields'] ?? array();

		if ( isset( $saved_values[ $zone_id ] ) && is_array( $saved_values[ $zone_id ] ) ) {
			$saved_zone = $saved_values[ $zone_id ];
			if ( isset( $saved_zone['zone_name'] ) && ! empty( $saved_zone['zone_name'] ) ) {
				$zone_name = $saved_zone['zone_name'];
			}
			if ( isset( $saved_zone['fields'] ) && is_array( $saved_zone['fields'] ) ) {
				$fields = $saved_zone['fields'];
			}
		}
		?>
		<div class="editable-zone" data-zone-id="<?php echo esc_attr( $zone_id ); ?>" data-zone-name="<?php echo esc_attr( $zone_name ); ?>">
		<?php
		foreach ( $fields as $field ) {
			$this->render_dynamic_field( $field );
		}
		?>
		</div>
		<?php
	}

	protected function render_dynamic_field( array $field_config ): void {
		$type     = $field_config['type'] ?? 'input';
		$editable = $field_config['editable'] ?? true;

		$element_args = Element::prepare_element_args( $field_config, $field_config['id'] ?? '' );
		$element      = ElementType::instance()->create_element( $type, $element_args );

		if ( $element ) {
			if ( $editable ) {
				echo wp_kses_post( $element->get_editor_field_html() );
			} else {
				echo wp_kses_post( $element->get_form_field_html() );
			}
		}
	}

	public function render_frontend_form( string $form_slug ): void {
		$config_group = Config::instance_of( $form_slug );

		if ( ! $config_group ) {
			return;
		}

		$fields = $config_group->get_frontend_config();

		foreach ( $fields as $field_id => $field_config ) {
			$this->render_field( $field_id, $field_config, $config_group );
		}
	}

	public function get_form_html( string $form_slug, array $args = array() ): string {
		$config_group = Config::instance_of( $form_slug );

		if ( ! $config_group ) {
			return '';
		}

		if ( ! ( $config_group instanceof \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig ) ) {
			return '';
		}

		return $config_group->get_form_html( $args );
	}

	public function get_preview_html( string $form_slug, ?array $form_data = null ): string {
		$config_group = Config::instance_of( $form_slug );

		if ( ! $config_group ) {
			return '';
		}

		if ( ! ( $config_group instanceof \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig ) ) {
			return '';
		}

		if ( ! empty( $form_data ) && is_array( $form_data ) ) {
			$this->apply_form_data_to_config( $config_group, $form_data );
		}

		$form_data_config = $config_group->data();
		$saved_values     = $config_group->get_values();
		$fields           = $form_data_config['fields'] ?? array();

		$no_modal_forms = array( 'sign_up', 'contact_dealer', 'become_dealer', 'sell_your_car' );
		$no_modal       = in_array( $form_slug, $no_modal_forms, true );

		$template_data = array(
			'form_slug'    => $form_slug,
			'args'         => array( 'is_preview' => true ),
			'fields'       => $fields,
			'saved_values' => $saved_values,
		);

		$template_slug = str_replace( '_', '-', $form_slug );
		$template_path = 'addons/forms-editor/page/partials/forms/' . $template_slug;

		ob_start();
		?>
		<div class="mvl-forms-editor-preview-wrapper">
			<div class="mvl-form-preview-container <?php echo esc_attr( $form_slug ); ?> <?php echo $no_modal ? 'no-modal' : ''; ?>">
				<?php
				do_action( 'stm_listings_load_template', $template_path, $template_data );
				?>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	protected function apply_form_data_to_config( $config_group, array $form_data ): void {
		if ( isset( $form_data['zones'] ) && is_array( $form_data['zones'] ) ) {
			foreach ( $form_data['zones'] as $zone_data ) {
				if ( ! isset( $zone_data['zoneId'] ) || ! isset( $zone_data['fields'] ) ) {
					continue;
				}

				$zone_id = sanitize_text_field( $zone_data['zoneId'] );
				$fields  = array();

				foreach ( $zone_data['fields'] as $field_data ) {
					$field = array(
						'id'        => isset( $field_data['id'] ) ? sanitize_text_field( $field_data['id'] ) : '',
						'type'      => isset( $field_data['type'] ) ? sanitize_text_field( $field_data['type'] ) : 'input',
						'label'     => isset( $field_data['label'] ) ? sanitize_text_field( $field_data['label'] ) : '',
						'slug'      => isset( $field_data['slug'] ) ? sanitize_text_field( $field_data['slug'] ) : '',
						'width'     => isset( $field_data['width'] ) ? sanitize_text_field( $field_data['width'] ) : '1/1',
						'alignment' => isset( $field_data['alignment'] ) ? sanitize_text_field( $field_data['alignment'] ) : 'start',
						'editable'  => isset( $field_data['editable'] ) ? (bool) $field_data['editable'] : true,
					);

					if ( isset( $field_data['placeholder'] ) ) {
						$field['placeholder'] = sanitize_text_field( $field_data['placeholder'] );
					}

					if ( isset( $field_data['required'] ) ) {
						$field['required'] = (bool) $field_data['required'];
					}

					if ( isset( $field_data['description'] ) ) {
						$field['description'] = sanitize_text_field( $field_data['description'] );
					}

					if ( isset( $field_data['value'] ) ) {
						$field['value'] = sanitize_text_field( $field_data['value'] );
					}

					if ( isset( $field_data['options'] ) ) {
						if ( in_array( $field['type'], array( 'dropdown', 'radio', 'checkbox' ), true ) ) {
							$field['options'] = is_array( $field_data['options'] ) ? $field_data['options'] : array();
						} elseif ( 'header' === $field['type'] ) {
							if ( isset( $field_data['options'] ) && is_array( $field_data['options'] ) ) {
								$field['options'] = array();
								foreach ( $field_data['options'] as $option_key => $option_value ) {
									if ( 'icon' === $option_key ) {
										$field['options']['icon'] = sanitize_text_field( $option_value );
									} elseif ( 'icon-btn' === $option_key && is_array( $option_value ) ) {
										$field['options']['icon-btn'] = array();
										if ( isset( $option_value['show'] ) ) {
											$field['options']['icon-btn']['show'] = (bool) $option_value['show'];
										}
										if ( isset( $option_value['text'] ) ) {
											$field['options']['icon-btn']['text'] = sanitize_text_field( $option_value['text'] );
										}
										if ( isset( $option_value['icon'] ) ) {
											$field['options']['icon-btn']['icon'] = sanitize_text_field( $option_value['icon'] );
										}
									} else {
										if ( is_array( $option_value ) ) {
											$field['options'][ $option_key ] = array_map( 'sanitize_text_field', $option_value );
										} else {
											$field['options'][ $option_key ] = sanitize_text_field( $option_value );
										}
									}
								}
							}
						}
					}

					if ( isset( $field_data['settings'] ) && is_array( $field_data['settings'] ) ) {
						$sanitized_settings = array();
						foreach ( $field_data['settings'] as $setting_key => $setting_value ) {
							$setting_key = sanitize_key( $setting_key );

							if ( is_array( $setting_value ) ) {
								$sanitized_settings[ $setting_key ] = array_map( 'sanitize_text_field', $setting_value );
							} elseif ( is_bool( $setting_value ) ) {
								$sanitized_settings[ $setting_key ] = (bool) $setting_value;
							} elseif ( is_numeric( $setting_value ) ) {
								$sanitized_settings[ $setting_key ] = is_float( $setting_value ) ? floatval( $setting_value ) : intval( $setting_value );
							} else {
								if ( 'html_code' === $setting_key ) {
									$sanitized_settings[ $setting_key ] = wp_kses_post( $setting_value );
								} else {
									$sanitized_settings[ $setting_key ] = sanitize_text_field( $setting_value );
								}
							}
						}
						$field['settings'] = $sanitized_settings;
					}

					if ( isset( $field_data['config'] ) && is_array( $field_data['config'] ) ) {
						$field = array_merge( $field, $field_data['config'] );
					}

					$fields[] = $field;
				}

				$config_group->update_editable_zone_temp( $zone_id, $fields );
			}
		}

		if ( isset( $form_data['systemFields'] ) && is_array( $form_data['systemFields'] ) ) {
			foreach ( $form_data['systemFields'] as $field_key => $field_value ) {
				$field_key = sanitize_text_field( $field_key );

				if ( isset( $field_value['steps'] ) && is_array( $field_value['steps'] ) ) {
					$sanitized_steps = array();
					foreach ( $field_value['steps'] as $step_key => $step_data ) {
						$step_key    = sanitize_key( $step_key );
						$title       = isset( $step_data['title'] ) ? sanitize_text_field( $step_data['title'] ) : '';
						$description = isset( $step_data['description'] ) ? sanitize_text_field( $step_data['description'] ) : '';

						$sanitized_steps[ $step_key ] = array(
							'title'       => $title,
							'description' => $description,
						);
					}
					$config_group->update_temp( $field_key, array( 'steps' => $sanitized_steps ) );
				} else {
					if ( is_array( $field_value ) && isset( $field_value['value'] ) && isset( $field_value['options'] ) ) {
						$field_data_array = array(
							'value' => sanitize_text_field( $field_value['value'] ),
						);
						if ( isset( $field_value['options'] ) && is_array( $field_value['options'] ) ) {
							$field_data_array['options'] = array();
							foreach ( $field_value['options'] as $option_key => $option_value ) {
								if ( 'icon' === $option_key ) {
									$field_data_array['options']['icon'] = sanitize_text_field( $option_value );
								} elseif ( 'icon-btn' === $option_key && is_array( $option_value ) ) {
									$field_data_array['options']['icon-btn'] = array();
									if ( isset( $option_value['show'] ) ) {
										$field_data_array['options']['icon-btn']['show'] = (bool) $option_value['show'];
									}
									if ( isset( $option_value['text'] ) ) {
										$field_data_array['options']['icon-btn']['text'] = sanitize_text_field( $option_value['text'] );
									}
									if ( isset( $option_value['icon'] ) ) {
										$field_data_array['options']['icon-btn']['icon'] = sanitize_text_field( $option_value['icon'] );
									}
								} else {
									if ( is_array( $option_value ) ) {
										$field_data_array['options'][ $option_key ] = array_map( 'sanitize_text_field', $option_value );
									} else {
										$field_data_array['options'][ $option_key ] = sanitize_text_field( $option_value );
									}
								}
							}
						}

						$config_group->update_temp( $field_key, $field_data_array );
					} else {
						$form_data_config = $config_group->data();
						$field_type       = $form_data_config['fields'][ $field_key ]['type'] ?? '';

						if ( 'description' === $field_type ) {
							$field_value = is_array( $field_value ) ? $field_value : sanitize_textarea_field( $field_value );
						} else {
							$field_value = is_array( $field_value ) ? $field_value : sanitize_text_field( $field_value );
						}
						$config_group->update_temp( $field_key, $field_value );
					}
				}
			}
		}
	}
}
