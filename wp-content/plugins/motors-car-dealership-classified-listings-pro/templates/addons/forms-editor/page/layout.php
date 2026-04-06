<?php
use MotorsVehiclesListing\Pro\Addons\FormsEditor\Page;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<title><?php echo esc_html( Page::instance()->get_meta_title() ); ?></title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php foreach ( Page::instance()->get_styles() as $id => $css_url ) : ?>
		<link id="<?php echo esc_attr( $id ); ?>-style" rel="stylesheet" href="<?php echo esc_url( $css_url ); ?>" type="text/css" media="all"> <?php // phpcs:ignore ?>
	<?php endforeach; ?>
</head>
<body <?php Page::instance()->body_class(); ?>>
	<div id="mvl-forms-editor">
		<div class="mvl-forms-editor-page">
			<div class="mvl-forms-editor-wrapper">
				<div class="mvl-forms-editor-sidebar">
					<div class="mvl-forms-editor-sidebar-header">
						<a class="mvl-forms-editor-sidebar-back-link" href="<?php echo esc_url( Page::instance()->get_back_link() ); ?>">
							<i class="fa-solid fa-arrow-left"></i>
						</a>
						<div class="mvl-forms-editor-sidebar-title">
							<?php echo esc_html( Page::instance()->get_title() ); ?>
						</div>
					</div>
					<div class="mvl-forms-editor-sidebar-content">
						<div class="mvl-forms-editor-sidebar-menu-wrapper">
							<div class="mvl-forms-editor-sidebar-menu">
							<?php foreach ( Page::instance()->get_menus() as $menu_slug => $_menu ) : ?>
								<?php if ( ! empty( $_menu->get_name() ) ) : ?>
									<span class="mvl-forms-editor-menu-name"><?php echo esc_html( $_menu->get_name() ); ?></span>
								<?php endif; ?>
								<ul class="mvl-forms-editor-menu-list">
									<?php foreach ( $_menu->get_items() as $item_slug => $item ) : ?>
									<li data-pageid="<?php echo esc_attr( $item->get_slug() ); ?>" class="mvl-forms-editor-menu-item<?php echo $item->is_active() ? ' active' : ''; ?> <?php echo esc_attr( $item->get_slug() ); ?>">
										<a href="<?php echo esc_url( $item->get_link() ); ?>">
											<?php echo esc_html( $item->get_name() ); ?>
										</a>
									</li>
									<?php endforeach; ?>
								</ul>
							<?php endforeach; ?>
							</div>
						</div>
					</div>
				</div>
				<div class="mvl-forms-editor-content">
					<form class="mvl-forms-editor-form-panel" action="" method="post">
						<div class="mvl-forms-editor-content-body">
							<div class="mvl-forms-editor-elements-panel">
								<?php do_action( 'stm_listings_load_template', 'addons/forms-editor/page/partials/elements-sidebar' ); ?>
							</div>
							<div class="mvl-forms-editor-content-body-inner">
							<?php
							foreach ( Page::instance()->get_menu_pages() as $menu_page ) :
								?>
								<div class="mvl-forms-editor-content-body-page <?php echo $menu_page->is_active() ? 'active ' : ''; ?><?php echo esc_attr( $menu_page->get_slug() ); ?>"  data-pageid="<?php echo esc_attr( $menu_page->get_slug() ); ?>">
									<?php $menu_page->the_title(); ?>
									<div class="mvl-forms-editor-content-body-page-text">
										<div class="mvl-forms-editor-content-body-page-text-inner" data-kit="<?php echo esc_attr( $menu_page->get_slug() ); ?>">
											<?php Page::instance()->render_form_fields( $menu_page->get_slug() ); ?>
										</div>
									</div>
								</div>
								<?php
							endforeach;
							?>
							<div class="mvl-forms-editor-content-body-card">
								<?php do_action( 'stm_listings_load_template', 'addons/forms-editor/page/partials/form-editor-preview' ); ?>
							</div>
						</div>
					</div>
						<input type="hidden" name="nonce" value="<?php echo esc_html( wp_create_nonce( 'mvl_forms_editor' ) ); ?>">
					</form>
				</div>
			</div>
	</div>
</div>

<div class="mvl-forms-editor-save-progress" data-status="progress" data-show="false">
	<span class="loader"></span>
	<span class="mvl-forms-editor-save-progress-text"><?php esc_html_e( 'Save in progress...', 'motors-car-dealership-classified-listings-pro' ); ?></span>
</div>

<?php do_action( 'stm_listings_load_template', 'addons/forms-editor/page/partials/modals/edit-modal' ); ?>
<?php do_action( 'stm_listings_load_template', 'listing-manager/parts/modals/confirmation' ); ?>
<?php do_action( 'stm_listings_load_template', 'addons/forms-editor/page/partials/modals/icons-modal' ); ?>

<script>
	var mvlFormsEditorConfig = {
		ajaxurl: '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>',
		nonce: '<?php echo esc_js( wp_create_nonce( 'mvl_forms_editor_nonce' ) ); ?>',
		fieldSchemas: <?php echo wp_json_encode( \MotorsVehiclesListing\Pro\Addons\FormsEditor\FieldTypeSchema::get_all_schemas() ); ?>,
		customFields: <?php echo wp_json_encode( \MotorsVehiclesListing\Pro\Addons\FormsEditor\FieldTypeSchema::get_custom_fields() ); ?>,
		availableElements: <?php echo wp_json_encode( Page::instance()->get_available_elements() ); ?>,
		editModalStrings: <?php echo wp_json_encode( \MotorsVehiclesListing\Pro\Addons\FormsEditor\FieldTypeSchema::get_edit_modal_strings() ); ?>,
		strings: {
			saveInProgress: '<?php echo esc_js( __( 'Save in progress...', 'motors-car-dealership-classified-listings-pro' ) ); ?>',
			resetInProgress: '<?php echo esc_js( __( 'Reset in progress...', 'motors-car-dealership-classified-listings-pro' ) ); ?>',
			saveSuccess: '<?php echo esc_js( __( 'Form saved successfully', 'motors-car-dealership-classified-listings-pro' ) ); ?>',
			resetSuccess: '<?php echo esc_js( __( 'Form reset successfully', 'motors-car-dealership-classified-listings-pro' ) ); ?>',
			saveError: '<?php echo esc_js( __( 'Error saving form', 'motors-car-dealership-classified-listings-pro' ) ); ?>',
			resetError: '<?php echo esc_js( __( 'Error resetting form', 'motors-car-dealership-classified-listings-pro' ) ); ?>'
		}
	};
</script>
<?php foreach ( Page::instance()->get_scripts() as $id => $js_url ) : ?>
	<script src="<?php echo esc_url( $js_url ); ?>"></script> <?php // phpcs:ignore ?>
<?php endforeach; ?>
</body>
</html>
