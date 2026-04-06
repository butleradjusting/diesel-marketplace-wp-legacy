<?php
global $listing_id;

$listing_id = ( is_null( $listing_id ) ) ? get_the_ID() : $listing_id;
if ( function_exists( 'stm_get_listing_seller_note' ) ) :
	?>

<div class="post-content sellers-notes">
	<?php echo wp_kses_post( stm_get_listing_seller_note( $listing_id ) ); ?>
</div>
	<?php
endif;
