<?php
function enqueue_saved_search_script() {

	$ver = '1.0.0';

	wp_enqueue_script( 'saved-search', SAVED_SEARCH_URL . 'assets/saved-search.js', array( 'jquery' ), $ver, true );
	wp_enqueue_style( 'saved-search', SAVED_SEARCH_URL . 'assets/saved-search.css', array(), $ver );
	wp_enqueue_style( 'saved-search-icons', SAVED_SEARCH_URL . 'assets/icons/style.css', array(), $ver );
	wp_register_style( 'saved-search-icons', SAVED_SEARCH_URL . 'assets/icons/style.css', array(), $ver );

	$inline_script = 'var savedSearch = ' . wp_json_encode(
		array(
			'ajaxurl'                  => admin_url( 'admin-ajax.php' ),
			'save_search_nonce'        => wp_create_nonce( 'save_search_nonce' ),
			'remove_search_nonce'      => wp_create_nonce( 'remove_search_nonce' ),
			'reset_search_count_nonce' => wp_create_nonce( 'reset_search_count_nonce' ),
			'post_type'                => get_post_type(),
			'filter_url'               => '',
		)
	) . ';';
	wp_add_inline_script( 'saved-search', $inline_script, 'before' );
}

add_action( 'wp_enqueue_scripts', 'enqueue_saved_search_script' );
