<?php
/***
 * @var array $options
 * @var string $name
 * @var string $theme
 * @var boolean $is_parent
 * @var boolean $multiple
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! isset( $taxonomy ) || ! is_array( $taxonomy ) ) {
	return;
}

$template = ( isset( $taxonomy['slider'] ) && true === $taxonomy['slider'] ) ? 'filter/types/slider' : 'filter/types/select';

$args = array(
	'options'   => $options,
	'name'      => $name,
	'theme'     => 'pro',
	'is_parent' => $is_parent,
	'multiple'  => $multiple,
	'taxonomy'  => $taxonomy,
);

if ( isset( $taxonomy['slider'] ) && true === $taxonomy['slider'] ) : ?>
<div class="row">
	<?php
endif;

do_action( 'stm_listings_load_template', $template, $args );

if ( isset( $taxonomy['slider'] ) && true === $taxonomy['slider'] ) :
	?>
</div>
<?php endif; ?>
