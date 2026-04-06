<?php
defined( 'ABSPATH' ) || exit;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Forms\SignUp;

mvl_enqueue_header_scripts_styles( array( 'mvl-forms' ) );

/** @var SignUp $form_config */
$form_config = Config::instance_of( 'sign_up' );

if ( ! empty( $recaptcha_enabled ) && $recaptcha_enabled && ! empty( $recaptcha_public_key ) && ! empty( $recaptcha_secret_key ) ) {
	wp_enqueue_script( 'google-recaptcha' );
}

if ( ! $form_config ) {
	return;
}

$button_text = $form_config->get_button_text(
	$form_config->snake_case_class_name() . '_sign_up',
	$saved_values,
	$fields
);

$recaptcha_enabled    = apply_filters( 'motors_vl_get_nuxy_mod', 0, 'enable_recaptcha' );
$recaptcha_public_key = apply_filters( 'motors_vl_get_nuxy_mod', '', 'recaptcha_public_key' );
$recaptcha_secret_key = apply_filters( 'motors_vl_get_nuxy_mod', '', 'recaptcha_secret_key' );

$show_terms          = apply_filters( 'motors_vl_get_nuxy_mod', false, 'show_term_service' );
$allow_dealer_signup = apply_filters( 'motors_vl_get_nuxy_mod', false, 'allow_user_register_as_dealer' ) && apply_filters( 'is_mvl_pro', false );
$link                = apply_filters( 'motors_vl_get_nuxy_mod', '', 'terms_service' );

$user_id     = get_current_user_id();
$render_args = array(
	'user_meta' => true,
	'user_id'   => $user_id,
);

?>
<div class="mvl-form-wrapper mvl-fe-form mvl-fe-form-sign-up">
	<div class="mvl-form-inner">
		<form id="page-register-form" method="post" enctype="multipart/form-data">
			<input type="hidden" name="stm_custom_register_nonce" value="<?php echo esc_attr( wp_create_nonce( 'stm_custom_register' ) ); ?>">
			<?php do_action( 'stm_before_signup_form' ); ?>

			<?php
			foreach ( $fields as $field_id => $field_config ) {
				$form_config->render_field( $field_id, $field_config, $saved_values, array( 'header', 'button' ), $render_args );
			}
			?>

		<?php
		if ( $show_terms ) :
			$__link_of_terms__ = $args['__link_of_terms__'] ?? '';
			?>
			<div class="form-group form-checker mvl-form-checker">
				<label class="mvl-forms-editor-terms-of-service">
					<input type="checkbox" name="stm_accept_terms"/>
					<?php if ( ! empty( $__link_of_terms__ ) ) : ?>
						<span>
							<?php echo wp_kses_post( $__link_of_terms__ ); ?>
						</span>
					<?php else : ?>
						<span>
							<?php
							esc_html_e( 'I accept the terms of the', 'motors-car-dealership-classified-listings-pro' );
							if ( ! empty( $link ) ) :
								?>
								<a href="<?php echo esc_url( get_the_permalink( $link ) ); ?>" target="_blank"><?php echo esc_html( get_the_title( $link ) ); ?></a>
							<?php endif; ?>
						</span>
					<?php endif; ?>
				</label>
			</div>
		<?php endif; ?>

		<?php if ( $allow_dealer_signup ) : ?>
			<div class="stm-register-as-dealer form-group form-checker mvl-form-checker">
				<label>
					<input type="checkbox" name="register_as_dealer" value="1"/>
					<span><?php esc_html_e( 'Sign Up as a Dealer', 'motors-car-dealership-classified-listings-pro' ); ?></span>
				</label>
			</div>
		<?php endif; ?>
		<script>
			(function() {
				window.ajaxurl = window.ajaxurl || '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>';

				var isSubmittingForm = false;

				window.submitRegisterForm = function(form) {
					if (isSubmittingForm) {
						return false;
					}

					if (typeof jQuery === 'undefined') {
						console.error('jQuery is not loaded');
						return false;
					}

					var $ = jQuery;
					isSubmittingForm = true;

					var formData = new FormData(form[0]);
					formData.append('action', 'stm_custom_register');
					var ajaxUrl = window.ajaxurl;

					$.ajax({
						type: "POST",
						url: ajaxUrl,
						dataType: 'json',
						data: formData,
						processData: false,
						contentType: false,
						beforeSend: function () {
							form.find('input').removeClass('form-error');
							form.find('.stm-listing-loader').addClass('visible');
							$('.stm-validation-message').empty();
							form.find('input[type="submit"], button[type="submit"]').prop('disabled', true);
						},
						success: function (data) {
							isSubmittingForm = false;

							if (data.user_html) {
								$('#stm_user_info').append(data.user_html);
								$('.stm-not-disabled, .stm-not-enabled').slideUp('fast', function () {
									$('#stm_user_info').slideDown('fast');
								});
								$("html, body").animate({scrollTop: $('.stm-form-checking-user').offset().top}, "slow");
								$('.stm-form-checking-user button[type="submit"]').removeClass('disabled').addClass('enabled');
							}

							if (data.restricted) {
								$('.btn-add-edit').remove();
							}

							form.find('.stm-listing-loader').removeClass('visible');

							if (data.errors) {
								for (var err in data.errors) {
									form.find('input[name=' + err + ']').addClass('form-error');
								}
							}

							if (data.plans_select && $('#user_plans_select_wrap').length > 0) {
								$('#user_plans_select_wrap').html(data.plans_select);
								$('#user_plans_select_wrap select').select2();
							}

							if (data.redirect_url) {
								window.location = data.redirect_url;
								return;
							}

							if (data.message) {
								var message = $('<div class="stm-message-ajax-validation heading-font">' + data.message + '</div>').hide();
								form.find('.stm-validation-message').append(message);
								message.slideDown('fast');
							}

							setTimeout(function() {
								form.find('input[type="submit"], button[type="submit"]').prop('disabled', false);
							}, 1000);
						},
						error: function() {
							isSubmittingForm = false;
							form.find('.stm-listing-loader').removeClass('visible');
							form.find('input[type="submit"], button[type="submit"]').prop('disabled', false);
						}
					});

					return false;
				};
			})();
		</script>
		<div class="mvl-form-field field-full-width form-group form-group-submit mvl-form-group-submit">
			<?php if ( ! empty( $recaptcha_enabled ) && $recaptcha_enabled && ! empty( $recaptcha_public_key ) && ! empty( $recaptcha_secret_key ) ) : ?>
				<script>
					window.onSubmitPageRegister = function(token) {
						if (typeof jQuery === 'undefined' || typeof submitRegisterForm === 'undefined') {
							console.error('Required dependencies not loaded');
							return false;
						}
						return submitRegisterForm(jQuery('#page-register-form'));
					};
				</script>
				<input class="g-recaptcha heading-font mvl-btn mvl-primary-btn field-full-width" 
					data-sitekey="<?php echo esc_attr( $recaptcha_public_key ); ?>"
					data-callback='onSubmitPageRegister' 
					type="submit"
					value="<?php echo esc_attr( $button_text ); ?>"
					disabled/>
			<?php else : ?>
				<script>
					jQuery(document).ready(function($) {
						$('#page-register-form').off('submit').on('submit', function(e) {
							e.preventDefault();
							e.stopImmediatePropagation();
							return typeof submitRegisterForm !== 'undefined' ? submitRegisterForm($(this)) : false;
						});
					});
				</script>
				<input class="heading-font mvl-btn mvl-primary-btn field-full-width" type="submit" value="<?php echo esc_attr( $button_text ); ?>"<?php echo $show_terms ? ' disabled="disabled"' : ''; ?> />
			<?php endif; ?>
			<span class="stm-listing-loader"><i class="motors-icons-load1"></i></span>
		</div>

		<?php
		if ( apply_filters( 'mvl_is_addon_enabled', false, 'social_login' ) ) {
			echo do_shortcode( '[motors_social_login action="sign-up"]' );
		}
		?>

			<div class="stm-validation-message"></div>

			<?php do_action( 'stm_after_signup_form' ); ?>
		</form>
	</div>
</div>
