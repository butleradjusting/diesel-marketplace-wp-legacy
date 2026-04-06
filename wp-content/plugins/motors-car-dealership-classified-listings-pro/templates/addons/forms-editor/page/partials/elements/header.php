<?php
defined( 'ABSPATH' ) || exit;

$draggable        = isset( $draggable ) ? (bool) $draggable : false;
$separator_bottom = isset( $separator_bottom ) ? (bool) $separator_bottom : false;
$separator_top    = isset( $separator_top ) ? (bool) $separator_top : false;
?>

<div class="form-field form-field-header <?php echo $separator_bottom ? 'mvl-separator-bottom' : ''; ?> <?php echo $separator_top ? 'mvl-separator-top' : ''; ?>"
	data-draggable="<?php echo $draggable ? 'true' : 'false'; ?>"
	data-field-id="<?php echo esc_attr( $name ); ?>"
	data-field-type="<?php echo esc_attr( $type ); ?>"
	<?php if ( ! empty( $step_number ) ) : ?>
	data-step-number="<?php echo esc_attr( $step_number ); ?>"
	data-step-field-type="header"
	<?php endif; ?>>

	<div class="form-field-label">
		<?php echo esc_html( $label ); ?>
	</div>

	<div class="form-field-inner-wrapper">
		<input
			type="text"
			name="<?php echo esc_attr( $name ); ?>"
			id="<?php echo esc_attr( $name ); ?>"
			class="form-control"
			placeholder="<?php echo esc_attr( $placeholder ); ?>"
			value="<?php echo esc_attr( $value ); ?>"
			<?php if ( ! empty( $step_number ) ) : ?>
			data-step-number="<?php echo esc_attr( $step_number ); ?>"
			data-step-field-type="header"
			<?php endif; ?>>

		<?php
		if ( isset( $options['icon-btn'] ) && isset( $options['icon-btn']['show'] ) && $options['icon-btn']['show'] ) :
			$button_text = isset( $options['icon-btn']['text'] ) ? $options['icon-btn']['text'] : 'Add icon';
			$icon        = isset( $options['icon'] ) ? $options['icon'] : '';
			?>
			<div class="mvl-icon-picker-container">
				<button
					type="button"
					class="mvl-secondary-btn mvl-open-icons-modal"
					data-field-id="<?php echo esc_attr( $name ); ?>"
				>
					<i class="motors-icons-plus"></i> <?php echo esc_html( $button_text ); ?>
				</button>
				<input
					type="hidden"
					name="<?php echo esc_attr( $name ); ?>_icon"
					class="mvl-field-icon-input"
					value="<?php echo esc_attr( $icon ); ?>"
				/>
			</div>
		<?php endif; ?>
	</div>
</div>
