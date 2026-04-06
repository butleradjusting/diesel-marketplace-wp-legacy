<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class FileUpload extends BaseElementType {

	public static function get_type_name(): string {
		return esc_html__( 'File Upload', 'motors-car-dealership-classified-listings-pro' );
	}

	public static function get_icon(): string {
		return 'motors-icons-upload';
	}

	protected function render_field_html(): string {
		$required = $this->is_required() ? ' required' : '';
		$template = $this->get_template();
		if ( ! empty( $template ) ) {
			ob_start();
			do_action(
				'stm_listings_load_template',
				$template,
				array(
					'field_label'       => $this->get_label(),
					'field_name'        => $this->get_title(),
					'field_type'        => $this->get_type(),
					'field_width'       => $this->get_width(),
					'field_icon'        => $this->get_icon(),
					'field_placeholder' => $this->get_placeholder(),
					'separator_bottom'  => $this->get_separator_bottom(),
					'separator_top'     => $this->get_separator_top(),
				)
			);
			return ob_get_clean();
		} else {
			return sprintf(
				'<input type="file" name="%s" id="%s" class="form-control"%s>',
				esc_attr( $this->get_name() ),
				esc_attr( $this->get_name() ),
				$required
			);
		}
	}

	public function render_form_field_html(): string {
		$width       = $this->get_width();
		$width_class = apply_filters( 'mvl_forms_editor_width_class', $width );
		$description = $this->get_description();
		$field_name  = $this->get_field_name();
		$field_id    = $field_name;

		$max_size        = $this->get_setting( 'max_size' );
		$accepted_types  = $this->get_setting( 'accepted_types' );
		$allow_multiple  = $this->get_setting( 'allow_multiple' );
		$max_files_count = $this->get_setting( 'max_files_count' );

		$allow_multiple = ! empty( $allow_multiple );

		$sanitized_types = array();
		if ( ! empty( $accepted_types ) ) {
			$types = is_array( $accepted_types ) ? $accepted_types : array( $accepted_types );
			foreach ( $types as $type ) {
				$type = sanitize_text_field( $type );
				if ( ! empty( $type ) ) {
					$sanitized_types[] = $type;
				}
			}
		}

		$types_map = array(
			'image'    => array(
				'accept'     => 'image/*',
				'extensions' => esc_html__( 'JPG, PNG, GIF', 'motors-car-dealership-classified-listings-pro' ),
				'labels'     => array(
					'singular'        => esc_html__( 'image', 'motors-car-dealership-classified-listings-pro' ),
					'plural'          => esc_html__( 'images', 'motors-car-dealership-classified-listings-pro' ),
					'button_single'   => esc_html__( 'Select Image', 'motors-car-dealership-classified-listings-pro' ),
					'button_multiple' => esc_html__( 'Select Images', 'motors-car-dealership-classified-listings-pro' ),
				),
			),
			'video'    => array(
				'accept'     => 'video/*',
				'extensions' => esc_html__( 'MP4, AVI, MOV', 'motors-car-dealership-classified-listings-pro' ),
				'labels'     => array(
					'singular'        => esc_html__( 'video', 'motors-car-dealership-classified-listings-pro' ),
					'plural'          => esc_html__( 'videos', 'motors-car-dealership-classified-listings-pro' ),
					'button_single'   => esc_html__( 'Select Video', 'motors-car-dealership-classified-listings-pro' ),
					'button_multiple' => esc_html__( 'Select Videos', 'motors-car-dealership-classified-listings-pro' ),
				),
			),
			'document' => array(
				'accept'     => '.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt',
				'extensions' => esc_html__( 'PDF, DOC, XLS', 'motors-car-dealership-classified-listings-pro' ),
				'labels'     => array(
					'singular'        => esc_html__( 'document', 'motors-car-dealership-classified-listings-pro' ),
					'plural'          => esc_html__( 'documents', 'motors-car-dealership-classified-listings-pro' ),
					'button_single'   => esc_html__( 'Select Document', 'motors-car-dealership-classified-listings-pro' ),
					'button_multiple' => esc_html__( 'Select Documents', 'motors-car-dealership-classified-listings-pro' ),
				),
			),
		);

		$accept_rules   = array();
		$display_labels = array();

		foreach ( $sanitized_types as $type ) {
			if ( isset( $types_map[ $type ] ) ) {
				$config = $types_map[ $type ];
				if ( ! empty( $config['accept'] ) ) {
					$accept_rules[] = $config['accept'];
				}
				if ( ! empty( $config['extensions'] ) ) {
					$display_labels[] = $config['extensions'];
				}
			} elseif ( ! empty( $type ) ) {
				if ( strpos( $type, '/' ) !== false ) {
					$accept_rules[]   = $type;
					$display_labels[] = strtoupper( $type );
				} else {
					$extension        = '.' . ltrim( $type, '.' );
					$accept_rules[]   = $extension;
					$display_labels[] = strtoupper( ltrim( $type, '.' ) );
				}
			}
		}

		$accept_rules         = array_unique( array_filter( $accept_rules ) );
		$display_labels       = array_unique( array_filter( $display_labels ) );
		$accept_rules_string  = implode( ',', $accept_rules );
		$accepted_labels_text = implode( ', ', $display_labels );

		$primary_type    = ! empty( $sanitized_types ) ? reset( $sanitized_types ) : '';
		$labels_defaults = array(
			'singular'        => esc_html__( 'file', 'motors-car-dealership-classified-listings-pro' ),
			'plural'          => esc_html__( 'files', 'motors-car-dealership-classified-listings-pro' ),
			'button_single'   => esc_html__( 'Select File', 'motors-car-dealership-classified-listings-pro' ),
			'button_multiple' => esc_html__( 'Select Files', 'motors-car-dealership-classified-listings-pro' ),
		);
		$labels_config   = $labels_defaults;
		$extensions_text = '';

		if ( 1 === count( $sanitized_types ) && $primary_type && isset( $types_map[ $primary_type ] ) ) {
			$type_config = $types_map[ $primary_type ];
			if ( ! empty( $type_config['labels'] ) && is_array( $type_config['labels'] ) ) {
				$labels_config = array_merge( $labels_defaults, $type_config['labels'] );
			}
			if ( ! empty( $type_config['extensions'] ) ) {
				$extensions_text      = $type_config['extensions'];
				$accepted_labels_text = $type_config['extensions'];
			}
		}

		$requirements = array();
		if ( ! empty( $accepted_labels_text ) ) {
			$requirements[] = sprintf( esc_html__( 'Accepted: %s', 'motors-car-dealership-classified-listings-pro' ), esc_html( $accepted_labels_text ) );
		}
		if ( ! empty( $max_size ) ) {
			$requirements[] = sprintf( esc_html__( 'Max %s MB', 'motors-car-dealership-classified-listings-pro' ), number_format_i18n( (float) $max_size ) );
		}
		if ( ! empty( $allow_multiple ) ) {
			if ( ! empty( $max_files_count ) ) {
				$requirements[] = sprintf( _n( 'Up to %s file', 'Up to %s files', (int) $max_files_count, 'motors-car-dealership-classified-listings-pro' ), number_format_i18n( (int) $max_files_count ) );
			} else {
				$requirements[] = esc_html__( 'Multiple files allowed', 'motors-car-dealership-classified-listings-pro' );
			}
		}

		$target_label     = $allow_multiple ? $labels_config['plural'] : $labels_config['singular'];
		$placeholder_text = sprintf( esc_html__( 'Drag %s here or select from library', 'motors-car-dealership-classified-listings-pro' ), esc_html( $target_label ) );
		$details          = array();
		if ( ! empty( $extensions_text ) ) {
			$details[] = $extensions_text;
		} elseif ( ! empty( $accepted_labels_text ) ) {
			$details[] = $accepted_labels_text;
		}
		if ( ! empty( $max_size ) ) {
			$details[] = sprintf( esc_html__( 'max %s MB', 'motors-car-dealership-classified-listings-pro' ), number_format_i18n( (float) $max_size ) );
		}
		if ( ! empty( $details ) ) {
			$placeholder_text .= ', ' . implode( ', ', $details );
		}
		$button_text          = ! empty( $allow_multiple ) ? $labels_config['button_multiple'] : $labels_config['button_single'];
		$name_attribute       = $field_name . ( ! empty( $allow_multiple ) ? '[]' : '' );
		$required_attr        = $this->is_required() ? ' required' : '';
		$multiple_attr        = ! empty( $allow_multiple ) ? ' multiple' : '';
		$accept_attr          = ! empty( $accept_rules_string ) ? ' accept="' . esc_attr( $accept_rules_string ) . '"' : '';
		$max_size_attr        = ! empty( $max_size ) ? ' data-max-size="' . esc_attr( $max_size ) . '"' : '';
		$accepted_attr        = ! empty( $accept_rules_string ) ? ' data-accepted-rules="' . esc_attr( $accept_rules_string ) . '"' : '';
		$accepted_labels_attr = ! empty( $accepted_labels_text ) ? ' data-accepted-labels="' . esc_attr( $accepted_labels_text ) . '"' : '';
		$max_files_attr       = ! empty( $max_files_count ) ? ' data-max-files="' . esc_attr( $max_files_count ) . '"' : '';
		$allow_multiple_attr  = ! empty( $allow_multiple ) ? ' data-allow-multiple="true"' : ' data-allow-multiple="false"';

		$saved_files = array();
		$field_value = $this->get_value();
		if ( ! empty( $field_value ) ) {
			if ( is_string( $field_value ) && is_serialized( $field_value ) ) {
				$unserialized = maybe_unserialize( $field_value );
				$saved_files  = is_array( $unserialized ) ? $unserialized : array();
			} elseif ( is_array( $field_value ) ) {
				$saved_files = $field_value;
			}
		}

		$saved_files_json = '';
		if ( ! empty( $saved_files ) ) {
			$files_data = array();
			foreach ( $saved_files as $file ) {
				if ( is_array( $file ) && ! empty( $file['url'] ) ) {
					$files_data[] = array(
						'url'  => esc_url( $file['url'] ),
						'name' => ! empty( $file['name'] ) ? esc_js( $file['name'] ) : basename( $file['url'] ),
						'size' => ! empty( $file['size'] ) ? (int) $file['size'] : 0,
					);
				} elseif ( is_string( $file ) ) {
					$files_data[] = array(
						'url'  => esc_url( $file ),
						'name' => basename( $file ),
						'size' => 0,
					);
				}
			}
			if ( ! empty( $files_data ) ) {
				$saved_files_json = wp_json_encode( $files_data );
			}
		}
		$saved_files_attr = ! empty( $saved_files_json ) ? ' data-saved-files="' . esc_attr( $saved_files_json ) . '"' : '';

		ob_start();
		?>
		<div class="mvl-form-field <?php echo esc_attr( $width_class ); ?> <?php echo esc_attr( $this->is_required() ? 'mvl-required' : '' ); ?> field-file-upload">
			<?php if ( ! empty( $this->get_label() ) ) : ?>
				<label for="<?php echo esc_attr( $field_id ); ?>">
					<div class="mvl-form-label">
						<?php echo esc_html( $this->get_label() ); ?>
						<?php if ( $this->is_required() ) : ?>
							<span class="required">*</span>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $description ) ) : ?>
						<div class="mvl-form-description" data-mvl-tooltip-text="<?php echo esc_attr( $description ); ?>" data-mvl-tooltip-position="top" data-mvl-tooltip-toggle="<?php echo esc_attr( $field_id ); ?>-description">
							<i class="motors-icons-mvl-info"></i>
						</div>
					<?php endif; ?>
				</label>
			<?php endif; ?>
			<div class="mvl-file-upload"<?php echo wp_kses_post( $max_size_attr . $accepted_attr . $accepted_labels_attr . $max_files_attr . $allow_multiple_attr . $saved_files_attr ); ?>>
				<input
					type="file"
					name="<?php echo esc_attr( $name_attribute ); ?>"
					id="<?php echo esc_attr( $field_id ); ?>"
					class="mvl-file-upload-input"
					<?php echo wp_kses_post( $required_attr ); ?>
					<?php echo wp_kses_post( $multiple_attr ); ?>
					<?php echo wp_kses_post( $accept_attr ); ?>
				/>
				<label class="mvl-file-upload-dropzone" for="<?php echo esc_attr( $field_id ); ?>">
					<span class="mvl-file-upload-icon" aria-hidden="true">
						<svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect x="5" y="11" width="38" height="28" rx="6" stroke="#D0D5DD" stroke-width="2" stroke-dasharray="6 6" />
							<path d="M18 24L24 18L30 24" stroke="#9CA3AF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							<path d="M24 18V30" stroke="#9CA3AF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
					</span>
					<span class="mvl-file-upload-icon"><i class="motors-icons-image"></i></span>
					<span class="mvl-file-upload-text">
						<span class="mvl-file-upload-message"><?php echo esc_html( $placeholder_text ); ?></span>
					</span>
					<span class="mvl-file-upload-button mvl-primary-btn mvl-btn"><i class="motors-icons-plus"></i><?php echo esc_html( $button_text ); ?></span>
				</label>
				<div class="mvl-file-upload-status">
					<div class="mvl-file-upload-error" aria-live="polite"></div>
					<ul class="mvl-file-upload-files"></ul>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	public function render_user_admin_field_html(): string {
		$field_name      = $this->get_field_name();
		$field_id        = $field_name;
		$required        = $this->is_required() ? ' required' : '';
		$allow_multiple  = $this->get_setting( 'allow_multiple' );
		$max_files_count = $this->get_setting( 'max_files_count' );

		$allow_multiple = ! empty( $allow_multiple );
		$multiple_attr  = ! empty( $allow_multiple ) ? ' multiple' : '';

		$accepted_types = $this->get_setting( 'accepted_types' );
		$accept_attr    = '';
		if ( ! empty( $accepted_types ) ) {
			$types        = is_array( $accepted_types ) ? $accepted_types : array( $accepted_types );
			$accept_rules = array();
			foreach ( $types as $type ) {
				$type = sanitize_text_field( $type );
				if ( ! empty( $type ) ) {
					if ( strpos( $type, '/' ) !== false ) {
						$accept_rules[] = $type;
					} else {
						$accept_rules[] = '.' . ltrim( $type, '.' );
					}
				}
			}
			if ( ! empty( $accept_rules ) ) {
				$accept_attr = ' accept="' . esc_attr( implode( ',', array_unique( $accept_rules ) ) ) . '"';
			}
		}

		$saved_files = array();
		$field_value = $this->get_value();
		if ( ! empty( $field_value ) ) {
			if ( is_string( $field_value ) && is_serialized( $field_value ) ) {
				$unserialized = maybe_unserialize( $field_value );
				$saved_files  = is_array( $unserialized ) ? $unserialized : array();
			} elseif ( is_array( $field_value ) ) {
				$saved_files = $field_value;
			}
		}

		$saved_files_json = '';
		if ( ! empty( $saved_files ) ) {
			$files_data = array();
			foreach ( $saved_files as $file ) {
				if ( is_array( $file ) && ! empty( $file['url'] ) ) {
					$files_data[] = array(
						'url'  => esc_url( $file['url'] ),
						'name' => ! empty( $file['name'] ) ? esc_js( $file['name'] ) : basename( $file['url'] ),
						'size' => ! empty( $file['size'] ) ? (int) $file['size'] : 0,
					);
				} elseif ( is_string( $file ) ) {
					$files_data[] = array(
						'url'  => esc_url( $file ),
						'name' => basename( $file ),
						'size' => 0,
					);
				}
			}
			if ( ! empty( $files_data ) ) {
				$saved_files_json = wp_json_encode( $files_data );
			}
		}
		$saved_files_attr = ! empty( $saved_files_json ) ? ' data-saved-files="' . esc_attr( $saved_files_json ) . '"' : '';

		ob_start();
		?>
		<div class="mvl-admin-file-upload-wrapper" data-field-name="<?php echo esc_attr( $field_name ); ?>"<?php echo wp_kses_post( $saved_files_attr ); ?>>
			<input 
				type="file" 
				name="<?php echo esc_attr( $field_name . ( ! empty( $allow_multiple ) ? '[]' : '' ) ); ?>" 
				id="<?php echo esc_attr( $field_id ); ?>" 
				class="regular-text mvl-admin-file-upload-input"
				<?php echo wp_kses_post( $required ); ?>
				<?php echo wp_kses_post( $multiple_attr ); ?>
				<?php echo wp_kses_post( $accept_attr ); ?>
			>

			<input 
				type="hidden" 
				name="<?php echo esc_attr( $field_name . '_saved_files' ); ?>" 
				class="mvl-admin-file-upload-saved-files"
				value=""
			>

			<div class="mvl-admin-file-upload-saved" style="margin-top: 10px;">
				<ul class="mvl-admin-file-upload-list" style="list-style: none; padding: 0; margin: 0;">
				</ul>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}
}
