<?php

namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Elements\Types;

class DateTime extends BaseElementType {

	public static function get_type_name(): string {
		return esc_html__( 'Date/Time picker', 'motors-car-dealership-classified-listings-pro' );
	}

	public static function get_icon(): string {
		return 'motors-icons-calendar-icon';
	}

	protected function render_field_html(): string {
		$required    = $this->is_required() ? ' required' : '';
		$placeholder = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$field_name  = $this->get_field_name();

		return sprintf(
			'<input type="datetime-local" name="%s" id="%s" class="form-control"%s%s>',
			esc_attr( $field_name ),
			esc_attr( $field_name ),
			$required,
			$placeholder
		);
	}

	public function render_form_field_html(): string {
		$width                  = $this->get_width();
		$width_class            = apply_filters( 'mvl_forms_editor_width_class', $width );
		$placeholder            = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$description            = $this->get_description();
		$field_name             = $this->get_field_name();
		$field_id               = $field_name;
		$field_value            = $this->get_value();
		$value_attr             = ! empty( $field_value ) ? ' value="' . esc_attr( $field_value ) . '"' : '';
		$past_dates             = $this->get_setting( 'disable_past_dates' ) ? 'true' : 'false';
		$date_time_mode         = apply_filters( 'mvl_forms_editor_date_time_mode', $this->get_setting( 'mode' ) ) ? apply_filters( 'mvl_forms_editor_date_time_mode', $this->get_setting( 'mode' ) ) : 'date';
		$excluded_weekdays      = $this->get_setting( 'excluded_weekdays' );
		$excluded_weekdays      = is_array( $excluded_weekdays ) ? $excluded_weekdays : array();
		$excluded_weekdays      = array_map( 'intval', $excluded_weekdays );
		$excluded_weekdays_attr = ! empty( $excluded_weekdays ) ? ' data-excluded-weekdays="' . esc_attr( wp_json_encode( $excluded_weekdays ) ) . '"' : '';

		$working_hours_start = $this->get_setting( 'hours_start' );
		$working_hours_end   = $this->get_setting( 'hours_end' );
		$working_hours_start = ! empty( $working_hours_start ) ? sanitize_text_field( $working_hours_start ) : '';
		$working_hours_end   = ! empty( $working_hours_end ) ? sanitize_text_field( $working_hours_end ) : '';

		$time_format_pattern = '/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/';
		if ( ! empty( $working_hours_start ) && ! preg_match( $time_format_pattern, $working_hours_start ) ) {
			$working_hours_start = '';
		}
		if ( ! empty( $working_hours_end ) && ! preg_match( $time_format_pattern, $working_hours_end ) ) {
			$working_hours_end = '';
		}

		$working_hours_attr = '';
		if ( ! empty( $working_hours_start ) && ! empty( $working_hours_end ) ) {
			$working_hours_attr = ' data-working-hours-start="' . esc_attr( $working_hours_start ) . '" data-working-hours-end="' . esc_attr( $working_hours_end ) . '"';
		}

		ob_start();
		?>
		<div class="mvl-form-field <?php echo esc_attr( $width_class ); ?><?php echo esc_attr( $this->is_required() ? ' mvl-required' : '' ); ?> mvl-forms-field-datetime">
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
			<div class="stm-datepicker-input-icon" data-past-dates="<?php echo esc_attr( $past_dates ); ?>" data-mode="<?php echo esc_attr( $date_time_mode ); ?>"<?php echo wp_kses_post( $excluded_weekdays_attr ); ?><?php echo wp_kses_post( $working_hours_attr ); ?>>
				<input
					type="text"
					name="<?php echo esc_attr( $field_name ); ?>"
					id="<?php echo esc_attr( $field_id ); ?>"
					aria-label="<?php echo esc_attr( $this->get_label() ); ?>"
					aria-labelledby="<?php echo esc_attr( $field_id ); ?>"
					class="stm-date-timepicker form-control"
					autocomplete="Off"
					<?php echo wp_kses_post( $placeholder ); ?>
					<?php echo wp_kses_post( $value_attr ); ?>
				/>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	public function render_user_admin_field_html(): string {
		$field_name             = $this->get_field_name();
		$field_id               = $field_name;
		$field_value            = $this->get_value();
		$value_attr             = ! empty( $field_value ) ? ' value="' . esc_attr( $field_value ) . '"' : '';
		$placeholder            = ! empty( $this->get_placeholder() ) ? ' placeholder="' . esc_attr( $this->get_placeholder() ) . '"' : '';
		$required               = $this->is_required() ? ' required' : '';
		$date_time_mode         = apply_filters( 'mvl_forms_editor_date_time_mode', $this->get_setting( 'mode' ) ) ? apply_filters( 'mvl_forms_editor_date_time_mode', $this->get_setting( 'mode' ) ) : 'date';
		$excluded_weekdays      = $this->get_setting( 'excluded_weekdays' );
		$excluded_weekdays      = is_array( $excluded_weekdays ) ? $excluded_weekdays : array();
		$excluded_weekdays      = array_map( 'intval', $excluded_weekdays );
		$excluded_weekdays_attr = ! empty( $excluded_weekdays ) ? ' data-excluded-weekdays="' . esc_attr( wp_json_encode( $excluded_weekdays ) ) . '"' : '';

		ob_start();
		?>
		<div class="stm-datepicker-input-icon" data-mode="<?php echo esc_attr( $date_time_mode ); ?>"<?php echo wp_kses_post( $excluded_weekdays_attr ); ?>>
			<input 
				type="text" 
				name="<?php echo esc_attr( $field_name ); ?>" 
				id="<?php echo esc_attr( $field_id ); ?>" 
				class="regular-text stm-date-timepicker"
				<?php echo esc_attr( $required ); ?>
				<?php echo wp_kses_post( $placeholder ); ?>
				<?php echo wp_kses_post( $value_attr ); ?>
			>
		</div>
		<?php
		return ob_get_clean();
	}
}
