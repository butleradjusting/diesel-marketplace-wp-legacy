<?php
defined( 'ABSPATH' ) || exit;

use MotorsVehiclesListing\Pro\Addons\FormsEditor\Page;

$available_elements = Page::instance()->get_available_elements();
?>
<div class="mvl-forms-editor-elements-sidebar">
	<div class="mvl-forms-editor-elements-header">
		<div class="mvl-forms-editor-elements-header-title"><?php esc_html_e( 'Elements', 'motors-car-dealership-classified-listings-pro' ); ?></div>
	</div>
	<div class="mvl-forms-editor-elements-list">
		<?php foreach ( $available_elements as $type => $element_info ) : ?>
			<div class="mvl-forms-editor-element-item" data-element-type="<?php echo esc_attr( $type ); ?>" data-element-name="<?php echo esc_attr( $element_info['name'] ); ?>" data-element-icon="<?php echo esc_attr( $element_info['icon'] ); ?>">
				<div class="mvl-forms-editor-element-icon">
					<i class="<?php echo esc_attr( $element_info['icon'] ); ?>"></i>
				</div>
				<div class="mvl-forms-editor-element-name">
					<?php echo esc_html( $element_info['name'] ); ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
