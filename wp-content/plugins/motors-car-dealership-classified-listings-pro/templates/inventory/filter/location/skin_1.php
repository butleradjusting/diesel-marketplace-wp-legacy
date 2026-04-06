<?php
/***
 * @var array $taxonomy
 * @var array $options
 *
 * Location Setting params
 *  - enable_location
 *  - enable_distance_search
 *  - recommend_items_empty_result
 *  - distance_measure_unit
 *  - distance_search
 */

mvl_pro_enqueue_header_scripts_styles( array( 'stm_gmap', 'stm-google-places' ) ); ?>

	<div class="row">
		<?php
		do_action(
			'stm_listings_load_template',
			'filter/types/location',
			array(
				'stm_enable_location' => true,
				'enable_distance'     => $taxonomy['enable_distance_search'],
				'radius'              => $taxonomy['distance_search'],
			),
		);
		?>
	</div>

