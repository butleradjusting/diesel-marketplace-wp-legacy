<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class Dropdown extends BaseElementType {

	public static function get_type_name(): string {
		return esc_html__( 'Dropdown', 'motors-car-dealership-classified-listings-pro' );
	}

	public static function get_icon(): string {
		return 'motors-icons-dropdown';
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

		$parent_options = parent::get_options();
		return $parent_options;
	}

	protected function render_field_html(): string {
		$required   = $this->is_required() ? ' required' : '';
		$options    = $this->get_options();
		$field_name = $this->get_field_name();

		$html = sprintf(
			'<select name="%s" id="%s" class="form-control"%s>',
			esc_attr( $field_name ),
			esc_attr( $field_name ),
			$required
		);

		if ( ! empty( $this->get_placeholder() ) ) {
			$html .= sprintf( '<option value="">%s</option>', esc_html( $this->get_placeholder() ) );
		}

		foreach ( $options as $value => $label ) {
			$html .= sprintf( '<option value="%s">%s</option>', esc_attr( $value ), esc_html( $label ) );
		}

		$html .= '</select>';

		return $html;
	}

	public function render_form_field_html(): string {
		$width               = $this->get_width();
		$width_class         = apply_filters( 'mvl_forms_editor_width_class', $width );
		$description         = $this->get_description();
		$field_name          = $this->get_field_name();
		$field_id            = $field_name;
		$field_value         = $this->get_value();
		$bind_custom_field   = $this->get_setting( 'bind_custom_field', false );
		$custom_field_source = $this->get_setting( 'custom_field_source', '' );
		$options             = $this->get_options();

		ob_start();
		?>
		<div class="mvl-form-field <?php echo esc_attr( $width_class ); ?><?php echo esc_attr( $this->is_required() ? ' mvl-required' : '' ); ?>">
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
			<select 
				name="<?php echo esc_attr( $field_name ); ?>" 
				id="<?php echo esc_attr( $field_id ); ?>" 
				class="form-control"
				<?php echo $this->is_required() ? ' required' : ''; ?>
				<?php echo ! empty( $bind_custom_field ) ? ' data-bind-custom-field="true"' : ''; ?>
				<?php echo ! empty( $custom_field_source ) ? ' data-custom-field-source="' . esc_attr( $custom_field_source ) . '"' : ''; ?>
			>
			<?php if ( ! empty( $this->get_placeholder() ) ) : ?>
				<option value=""><?php echo esc_html( $this->get_placeholder() ); ?></option>
			<?php endif; ?>
			<?php foreach ( $options as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>"<?php selected( $field_value, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
			</select>
		</div>
		<?php
		return ob_get_clean();
	}

	public function render_user_admin_field_html(): string {
		$field_name          = $this->get_field_name();
		$field_id            = $field_name;
		$field_value         = $this->get_value();
		$required            = $this->is_required() ? ' required' : '';
		$bind_custom_field   = $this->get_setting( 'bind_custom_field', false );
		$custom_field_source = $this->get_setting( 'custom_field_source', '' );
		$options             = $this->get_options();

		ob_start();
		?>
		<select 
			name="<?php echo esc_attr( $field_name ); ?>" 
			id="<?php echo esc_attr( $field_id ); ?>" 
			class="regular-text"
			<?php echo esc_attr( $required ); ?>
			<?php echo ! empty( $bind_custom_field ) ? ' data-bind-custom-field="true"' : ''; ?>
			<?php echo ! empty( $custom_field_source ) ? ' data-custom-field-source="' . esc_attr( $custom_field_source ) . '"' : ''; ?>
		>
			<?php if ( ! empty( $this->get_placeholder() ) ) : ?>
				<option value=""><?php echo esc_html( $this->get_placeholder() ); ?></option>
			<?php endif; ?>
			<?php foreach ( $options as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>"<?php selected( $field_value, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php
		return ob_get_clean();
	}
}
