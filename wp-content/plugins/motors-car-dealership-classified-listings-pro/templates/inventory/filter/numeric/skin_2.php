<?php
/***
 * @var array $taxonomy
 * @var array $options
 * @var string $name
 */

mvl_pro_enqueue_header_scripts_styles( 'numeric-skin-2', 'inventory/filter' );

$options_from = array_merge(
	array(
		array(
			'label' => 'From',
			'value' => '',
		),
	),
	$options,
);
$options_to   = array_merge(
	array(
		array(
			'label' => 'To',
			'value' => '',
		),
	),
	$options,
);
$unique_id    = wp_rand( 1, 99999 );
?>

	<div class="stm-pro-filter-field stm-pro-filter-field--numeric-skin-2">
		<div class="stm-filter-pro-numeric-range">
			<div class="stm-filter-pro-numeric-range-inputs">
				<div class="extreme-value min">
					<select name="min_<?php echo esc_attr( $taxonomy['slug'] ); ?>"
							class="select_range stm-pro-filter-select select_range_start select_range_start_<?php echo esc_attr( $unique_id ); ?> numeric_field"
							data-entangled-higher="select_range_end_<?php echo esc_attr( $unique_id ); ?>"
							data-minimum-results-for-search="-1"
							data-theme="pro"
							data-class="numeric_field"
						>
						<?php foreach ( $options_from as $option ) : ?>
							<option value="<?php echo esc_attr( $option['value'] ); ?>"><?php echo esc_html( $option['label'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="extreme-value max">
					<select name="max_<?php echo esc_attr( $taxonomy['slug'] ); ?>"
							class="select_range stm-pro-filter-select select_range_end select_range_end_<?php echo esc_attr( $unique_id ); ?> numeric_field"
							data-entangled-lower="select_range_start_<?php echo esc_attr( $unique_id ); ?>"
							data-minimum-results-for-search="-1"
							data-theme="pro"
							data-class="numeric_field"
						>
						<?php foreach ( $options_to as $option ) : ?>
							<option value="<?php echo esc_attr( $option['value'] ); ?>"><?php echo esc_html( $option['label'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>
		</div>
	</div>

