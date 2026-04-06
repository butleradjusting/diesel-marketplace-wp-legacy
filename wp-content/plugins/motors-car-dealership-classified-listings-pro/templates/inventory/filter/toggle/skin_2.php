<?php
/***
 * @var array $taxonomy
 * @var array $options
 * @var string $name
 */
mvl_pro_enqueue_header_scripts_styles( 'toggle-skin-2', 'inventory/filter' );

$label = $taxonomy['single_name'];
?>

<div class="stm-filter-pro-toggle">
	<label>
		<span class="stm-filter-pro-toggle-label">
			<?php echo esc_html( $label ); ?>
		</span>
		<span class="stm-filter-pro-toggle-switcher">
			<input type="checkbox" name="<?php echo esc_attr( $taxonomy['slug'] ); ?>" value="1" />
			<span class="check"></span>
		</span>
	</label>
</div>

