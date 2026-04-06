<div class="mvl-forms-editor-content-body-page-header">
	<div class="mvl-forms-editor-content-body-page-title-wrapper">
		<div class="mvl-forms-editor-content-body-page-title">
			<?php echo esc_html( $menu_item_page->get_title() ); ?>
		</div>
	</div>
	<div class="mvl-forms-editor-content-body-page-header-actions">
		<button 
			class="mvl-secondary-btn" 
			type="submit" 
			data-action="reset" 
			data-pageid="<?php echo esc_attr( $menu_item_page->get_slug() ); ?>"
			data-confirmation-title="<?php esc_attr_e( 'Reset Form', 'motors-car-dealership-classified-listings-pro' ); ?>"
			data-confirmation-message="<?php esc_attr_e( 'Are you sure you want to reset this form? All changes will be lost.', 'motors-car-dealership-classified-listings-pro' ); ?>"
			data-confirmation-accept="<?php esc_attr_e( 'Cancel', 'motors-car-dealership-classified-listings-pro' ); ?>"
			data-confirmation-cancel="<?php esc_attr_e( 'Reset', 'motors-car-dealership-classified-listings-pro' ); ?>"
			data-confirmation-delete-btn-icon="">
			<?php esc_html_e( 'Reset', 'motors-car-dealership-classified-listings-pro' ); ?>
		</button>
		<button 
			class="mvl-primary-btn" 
			type="submit" 
			data-action="save" 
			data-pageid="<?php echo esc_attr( $menu_item_page->get_slug() ); ?>">
			<?php esc_html_e( 'Save', 'motors-car-dealership-classified-listings-pro' ); ?>
		</button>
	</div>
</div>
