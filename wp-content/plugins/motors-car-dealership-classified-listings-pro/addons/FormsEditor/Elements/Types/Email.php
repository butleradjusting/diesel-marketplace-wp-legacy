<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class Email extends BaseElementType {

	public static function get_type_name(): string {
		return esc_html__( 'Email', 'motors-car-dealership-classified-listings-pro' );
	}

	public static function get_icon(): string {
		return 'motors-icons-mailbox';
	}

	protected function render_field_html(): string {
		$required    = $this->is_required() ? ' required' : '';
		$placeholder = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$field_name  = $this->get_field_name();

		return sprintf(
			'<input type="email" name="%s" id="%s" class="form-control"%s%s>',
			esc_attr( $field_name ),
			esc_attr( $field_name ),
			$required,
			$placeholder
		);
	}

	public function render_form_field_html(): string {
		$width            = $this->get_width();
		$width_class      = apply_filters( 'mvl_forms_editor_width_class', $width );
		$placeholder      = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$description      = $this->get_description();
		$field_name       = $this->get_field_name();
		$field_id         = $field_name;
		$field_value      = $this->get_value();
		$value_attr       = ! empty( $field_value ) ? ' value="' . esc_attr( $field_value ) . '"' : '';
		$user_id          = get_current_user_id();
		$show_email_meta  = get_user_meta( $user_id, 'stm_show_email', true );
		$is_show_email_on = ( 'on' === $show_email_meta || true === $show_email_meta );
		$show_email_attr  = $is_show_email_on ? ' checked="checked"' : '';

		$should_show_email_checkbox = $this->get_setting( 'show_email', false ) || in_array(
			$this->get_slug(),
			array( 'stm_user_mail', 'sign_up_stm_user_mail' ),
			true
		);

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
			<input 
				type="email" 
				name="<?php echo esc_attr( $field_name ); ?>" 
				id="<?php echo esc_attr( $field_id ); ?>" 
				class="form-control"
				<?php echo esc_attr( $this->is_required() ? 'required' : '' ); ?>
				<?php echo wp_kses_post( $placeholder ); ?>
				<?php echo wp_kses_post( $value_attr ); ?>
			>
			<?php if ( $should_show_email_checkbox ) : ?>
				<label for="stm_show_email" class="mvl-form-checker">
					<input type="checkbox" name="stm_show_email" id="stm_show_email"<?php echo esc_attr( $show_email_attr ); ?>/>
					<span><?php esc_html_e( 'Show Email Address on my Profile', 'motors-car-dealership-classified-listings-pro' ); ?></span>
				</label>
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
		$user_id     = $this->get_setting( 'user_id' );
		if ( empty( $user_id ) ) {
			$user_id = get_current_user_id();
		}
		$show_email_meta            = get_user_meta( $user_id, 'stm_show_email', true );
		$is_show_email_on           = ( 'on' === $show_email_meta || true === $show_email_meta );
		$should_show_email_checkbox = $this->get_setting( 'show_email', false ) || in_array(
			$this->get_slug(),
			array( 'stm_user_mail', 'sign_up_stm_user_mail' ),
			true
		);

		ob_start();
		?>
		<input 
			type="email" 
			name="<?php echo esc_attr( $field_name ); ?>" 
			id="<?php echo esc_attr( $field_id ); ?>" 
			class="regular-text"
			<?php echo esc_attr( $required ); ?>
			<?php echo wp_kses_post( $placeholder ); ?>
			<?php echo wp_kses_post( $value_attr ); ?>
		>
		<?php if ( $should_show_email_checkbox ) : ?>
			<br/>
			<label>
				<input type="checkbox" name="stm_show_email" id="stm_show_email" <?php checked( $is_show_email_on, true ); ?>/>
				<span><?php esc_html_e( 'Show Email Address on my Profile', 'motors-car-dealership-classified-listings-pro' ); ?></span>
			</label>
		<?php endif; ?>
		<?php
		return ob_get_clean();
	}
}
