<?php

namespace MotorsVehiclesListing\Pro\Addons\FormsEditor;

use MotorsVehiclesListing\Libs\Traits\ProtectedHooks;
use MotorsVehiclesListing\Libs\Traits\Instance;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers\AjaxResponse;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers\FieldValidator;

class Ajax {
	use Instance;
	use ProtectedHooks;
	use AjaxResponse;

	protected function __construct() {
		$this->add_action( 'wp_ajax_mvl_forms_editor_get_field_template' );
		$this->add_action( 'wp_ajax_mvl_forms_editor_get_edit_modal' );
		$this->add_action( 'wp_ajax_mvl_forms_editor_get_field_schema' );
		$this->add_action( 'wp_ajax_mvl_forms_editor_save' );
		$this->add_action( 'wp_ajax_mvl_forms_editor_reset' );
		$this->add_action( 'wp_ajax_mvl_forms_editor_get_preview' );
		$this->add_action( 'wp_ajax_mvl_forms_editor_submit' );
		$this->add_action( 'wp_ajax_nopriv_mvl_forms_editor_submit' );
		$this->add_action( 'wp_ajax_mvl-test-drive-form' );
		$this->add_action( 'wp_ajax_nopriv_mvl-test-drive-form' );
		$this->add_action( 'wp_ajax_mvl-offer-price-form' );
		$this->add_action( 'wp_ajax_nopriv_mvl-offer-price-form' );
		$this->add_action( 'wp_ajax_mvl-request-car-price-form' );
		$this->add_action( 'wp_ajax_nopriv_mvl-request-car-price-form' );
		$this->add_action( 'wp_ajax_mvl-contact-dealer-form' );
		$this->add_action( 'wp_ajax_nopriv_mvl-contact-dealer-form' );
		$this->add_action( 'wp_ajax_mvl-trade-in-form' );
		$this->add_action( 'wp_ajax_nopriv_mvl-trade-in-form' );
		$this->add_action( 'wp_ajax_mvl-sell-your-car-form' );
		$this->add_action( 'wp_ajax_nopriv_mvl-sell-your-car-form' );
		$this->add_action( 'wp_ajax_mvl_forms_editor_get_taxonomy_terms' );
	}

	protected function wp_ajax_mvl_forms_editor_get_field_template(): void {
		if ( ! Page::instance()->is_user_has_access() ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Access denied', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'mvl_forms_editor_nonce' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Security check failed', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		$field_type = isset( $_POST['field_type'] ) ? sanitize_text_field( wp_unslash( $_POST['field_type'] ) ) : '';

		if ( empty( $field_type ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Field type is required', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		$field_name = isset( $_POST['field_name'] ) ? sanitize_text_field( wp_unslash( $_POST['field_name'] ) ) : '';
		$field_icon = isset( $_POST['field_icon'] ) ? sanitize_text_field( wp_unslash( $_POST['field_icon'] ) ) : '';
		$width      = isset( $_POST['width'] ) ? sanitize_text_field( wp_unslash( $_POST['width'] ) ) : '1/1';
		$alignment  = isset( $_POST['alignment'] ) ? sanitize_text_field( wp_unslash( $_POST['alignment'] ) ) : 'start';
		$slug       = isset( $_POST['slug'] ) ? sanitize_text_field( wp_unslash( $_POST['slug'] ) ) : '';

		$template_vars = array(
			'field_type' => $field_type,
			'field_name' => $field_name,
			'field_icon' => $field_icon,
			'width'      => $width,
			'alignment'  => $alignment,
			'slug'       => $slug,
			'deleteable' => true,
		);

		$template_name = ( 'button' === $field_type ) ? 'addons/forms-editor/page/partials/elements/button' : 'addons/forms-editor/page/partials/elements/field';

		ob_start();
		do_action( 'stm_listings_load_template', $template_name, $template_vars );
		$template = ob_get_clean();

		wp_send_json_success(
			array(
				'template'   => $template,
				'field_type' => $field_type,
				'field_name' => $field_name,
				'field_icon' => $field_icon,
				'width'      => $width,
				'alignment'  => $alignment,
				'slug'       => $slug,
			)
		);
	}

	protected function wp_ajax_mvl_forms_editor_get_edit_modal(): void {
		if ( ! Page::instance()->is_user_has_access() ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Access denied', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'mvl_forms_editor_nonce' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Security check failed', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		ob_start();
		do_action( 'stm_listings_load_template', 'addons/forms-editor/page/partials/modals/edit-modal' );
		$template = ob_get_clean();

		wp_send_json_success(
			array(
				'template' => $template,
			)
		);
	}

	protected function wp_ajax_mvl_forms_editor_get_field_schema(): void {
		if ( ! Page::instance()->is_user_has_access() ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Access denied', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'mvl_forms_editor_nonce' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Security check failed', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		$field_type = isset( $_POST['field_type'] ) ? sanitize_text_field( wp_unslash( $_POST['field_type'] ) ) : 'input';

		$schema = \MotorsVehiclesListing\Pro\Addons\FormsEditor\FieldTypeSchema::get_schema( $field_type );

		wp_send_json_success(
			array(
				'schema'     => $schema,
				'field_type' => $field_type,
			)
		);
	}

	protected function wp_ajax_mvl_forms_editor_edit_field(): void {
	}

	protected function wp_ajax_mvl_forms_editor_save(): void {
		if ( ! Page::instance()->is_user_has_access() ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Access denied', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'mvl_forms_editor_nonce' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Security check failed', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		$page_id = isset( $_POST['page_id'] ) ? sanitize_text_field( wp_unslash( $_POST['page_id'] ) ) : '';

		if ( empty( $page_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Page ID is required', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		$form_data_json = isset( $_POST['form_data'] ) ? wp_unslash( $_POST['form_data'] ) : '';

		if ( empty( $form_data_json ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Form data is required', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		$form_data = FieldValidator::sanitize_json( $form_data_json );

		if ( null === $form_data ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid form data format', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		try {
			$config_group = \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config::instance_of( $page_id );

			if ( ! $config_group ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Config group not found', 'motors-car-dealership-classified-listings-pro' ) ) );
			}

			if ( isset( $form_data['zones'] ) && is_array( $form_data['zones'] ) ) {
				foreach ( $form_data['zones'] as $zone_data ) {
					if ( ! isset( $zone_data['zoneId'] ) || ! isset( $zone_data['fields'] ) ) {
						continue;
					}

					$zone_id = sanitize_text_field( $zone_data['zoneId'] );
					$fields  = array();

					$default_config = $config_group->data();
					$default_fields = $default_config['fields'] ?? array();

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

						$field_id = $field['id'];

						$default_field_config = null;
						foreach ( $default_fields as $default_field_id => $default_field ) {
							if ( isset( $default_field['type'] ) && 'editable_zone' === $default_field['type'] ) {
								if ( isset( $default_field['fields'] ) && is_array( $default_field['fields'] ) ) {
									foreach ( $default_field['fields'] as $zone_field_id => $zone_field ) {
										if ( isset( $zone_field['id'] ) && $zone_field['id'] === $field_id ) {
											$default_field_config = $zone_field;
											break 2;
										}
									}
								}
							} elseif ( isset( $default_field['id'] ) && $default_field['id'] === $field_id ) {
								$default_field_config = $default_field;
								break;
							}
						}

						if ( isset( $field_data['deleteable'] ) ) {
							$field['deleteable'] = (bool) $field_data['deleteable'];
						} elseif ( isset( $field_data['config']['deleteable'] ) ) {
							$field['deleteable'] = (bool) $field_data['config']['deleteable'];
						} elseif ( $default_field_config && isset( $default_field_config['deleteable'] ) ) {
							$field['deleteable'] = (bool) $default_field_config['deleteable'];
						}

						if ( ! empty( $field['label'] ) ) {
							do_action( 'wpml_register_single_string', 'motors-car-dealership-classified-listings-pro', 'Forms Editor: ' . $field_id . ' - Label', $field['label'] );
						}

						if ( isset( $field_data['placeholder'] ) ) {
							$field['placeholder'] = sanitize_text_field( $field_data['placeholder'] );
							if ( ! empty( $field['placeholder'] ) ) {
								do_action( 'wpml_register_single_string', 'motors-car-dealership-classified-listings-pro', 'Forms Editor: ' . $field_id . ' - Placeholder', $field['placeholder'] );
							}
						}

						if ( isset( $field_data['required'] ) ) {
							$field['required'] = (bool) $field_data['required'];
						}

						if ( isset( $field_data['description'] ) ) {
							$field['description'] = sanitize_text_field( $field_data['description'] );
							if ( ! empty( $field['description'] ) ) {
								do_action( 'wpml_register_single_string', 'motors-car-dealership-classified-listings-pro', 'Forms Editor: ' . $field_id . ' - Description', $field['description'] );
							}
						}

						if ( isset( $field_data['value'] ) ) {
							$field['value'] = sanitize_text_field( $field_data['value'] );
							if ( ! empty( $field['value'] ) ) {
								do_action( 'wpml_register_single_string', 'motors-car-dealership-classified-listings-pro', 'Forms Editor: ' . $field_id . ' - Value', $field['value'] );
							}
						}

						if ( isset( $field_data['options'] ) ) {
							if ( in_array( $field['type'], array( 'dropdown', 'radio', 'checkbox' ), true ) ) {
								$field['options'] = is_array( $field_data['options'] ) ? array_map( 'sanitize_text_field', $field_data['options'] ) : array();
								foreach ( $field['options'] as $option_key => $option_value ) {
									if ( ! empty( $option_value ) ) {
										do_action( 'wpml_register_single_string', 'motors-car-dealership-classified-listings-pro', 'Forms Editor: ' . $field_id . ' - Option: ' . $option_key, $option_value );
									}
								}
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
								} else {
									if ( isset( $field_data['config']['options'] ) && is_array( $field_data['config']['options'] ) ) {
										$field['options'] = $field_data['config']['options'];
									} else {
										$field['options'] = array();
									}
								}
							}
						}

						$raw_settings = array();
						if ( isset( $field_data['settings'] ) && is_array( $field_data['settings'] ) ) {
							$raw_settings = $field_data['settings'];
						} elseif ( isset( $field_data['config']['settings'] ) && is_array( $field_data['config']['settings'] ) ) {
							$raw_settings = $field_data['config']['settings'];
						}

						if ( ! empty( $raw_settings ) ) {
							$sanitized_settings = array();
							foreach ( $raw_settings as $setting_key => $setting_value ) {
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

						// Merge config but preserve sanitized settings.
						if ( isset( $field_data['config'] ) && is_array( $field_data['config'] ) ) {
							$config_to_merge = $field_data['config'];
							// Remove settings from config to prevent overwriting sanitized settings.
							unset( $config_to_merge['settings'] );
							$field = array_merge( $field, $config_to_merge );
						}

						if ( $default_field_config ) {
							if ( ! isset( $field['deleteable'] ) && isset( $default_field_config['deleteable'] ) ) {
								$field['deleteable'] = (bool) $default_field_config['deleteable'];
							}

							if ( ! isset( $field['hide_parametrs'] ) && isset( $default_field_config['hide_parametrs'] ) ) {
								$field['hide_parametrs'] = $default_field_config['hide_parametrs'];
							}
						}

						$fields[] = $field;
					}

					$config_group->update_editable_zone( $zone_id, $fields );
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

							if ( ! empty( $title ) ) {
								do_action( 'wpml_register_single_string', 'motors-car-dealership-classified-listings-pro', 'Forms Editor: ' . $field_key . ' - Step ' . $step_key . ' Title', $title );
							}
							if ( ! empty( $description ) ) {
								do_action( 'wpml_register_single_string', 'motors-car-dealership-classified-listings-pro', 'Forms Editor: ' . $field_key . ' - Step ' . $step_key . ' Description', $description );
							}
						}
						$config_group->update( $field_key, array( 'steps' => $sanitized_steps ) );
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

							if ( ! empty( $field_data_array['value'] ) ) {
								do_action( 'wpml_register_single_string', 'motors-car-dealership-classified-listings-pro', 'Forms Editor: ' . $field_key, $field_data_array['value'] );
							}

							$config_group->update( $field_key, $field_data_array );
						} else {
							$form_data_config = $config_group->data();
							$field_type       = $form_data_config['fields'][ $field_key ]['type'] ?? '';

							if ( 'description' === $field_type ) {
								$field_value = is_array( $field_value ) ? $field_value : sanitize_textarea_field( $field_value );
							} else {
								$field_value = is_array( $field_value ) ? $field_value : sanitize_text_field( $field_value );
							}

							if ( is_string( $field_value ) ) {
								if ( 'description' === $field_type ) {
									if ( ! empty( $field_value ) ) {
										do_action( 'wpml_register_single_string', 'motors-car-dealership-classified-listings-pro', 'Forms Editor: ' . $field_key, $field_value );
									}
								} elseif ( ! empty( $field_value ) ) {
									do_action( 'wpml_register_single_string', 'motors-car-dealership-classified-listings-pro', 'Forms Editor: ' . $field_key, $field_value );
								}
							}

							$config_group->update( $field_key, $field_value );
						}
					}
				}
			}

			wp_send_json_success(
				array(
					'message' => esc_html__( 'Form saved successfully', 'motors-car-dealership-classified-listings-pro' ),
				)
			);

		} catch ( \Exception $e ) {
			wp_send_json_error(
				array(
					'message' => esc_html__( 'Error saving form: ', 'motors-car-dealership-classified-listings-pro' ) . $e->getMessage(),
				)
			);
		}
	}

	protected function wp_ajax_mvl_forms_editor_reset(): void {
		if ( ! Page::instance()->is_user_has_access() ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Access denied', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'mvl_forms_editor_nonce' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Security check failed', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		$page_id = isset( $_POST['page_id'] ) ? sanitize_text_field( wp_unslash( $_POST['page_id'] ) ) : '';

		if ( empty( $page_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Page ID is required', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		try {
			$config_group = \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config::instance_of( $page_id );

			if ( ! $config_group ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Config group not found', 'motors-car-dealership-classified-listings-pro' ) ) );
			}

			$config_group->reset();

			wp_send_json_success(
				array(
					'message' => esc_html__( 'Form reset successfully', 'motors-car-dealership-classified-listings-pro' ),
					'values'  => $config_group->get_values(),
				)
			);

		} catch ( \Exception $e ) {
			wp_send_json_error(
				array(
					'message' => esc_html__( 'Error resetting form: ', 'motors-car-dealership-classified-listings-pro' ) . $e->getMessage(),
				)
			);
		}
	}

	protected function wp_ajax_mvl_forms_editor_get_preview(): void {
		if ( ! Page::instance()->is_user_has_access() ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Access denied', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'mvl_forms_editor_nonce' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Security check failed', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		$form_slug = isset( $_POST['form_slug'] ) ? sanitize_text_field( wp_unslash( $_POST['form_slug'] ) ) : '';

		if ( empty( $form_slug ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Form slug is required', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		$form_data_json = isset( $_POST['form_data'] ) ? wp_unslash( $_POST['form_data'] ) : '';
		$form_data      = null;

		if ( ! empty( $form_data_json ) ) {
			$form_data = json_decode( $form_data_json, true );
			if ( ! is_array( $form_data ) ) {
				$form_data = null;
			}
		}

		try {
			$preview_html = Page::instance()->get_preview_html( $form_slug, $form_data );

			if ( empty( $preview_html ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Failed to generate preview', 'motors-car-dealership-classified-listings-pro' ) ) );
			}

			header( 'Content-Type: text/html; charset=utf-8' );
			echo $preview_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			wp_die();
		} catch ( \Exception $e ) {
			wp_send_json_error(
				array(
					'message' => esc_html__( 'Error generating preview: ', 'motors-car-dealership-classified-listings-pro' ) . $e->getMessage(),
				)
			);
		}
	}

	protected function wp_ajax_mvl_forms_editor_submit(): void {
		try {
			if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'mvl_forms_submit' ) ) {
				wp_send_json_error(
					array(
						'message' => esc_html__( 'Security check failed. Please refresh the page and try again.', 'motors-car-dealership-classified-listings-pro' ),
					)
				);
			}

			if ( ! $this->check_rate_limit( 'form_submit' ) ) {
				wp_send_json_error(
					array(
						'message' => esc_html__( 'Too many requests. Please wait a moment and try again.', 'motors-car-dealership-classified-listings-pro' ),
					)
				);
			}

			$form_slug_raw = isset( $_POST['form_slug'] ) ? wp_unslash( $_POST['form_slug'] ) : '';
			$form_slug     = FieldValidator::sanitize_form_slug( $form_slug_raw );

			if ( empty( $form_slug ) || ! FieldValidator::is_valid_form_slug( $form_slug ) ) {
				wp_send_json_error(
					array(
						'message' => esc_html__( 'Form slug is required', 'motors-car-dealership-classified-listings-pro' ),
					)
				);
			}

			$config_group = Config::instance_of( $form_slug );

			if ( ! $config_group ) {
				wp_send_json_error(
					array(
						'message' => esc_html__( 'Form config not found', 'motors-car-dealership-classified-listings-pro' ),
					)
				);
			}

			$fields_raw = $_POST['fields'] ?? array();

			if ( is_string( $fields_raw ) ) {
				$fields = FieldValidator::sanitize_json( $fields_raw );
				if ( null === $fields ) {
					wp_send_json_error(
						array(
							'message' => esc_html__( 'Invalid form data format', 'motors-car-dealership-classified-listings-pro' ),
						)
					);
				}
			} elseif ( is_array( $fields_raw ) ) {
				$fields = $fields_raw;
			} else {
				$fields = array();
			}

			$smart_tags_args              = $config_group->handle_submission( $fields );
			$smart_tags_args['form_slug'] = $form_slug;

			$email_config_id = apply_filters( 'mvl_forms_editor_email_config', $form_slug, $config_group );

			$recipient = apply_filters( 'mvl_forms_editor_email_recipient', get_option( 'admin_email' ), $form_slug, $smart_tags_args, $config_group );

			do_action(
				'mvl_send_email',
				array(
					'config'          => $email_config_id,
					'smart_tags_args' => $smart_tags_args,
					'to'              => $recipient,
				)
			);

			wp_send_json_success(
				array(
					'message' => esc_html__( 'Form submitted successfully', 'motors-car-dealership-classified-listings-pro' ),
				)
			);
		} catch ( \InvalidArgumentException $e ) {
			wp_send_json_error(
				array(
					'message' => $e->getMessage(),
				)
			);
		} catch ( \Exception $e ) {
			wp_send_json_error(
				array(
					'message' => esc_html__( 'Submission failed', 'motors-car-dealership-classified-listings-pro' ),
				)
			);
		}
	}

	protected function wp_ajax_mvl_test_drive_form(): void {
		$config = Config::instance_of( 'test_drive' );

		if ( ! $config || ! method_exists( $config, 'wp_ajax_mvl_test_drive_form' ) ) {
			wp_send_json_error(
				array(
					'message' => esc_html__( 'Form handler not found', 'motors-car-dealership-classified-listings-pro' ),
				)
			);
		}

		/** @var \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\TestDrive $config */
		$config->wp_ajax_mvl_test_drive_form();
	}

	protected function wp_ajax_nopriv_mvl_test_drive_form(): void {
		$this->wp_ajax_mvl_test_drive_form();
	}

	protected function wp_ajax_mvl_offer_price_form(): void {
		$config = Config::instance_of( 'offer_price' );

		if ( ! $config || ! method_exists( $config, 'wp_ajax_mvl_offer_price_form' ) ) {
			wp_send_json_error(
				array(
					'message' => esc_html__( 'Form handler not found', 'motors-car-dealership-classified-listings-pro' ),
				)
			);
		}

		/** @var \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\OfferPrice $config */
		$config->wp_ajax_mvl_offer_price_form();
	}

	protected function wp_ajax_nopriv_mvl_offer_price_form(): void {
		$this->wp_ajax_mvl_offer_price_form();
	}

	protected function wp_ajax_mvl_request_car_price_form(): void {
		$config = Config::instance_of( 'request_car_price' );

		if ( ! $config || ! method_exists( $config, 'wp_ajax_mvl_request_car_price_form' ) ) {
			wp_send_json_error(
				array(
					'message' => esc_html__( 'Form handler not found', 'motors-car-dealership-classified-listings-pro' ),
				)
			);
		}

		/** @var \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\RequestCarPrice $config */
		$config->wp_ajax_mvl_request_car_price_form();
	}

	protected function wp_ajax_nopriv_mvl_request_car_price_form(): void {
		$this->wp_ajax_mvl_request_car_price_form();
	}

	protected function wp_ajax_mvl_contact_dealer_form(): void {
		$config = Config::instance_of( 'contact_dealer' );

		if ( ! $config || ! method_exists( $config, 'wp_ajax_mvl_contact_dealer_form' ) ) {
			wp_send_json_error(
				array(
					'message' => esc_html__( 'Form handler not found', 'motors-car-dealership-classified-listings-pro' ),
				)
			);
		}

		/** @var \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\ContactDealer $config */
		$config->wp_ajax_mvl_contact_dealer_form();
	}

	protected function wp_ajax_nopriv_mvl_contact_dealer_form(): void {
		$this->wp_ajax_mvl_contact_dealer_form();
	}

	protected function wp_ajax_mvl_trade_in_form(): void {
		$config = Config::instance_of( 'trade_in' );

		if ( ! $config || ! method_exists( $config, 'wp_ajax_mvl_trade_in_form' ) ) {
			wp_send_json_error(
				array(
					'message' => esc_html__( 'Form handler not found', 'motors-car-dealership-classified-listings-pro' ),
				)
			);
		}

		/** @var \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\TradeIn $config */
		$config->wp_ajax_mvl_trade_in_form();
	}

	protected function wp_ajax_nopriv_mvl_trade_in_form(): void {
		$this->wp_ajax_mvl_trade_in_form();
	}

	protected function wp_ajax_mvl_sell_your_car_form(): void {
		$config = Config::instance_of( 'sell_your_car' );

		if ( ! $config || ! method_exists( $config, 'wp_ajax_mvl_sell_your_car_form' ) ) {
			wp_send_json_error(
				array(
					'message' => esc_html__( 'Form handler not found', 'motors-car-dealership-classified-listings-pro' ),
				)
			);
		}

		/** @var \MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\SellYourCar $config */
		$config->wp_ajax_mvl_sell_your_car_form();
	}

	protected function wp_ajax_nopriv_mvl_sell_your_car_form(): void {
		$this->wp_ajax_mvl_sell_your_car_form();
	}

	protected function check_rate_limit( string $action, int $limit = 5, int $period = 60 ): bool {
		$ip            = $this->get_client_ip();
		$transient_key = 'mvl_rate_limit_' . $action . '_' . md5( $ip );
		$current       = get_transient( $transient_key );

		if ( false === $current ) {
			set_transient( $transient_key, 1, $period );
			return true;
		}

		if ( $current >= $limit ) {
			return false;
		}

		set_transient( $transient_key, $current + 1, $period );
		return true;
	}

	protected function get_client_ip(): string {
		$ip_keys = array(
			'HTTP_CF_CONNECTING_IP',
			'HTTP_X_REAL_IP',
			'HTTP_X_FORWARDED_FOR',
			'REMOTE_ADDR',
		);

		foreach ( $ip_keys as $key ) {
			if ( ! empty( $_SERVER[ $key ] ) ) {
				$ip = sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) );
				if ( false !== strpos( $ip, ',' ) ) {
					$ip = trim( explode( ',', $ip )[0] );
				}
				return $ip;
			}
		}

		return 'unknown';
	}

	protected function wp_ajax_mvl_forms_editor_get_taxonomy_terms(): void {
		if ( ! Page::instance()->is_user_has_access() ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Access denied', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'mvl_forms_editor_nonce' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Security check failed', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		$taxonomy = isset( $_POST['taxonomy'] ) ? sanitize_text_field( wp_unslash( $_POST['taxonomy'] ) ) : '';

		if ( empty( $taxonomy ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Taxonomy is required', 'motors-car-dealership-classified-listings-pro' ) ) );
		}

		$args = array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
			'orderby'    => 'name',
			'order'      => 'ASC',
		);

		$terms = get_terms( $args );

		if ( is_wp_error( $terms ) ) {
			wp_send_json_error( array( 'message' => $terms->get_error_message() ) );
		}

		$formatted_terms = array();
		foreach ( $terms as $term ) {
			$formatted_terms[ $term->slug ] = $term->name;
		}

		wp_send_json_success(
			array(
				'terms' => $formatted_terms,
			)
		);
	}
}
