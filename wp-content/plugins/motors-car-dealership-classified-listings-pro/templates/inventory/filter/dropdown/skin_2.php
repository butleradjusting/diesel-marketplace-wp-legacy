<?php
/***
 * @var array $taxonomy
 * @var array $options
 * @var string $name
 * @var $placeholder
 */

mvl_pro_enqueue_header_scripts_styles( 'dropdown-skin-2', 'inventory/filter' );

$multiple = $multiple ?? false;
$slug     = ( isset( $maxify ) && $maxify ) ? 'max_' . $name : $name;
$class    = 'filter-select';
if ( isset( $multiple ) && true === boolval( $multiple ) ) {
	$sel_name         = $slug . '[]';
	$placeholder      = reset( $options );
	$first_option     = $placeholder;
	$data_placeholder = 'data-placeholder=" ' . esc_attr( $placeholder['label'] ) . '"';
	$class            = $class . ' stm-multiple-select';
} else {
	$first_option = reset( $options );
}

$aria_label = '';


if ( $multiple ) {
	$plshldr    = apply_filters( 'mvl_get_dynamic_string_translation', $placeholder['label'], 'Listing Category ' . $placeholder['label'] );
	$aria_label = $plshldr;
} elseif ( ! empty( $options ) ) {
	$aria_label = $first_option['label'];
}

$aria_label = sprintf(
/* translators: %s label */
	__( 'Select %s', 'stm_vehicles_listing' ),
	strtolower( $aria_label )
);

$unique_id = wp_rand( 1, 99999 );

$attr_data = stm_get_taxonomies_with_type( $name );

$show_count = false;

if ( ! empty( $attr_data['use_count'] ) ) {
	$show_count = true;
}

?>

<div class="stm-filter-pro-item-content-dropdown-aside">
	<select class="select2 filter-select stm-pro-filter-select <?php echo esc_attr( $class ); ?>"
			name="<?php echo esc_attr( $sel_name ?? '' ); ?>"
			data-dropdown="stm-<?php echo esc_attr( $unique_id ); ?>"
			aria-label="<?php echo esc_attr( $aria_label ); ?>"
			data-theme="pro"
		<?php echo $multiple ? 'multiple="multiple"' : ''; ?>
		<?php echo $multiple ? 'data-placeholder="' . esc_attr( $plshldr ) . '"' : ''; ?>
	>
		<?php
		foreach ( $options as $value => $option ) {
			$image_url = '';
			$image_id  = 0;
			$image     = array();
			if ( ! empty( $option['id'] ) ) {
				$image_id = get_term_meta( $option['id'], 'stm_image', true );
				$image    = wp_get_attachment_image_src( $image_id, 'medium', true );
			}
			if ( ! empty( $image_id ) && ! empty( $image[0] ) && wp_attachment_is_image( $image_id ) ) {
				$image_url = esc_url( $image[0] );
			}
			$parent_attr = ( ! empty( $option['parent'] ) ) ? $option['parent'] : '';
			$value_attr = ( ! empty( $option['option'] ) ) ? $option['option'] : '';
			$deps_attr  = '';
			if ( ! empty( $option['deps'] ) && is_array( $option['deps'] ) ) {
				$deps_attr = implode( ',', array_map( 'sanitize_key', $option['deps'] ) );
			}
			?>
			<option
				data-parent="<?php echo esc_attr( $parent_attr ); ?>"
				data-deps="<?php echo esc_attr( $deps_attr ); ?>"
				<?php if ( $show_count && isset( $option['count'] ) ) : ?>
					data-option-count="<?php echo esc_attr( $option['count'] ); ?>"
				<?php endif; ?>
				<?php if ( ! empty( $option['disabled'] ) ) : ?>
					data-disabled="1"
					disabled
				<?php endif; ?>
				data-option-image="<?php echo esc_url( $image_url ); ?>"
				value="<?php echo esc_attr( $value_attr ); ?>"
				<?php selected( $option['selected'] ); ?>
			>
				<?php
				if ( apply_filters( 'stm_is_listing_price_field', false, $name ) ) {
					if ( ! empty( $option['option'] ) ) {
						echo esc_html( apply_filters( 'stm_filter_price_view', '', $option['option'] ) );
					} else {
						echo esc_html(
							apply_filters(
								'mvl_get_dynamic_string_translation',
								$option['label'],
								'Listing Category ' . $option['label']
							)
						);
					}
				} else {
					echo esc_html(
						apply_filters(
							'mvl_get_dynamic_string_translation',
							$option['label'],
							'Listing Category ' . $option['label']
						)
					);
				}

				?>
			</option>
			<?php
		}
		?>
	</select>
</div>

<div class="stm-pro-filter-dropdown-box" id="stm-<?php echo esc_attr( $unique_id ); ?>">

</div>
