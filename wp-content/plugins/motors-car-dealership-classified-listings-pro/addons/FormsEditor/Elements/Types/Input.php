<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class Input extends BaseElementType {

	public static function get_type_name(): string {
		return esc_html__( 'Input', 'motors-car-dealership-classified-listings-pro' );
	}

	public static function get_icon(): string {
		return 'motors-icons-input';
	}

	protected function render_field_html(): string {
		$required    = $this->is_required() ? ' required' : '';
		$placeholder = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$field_name  = $this->get_field_name();
		$input_type  = $this->get_setting( 'input_type', 'text' );

		return sprintf(
			'<input type="%s" name="%s" id="%s" class="form-control"%s%s>',
			esc_attr( $input_type ),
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
		$input_type  = $this->get_setting( 'input_type', 'text' );
		$is_password = 'password' === $input_type;
		$is_location = 'location' === $input_type;
		$field_value = $this->get_value();
		$value_attr  = ! empty( $field_value ) ? ' value="' . esc_attr( $field_value ) . '"' : '';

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
			<?php if ( $is_password ) : ?>
				<div class="stm-show-password">
					<i class="far fa-eye-slash"></i>
					<input 
						type="password" 
						name="<?php echo esc_attr( $field_name ); ?>" 
						id="<?php echo esc_attr( $field_id ); ?>" 
						class="form-control"
						<?php echo $this->is_required() ? ' required' : ''; ?>
						<?php echo wp_kses_post( $placeholder ); ?>
						<?php echo wp_kses_post( $value_attr ); ?>
					>
				</div>
			<?php elseif ( $is_location ) : ?>
				<input 
					type="text" 
					name="<?php echo esc_attr( $field_name ); ?>" 
					id="<?php echo esc_attr( $field_id ); ?>" 
					class="form-control"
					<?php echo $this->is_required() ? ' required' : ''; ?>
					<?php echo wp_kses_post( $placeholder ); ?>
					<?php echo wp_kses_post( $value_attr ); ?>
				>
				<?php
				$location_lat = '';
				$location_lng = '';
				if ( ! empty( $field_value ) ) {
					$field_slug = $this->get_slug();
					if ( ! empty( $field_slug ) ) {
						$location_lat = get_user_meta( get_current_user_id(), $field_slug . '_lat', true );
						$location_lng = get_user_meta( get_current_user_id(), $field_slug . '_lng', true );
					}
					if ( empty( $location_lat ) ) {
						$location_lat = get_user_meta( get_current_user_id(), 'stm_dealer_location_lat', true );
					}
					if ( empty( $location_lng ) ) {
						$location_lng = get_user_meta( get_current_user_id(), 'stm_dealer_location_lng', true );
					}
				}
				?>
				<input type="hidden" name="stm_lat" value="<?php echo esc_attr( $location_lat ? $location_lat : $this->get_setting( 'lat', '' ) ); ?>" />
				<input type="hidden" name="stm_lng" value="<?php echo esc_attr( $location_lng ? $location_lng : $this->get_setting( 'lng', '' ) ); ?>" />
			<?php else : ?>
				<input 
					type="<?php echo esc_attr( $input_type ); ?>" 
					name="<?php echo esc_attr( $field_name ); ?>" 
					id="<?php echo esc_attr( $field_id ); ?>" 
					class="form-control"
					<?php echo $this->is_required() ? ' required' : ''; ?>
					<?php echo wp_kses_post( $placeholder ); ?>
					<?php echo wp_kses_post( $value_attr ); ?>
				>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	public function render_user_admin_field_html(): string {
		$field_name  = $this->get_field_name();
		$field_id    = $field_name;
		$input_type  = $this->get_setting( 'input_type', 'text' );
		$field_value = $this->get_value();
		$value_attr  = ! empty( $field_value ) ? ' value="' . esc_attr( $field_value ) . '"' : '';
		$placeholder = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$required    = $this->is_required() ? ' required' : '';
		$is_location = 'location' === $input_type;

		ob_start();
		?>
		<?php if ( $is_location ) : ?>
			<input 
				type="text" 
				name="<?php echo esc_attr( $field_name ); ?>" 
				id="<?php echo esc_attr( $field_id ); ?>" 
				class="regular-text"
				<?php echo esc_attr( $required ); ?>
				<?php echo wp_kses_post( $placeholder ); ?>
				<?php echo wp_kses_post( $value_attr ); ?>
			>
			<?php
			$location_lat = '';
			$location_lng = '';
			$field_slug   = $this->get_slug();
			$user_id      = $this->get_setting( 'user_id' );
			if ( empty( $user_id ) ) {
				$user_id = get_current_user_id();
			}

			if ( ! empty( $field_slug ) && ! empty( $user_id ) ) {
				$location_lat = get_user_meta( $user_id, $field_slug . '_lat', true );
				$location_lng = get_user_meta( $user_id, $field_slug . '_lng', true );
			}

			if ( empty( $location_lat ) && ! empty( $user_id ) ) {
				$location_lat = get_user_meta( $user_id, 'stm_dealer_location_lat', true );
			}
			if ( empty( $location_lng ) && ! empty( $user_id ) ) {
				$location_lng = get_user_meta( $user_id, 'stm_dealer_location_lng', true );
			}
			?>
			<input type="hidden" name="<?php echo esc_attr( ! empty( $field_slug ) ? $field_slug : '' ); ?>_lat" value="<?php echo esc_attr( ! empty( $location_lat ) ? $location_lat : $this->get_setting( 'lat', '' ) ); ?>" />
			<input type="hidden" name="<?php echo esc_attr( ! empty( $field_slug ) ? $field_slug : '' ); ?>_lng" value="<?php echo esc_attr( ! empty( $location_lng ) ? $location_lng : $this->get_setting( 'lng', '' ) ); ?>" />
		<?php else : ?>
			<input 
				type="<?php echo esc_attr( $input_type ); ?>" 
				name="<?php echo esc_attr( $field_name ); ?>" 
				id="<?php echo esc_attr( $field_id ); ?>" 
				class="regular-text"
				<?php echo esc_attr( $required ); ?>
				<?php echo wp_kses_post( $placeholder ); ?>
				<?php echo wp_kses_post( $value_attr ); ?>
			>
		<?php endif; ?>
		<?php
		return ob_get_clean();
	}
}
