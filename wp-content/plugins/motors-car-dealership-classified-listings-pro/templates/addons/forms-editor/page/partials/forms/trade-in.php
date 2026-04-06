<?php
defined( 'ABSPATH' ) || exit;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig;

mvl_enqueue_header_scripts_styles( array( 'mvl-forms', 'sell-a-car-form' ) );

/** @var FormConfig $form_config */
$form_config   = Config::instance_of( $form_slug );
$listing_title = apply_filters( 'stm_generate_title_from_slugs', get_the_title( get_queried_object_id() ), get_queried_object_id() );
if ( empty( $listing_title ) ) {
	$listing_title = 'Ferrari F40 1990';
}
$form_title = $form_config->get_title( $saved_values, $fields, esc_html__( 'Trade In', 'motors-car-dealership-classified-listings-pro' ) );
$form_icon  = $form_config->get_icon( $saved_values, $fields, 'motors-icons-trade' );

$recaptcha_enabled    = apply_filters( 'motors_vl_get_nuxy_mod', 0, 'enable_recaptcha' );
$recaptcha_public_key = apply_filters( 'motors_vl_get_nuxy_mod', '', 'recaptcha_public_key' );
$recaptcha_secret_key = apply_filters( 'motors_vl_get_nuxy_mod', '', 'recaptcha_secret_key' );
?>

<div class="modal mvl-modal-form mvl-fe-form mvl-fe-form-trade-in" id="trade-in" tabindex="-1" role="dialog" aria-labelledby="myModalLabelTradeIn">
	<div class="modal-dialog" role="document">
		<div class="modal-content mvl-modal-form-content">
			<div id="request-trade-in-offer">
				<div id="mvl-modal-form-header" class="mvl-modal-form-header">
					<div class="modal-header-info">
						<div class="modal-header-title">
							<?php if ( ! empty( $form_icon ) ) : ?>
								<i class="<?php echo esc_attr( $form_icon ); ?>"></i>
							<?php endif; ?>
							<div class="modal-header-title-content">
								<h3 class="modal-title" id="myModalLabelTradeIn">
									<?php echo wp_kses_post( $form_title ); ?>
								</h3>
								<div class="test-drive-car-name">
									<?php echo wp_kses_post( $listing_title ); ?>
								</div>
							</div>
						</div>
					</div>
					<i class="modal-close motors-icons-close-times" data-dismiss="modal"></i>
				</div>
				<div class="modal-body mvl-modal-form-body">
					<div class="mvl-trade-in-form mvl-fe-form" data-form-slug="<?php echo esc_attr( $form_slug ); ?>">
						<?php if ( ! empty( $steps ) ) : ?>
							<div class="mvl-forms-editor-steps-wizard">
								<div class="mvl-forms-editor-steps-wizard-inner">
									<?php
									$step_index = 0;
									foreach ( $steps as $step_config ) :
										$step_index++;
										$step_progress   = ( 1 === $step_index ) ? 'filled' : '';
										$header_field_id = $form_slug . '_step_' . $step_index . '_header';
										$header_field    = $saved_values[ $header_field_id ] ?? $step_config['title'] ?? '';
										if ( is_array( $header_field ) && isset( $header_field['value'] ) ) {
											$step_title = $header_field['value'];
										} else {
											$step_title = $header_field;
										}

										$step_description = $saved_values[ $form_slug . '_step_' . $step_index . '_description' ] ?? $step_config['description'] ?? '';
										?>
										<div class="mvl-forms-editor-steps-wizard-step" data-step="<?php echo esc_attr( $step_index ); ?>">
											<div class="mvl-forms-editor-steps-wizard-step-inner <?php echo esc_attr( $step_progress ); ?>">
												<div class="mvl-forms-editor-steps-wizard-step-number">
													<?php echo esc_html( $step_index ); ?>
												</div>
												<div class="mvl-forms-editor-steps-wizard-step-progress"></div>
											</div>
											<div class="mvl-forms-editor-steps-wizard-step-content">
												<div class="steps-wizard-step-title" data-step="<?php echo esc_attr( $step_index ); ?>">
													<?php echo esc_html( $step_title ); ?>
												</div>
												<?php if ( ! empty( $step_description ) ) : ?>
													<div class="steps-wizard-step-description" data-step="<?php echo esc_attr( $step_index ); ?>">
														<?php echo esc_html( $step_description ); ?>
													</div>
												<?php endif; ?>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
						<?php endif; ?>

						<form class="mvl-form" action method="post" enctype="multipart/form-data">
							<?php wp_nonce_field( 'stm_trade_in_nonce', 'trade_in_wpnonce' ); ?>
							<input type="hidden" name="action" value="stm_trade_in_form" />
							<input type="hidden" name="car" value="<?php echo esc_attr( get_queried_object_id() ); ?>" />
							<input type="hidden" name="form_type" value="trade_in" />
							<input type="hidden" name="form_slug" value="<?php echo esc_attr( $form_slug ); ?>" />
							<?php if ( ! empty( $steps ) ) : ?>
								<?php
								$step_index  = 0;
								$total_steps = count( $steps );
								foreach ( $steps as $step_config ) :
									$step_index++;
									$is_active    = ( 1 === $step_index ) ? ' active' : '';
									$is_last_step = ( $step_index === $total_steps );
									?>
									<div class="mvl-form-wrapper mvl-form-step<?php echo esc_attr( $is_active ); ?>" data-step="<?php echo esc_attr( $step_index ); ?>">
										<div class="mvl-form-inner">
											<?php
											foreach ( $fields as $field_id => $field_config ) {
												if ( ( $field_config['step'] ?? null ) !== $step_index ) {
													continue;
												}

												$form_config->render_field( $field_id, $field_config, $saved_values, array( 'steps_wizard', 'title', 'button' ) );
											}

											$button_text = $form_config->get_button_text(
												$form_slug . '_button',
												$saved_values,
												$fields
											);
											$button_type = $is_last_step ? 'submit' : 'button';
											?>
										</div>
										<div class="mvl-form-step-navigation">
											<?php if ( 1 !== $step_index ) : ?>
												<button type="button" class="mvl-btn mvl-secondary-btn mvl-step-back">
													<?php echo esc_html__( 'Back', 'motors-car-dealership-classified-listings-pro' ); ?>
												</button>
											<?php endif; ?>
											<button type="<?php echo esc_attr( $button_type ); ?>" class="mvl-btn mvl-primary-btn mvl-step-next">
												<?php echo esc_html( $button_text ); ?>
											</button>
										</div>
									</div>
								<?php endforeach; ?>
							<?php else : ?>
								<div class="mvl-form-wrapper">
									<div class="mvl-form-inner">
										<?php
										foreach ( $fields as $field_id => $field_config ) {
											$form_config->render_field( $field_id, $field_config, $saved_values, array( 'steps_wizard', 'title', 'button' ) );
										}

										$button_text = $form_config->get_button_text(
											$form_slug . '_button',
											$saved_values,
											$fields
										);
										?>
									</div>
									<div class="mvl-form-button-wrapper">
										<button type="submit" class="mvl-btn mvl-primary-btn">
											<?php echo esc_html( $button_text ); ?>
										</button>
									</div>
								</div>
							<?php endif; ?>
						</form>
					</div>
					<div class="stm-sell-a-car-loader">
						<div class="stm-loader">
							<div class="stm-loader-inner">
								<div class="stm-loader circle">
									<div></div>
									<div></div>
									<div></div>
								</div>
							</div>
						</div>
					</div>
					<div class="mvl-form-error hidden"></div>
					<div class="mvl-form-success hidden"></div>
				</div>
			</div>
		</div>
	</div>
</div>
