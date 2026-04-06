<?php
defined( 'ABSPATH' ) || exit;
?>

<div class="form-field"
	data-field-id="<?php echo esc_attr( $name ); ?>"
	data-field-type="description"
	<?php if ( ! empty( $step_number ) ) : ?>
	data-step-number="<?php echo esc_attr( $step_number ); ?>"
	data-step-field-type="description"
	<?php endif; ?>>
	<div class="form-field-label">
		<?php echo esc_html( $label ); ?>
		<?php if ( ! empty( $description ) ) : ?>
			<div class="form-field-info-icon" data-mvl-tooltip-text="<?php echo esc_attr( $description ); ?>" data-mvl-tooltip-position="top" data-mvl-tooltip-toggle="description-tooltip">
				<i class="motors-icons-mvl-info"></i>
			</div>
		<?php endif; ?>
	</div>
	<div class="form-field-inner-wrapper">
		<textarea
			name="<?php echo esc_attr( $name ); ?>"
			id="<?php echo esc_attr( $name ); ?>"
			class="form-control no-resize"
			placeholder="<?php echo esc_attr( $placeholder ); ?>"
			<?php if ( ! empty( $step_number ) ) : ?>
			data-step-number="<?php echo esc_attr( $step_number ); ?>"
			data-step-field-type="description"
			<?php endif; ?>><?php echo esc_html( $value ); ?></textarea>
	</div>
</div>
