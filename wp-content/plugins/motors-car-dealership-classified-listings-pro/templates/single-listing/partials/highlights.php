<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$gallery     = get_post_meta( get_the_ID(), 'gallery', true );
$pagination  = isset( $pagination ) ? $pagination : true;
$gallery_nav = isset( $gallery_nav ) ? $gallery_nav : false;
$videos      = apply_filters( 'mvl_get_listing_videos', array(), get_the_ID() );
if ( ! is_array( $gallery ) ) {
	$gallery = array();
}
foreach ( $gallery as $key => $image ) {
	$relative_path = str_replace( wp_get_upload_dir()['baseurl'], '', wp_get_attachment_url( $image, 'full' ) );
	$absolute_path = wp_get_upload_dir()['basedir'] . $relative_path;

	if ( ! file_exists( $absolute_path ) || ! $relative_path ) {
		unset( $gallery[ $key ] );
	}
}
if ( ! empty( $gallery ) || ! empty( $videos ) ) :
	?>
	<?php if ( $wrap_all ) : ?>
		<section class="single-listing-highlights-section">
	<?php endif; ?>
	<h2 class="single-listing-chapter-title"><?php echo esc_html_e( 'Highlights', 'motors-car-dealership-classified-listings-pro' ); ?></h2>
<div class="single-listing-highlights">
	<div 
	class="single-listing-highlights-list-wrap" 
	data-swiper="highlights"
	data-slides="3"
	data-mobile-slides="1"
	data-tablet-slides="3"
>
		<ul class="single-listing-highlights-list swiper-wrapper">
			<?php
			if ( ! empty( $gallery ) || ! empty( $videos ) ) {
				$index = 0;
				foreach ( $gallery as $image ) {
					?>
					<li class="single-listing-highlights-list-item swiper-slide">
						<span class="single-listing-highlights-item">
							<?php
							echo wp_get_attachment_image(
								$image,
								'large',
								false,
								array(
									'class'             => 'single-listing-highlights-image',
									'data-lightbox-src' => wp_get_attachment_url( $image ),
									'data-index'        => esc_attr( $index ),
									'data-gallery'      => 'highlights',
									'alt'               => get_the_title(),
									'data-lg-src'       => wp_get_attachment_url( $image ),
									'data-lg-thumb'     => wp_get_attachment_url( $image ),
								)
							);
							?>
						</span>
					</li>
					<?php
					$index++;
				}
				foreach ( $videos as $video ) {
					?>
					<li class="single-listing-highlights-list-item swiper-slide">
						<span class="single-listing-highlights-item">
							<?php
							echo wp_get_attachment_image(
								$video['poster_id'],
								'large',
								false,
								array(
									'class'      => 'single-listing-highlights-image',
									'data-index' => esc_attr( $index ),
									'alt'        => get_the_title(),
								)
							);
							?>
							<span class="single-listing-video-preview" alt="<?php echo esc_attr( get_the_title() ); ?>" data-gallery="highlights" data-lg-thumb="<?php echo esc_url( $video['url'] ); ?>" data-lg-src="<?php echo esc_url( $video['url'] ); ?>" data-index="<?php echo esc_attr( $index ); ?>">
								<i class="fa fa-play"></i>
							</span>
						</span>
					</li>
					<?php
					$index++;
				}
			}
			?>
		</ul>
		<i class="fa fa-angle-left single-listing-gallery-prev" data-prev-of="highlights"></i>
		<i class="fa fa-angle-right single-listing-gallery-next" data-next-of="highlights"></i>
	</div>
</div>
	<?php if ( $wrap_all ) : ?>
	</section>
	<?php endif; ?>
<?php endif; ?>
