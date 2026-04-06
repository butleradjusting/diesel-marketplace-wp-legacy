<?php
use MotorsVehiclesListing\Pro\Addons\EmailManager\Page;
use MotorsVehiclesListing\MagicKit\MagicKit;
?>
<!DOCTYPE html>
	<html <?php language_attributes(); ?>>
	<head>
		<title><?php echo esc_html( Page::instance()->get_meta_title() ); ?></title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php foreach ( Page::instance()->get_styles() as $id => $css_url ) : // phpcs:disable ?>
			<link id="<?php echo esc_attr( $id ); ?>-style" rel="stylesheet" href="<?php echo esc_url( $css_url ); ?>" type="text/css" media="all">
		<?php endforeach; // phpcs:enable ?>
	</head>
	<body <?php Page::instance()->body_class(); ?>>
		<div id="mvl-email-manager">
			<div class="mvl-email-manager-page">
				<div class="mvl-email-manager-wrapper" data-status="disabled">
					<div class="mvl-email-manager-sidebar">
						<div class="mvl-email-manager-sidebar-header">
							<a class="mvl-email-manager-sidebar-back-link" href="<?php echo esc_url( Page::instance()->get_back_link() ); ?>">
								<i class="fa-solid fa-arrow-left"></i>
							</a> 
							<div class="mvl-email-manager-sidebar-title">
								<?php echo esc_html( Page::instance()->get_title() ); ?>
							</div>
						</div>
						<div class="mvl-email-manager-sidebar-content">
							<div class="mvl-email-manager-sidebar-menu-wrapper">
								<div class="mvl-email-manager-sidebar-menu">
								<?php foreach ( Page::instance()->get_menus() as $menu_slug => $_menu ) : ?>
									<span class="mvl-email-manager-menu-name"><?php echo esc_html( $_menu->get_name() ); ?></span>
									<ul class="mvl-email-manager-menu-list">
										<?php foreach ( $_menu->get_items() as $item_slug => $item ) : ?>
										<li data-pageid="<?php echo esc_attr( $item->get_slug() ); ?>" class="mvl-email-manager-menu-item<?php echo $item->is_active() ? ' active' : ''; ?> <?php echo esc_attr( $item->get_slug() ); ?>">
											<a href="<?php echo esc_url( $item->get_link() ); ?>">
												<?php $item->the_icon(); ?>
												<?php echo esc_html( $item->get_name() ); ?>
											</a>
											<?php if ( ! empty( $item->get_pages() ) ) : ?>
											<ul class="mvl-email-manager-submenu-list">
												<?php foreach ( $item->get_pages() as $page_slug => $_page ) : ?>
												<li data-pageid="<?php echo esc_attr( $_page->get_slug() ); ?>" class="mvl-email-manager-submenu-item<?php echo $_page->is_active() ? ' active' : ''; ?> <?php echo esc_attr( $_page->get_slug() ); ?>">
													<a href="<?php echo esc_url( $_page->get_link() ); ?>">
														<?php echo esc_html( $_page->get_name() ); ?>
													</a>
												</li>
												<?php endforeach ?>
											</ul>
											<?php endif ?>
										</li>
										<?php endforeach; ?>
									</ul>					
								<?php endforeach; ?>
								</div>
							</div>
						</div>
					</div>
					<form class="mvl-email-manager-content" action="" method="post">
						<div class="mvl-email-manager-content-body">
							<div class="mvl-email-manager-content-body-inner">
								<?php
								foreach ( Page::instance()->get_menu_pages() as $menu_page ) :
									?>
									<div class="mvl-email-manager-content-body-page <?php echo $menu_page->is_active() ? 'active ' : ''; ?><?php echo esc_attr( $menu_page->get_slug() ); ?>"  data-pageid="<?php echo esc_attr( $menu_page->get_slug() ); ?>">
										<?php $menu_page->the_title(); ?>
										<div class="mvl-email-manager-content-body-page-text">
											<div data-kit="<?php echo esc_attr( $menu_page->get_slug() ); ?>"></div>
										</div>
									</div>
									<?php
								endforeach;
								?>
								<div class="mvl-email-manager-content-body-card">
									<?php do_action( 'stm_listings_load_template', 'addons/email-manager/page/partials/email-preview' ); ?>
								</div>
							</div>
						</div>
						<input type="hidden" name="nonce" value="<?php echo esc_html( wp_create_nonce( 'mvl_email_manager' ) ); ?>">
					</form>
				</div>
			</div>
		</div>
		<script>
			let MotorsEmailManagerData = {
				ajaxurl: '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>',
				nonce: '<?php echo esc_html( wp_create_nonce( 'mvl_email_manager' ) ); ?>',
				url: '<?php echo esc_url( Page::instance()->get_link() ); ?>',
				preview: {
					css: '<?php echo esc_url( STM_LISTINGS_PRO_URL . '/addons/EmailManager/assets/css/email-preview-iframe.css' ); ?>'
				}
			};
		</script>
		<?php // phpcs:disable
		do_action( 'custom_print_media_scripts' );
		wp_print_media_templates();
		foreach ( Page::instance()->get_scripts() as $id => $js_url ) : ?>
			<script src="<?php echo esc_url( $js_url ); ?>"></script>
		<?php endforeach; 
		?>
		<span data-part="loader"></span>
	</body>
</html>
