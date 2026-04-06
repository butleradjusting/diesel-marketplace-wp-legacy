<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class Phone extends BaseElementType {

	public static function get_type_name(): string {
		return esc_html__( 'Phone', 'motors-car-dealership-classified-listings-pro' );
	}

	public static function get_icon(): string {
		return 'motors-icons-phone-call';
	}

	protected function render_field_html(): string {
		$required    = $this->is_required() ? ' required' : '';
		$placeholder = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$field_name  = $this->get_field_name();

		return sprintf(
			'<input type="tel" name="%s" id="%s" class="form-control"%s%s>',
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
		$value_attr  = ! empty( $field_value ) ? ' value="' . esc_attr( $field_value ) . '"' : '';

		$additional_content = apply_filters( 'mvl_phone_field_after_input', '', $field_id, $this );
		$user_id            = get_current_user_id();
		$whatsapp_meta      = get_user_meta( $user_id, 'stm_whatsapp_number', true );
		$is_whatsapp_on     = ( 'on' === $whatsapp_meta || true === $whatsapp_meta );

		$should_add_whatsapp = $this->get_setting( 'whatsapp', false ) || in_array(
			$this->get_slug(),
			array( 'stm_user_phone', 'sign_up_stm_user_phone' ),
			true
		);

		if ( empty( $additional_content ) && $should_add_whatsapp ) {
			$additional_content = '
			<div class="form-group form-checker mvl-form-checker">
				<label for="whatsapp-checker">
					<input type="checkbox" name="stm_whatsapp_number" id="whatsapp-checker" ' . checked( $is_whatsapp_on, true, false ) . '/>
					<span>' . esc_html__( 'I have a WhatsApp account with this number', 'motors-car-dealership-classified-listings-pro' ) . '</span>
				</label>
			</div>';
		}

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
			<input 
				type="tel" 
				name="<?php echo esc_attr( $field_name ); ?>" 
				id="<?php echo esc_attr( $field_id ); ?>" 
				class="form-control"
				<?php echo $this->is_required() ? ' required' : ''; ?>
				<?php echo wp_kses_post( $placeholder ); ?>
				<?php echo wp_kses_post( $value_attr ); ?>
			>
			<?php if ( ! empty( $additional_content ) ) : ?>
				<?php echo wp_kses_post( $additional_content ); ?>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	public function render_user_admin_field_html(): string {
		$field_name  = $this->get_field_name();
		$field_id    = $field_name;
		$field_value = $this->get_value();
		$value_attr  = ! empty( $field_value ) ? ' value="' . esc_attr( $field_value ) . '"' : '';
		$placeholder = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$required    = $this->is_required() ? ' required' : '';

		$additional_content = apply_filters( 'mvl_phone_field_after_input', '', $field_id, $this );
		$user_id            = $this->get_setting( 'user_id' );
		if ( empty( $user_id ) ) {
			$user_id = get_current_user_id();
		}
		$whatsapp_meta  = get_user_meta( $user_id, 'stm_whatsapp_number', true );
		$is_whatsapp_on = ( 'on' === $whatsapp_meta || true === $whatsapp_meta );

		$should_add_whatsapp = $this->get_setting( 'whatsapp', false ) || in_array(
			$this->get_slug(),
			array( 'stm_user_phone', 'sign_up_stm_user_phone' ),
			true
		);

		if ( empty( $additional_content ) && $should_add_whatsapp ) {
			ob_start();
			?>
			<label for="whatsapp-checker-<?php echo esc_attr( $field_id ); ?>">
				<input type="checkbox" name="stm_whatsapp_number" id="whatsapp-checker-<?php echo esc_attr( $field_id ); ?>" <?php checked( $is_whatsapp_on, true ); ?>/>
				<span><?php esc_html_e( 'I have a WhatsApp account with this number', 'motors-car-dealership-classified-listings-pro' ); ?></span>
			</label>
			<?php
			$additional_content = ob_get_clean();
		}

		ob_start();
		?>
		<input 
			type="tel" 
			name="<?php echo esc_attr( $field_name ); ?>" 
			id="<?php echo esc_attr( $field_id ); ?>" 
			class="regular-text"
			<?php echo esc_attr( $required ); ?>
			<?php echo wp_kses_post( $placeholder ); ?>
			<?php echo wp_kses_post( $value_attr ); ?>
		>
		<?php if ( ! empty( $additional_content ) ) : ?>
			<br/>
			<?php echo wp_kses_post( $additional_content ); ?>
		<?php endif; ?>
		<?php
		return ob_get_clean();
	}
}
