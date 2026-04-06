<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$gallery = get_post_meta( get_the_ID(), 'gallery', true );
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
$pagination               = isset( $pagination ) ? $pagination : true;
$gallery_nav              = isset( $gallery_nav ) ? $gallery_nav : false;
$videos                   = apply_filters( 'mvl_get_listing_videos', array(), get_the_ID() );
$class_prefix             = isset( $class_prefix ) ? $class_prefix : 'gallery';
$slides                   = isset( $slides ) ? $slides : 1;
$mobile_slides            = isset( $mobile_slides ) ? $mobile_slides : 1;
$tablet_slides            = isset( $tablet_slides ) ? $tablet_slides : 1;
$pagination_slides        = isset( $pagination_slides ) ? $pagination_slides : 5;
$pagination_mobile_slides = isset( $pagination_mobile_slides ) ? $pagination_mobile_slides : 3;
$pagination_tablet_slides = isset( $pagination_tablet_slides ) ? $pagination_tablet_slides : 5;
$slider                   = isset( $slider ) ? $slider : true;
$data_more                = isset( $data_more ) ? $data_more : false;
$badge                    = isset( $badge ) ? $badge : true;
$badge_position           = isset( $badge_position ) ? $badge_position : 'container';
?>
<div class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-container">
	<?php if ( $badge && 'container' === $badge_position ) : ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/badge' ); ?>
	<?php endif; ?>
	<?php if ( $slider && ( ! empty( $gallery ) || ! empty( $videos ) ) ) : ?>
	<div 
	class="swiper-<?php echo esc_attr( $class_prefix ); ?>" 
	data-swiper="<?php echo esc_attr( $class_prefix ); ?>"
	data-slides="<?php echo esc_attr( $slides ); ?>"
	data-mobile-slides="<?php echo esc_attr( $mobile_slides ); ?>"
	data-tablet-slides="<?php echo esc_attr( $tablet_slides ); ?>"
		<?php if ( $pagination ) : ?>
	data-pagination-slides="<?php echo esc_attr( $pagination_slides ); ?>"
	data-pagination-mobile-slides="<?php echo esc_attr( $pagination_mobile_slides ); ?>"
	data-pagination-tablet-slides="<?php echo esc_attr( $pagination_tablet_slides ); ?>"
		<?php endif; ?>
	>
	<?php endif; ?>
		<ul class="single-listing-<?php echo esc_attr( $class_prefix ); ?> swiper-wrapper">
			<li class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-item swiper-slide" data-index="0">
				<?php if ( $badge && 'first_item' === $badge_position ) : ?>
					<?php do_action( 'stm_listings_load_template', 'single-listing/partials/badge' ); ?>
				<?php endif; ?>
				<span class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-item-content">
				<?php
				if ( has_post_thumbnail() ) {
					wp_enqueue_script( 'light-gallery' );
					wp_enqueue_script( 'mvl-lightgallery-init' );

					echo get_the_post_thumbnail(
						get_the_ID(),
						'large',
						array(
							'class'         => 'single-listing-' . esc_attr( $class_prefix ) . '-image',
							'data-src'      => get_the_post_thumbnail_url( get_the_ID(), 'large' ),
							'data-lg-src'   => get_the_post_thumbnail_url( get_the_ID(), 'full' ),
							'data-lg-thumb' => get_the_post_thumbnail_url( get_the_ID(), 'large' ),
							'data-index'    => '0',
							'data-gallery'  => 'gallery',
							'alt'           => get_the_title(),
						)
					);
				} else {
					echo '<img src="' . esc_url( STM_LISTINGS_URL . '/assets/images/plchldr350.png' ) . '" class="single-listing-' . esc_attr( $class_prefix ) . '-image" alt="' . esc_attr__( 'Placeholder', 'stm_vehicles_listing' ) . '" data-lightbox-src="' . esc_url( STM_LISTINGS_URL . '/assets/images/plchldr350.png' ) . '" />';
				}
				?>
				</span>
			</li>
			<?php
			if ( ! empty( $gallery ) || ! empty( $videos ) ) {
				if ( $slider ) {
					wp_enqueue_script( 'swiper' );
					wp_enqueue_script( 'mvl-swiper-init' );
				}

				$index = 1;
				foreach ( $gallery as $image ) {
					$relative_path = str_replace( wp_get_upload_dir()['baseurl'], '', wp_get_attachment_url( $image, 'large' ) );
					$absolute_path = wp_get_upload_dir()['basedir'] . $relative_path;

					if ( ! file_exists( $absolute_path ) || ! $relative_path ) {
						continue;
					}
					?>
					<li class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-item swiper-slide" data-index="<?php echo esc_attr( $index ); ?>">
						<span 
						<?php if ( $data_more && isset( $data_more[ $index ] ) ) : ?>
						data-more="<?php echo esc_attr( $data_more[ $index ] ) . ' +' . count( $gallery ) - $index + count( $videos ); ?>"
						<?php endif; ?>
						class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-item-content"
						>
							<?php
							echo wp_get_attachment_image(
								$image,
								'large',
								false,
								array(
									'class'         => 'single-listing-' . esc_attr( $class_prefix ) . '-image',
									'data-src'      => wp_get_attachment_url( $image, 'large' ),
									'data-lg-src'   => wp_get_attachment_url( $image, 'full' ),
									'data-lg-thumb' => wp_get_attachment_url( $image, 'large' ),
									'data-index'    => $index,
									'data-gallery'  => 'gallery',
									'alt'           => get_the_title(),
								)
							);
							?>
						</span>
					</li>
					<?php
					$index++;
				}
				foreach ( $videos as $video ) {
					$relative_path = str_replace( wp_get_upload_dir()['baseurl'], '', wp_get_attachment_url( $video['poster_id'], 'large' ) );
					$absolute_path = wp_get_upload_dir()['basedir'] . $relative_path;

					if ( ! $video['poster_id'] || ! file_exists( $absolute_path ) || ! $relative_path ) {
						continue;
					}
					?>
					<li class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-item swiper-slide">
						<span 
						class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-item-content"
						<?php if ( $data_more && isset( $data_more[ $index ] ) ) : ?>
						data-more="<?php echo esc_attr( $data_more[ $index ] ) . ' +' . count( $gallery ) - $index + 1 + count( $videos ); ?>"
						<?php endif; ?>
						>
							<?php
							echo wp_get_attachment_image(
								$video['poster_id'],
								'large',
								false,
								array(
									'class'    => 'single-listing-' . esc_attr( $class_prefix ) . '-image',
									'data-src' => wp_get_attachment_url( $video['poster_id'], 'large' ),
									'alt'      => get_the_title(),
								)
							);
							?>
							<span class="single-listing-video-preview" data-gallery="gallery" data-index="<?php echo esc_attr( $index ); ?>" data-lg-src="<?php echo esc_url( $video['url'] ); ?>" data-lg-thumb="<?php echo esc_url( $video['poster_url'] ); ?>">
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
	<?php if ( $slider && ( ! empty( $gallery ) || ! empty( $videos ) ) ) : ?>
		<?php if ( $gallery_nav ) : ?>
			<i class="fa fa-angle-left single-listing-gallery-prev" data-prev-of="<?php echo esc_attr( $class_prefix ); ?>"></i>
			<i class="fa fa-angle-right single-listing-gallery-next" data-next-of="<?php echo esc_attr( $class_prefix ); ?>"></i>
		<?php endif; ?>
	</div>
	<?php endif; ?>
	<?php
	if ( $slider && ( ( ! empty( $gallery ) || ! empty( $videos ) ) && $pagination ) ) :
		?>
	<div class="swiper-gallery-pagination" data-pagination-of="<?php echo esc_attr( $class_prefix ); ?>">
		<ul class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-pagination swiper-wrapper">
			<li class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-pagination-item swiper-slide active" data-index="0" data-pagination-item-of="<?php echo esc_attr( $class_prefix ); ?>">
				<span class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-item-content">
					<?php
					if ( has_post_thumbnail() ) {
						echo get_the_post_thumbnail(
							get_the_ID(),
							'large',
							array(
								'class'      => 'single-listing-' . esc_attr( $class_prefix ) . '-pagination-image',
								'data-src'   => get_the_post_thumbnail_url( get_the_ID(), 'large' ),
								'data-index' => '0',
								'alt'        => get_the_title(),
							)
						);
					}
					?>
				</span>
			</li>
			<?php
			if ( ! empty( $gallery ) ) {
				$index = 1;
				foreach ( $gallery as $image ) {
					?>
					<li class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-pagination-item swiper-slide" data-index="<?php echo esc_attr( $index ); ?>" data-pagination-item-of="<?php echo esc_attr( $class_prefix ); ?>">
						<span class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-item-content">
							<?php
							echo wp_get_attachment_image(
								$image,
								'large',
								false,
								array(
									'class'      => 'single-listing-' . esc_attr( $class_prefix ) . '-pagination-image',
									'alt'        => get_the_title(),
									'data-index' => $index,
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
					<li class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-pagination-item swiper-slide" data-index="<?php echo esc_attr( $index ); ?>" data-pagination-item-of="<?php echo esc_attr( $class_prefix ); ?>">
						<span class="single-listing-<?php echo esc_attr( $class_prefix ); ?>-item-content">
							<?php
							echo wp_get_attachment_image(
								$video['poster_id'],
								'large',
								false,
								array(
									'class'      => 'single-listing-' . esc_attr( $class_prefix ) . '-pagination-image',
									'data-src'   => wp_get_attachment_url( $video['poster_id'], 'large' ),
									'data-index' => $index,
									'alt'        => get_the_title(),
								)
							);
							?>
							<span class="single-listing-video-preview">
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
		<i class="fa fa-angle-left single-listing-gallery-prev" data-prev-of="<?php echo esc_attr( $class_prefix ); ?>"></i>
		<i class="fa fa-angle-right single-listing-gallery-next" data-next-of="<?php echo esc_attr( $class_prefix ); ?>"></i>
	</div>
	<?php endif; ?>
</div>
