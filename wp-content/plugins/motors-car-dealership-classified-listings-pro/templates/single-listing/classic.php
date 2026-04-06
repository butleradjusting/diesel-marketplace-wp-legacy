<?php
get_header();
?>
<div class="single-listing-container">
	<div class="single-listing-top-main">
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/title' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/date' ); ?>
	</div>
	<div class="single-listing-top-sidebar">
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/price' ); ?>
	</div>
	<main class="single-listing-main">
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/gallery' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/actions' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/data' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/features' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/seller-notes' ); ?>
	</main>
	<aside class="single-listing-sidebar">
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/author' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/whatsapp' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/phone' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/email' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/certificates' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/mpg' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/make-offer' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/buttons/trade-in' ); ?>
		<?php do_action( 'stm_listings_load_template', 'single-listing/partials/location' ); ?>
		<?php do_action( 'stm_listings_load_template', 'listing-cards/similar-list' ); ?>
	</aside>
</div>
<div class="single-listing-contact-actions">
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
