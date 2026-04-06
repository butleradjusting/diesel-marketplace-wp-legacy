<?php
global $listing_id;

$listing_id = ( is_null( $listing_id ) ) ? get_the_ID() : $listing_id;

$stock_number = get_post_meta( $listing_id, 'stock_number', true );
$car_brochure = get_post_meta( $listing_id, 'car_brochure', true );
$vin_number   = get_post_meta( $listing_id, 'vin_number', true );

$style_class = ( 'default' === $actions_style ) ? 'single-car-actions' : 'single-car-actions-' . $actions_style;
$item_class  = ( 'default' === $actions_style ) ? 'car-action-unit' : 'actions-item actions-item-style-' . $actions_style;
?>
<!-- only visible in Elementor editor when the widget is empty -->
<div class="stm-elementor-editor-preview-icon" style="margin-bottom: -30px;">
	<i class="fas fa-toggle-on" style="font-size: 30px;"></i>
	<p style="margin: 0;"><?php echo esc_html__( 'Actions', 'motors-car-dealership-classified-listings-pro' ); ?></p>
</div>
<style>
	.stm-elementor-editor-preview-icon {
		display: none;
	}

	.elementor-editor-active .elementor-widget-empty .stm-elementor-editor-preview-icon {
		display: block !important;
		text-align: center;
		max-width: fit-content;
		margin: 0 auto;
		padding: 10px;
	}
</style>

<div class="<?php echo esc_attr( $style_class ); ?>">
	<ul class="list-unstyled clearfix">
		<?php if ( ! empty( $show_added_date ) && 'yes' === $show_added_date ) : ?>
			<li class="added-date-action">
				<?php $date_class = ( 'default' === $actions_style ) ? 'added_date' : 'added_date_style_button'; ?>
				<span class="<?php echo esc_attr( $date_class ); ?>">
					<i class="far fa-clock"></i>
					<span class="added_date_info">
						<span class="added_date_info_text">
						<?php
						echo esc_html__( 'ADDED: ', 'motors-car-dealership-classified-listings-pro' );
						?>
						</span>
						<?php
						printf(
							esc_html( get_the_modified_date( 'F d, Y' ) )
						);
						?>
					</span>
				</span>
			</li>

			<?php if ( 'delimiters' === $actions_style ) : ?>
				<span class="delimiter"></span>
			<?php endif; ?>

		<?php endif; ?>

		<!--Stock num-->
		<?php if ( ! empty( $stock_number ) && ! empty( $show_stock ) && 'yes' === $show_stock ) : ?>
			<li>
				<div class="stock-num heading-font"><span><?php echo esc_html__( 'stock', 'motors-car-dealership-classified-listings-pro' ); ?>
						# </span><?php echo esc_attr( $stock_number ); ?></div>
			</li>

			<?php if ( 'delimiters' === $actions_style ) : ?>
				<span class="delimiter"></span>
			<?php endif; ?>

			<?php if ( 'default' === $actions_style ) : ?>
				<span class="spacer"></span>
			<?php endif; ?>

		<?php endif; ?>

		<!--Loan Calculator-->
		<?php if ( ! empty( $show_calculator ) && 'yes' === $show_calculator ) : ?>
			<li>
				<a href="#" class="<?php echo esc_attr( $item_class ); ?>" data-toggle="modal" data-target="#get-car-calculator">
					<i class="motors-icons-percentage"></i>
					<span class="stm-item-title"><?php esc_html_e( 'Loan Calculator', 'motors-car-dealership-classified-listings-pro' ); ?></span>
				</a>
			</li>

			<?php if ( 'delimiters' === $actions_style ) : ?>
				<span class="delimiter"></span>
			<?php endif; ?>

		<?php endif; ?>

		<!--VIN-->
		<?php
		if ( defined( 'STM_MOTORS_VIN_DECODERS_PATH' ) && $show_vin ) :
			if ( ! has_action( 'wp_footer', 'stm_vin_add_modal' ) ) {
				add_action( 'wp_footer', 'stm_vin_add_modal' );
			}
			?>
			<li>
				<a href="#" class="report_button <?php echo esc_attr( $item_class ); ?>" data-toggle="modal" data-vin="<?php echo esc_attr( $vin_number ); ?>">
					<i class="far fa-check-square"></i>
					<span class="stm-item-title"><?php esc_html_e( 'VIN report', 'motors-car-dealership-classified-listings-pro' ); ?></span>
				</a>
			</li>

			<?php if ( 'delimiters' === $actions_style ) : ?>
				<span class="delimiter"></span>
			<?php endif; ?>

		<?php endif; ?>

		<!--Schedule-->
		<?php if ( ! empty( $show_test_drive ) && 'yes' === $show_test_drive ) : ?>
			<li>
				<a href="#" class="<?php echo esc_attr( $item_class ); ?> stm-schedule" data-toggle="modal" data-target="#test-drive">
					<i class="motors-icons-steering_wheel"></i>
					<span class="stm-item-title"><?php esc_html_e( 'Schedule Test Drive', 'motors-car-dealership-classified-listings-pro' ); ?></span>
				</a>
			</li>

			<?php if ( 'delimiters' === $actions_style ) : ?>
				<span class="delimiter"></span>
			<?php endif; ?>

		<?php endif; ?>

		<!--Compare-->
		<?php if ( ! empty( $show_compare ) && 'yes' === $show_compare ) : ?>
			<li data-compare-id="<?php echo esc_attr( $listing_id ); ?>">
				<a href="#" class="<?php echo esc_attr( $item_class ); ?> add-to-compare stm-added"
				style="display: none;"
				data-id="<?php echo esc_attr( $listing_id ); ?>"
				data-action="remove"
				data-post-type="<?php echo esc_attr( get_post_type( $listing_id ) ); ?>">
					<i class="motors-icons-added stm-unhover"></i>
					<span class="stm-unhover stm-item-title"><?php esc_html_e( 'in compare list', 'motors-car-dealership-classified-listings-pro' ); ?></span>
					<div class="stm-show-on-hover">
						<i class="motors-icons-remove"></i>
						<span class="stm-item-title"><?php esc_html_e( 'Remove from list', 'motors-car-dealership-classified-listings-pro' ); ?></span>
					</div>
				</a>
				<a href="#" class="<?php echo esc_attr( $item_class ); ?> add-to-compare" data-id="<?php echo esc_attr( $listing_id ); ?>" data-action="add" data-post-type="<?php echo esc_attr( get_post_type( $listing_id ) ); ?>">
					<i class="motors-icons-add"></i>
					<span class="stm-item-title"><?php esc_html_e( 'Add to compare', 'motors-car-dealership-classified-listings-pro' ); ?></span>
				</a>
			</li>

			<?php if ( 'delimiters' === $actions_style ) : ?>
				<span class="delimiter"></span>
			<?php endif; ?>

		<?php endif; ?>

		<!--PDF-->
		<?php if ( ! empty( $show_pdf ) && 'yes' === $show_pdf ) : ?>
			<?php if ( ! empty( $car_brochure ) ) : ?>
				<li>
					<a
							href="<?php echo esc_url( wp_get_attachment_url( $car_brochure ) ); ?>"
							class="<?php echo esc_attr( $item_class ); ?> stm-brochure"
							title="<?php esc_attr_e( 'Download brochure', 'motors-car-dealership-classified-listings-pro' ); ?>"
							download>
						<i class="motors-icons-brochure"></i>
						<span><?php ( apply_filters( 'stm_is_listing_five', false ) ) ? esc_html_e( 'PDF brochure', 'motors-car-dealership-classified-listings-pro' ) : esc_html_e( 'Car brochure', 'motors-car-dealership-classified-listings-pro' ); ?></span>
					</a>
				</li>

				<?php if ( 'delimiters' === $actions_style ) : ?>
					<span class="delimiter"></span>
				<?php endif; ?>

			<?php endif; ?>
		<?php endif; ?>


		<!--Share-->
		<?php if ( ! empty( $show_share ) && 'yes' === $show_share ) : ?>
			<li class="stm-shareble">

				<a
						href="#"
						class="<?php echo esc_attr( $item_class ); ?> stm-share"
						title="<?php esc_attr_e( 'Share this', 'motors-car-dealership-classified-listings-pro' ); ?>"
						download>
					<i class="motors-icons-share"></i>
					<span class="stm-item-title"><?php esc_html_e( 'Share this', 'motors-car-dealership-classified-listings-pro' ); ?></span>
				</a>

				<?php if ( function_exists( 'ADDTOANY_SHARE_SAVE_KIT' ) ) : ?>
					<div class="stm-a2a-popup">
						<?php echo wp_kses_post( apply_filters( 'stm_add_to_any_shortcode', $listing_id ) ); ?>
					</div>
				<?php endif; ?>
			</li>

			<?php if ( 'delimiters' === $actions_style ) : ?>
				<span class="delimiter"></span>
			<?php endif; ?>

		<?php endif; ?>

		<!--Print button-->
		<?php if ( ! empty( $show_print_btn ) && 'yes' === $show_print_btn ) : ?>
			<li>
				<a href="javascript:window.print()" class="<?php echo esc_attr( $item_class ); ?> stm-car-print">
					<i class="fas fa-print"></i>
					<span class="stm-item-title"><?php echo esc_html__( 'Print page', 'motors-car-dealership-classified-listings-pro' ); ?></span>
				</a>
			</li>

			<?php if ( 'delimiters' === $actions_style ) : ?>
				<span class="delimiter"></span>
			<?php endif; ?>

		<?php endif; ?>
	</ul>
</div>
