<?php
/***
 * @var array $taxonomy
 * @var array $options
 * @var string $name
 * @var boolean $is_parent
 * @var boolean $multiple
 */
?>
<div class="row">
	<?php
	if ( $taxonomy ) {
		$taxonomy['show_inputs'] = false;
		do_action(
			'stm_listings_load_template',
			'filter/types/slider',
			array(
				'taxonomy' => $taxonomy,
				'options'  => $options,
			)
		);
	} else {
		do_action(
			'stm_listings_load_template',
			'filter/types/select',
			array(
				'options'   => $options,
				'name'      => $name,
				'theme'     => 'pro',
				'is_parent' => $is_parent,
				'multiple'  => $multiple,
			)
		);
	}
	?>
</div>

