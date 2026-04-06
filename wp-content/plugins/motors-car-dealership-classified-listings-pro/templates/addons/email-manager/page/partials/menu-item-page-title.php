<div class="mvl-email-manager-content-body-page-header">
	<div class="mvl-email-manager-content-body-page-title-wrapper">
		<div class="mvl-email-manager-content-body-page-title">
			<span data-part="page-title">
				<?php echo esc_html( $menu_item_page->get_title() ); ?>
			</span>
			<?php if ( $menu_item_page->get_description() ) : ?>
				<span data-part="page-description">
					<?php echo esc_html( $menu_item_page->get_description() ); ?>
				</span>
			<?php endif; ?>
		</div>
	</div>
	<div class="mvl-email-manager-content-body-page-header-actions">
		<button class="mvl-secondary-btn" type="submit" data-action="reset" data-pageid="<?php echo esc_attr( $menu_item_page->get_slug() ); ?>"><?php echo esc_html__( 'Reset', 'stm_vehicles_listings' ); ?></button>
		<button class="mvl-primary-btn" type="submit" data-action="save" data-pageid="<?php echo esc_attr( $menu_item_page->get_slug() ); ?>"><?php echo esc_html__( 'Save', 'stm_vehicles_listings' ); ?></button>
	</div>
</div>
