<?php
/***
 * @var array $taxonomy
 * @var array $options
 */

mvl_pro_enqueue_header_scripts_styles( 'color-skin-1', 'inventory/filter' );

$apparent_items_count = 5;
?>

<div class="stm-filter-pro-options-list">
	<?php
	$i = 1;
	foreach ( $options as $key => $option ) {
		$visibility_class = ( $i <= $apparent_items_count ) ? '' : 'stashed';
		if ( empty( $option['option'] ) ) {
			continue;
		}
		$color = get_term_meta( $option['id'], '_category_color', true );
		$color = ( ! empty( $color ) ) ? '#' . $color : '';
		?>
		<label class="<?php echo esc_attr( $visibility_class ); ?>">
			<span class="option-check">
				<input type="checkbox"
					name="<?php echo esc_attr( $taxonomy['slug'] ); ?>[]"
					value="<?php echo esc_attr( $key ); ?>"
					<?php checked( isset( $options[ $key ]['selected'] ) && $options[ $key ]['selected'] ); ?>
				>
			</span>
			<span class="option-title">
				<span class="option-color-preview" style="background-color: <?php echo esc_attr( $color ); ?>;"></span>
				<?php echo esc_html( $option['label'] ); ?>
			</span>
			<?php if ( $taxonomy['use_count'] ) : ?>
				<span class="option-count">
					(<?php echo esc_html( $option['count'] ); ?>)
				</span>
			<?php endif; ?>
		</label>
		<?php
		$i++;
	}
	?>
</div>
<?php if ( $i > $apparent_items_count + 1 ) : ?>
	<span class="show-all"><strong>+</strong> Show all</span>
<?php endif; ?>
