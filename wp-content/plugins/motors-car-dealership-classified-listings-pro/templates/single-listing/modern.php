<?php
get_header(); ?>
<div class="single-listing-container">
	<div class="single-listing-top-main">
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/title' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/date' ); ?>
	</div>
	<div class="single-listing-top-sidebar">
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/price' ); ?>
	</div>
	<div class="single-listing-main">
		<?php
		do_action(
			'stm_listings_load_template',
			'single-listing/partials/gallery',
			array(
				'pagination'  => false,
				'gallery_nav' => true,
			)
		);
		?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/actions' ); ?>
	</div>
	<aside class="single-listing-sidebar">
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/author' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/whatsapp' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/phone' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/email' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/certificates' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/mpg' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/make-offer' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/trade-in' ); ?>
	</aside>
	<?php
		do_action(
			'stm_listings_load_template',
			'single-listing/partials/data',
			array(
				'wrap_all'     => true,
				'wrap_content' => true,
			)
		);
		?>
	<?php
		do_action(
			'stm_listings_load_template',
			'single-listing/partials/features',
			array(
				'wrap_all'     => true,
				'wrap_content' => true,
			)
		);
		?>
	<?php
		do_action(
			'stm_listings_load_template',
			'single-listing/partials/seller-notes',
			array(
				'wrap_all'     => true,
				'wrap_content' => true,
			)
		);
		?>
	<?php
		do_action(
			'stm_listings_load_template',
			'single-listing/partials/location',
			array(
				'wrap_all'      => true,
				'wrap_content'  => true,
				'section_title' => esc_html__(
					'Location',
					'motors-car-dealership-classified-listings-pro'
				),
			)
		);
		?>
	<?php do_action( 'stm_listings_load_template', 'single-listing/partials/calculator' ); ?>
	<?php
		do_action(
			'stm_listings_load_template',
			'single-listing/partials/highlights',
			array(
				'wrap_all' => true,
			)
		);
		?>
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
