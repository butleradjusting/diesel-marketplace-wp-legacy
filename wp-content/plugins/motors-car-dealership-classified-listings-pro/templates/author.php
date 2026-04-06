<?php

get_header();

$current_user = wp_get_current_user();
$user         = get_queried_object();
$template     = 'user/public/user';

if ( ! empty( $_GET['view-myself'] ) ) {
	$template = 'user/public/user';
} elseif ( $current_user->ID !== $user->ID ) {
	$user_role = get_userdata( $user->ID )->roles[0] ?? '';
	if ( 'stm_dealer' === $user_role ) {
		$template = 'user/dealer-public-profile';
	}
} elseif ( is_user_logged_in() ) {
	if ( in_array( 'stm_dealer', $current_user->roles, true ) ) {
		$template = 'user/private/dealer';
	} else {
		$template = 'user/private/user';
	}
}

if ( is_user_logged_in() && empty( $_GET['view-myself'] ) ) {
	?>
	<style type="text/css">
		footer#footer {
			display: none;
		}
	</style>

	<script>
        jQuery(document).ready(function () {

			<?php if ( ! empty( $_GET['stm_unmark_as_sold_car'] ) ) : ?>
			window.history.pushState('', '', '<?php echo esc_url( apply_filters( 'stm_get_author_link', '' ) ); ?>');
			<?php endif; ?>

			<?php if ( ! empty( $_GET['stm_mark_as_sold_car'] ) ) : ?>
			window.history.pushState('', '', '<?php echo esc_url( apply_filters( 'stm_get_author_link', '' ) ); ?>');
			<?php endif; ?>

			<?php if ( ! empty( $_GET['stm_disable_user_car'] ) ) : ?>
			window.history.pushState('', '', '<?php echo esc_url( apply_filters( 'stm_get_author_link', '' ) ); ?>');
			<?php endif; ?>

			<?php if ( ! empty( $_GET['stm_enable_user_car'] ) ) : ?>
			window.history.pushState('', '', '<?php echo esc_url( apply_filters( 'stm_get_author_link', '' ) ); ?>');
			<?php endif; ?>

			<?php if ( ! empty( $_GET['stm_move_trash_car'] ) ) : ?>
			window.history.pushState('', '', '<?php echo esc_url( apply_filters( 'stm_get_author_link', '' ) ); ?>');
			<?php endif; ?>

			<?php if ( ! empty( $_GET['listing_type'] ) ) : ?>
			window.history.pushState('', '', '<?php echo esc_url( apply_filters( 'stm_get_author_link', '' ) ); ?>');
			<?php endif; ?>
		});

	</script>
	<?php
}

do_action( 'stm_listings_load_template', $template );

get_footer();
