<?php
defined( 'ABSPATH' ) || exit;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\Config;
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Config\FormConfig;

mvl_enqueue_header_scripts_styles( array( 'mvl-forms' ) );

if ( ! is_user_logged_in() ) {
	die( 'You are not logged in' );
} else {
	/** @var FormConfig $form_config */
	$form_config    = Config::instance_of( 'become_dealer' );
	$form_data      = $form_config->data();
	$fields         = $form_data['fields'] ?? array();
	$saved_values   = $form_config->get_values();
	$form_slug      = $form_config->get_snake_case_class_name();
	$button_value   = $form_config->get_button_text( $form_slug . '_submit_become_dealer', $saved_values, $fields );
	$user_data      = wp_get_current_user();
	$user_current   = get_queried_object();
	$user_id        = $user_data->ID;
	$user           = apply_filters( 'stm_get_user_custom_fields', $user_id );
	$applied_before = $user['stm_message_to_user'];
	$is_preview     = ! empty( $args['is_preview'] );
	if ( ! $is_preview && esc_html__( 'Your review is under submission', 'motors' ) === $applied_before ) { ?>
		<?php
		$stm_payment_enabled = apply_filters( 'mvl_payment_enabled', array() );

		if ( ! empty( $stm_payment_enabled['enabled'] ) ) {
			$payment_status          = $user['stm_payment_status'];
			$user_submission_message = esc_html__( 'Your review is under submission', 'motors' );

			if ( 'completed' === $payment_status ) {
				$user_submission_message = esc_html__( 'Your review is under submission. Paypal status - Completed', 'motors' );
			} elseif ( 'pending' === $payment_status ) {
				$user_submission_message = esc_html__( 'Your review is under submission. Paypal status - Pending', 'motors' );
			}

			if ( ! empty( $_GET['stm_payment'] ) ) {
				$user_submission_message = esc_html__( 'Your review is under submission. Redirecting to Paypal', 'motors' );
				$payment_status          = 'pending';
				?>
				<script>
					jQuery(window).on('load', function(){
						window.location.href = "<?php echo esc_url( apply_filters( 'mvl_generate_payment', '' ) ); ?>";
					})
				</script>
				<?php
			}

			update_user_meta( $user_id, 'stm_payment_status', $payment_status );
			?>

			<div class="alert alert-info heading-font"><i class="fas fa-check"></i><?php echo esc_attr( $user_submission_message ); ?></div>
			<?php
		} else {
			?>
			<div class="alert alert-info heading-font"><i class="fas fa-check"></i><?php esc_html_e( 'Your review is under submission', 'motors' ); ?></div>
			<?php
		}
		?>
	<?php } else { ?>
		<?php if ( ! empty( $applied_before ) && ! $is_preview ) : ?>
			<div class="alert alert-warning heading-font"><i class="fas fa-info"></i><?php echo esc_attr( $applied_before ); ?></div>
		<?php endif; ?>

		<?php
		$stm_errors         = false;
		$stm_errors_message = '';
		$company_name       = ( ! empty( $_POST['stm_company_name'] ) ) ? sanitize_text_field( $_POST['stm_company_name'] ) : $user['stm_company_name'];
		$license            = ( ! empty( $_POST['stm_licence'] ) ) ? sanitize_text_field( $_POST['stm_licence'] ) : $user['stm_company_license'];
		$location           = ( ! empty( $_POST['stm_location'] ) ) ? sanitize_text_field( $_POST['stm_location'] ) : $user['location'];
		$location_lat       = ( ! empty( $_POST['stm_lat'] ) ) ? sanitize_text_field( $_POST['stm_lat'] ) : $user['location_lat'];
		$location_lng       = ( ! empty( $_POST['stm_lng'] ) ) ? sanitize_text_field( $_POST['stm_lng'] ) : $user['location_lng'];
		$sales_hours        = ( ! empty( $_POST['stm_sales_hours'] ) ) ? sanitize_text_field( $_POST['stm_sales_hours'] ) : $user['stm_sales_hours'];
		$notes              = ( ! empty( $_POST['stm_notes'] ) ) ? sanitize_text_field( $_POST['stm_notes'] ) : $user['stm_seller_notes'];

		$required_fields = array(
			'stm_company_name' => esc_html__( 'Company name', 'motors' ),
			'stm_licence'      => esc_html__( 'Company license', 'motors' ),
			'stm_location'     => esc_html__( 'Location', 'motors' ),
		);

		foreach ( $required_fields as $required_fields_key => $required_field ) {
			if ( empty( $_POST[ $required_fields_key ] ) ) {
				$stm_errors = true;
			}
		}

		$demo = apply_filters( 'stm_site_demo_mode', false );
		if ( $demo ) {
			$stm_errors         = true;
			$stm_errors_message = esc_html__( 'Site is on demo mode', 'motors' );
		}

		if ( ! $stm_errors && empty( $stm_errors_message ) ) {

			if ( class_exists( '\MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers\FormFieldsHandler' ) ) {
				\MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers\FormFieldsHandler::save_form_fields_to_user_meta(
					$user_id,
					'become_dealer'
				);
			}

			update_user_meta( $user_id, 'stm_message_to_user', esc_html__( 'Your review is under submission', 'motors' ) );

			if ( $user_id === $user_current->ID ) {
				if ( ! empty( $_FILES['stm-avatar'] ) && ! empty( $_FILES['stm-avatar']['name'] ) ) {
					$file    = $_FILES['stm-avatar'];
					$allowed = array( 'jpg', 'jpeg', 'png' );
					if ( is_array( $file ) && ! empty( $file['name'] ) ) {
						$ext = pathinfo( $file['name'] );
						$ext = $ext['extension'];
						if ( in_array( $ext, $allowed, true ) ) {

							$upload_dir  = wp_upload_dir();
							$upload_url  = $upload_dir['url'];
							$upload_path = $upload_dir['path'];

							if ( ! function_exists( 'wp_handle_upload' ) ) {
								require_once ABSPATH . 'wp-admin/includes/file.php';
							}
							$original_file = wp_handle_upload( $file, array( 'test_form' => false ) );

							if ( ! is_wp_error( $original_file ) ) {
								$image_user    = $original_file['file'];
								$image_cropped = image_make_intermediate_size( $image_user, 236, 60, true );

								if ( file_exists( $image_user ) ) {
									unlink( $image_user );
								}

								$user_new_image_url  = $upload_url . '/' . $image_cropped['file'];
								$user_new_image_path = $upload_path . '/' . $image_cropped['file'];

								$user_old_avatar = get_the_author_meta( 'stm_dealer_logo_path', $user_id );
								if ( ! empty( $user_old_avatar ) && $user_new_image_path !== $user_old_avatar && file_exists( $user_old_avatar ) ) {

									$args     = array(
										'meta_key'     => 'stm_dealer_logo_path',
										'meta_value'   => $user_old_avatar,
										'meta_compare' => '=',
										'exclude'      => array( $user_id ),
									);
									$users_db = get_users( $args );
									if ( empty( $users_db ) ) {
										unlink( $user_old_avatar );
									}
								}

								$user['image'] = $user_new_image_url;

								update_user_meta( $user_id, 'stm_dealer_logo', $user_new_image_url );
								update_user_meta( $user_id, 'stm_dealer_logo_path', $user_new_image_path );

							}
						} else {
							$stm_errors         = true;
							$stm_errors_message = esc_html__( 'Please load image with right extension (jpg, jpeg, png)', 'motors' );
						}
					}
				}

				$form_slug  = $form_config->get_snake_case_class_name();
				$smart_tags = array(
					'user_id'    => $user_current->data->ID,
					'user_login' => $user_current->data->user_login,
				);

				$helper_class = '\MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers\FormSubmission';
				if ( class_exists( $helper_class ) ) {
					$built = $helper_class::build( $form_slug, $_POST, $_FILES, $smart_tags );
					if ( isset( $built['smart_tags'] ) && is_array( $built['smart_tags'] ) ) {
						$smart_tags = $built['smart_tags'];
					}
				}

				do_action(
					'mvl_send_email',
					array(
						'config'          => 'become_dealer_request',
						'to'              => get_bloginfo( 'admin_email' ),
						'smart_tags_args' => $smart_tags,
					)
				);
			}

			wp_cache_flush();

			?>
			<div class="alert alert-success" style="margin-bottom:30px;">
				<?php esc_html_e( 'Account data saved. Reloading the page.', 'motors' ); ?>
			</div>
			<script type="text/javascript">
				window.location.href += '&stm_payment=1';
			</script>
			<?php
		}

		if ( $stm_errors && ! empty( $stm_errors_message ) ) {
			?>
			<div class="alert alert-danger"><?php echo esc_html( $stm_errors_message ); ?></div>
			<?php
		}

		?>

		<h4 class="stm-seller-title"><?php esc_html_e( 'Become a dealer', 'motors' ); ?></h4>

		<div class="stm-my-profile-settings stm-become-a-dealer mvl-fe-form mvl-fe-form-become-dealer">
			<form
				action="<?php echo esc_url( add_query_arg( array( 'become_dealer' => 1 ), apply_filters( 'stm_get_author_link', '' ) ) ); ?>"
				method="post" enctype="multipart/form-data" autocomplete="off">

				<div class="clearfix stm-image-unit">
					<div class="image">
						<?php if ( ! empty( $user['logo'] ) ) : ?>
							<img src="<?php echo esc_url( $user['logo'] ); ?>" class="img-responsive"/>
						<?php else : ?>
							<div class="stm-empty-avatar-icon"><i class="motors-icons-user"></i></div>
						<?php endif; ?>
					</div>
					<div class="stm-upload-new-avatar">
						<div class="heading-font"><?php esc_html_e( 'Upload your company logo', 'motors' ); ?></div>
						<div class="stm-new-upload-area clearfix">
							<a href="#" class="button stm-choose-file"><?php esc_html_e( 'Choose file', 'motors' ); ?></a>

							<div class="stm-new-file-label"><?php esc_html_e( 'No File Chosen', 'motors' ); ?></div>
							<input type="file" name="stm-avatar"/>

						</div>
						<div class="stm-label"><?php esc_html_e( 'JPEG or PNG minimal 236x60px', 'motors' ); ?></div>
					</div>
				</div>

				<div class="stm-change-block">
					<div class="title">
						<div class="heading-font"><?php esc_html_e( 'Main Information', 'motors' ); ?></div>
					</div>
					<div class="main-info-settings">
						<div class="mvl-form-inner">
							<?php
							if ( $form_config instanceof FormConfig ) {
								foreach ( $fields as $field_id => $field_config ) {
									$form_config->render_field( $field_id, $field_config, $saved_values, array( 'header', 'button' ) );
								}
							}
							?>
						</div>
					</div>
				</div>
				<input class="mvl-btn mvl-primary-btn" type="submit" value="<?php echo esc_attr( $button_value ); ?>"/>

			</form>
		</div>
		<?php
	}
}
?>

<script type="text/javascript">
	jQuery(document).ready(function () {
		var $ = jQuery;
		$('body').on('change', 'input[name="stm-avatar"]', function () {
			var length = $(this)[0].files.length;

			if (length == 1) {
				$('.stm-new-file-label').text($(this).val());
			} else {
				$('.stm-new-file-label').text('<?php esc_html_e( 'No File Chosen', 'motors' ); ?>');
			}

		});
	})
</script>
