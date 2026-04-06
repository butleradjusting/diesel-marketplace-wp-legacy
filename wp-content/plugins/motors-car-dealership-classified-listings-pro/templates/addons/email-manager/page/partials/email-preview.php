<?php
use MotorsVehiclesListing\Pro\Addons\EmailManager\Page;
$template_config_id = Page::instance()
->get_active_page()
->get_menu_item()
->get_menu()
->get_slug() === 'main' ? Page::instance()->get_active_page()->get_slug() : Page::instance()->get_first_page()->get_slug();
?>
<div class="mvl-email-preview" data-kit-id="<?php echo esc_attr( $template_config_id ); ?>">
	<div class="mvl-email-preview-header">
		<div class="mvl-email-preview-header-col">
			<span class="mvl-email-preview-header-text">
				<?php echo esc_html__( 'Preview', 'stm_vehicles_listing' ); ?>
			</span>
			<i class="motors-icons-desktop mvl-email-manager-preview-mode active" data-mode="desktop"></i>
			<i class="motors-icons-mobile mvl-email-manager-preview-mode" data-mode="mobile"></i>
		</div>
		<div class="mvl-email-preview-header-col">
			<div class="mvl-email-preview-header-reset">
				<i class="motors-icons-mvl-refresh"></i>
			</div>
			<div class="mvl-primary-btn" data-action="test">
				<?php echo esc_html__( 'Send Test', 'stm_vehicles_listing' ); ?>
			</div>
		</div>
	</div>
	<div class="mvl-email-preview-body">
		<div class="mvl-email-preview-body-inner">
			<iframe class="mvl-email-manager-preview-iframe"></iframe>
		</div>
	</div>
</div>
