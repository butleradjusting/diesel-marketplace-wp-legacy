<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class Checkbox extends BaseElementType {

	public static function get_type_name(): string {
		return esc_html__( 'Checkbox', 'motors-car-dealership-classified-listings-pro' );
	}

	public static function get_icon(): string {
		return 'motors-icons-check-square';
	}

	public function get_options(): array {
		$bind_custom_field   = $this->get_setting( 'bind_custom_field', false );
		$custom_field_source = $this->get_setting( 'custom_field_source', '' );

		if ( empty( $custom_field_source ) ) {
			$custom_field_source = $this->get_setting( 'custom_source', '' );
		}

		if ( $bind_custom_field && ! empty( $custom_field_source ) ) {
			$terms = get_terms(
				array(
					'taxonomy'   => $custom_field_source,
					'hide_empty' => false,
					'orderby'    => 'name',
					'order'      => 'ASC',
				)
			);

			if ( ! is_wp_error( $terms ) && ! empty( $terms ) && is_array( $terms ) ) {
				$options = array();
				foreach ( $terms as $term ) {
					if ( is_object( $term ) && isset( $term->name ) ) {
						$options[ $term->name ] = $term->name;
					}
				}
				if ( ! empty( $options ) ) {
					return $options;
				}
			}
		}

		return parent::get_options();
	}

	protected function render_field_html(): string {
		return '';
	}

	public function get_form_field_html(): string {
		return $this->render_field_html();
	}

	public function render_form_field_html(): string {
		$width               = $this->get_width();
		$width_class         = apply_filters( 'mvl_forms_editor_width_class', $width );
		$options             = $this->get_options();
		$description         = $this->get_description();
		$field_name          = $this->get_field_name();
		$field_id            = $field_name;
		$field_value         = $this->get_value();
		$bind_custom_field   = $this->get_setting( 'bind_custom_field' );
		$custom_field_source = $this->get_setting( 'custom_field_source' );

		if ( is_array( $field_value ) ) {
			$selected_values = $field_value;
		} elseif ( is_string( $field_value ) && is_serialized( $field_value ) ) {
			$unserialized    = maybe_unserialize( $field_value );
			$selected_values = is_array( $unserialized ) ? $unserialized : array();
		} elseif ( ! empty( $field_value ) ) {
			$selected_values = array( $field_value );
		} else {
			$selected_values = array();
		}

		$selected_values = array_map( 'strval', $selected_values );

		ob_start();
		?>

		<div class="mvl-form-field <?php echo esc_attr( $width_class ); ?><?php echo esc_attr( $this->is_required() ? ' mvl-required' : '' ); ?> field-checkbox"
			<?php echo ! empty( $bind_custom_field ) ? ' data-bind-custom-field="true"' : ''; ?>
			<?php echo ! empty( $custom_field_source ) ? ' data-custom-field-source="' . esc_attr( $custom_field_source ) . '"' : ''; ?>>
			<?php if ( ! empty( $this->get_label() ) ) : ?>
				<div class="mvl-field-header">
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
				</div>
			<?php endif; ?>
			<div class="checkbox-group">
				<?php
				foreach ( $options as $option_value => $option_label ) :
					$option_value_attr     = is_numeric( $option_value ) ? $option_label : $option_value;
					$option_id             = sanitize_title( $option_value_attr );
					$option_value_attr_str = (string) $option_value_attr;
					?>
					<label class="checkbox-label" for="<?php echo esc_attr( $option_id ); ?>">
						<input 
							type="checkbox" 
							name="<?php echo esc_attr( $field_name ); ?>[]" 
							id="<?php echo esc_attr( $option_id ); ?>"
							value="<?php echo esc_attr( $option_value_attr ); ?>"
							<?php checked( in_array( $option_value_attr_str, $selected_values, true ) ); ?>
						/>
						<span><?php echo esc_html( $option_label ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	public function render_user_admin_field_html(): string {
		$field_name  = $this->get_field_name();
		$field_id    = $field_name;
		$field_value = $this->get_value();
		$options     = $this->get_options();

		if ( is_array( $field_value ) ) {
			$selected_values = $field_value;
		} elseif ( is_string( $field_value ) && is_serialized( $field_value ) ) {
			$unserialized    = maybe_unserialize( $field_value );
			$selected_values = is_array( $unserialized ) ? $unserialized : array();
		} elseif ( ! empty( $field_value ) ) {
			$selected_values = array( $field_value );
		} else {
			$selected_values = array();
		}

		$selected_values = array_map( 'strval', $selected_values );

		ob_start();
		?>
		<fieldset>
			<?php
			foreach ( $options as $option_value => $option_label ) :
				$option_value_attr     = is_numeric( $option_value ) ? $option_label : $option_value;
				$option_id             = sanitize_title( $option_value_attr );
				$option_value_attr_str = (string) $option_value_attr;
				?>
				<label for="<?php echo esc_attr( $option_id ); ?>">
					<input 
						type="checkbox" 
						name="<?php echo esc_attr( $field_name ); ?>[]" 
						id="<?php echo esc_attr( $option_id ); ?>"
						value="<?php echo esc_attr( $option_value_attr ); ?>"
						<?php checked( in_array( $option_value_attr_str, $selected_values, true ) ); ?>
					/>
					<?php echo esc_html( $option_label ); ?>
				</label><br/>
			<?php endforeach; ?>
		</fieldset>
		<?php
		return ob_get_clean();
	}
}
