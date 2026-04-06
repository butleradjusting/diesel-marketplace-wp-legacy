<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="mvl-forms-editor-icons-popup">
	<div class="mvl-forms-editor-icons-popup-header">
		<div class="mvl-forms-editor-icons-popup-header-title">
			<span class="mvl-back-to-fields">
				<i class="fa-solid fa-chevron-left"></i> 
				<?php echo esc_html__( 'Icons', 'motors-car-dealership-classified-listings-pro' ); ?>
			</span>
		</div>
		<button type="button" class="mvl-forms-editor-icons-popup-close">
			<i class="motors-icons-close-times"></i>
		</button>
	</div>
	<div class="mvl-forms-editor-icons-popup-inner">
		<?php do_action( 'stm_listings_load_template', 'listing-manager/parts/modals/icons' ); ?>
	</div>
	<div class="mvl-forms-editor-icons-popup-footer">
		<button type="button" id="mvl-cancel-icons-modal" class="mvl-secondary-btn">
			<?php echo esc_html__( 'Cancel', 'motors-car-dealership-classified-listings-pro' ); ?>
		</button>
	</div>
</div>
