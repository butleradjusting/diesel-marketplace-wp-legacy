<?php
defined( 'ABSPATH' ) || exit;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Page;

$active_page    = Page::instance()->get_active_page();
$first_page     = Page::instance()->get_first_page();
$form_config_id = $active_page ? $active_page->get_slug() : ( $first_page ? $first_page->get_slug() : '' );
?>
<div class="mvl-form-preview" data-kit-id="<?php echo esc_attr( $form_config_id ); ?>">
	<div class="mvl-form-preview-header">
		<div class="mvl-form-preview-header-col">
			<span class="mvl-form-preview-header-text">
				<?php esc_html_e( 'Preview', 'motors-car-dealership-classified-listings-pro' ); ?>
			</span>
			<div class="mvl-form-preview-mode active" data-mode="desktop" title="<?php esc_attr_e( 'Desktop View', 'motors-car-dealership-classified-listings-pro' ); ?>">
				<i class="motors-icons-desktop"></i>
			</div>
			<div class="mvl-form-preview-mode" data-mode="mobile" title="<?php esc_attr_e( 'Mobile View', 'motors-car-dealership-classified-listings-pro' ); ?>">
				<i class="motors-icons-mobile"></i>
			</div>
		</div>
		<div class="mvl-form-preview-header-col">
			<div class="mvl-form-preview-header-reset mvl-btn mvl-secondary-btn mvl-short-btn" title="<?php esc_attr_e( 'Refresh Preview', 'motors-car-dealership-classified-listings-pro' ); ?>">
				<i class="motors-icons-reverse"></i>
			</div>
		</div>
	</div>
	<div class="mvl-form-preview-body">
		<div class="mvl-form-preview-body-inner">
			<div class="mvl-forms-editor-preview-content"></div>
		</div>
	</div>
</div>
