<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
global $listing_id;

$listing_id       = ( is_null( $listing_id ) ) ? get_the_ID() : $listing_id;
$features         = get_post_meta( $listing_id, 'additional_features', true );
$features         = explode( ',', $features );
$feature_settings = apply_filters( 'motors_vl_get_nuxy_mod', array(), 'fs_user_features' );
$grouped_list     = ( ! empty( $feature_settings ) ) ? 'grouped_features' : '';
$mlt_post_type    = get_post_type( get_the_ID() );
$wrap_content     = isset( $wrap_content ) ? $wrap_content : false;
$wrap_all         = isset( $wrap_all ) ? $wrap_all : false;

if ( 'listings' !== $mlt_post_type ) {
	$mlt_theme_options = get_option( 'stm_motors_listing_types', array() );

	if ( ! empty( $mlt_theme_options[ $mlt_post_type . '_fs_user_features' ] ) ) {
		$feature_settings = $mlt_theme_options[ $mlt_post_type . '_fs_user_features' ];
	} else {
		$features = array();
	}
}
if ( ! empty( $features ) && ! empty( $feature_settings ) && isset( $feature_settings[ array_key_first( $feature_settings ) ]['tab_title_selected_labels'] ) && count( array_intersect( $features, array_column( $feature_settings[ array_key_first( $feature_settings ) ]['tab_title_selected_labels'], 'label' ) ) ) > 0 ) :
	?>
	<?php if ( $wrap_all ) : ?>
		<section class="single-listing-features-section">
	<?php endif; ?>
<h2 class="single-listing-chapter-title"><?php echo esc_html_e( 'Car Features', 'motors-car-dealership-classified-listings-pro' ); ?></h2>
	<?php if ( $wrap_content ) : ?>
	<div class="single-listing-features-wrap">
<?php endif; ?>
<div class="single-listing-features-container">
	<?php if ( ! empty( $feature_settings ) ) : ?>
		<?php
		foreach ( $feature_settings as $k => $values ) :
			if ( count( $values['tab_title_selected_labels'] ) === 0 || count( array_intersect( $features, array_column( $values['tab_title_selected_labels'], 'label' ) ) ) === 0 ) {
				continue;
			}
			?>
			<div class="single-listing-features">
				<span class="single-listing-features-title"><?php echo ( ! empty( $values['tab_title_single'] ) ) ? esc_html( $values['tab_title_single'] ) : ''; ?></span>
				<ul class="single-listing-features-list">
					<?php foreach ( $values['tab_title_selected_labels'] as $key => $feature ) : ?>
						<?php if ( in_array( $feature['label'], $features, true ) ) : ?>
							<li class="single-listing-features-item">
								<i class="motors-icons-checked-ico"></i>
								<span class="single-listing-features-item-value"><?php echo esc_html( apply_filters( 'stm_listings_dynamic_string_translation', $feature['label'], 'Car feature ' . $feature['label'] ) ); ?></span>
							</li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	<?php else : ?>
		<ul class="single-listing-features-list">
			<?php foreach ( $features as $key => $feature ) : ?>
				<?php
				if ( empty( $feature ) ) {
					continue;
				}
				?>
				<li class="single-listing-features-item">
					<i class="motors-icons-checked-ico"></i>
					<span class="single-listing-features-item-value"><?php echo esc_html( apply_filters( 'stm_listings_dynamic_string_translation', $feature, 'Car feature ' . $feature ) ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
	<?php if ( $wrap_content ) : ?>
	</div>
	<?php endif; ?>
	<?php if ( $wrap_all ) : ?>
		</section>
	<?php endif; ?>
<?php endif; ?>
