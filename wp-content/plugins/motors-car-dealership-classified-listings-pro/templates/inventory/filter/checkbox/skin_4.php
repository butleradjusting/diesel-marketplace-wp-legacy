<?php
/***
 * @var array $taxonomy
 * @var array $options
 */

mvl_pro_enqueue_header_scripts_styles( 'checkbox-skin-1', 'inventory/filter' );

$show_search          = false;
$apparent_items_count = 8;

$terms_args = array(
	'orderby'    => 'count',
	'order'      => 'DESC',
	'hide_empty' => false,
	'fields'     => 'all',
	'pad_counts' => false,
);
$terms      = get_terms( $taxonomy['slug'], $terms_args );

if ( count( $terms ) > 20 ) {
	$show_search = true;
}
?>

<?php if ( $show_search ) : ?>
	<div class="stm-filter-pro-options-search">
		<input class="checkbox-options-search" type="search" value="" placeholder="Search">
	</div>
<?php endif; ?>

<div class="stm-filter-pro-options-list stm-filter-pro-options-list--columned">
	<?php
	$i            = 1;
	$hidden_items = false;
	foreach ( $terms as $option ) :
		$visibility_class = '';
		if ( $i > $apparent_items_count || 0 === $option->count ) {
			$visibility_class = 'stashed';
			$hidden_items     = true;
		}
		if ( isset( $options[ $option->slug ]['disabled'] ) && $options[ $option->slug ]['disabled'] ) {
			$visibility_class .= ' disabled';
		}
		?>
		<label class="<?php echo esc_attr( $visibility_class ); ?>" data-title="<?php echo esc_html( $option->name ); ?>" data-slug="<?php echo esc_attr( $option->slug ); ?>">
			<span class="option-check">
				<input
					type="checkbox"
					name="<?php echo esc_attr( $taxonomy['slug'] ); ?>[]"
					value="<?php echo esc_attr( $option->slug ); ?>"
					<?php checked( isset( $options[ $option->slug ]['selected'] ) && $options[ $option->slug ]['selected'] ); ?>
				/>
			</span>
			<span class="option-title">
				<?php echo esc_html( $option->name ); ?>
			</span>
			<?php if ( $taxonomy['use_count'] ) : ?>
				<span class="option-count">
					(<?php echo esc_html( $option->count ); ?>)
				</span>
			<?php endif; ?>
		</label>
		<?php $i++; ?>
	<?php endforeach; ?>
</div>
<?php if ( $hidden_items ) : ?>
	<div class="show-all"><strong>+</strong><?php esc_html_e( 'Show all', 'motors-car-dealership-classified-listings-pro' ); ?></div>
	<div class="show-less"><strong>-</strong><?php esc_html_e( 'Hide all', 'motors-car-dealership-classified-listings-pro' ); ?></div>
<?php endif; ?>
