<!-- Dropdown skin_1 -->
<?php
do_action(
	'stm_listings_load_template',
	'filter/types/select',
	array(
		'options'   => $options,
		'name'      => $name,
		'is_parent' => $is_parent,
		'multiple'  => $multiple,
	)
);
