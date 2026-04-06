<?php
/***
 * @var array $taxonomy
 * @var array $options
 */

mvl_pro_enqueue_header_scripts_styles( 'checkbox-skin-3', 'inventory/filter' );

?>

<?php
$terms_args           = array(
	'orderby'    => 'count',
	'order'      => 'DESC',
	'hide_empty' => false,
	'fields'     => 'all',
	'pad_counts' => false,
);
$terms                = get_terms( $taxonomy['slug'], $terms_args );
$apparent_items_count = 8;
$checkist_style       = '';
?>

<div class="stm-filter-pro-options-list stm-filter-pro-options-list--iconed <?php echo esc_attr( $checkist_style ); ?> mvl-iconed-checkbox-no-border">
	<?php
	$i            = 1;
	$hidden_items = false;
	foreach ( $terms as $option ) :
		$visibility_class = '';
		if ( $i > $apparent_items_count ) {
			$visibility_class = 'stashed';
			$hidden_items     = true;
		}
		if ( isset( $options[ $option->slug ]['disabled'] ) && $options[ $option->slug ]['disabled'] ) {
			$visibility_class .= ' disabled';
		}
		?>
		<label class="<?php echo esc_attr( $visibility_class ); ?>" title="<?php echo esc_attr( $option->name ); ?>">
			<input type="checkbox"
				name="<?php echo esc_attr( $taxonomy['slug'] ); ?>[]"
				value="<?php echo esc_attr( $option->slug ); ?>"
				<?php checked( isset( $options[ $option->slug ]['selected'] ) && $options[ $option->slug ]['selected'] ); ?>
			/>
			<span class="option-box">
				<?php $image_id = get_term_meta( $option->term_id, 'stm_image', true ); ?>
				<?php if ( ! empty( $image_id ) && wp_attachment_is_image( $image_id ) ) : ?>
					<span class="option-box-icon">
						<?php
						$image = wp_get_attachment_image_src( $image_id, 'medium', true );
						if ( ! empty( $image ) ) :
							?>
							<img src="<?php echo esc_url( $image[0] ); ?>"/>
						<?php endif; ?>
					</span>
				<?php endif; ?>

				<span class="option-box-title">
					<?php echo esc_html( $option->name ); ?>
				</span>
			</span>
		</label>
		<?php $i++; ?>
	<?php endforeach; ?>
</div>
<?php if ( $hidden_items ) : ?>
	<div class="show-all"><strong>+</strong><?php esc_html_e( 'Show all', 'motors-car-dealership-classified-listings-pro' ); ?></div>
	<div class="show-less"><strong>-</strong><?php esc_html_e( 'Hide all', 'motors-car-dealership-classified-listings-pro' ); ?></div>
<?php endif; ?>
