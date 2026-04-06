<?php
defined( 'ABSPATH' ) || exit; // Exit if accessed directly
$videos = apply_filters( 'mvl_get_listing_videos', array(), get_the_ID() );
if ( ! empty( $videos ) ) :
	$first_video = reset( $videos );
	?>
	<div class="single-listing-video-button" data-index="0" data-gallery="video" data-lg-thumb="<?php echo esc_url( wp_get_attachment_image_url( $first_video['poster_id'], 'medium' ) ); ?>" data-lg-src="<?php echo esc_url( $first_video['url'] ); ?>">
		<i class="fas fa-film"></i>
		<?php echo esc_html( count( $videos ) ); ?> <?php esc_html_e( 'Video', 'motors-car-dealership-classified-listings-pro' ); ?>
		<?php
		unset( $videos[ array_key_first( $videos ) ] );
		foreach ( $videos as $key => $video ) :
			?>
		<span data-index="<?php echo esc_attr( $key ); ?>" data-show="false" data-gallery="video" data-lg-thumb="<?php echo esc_url( wp_get_attachment_image_url( $video['poster_id'], 'medium' ) ); ?>" data-lg-src="<?php echo esc_url( $video['url'] ); ?>"></span>
		<?php endforeach; ?>
	</div>
	<?php
endif;
