<?php
defined( 'ABSPATH' ) || exit;

$steps = isset( $steps ) && is_array( $steps ) ? $steps : array();

if ( ! empty( $steps ) && ! isset( $steps[0] ) ) {
	$steps = array_values( $steps );
}
?>

<div class="mvl-forms-editor-steps-wizard">
	<div class="mvl-forms-editor-steps-wizard-inner">
		<?php foreach ( $steps as $i => $step ) : ?>
			<?php
			$step_number      = $i + 1;
			$step_title       = isset( $step['title'] ) ? $step['title'] : '';
			$step_description = isset( $step['description'] ) ? $step['description'] : '';
			$step_progress    = '';
			if ( 0 === $i ) {
				$step_progress = 'filled';
			}
			?>
			<div class="mvl-forms-editor-steps-wizard-step" data-step="<?php echo esc_attr( $step_number ); ?>">
				<div class="mvl-forms-editor-steps-wizard-step-inner <?php echo esc_attr( $step_progress ); ?>">
					<div class="mvl-forms-editor-steps-wizard-step-number">
						<?php echo esc_html( $step_number ); ?>
					</div>
					<div class="mvl-forms-editor-steps-wizard-step-progress">
					</div>
				</div>
				<div class="mvl-forms-editor-steps-wizard-step-content">
					<div class="steps-wizard-step-title" data-step="<?php echo esc_attr( $step_number ); ?>">
						<?php echo esc_html( $step_title ); ?>
					</div>
					<div class="steps-wizard-step-description" data-step="<?php echo esc_attr( $step_number ); ?>">
						<?php echo esc_html( $step_description ); ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	<input type="hidden" name="steps-wizard-current-step" value="">
</div>
