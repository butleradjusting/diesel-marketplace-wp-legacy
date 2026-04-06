<?php
/**
 * @var string $new_version
 */
?>
</p><?php // close the paragraph tag opened by WP (@see wp-admin/includes/update.php) ?>

<hr>
<h4>
	<i class="motors-update-notice__header-icon fa fa-exclamation-circle"></i> <?php esc_html_e( 'Important!', 'motors-car-dealership-classified-listings-pro' ); ?>
</h4>
<p class="motors-update-notice__text">
	<?php esc_html_e( 'The latest update covers some important changes across the different areas of the plugin.', 'motors-car-dealership-classified-listings-pro' ); ?> <?php echo wp_kses( __( 'We highly recommend you <a href="https://docs.stylemixthemes.com/motors/troubleshooting/update-issues"> back up your site and test the update on a staging site</a> before any updates.', 'motors-car-dealership-classified-listings-pro' ), array( 'a' => array( 'href' => true ) ) ); ?>
</p>
<hr>
<h4>
	<i class="motors-update-notice__header-icon fa fa-exclamation-circle"></i> <?php esc_html_e( 'Check Compatibility:', 'motors-car-dealership-classified-listings-pro' ); ?>
</h4>
<p class="motors-update-notice__text">
	<?php /* translators: %s: new plugin version */ ?>
	<?php echo esc_html( sprintf( __( 'The version of the free plugin you\'re using has not been tested with the latest update of Motors Pro %s.', 'motors-car-dealership-classified-listings-pro' ), $new_version ) ); ?>
	<?php esc_html_e( 'To avoid issues, please update the free plugin before updating the Motors Pro plugin.', 'motors-car-dealership-classified-listings-pro' ); ?>

	<?php // do not close the paragraph tag here, it will be closed by WP (@see wp-admin/includes/update.php) ?>
