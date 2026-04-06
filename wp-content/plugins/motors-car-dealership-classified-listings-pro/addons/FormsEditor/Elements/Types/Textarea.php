<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class Textarea extends BaseElementType {

	public static function get_type_name(): string {
		return esc_html__( 'Textarea', 'motors-car-dealership-classified-listings-pro' );
	}

	public static function get_icon(): string {
		return 'motors-icons-textarea';
	}

	protected function render_field_html(): string {
		$required    = $this->is_required() ? ' required' : '';
		$placeholder = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$field_name  = $this->get_field_name();

		return sprintf(
			'<textarea name="%s" id="%s" class="form-control" rows="4"%s%s></textarea>',
			esc_attr( $field_name ),
			esc_attr( $field_name ),
			$required,
			$placeholder
		);
	}

	public function render_form_field_html(): string {
		$width       = $this->get_width();
		$width_class = apply_filters( 'mvl_forms_editor_width_class', $width );
		$placeholder = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$description = $this->get_description();
		$field_name  = $this->get_field_name();
		$field_id    = $field_name;
		$field_value = $this->get_value();

		ob_start();
		?>

		<div class="mvl-form-field <?php echo esc_attr( $width_class ); ?> <?php echo esc_attr( $this->is_required() ? 'mvl-required' : '' ); ?>">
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
			<textarea 
				name="<?php echo esc_attr( $field_name ); ?>" 
				id="<?php echo esc_attr( $field_id ); ?>" 
				class="form-control" 
				rows="4"
				<?php echo $this->is_required() ? ' required' : ''; ?>
				<?php echo wp_kses_post( $placeholder ); ?>
			><?php echo esc_textarea( $field_value ); ?></textarea>
		</div>
		<?php
		return ob_get_clean();
	}

	public function render_user_admin_field_html(): string {
		$field_name  = $this->get_field_name();
		$field_id    = $field_name;
		$field_value = $this->get_value();
		$placeholder = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$required    = $this->is_required() ? ' required' : '';

		ob_start();
		?>
		<textarea 
			name="<?php echo esc_attr( $field_name ); ?>" 
			id="<?php echo esc_attr( $field_id ); ?>" 
			class="large-text" 
			rows="4"
			<?php echo esc_attr( $required ); ?>
			<?php echo wp_kses_post( $placeholder ); ?>
		><?php echo esc_textarea( $field_value ); ?></textarea>
		<?php
		return ob_get_clean();
	}
}
