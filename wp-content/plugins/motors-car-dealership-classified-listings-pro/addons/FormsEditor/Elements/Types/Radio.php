<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class Radio extends BaseElementType {

	public static function get_type_name(): string {
		return esc_html__( 'Radio', 'motors-car-dealership-classified-listings-pro' );
	}

	public static function get_icon(): string {
		return 'motors-icons-radio';
	}

	protected function render_field_html(): string {
		return '';
	}

	public function get_form_field_html(): string {
		return $this->render_field_html();
	}

	public function render_form_field_html(): string {
		$width       = $this->get_width();
		$width_class = apply_filters( 'mvl_forms_editor_width_class', $width );
		$options     = $this->get_options();
		$description = $this->get_description();
		$field_name  = $this->get_field_name();
		$field_id    = $field_name;
		$field_value = $this->get_value();

		ob_start();
		?>

		<div class="mvl-form-field <?php echo esc_attr( $width_class ); ?> <?php echo esc_attr( $this->is_required() ? 'mvl-required' : '' ); ?> field-radio">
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
			<div class="radio-group">
				<?php
				foreach ( $options as $option_value => $option_label ) :
					$option_value_attr = is_numeric( $option_value ) ? $option_label : $option_value;
					$option_id         = sanitize_title( $option_value_attr );
					?>
					<label class="radio-label" for="<?php echo esc_attr( $field_id . '-' . $option_id ); ?>">
						<input 
							type="radio" 
							name="<?php echo esc_attr( $field_name ); ?>" 
							id="<?php echo esc_attr( $option_id ); ?>"
							value="<?php echo esc_attr( $option_value_attr ); ?>"
							<?php checked( $field_value, $option_value_attr ); ?>
							<?php echo esc_attr( $this->is_required() ? ' required' : '' ); ?>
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
		$required    = $this->is_required() ? ' required' : '';

		ob_start();
		?>
		<fieldset>
			<?php
			foreach ( $options as $option_value => $option_label ) :
				$option_value_attr = is_numeric( $option_value ) ? $option_label : $option_value;
				$option_id         = sanitize_title( $option_value_attr );
				?>
				<label for="<?php echo esc_attr( $field_id . '-' . $option_id ); ?>">
					<input 
						type="radio" 
						name="<?php echo esc_attr( $field_name ); ?>" 
						id="<?php echo esc_attr( $field_id . '-' . $option_id ); ?>"
						value="<?php echo esc_attr( $option_value_attr ); ?>"
						<?php checked( $field_value, $option_value_attr ); ?>
						<?php echo esc_attr( $required ); ?>
					/>
					<?php echo esc_html( $option_label ); ?>
				</label><br/>
			<?php endforeach; ?>
		</fieldset>
		<?php
		return ob_get_clean();
	}
}
