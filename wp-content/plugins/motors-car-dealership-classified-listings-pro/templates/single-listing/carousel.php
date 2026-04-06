<?php
get_header(); ?>
<div class="single-listing-container">
	<div class="single-listing-top-main">
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/title' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/date' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/actions' ); ?>
	</div>
	<div class="single-listing-top-sidebar">
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/badge', array( 'color_property' => 'color' ) ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/video' ); ?>
		<?php
		do_action(
			'stm_listings_load_template',
			'single-listing/partials/price',
			array(
				'data_desktop' => 'hidden',
			)
		);
		?>
	</div>
</div>
<?php
	do_action(
		'stm_listings_load_template',
		'single-listing/partials/gallery',
		array(
			'class_prefix'  => 'carousel-gallery',
			'pagination'    => false,
			'gallery_nav'   => true,
			'slides'        => 4,
			'mobile_slides' => 1,
			'tablet_slides' => 3,
			'badge'         => false,
		)
	);
	?>
<div class="single-listing-container">
	<main class="single-listing-main">
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/data' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/features' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/seller-notes' ); ?>
		<?php
		do_action(
			'stm_listings_load_template',
			'single-listing/partials/location',
			array(
				'section_title' => 'Location',
			)
		);
		?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/calculator', array( 'wrap_all' => false ) ); ?>
	</main>
	<aside class="single-listing-sidebar">
		<?php
		do_action(
			'stm_listings_load_template',
			'single-listing/partials/price',
			array(
				'data_mobile' => 'hidden',
				'data_tablet' => 'hidden',
			)
		);
		?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/author' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/whatsapp' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/phone' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/email' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/certificates' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/mpg' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/make-offer' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/trade-in' ); ?>
		<?php do_action( 'stm_listings_load_template', 'listing-cards/similar-list' ); ?>
	</aside>
</div>
<div class="single-listing-contact-actions" data-padding="default">
	<div class="single-listing-container">
		<div class="single-listing-sidebar">
			<?php do_action( 'stm_listings_load_template', 'single-listing/partials/author-card' ); ?>
		</div>
		<div class="single-listing-main">
			<?php do_action( 'stm_listings_load_template', 'single-listing/partials/contact-form' ); ?>
		</div>
	</div>
</div>
<?php
ob_start();
do_action( 'stm_listings_load_template', 'listing-cards/compact-list' );
$compact_list = ob_get_clean();
?>
<?php if ( ! empty( $compact_list ) ) : ?>
<div class="single-listing-container">
	<?php do_action( 'stm_listings_load_template', 'listing-cards/compact-list' ); ?>
</div>
<?php endif; ?>
<?php
get_footer();
