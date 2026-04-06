<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$dynamic_class_photo = 'stm-car-photos-' . get_the_id() . '-' . wp_rand( 1, 99999 );
$dynamic_class_video = 'stm-car-videos-' . get_the_id() . '-' . wp_rand( 1, 99999 );
$car_media           = apply_filters( 'stm_get_car_medias', array(), get_the_id() );
$sold_label_shown    = ! empty( $sold_label_data['show_sold_label'] ) && ! empty( $sold_label_data['asSold'] );
$special_car_shown   = ! empty( $special_car_data['special_car'] ) && empty( $sold_label_data['asSold'] );
?>
<a href="<?php echo esc_url( get_the_permalink() ); ?>" class="skin-list-gallery <?php echo esc_attr( $skin ); ?>">
	<div class="<?php echo esc_attr( $skin ); ?> image">
		<?php
		if ( $sold_label_shown ) {
			do_action( 'stm_listings_load_template', 'listing-cars/sold-label', $sold_label_data );
		}

		if ( $special_car_shown ) {
			do_action( 'stm_listings_load_template', 'listing-cars/special-label', $special_car_data );
		}
		?>
		<div class="mvl-car-medias">
			<?php if ( ! empty( $car_media['car_photos_count'] ) || ! empty( $car_media['car_videos_count'] ) ) : ?>
				<div class="stm-listing-media-unit stm-car-media-<?php echo esc_attr( get_the_ID() ); ?>">
					<span>1/<?php echo esc_html( ( $car_media['car_photos_count'] ?? 0 ) ); ?></span>
					<i class="motors-icons-photoaparat"></i>
				</div>

				<script type="text/javascript">
					jQuery(document).ready(function(){
						jQuery(".stm-car-media-<?php echo esc_attr( get_the_ID() ); ?>").on('click', function(e) {
							e.preventDefault();
							jQuery(this).lightGallery({
								dynamic: true,
								dynamicEl: [
									<?php if ( ! empty( $car_media['car_photos'] ) ) : ?>
										<?php foreach ( $car_media['car_photos'] as $car_photo ) : ?>
										{
											src  : "<?php echo esc_url( $car_photo ); ?>",
											thumb: "<?php echo esc_url( $car_photo ); ?>"
										},
										<?php endforeach; ?>
									<?php endif; ?>

									<?php if ( ! empty( $car_media['car_videos'] ) ) : ?>
										<?php foreach ( $car_media['car_videos'] as $car_video ) : ?>
										{
											src : "<?php echo esc_url( $car_video ); ?>",
											thumb: '',
											video: {
												source: [
													{
														src: "<?php echo esc_url( $car_video ); ?>",
														type: "video/mp4"
													}
												]
											}
										},
										<?php endforeach; ?>
									<?php endif; ?>
								],
								download: false,
								mode: 'lg-fade',
							});
						});
					});
				</script>
			<?php endif; ?>
		</div>
		<!--Favourite-->
		<?php do_action( 'stm_listings_load_template', 'listing-cars/favorite-button' ); ?>

		<div class="image-inner">

			<?php do_action( 'stm_listings_load_template', 'listing-cars/image-preview', $image_sizes ); ?>

			<?php
			$tooltip_position = 'left';

			do_action( 'stm_listings_load_template', 'listing-cars/compare-button' );
			?>
		</div>
	</div>
</a>
