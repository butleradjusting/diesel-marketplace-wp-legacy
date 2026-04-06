<?php
add_filter( 'stm_listings_template_file', 'stm_listings_template_file_pro', 10, 2 );

function stm_listings_template_file_pro( $path, $template ) {
	return file_exists( STM_LISTINGS_PRO_PATH . '/templates/' . $template ) ? STM_LISTINGS_PRO_PATH : $path;
}
