<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="mvl-edit-modal">
	<div class="mvl-edit-modal-overlay"></div>
	<div class="mvl-edit-modal-content">
		<div class="mvl-edit-modal-header">
			<h2 class="mvl-edit-modal-title"><?php esc_html_e( 'Edit Field', 'motors-car-dealership-classified-listings-pro' ); ?></h2>
			<button type="button" class="mvl-edit-modal-close" aria-label="<?php esc_attr_e( 'Close', 'motors-car-dealership-classified-listings-pro' ); ?>">
				<i class="motors-icons-mvl-close"></i>
			</button>
		</div>
		<div class="mvl-edit-modal-body">
			<form id="mvl-edit-field-form">
			</form>
		</div>
		<div class="mvl-edit-modal-footer">
			<button type="button" class="mvl-secondary-btn mvl-edit-modal-cancel" 
				data-confirmation-title="<?php esc_attr_e( 'Discard Changes?', 'motors-car-dealership-classified-listings-pro' ); ?>" 
				data-confirmation-message="<?php esc_attr_e( 'You have unsaved changes. Are you sure you want to discard them?', 'motors-car-dealership-classified-listings-pro' ); ?>" 
				data-confirmation-accept="<?php esc_attr_e( 'Keep Editing', 'motors-car-dealership-classified-listings-pro' ); ?>" 
				data-confirmation-cancel="<?php esc_attr_e( 'Discard', 'motors-car-dealership-classified-listings-pro' ); ?>">
				<?php esc_html_e( 'Cancel', 'motors-car-dealership-classified-listings-pro' ); ?>
			</button>
			<button type="button" class="mvl-primary-btn mvl-edit-modal-save"><?php esc_html_e( 'Save Changes', 'motors-car-dealership-classified-listings-pro' ); ?></button>
		</div>
	</div>
</div>
