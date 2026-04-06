<?php
/**
 * Redirect /listings/ to /listings-page/
 * Migrated from WPCode Snippet #115
 */
if (!defined('ABSPATH')) exit;

// Redirect /listings/ archive to /listings-page/
add_action('template_redirect', function() {
    if (is_post_type_archive('listings')) {
        wp_redirect(home_url('/listings-page/'), 301);
        exit;
    }
});

// Fix single listing pages - bypass broken Elementor branch
// The Motors plugin single.php checks for Elementor TemplateManager
// but no template is configured, so it outputs nothing.
// We intercept and render the default branch ourselves.
add_action('template_redirect', function() {
    if (!is_singular('listings')) return;
    
    get_header();
    ?>
    <div class="stm_single_car_wrapper">
        <div class="stm_single_car_row">
            <div class="stm_single_car_side">
                <div class="stm-single-car-side">
                    <?php do_action( 'stm_listings_load_template', 'single-car/car-user', array( 'post_id' => get_the_ID() ) ); ?>
                    <?php do_action( 'stm_listings_load_template', 'single-car/car-price' ); ?>
                    <?php do_action( 'stm_listings_load_template', 'single-car/car-buttons' ); ?>
                    <?php do_action( 'stm_listings_load_template', 'single-car/car-data' ); ?>
                </div>
            </div>
            <div class="stm_single_car_content">
                <?php do_action( 'stm_listings_load_template', 'single-car/car-gallery' ); ?>
                <?php
                if ( have_posts() ) :
                    while ( have_posts() ) :
                        the_post();
                        the_content();
                    endwhile;
                endif;
                ?>
                <?php do_action( 'stm_listings_load_template', 'single-car/car-seller-notes' ); ?>
                <?php do_action( 'stm_listings_load_template', 'single-car/car-features' ); ?>
            </div>
        </div>
        <?php do_action( 'stm_listings_load_template', 'single-car/car-calculator' ); ?>
        <?php do_action( 'stm_listings_load_template', '/single-car/search-results/search-results-carousel' ); ?>
    </div>
    <?php
    get_footer();
    exit;
});

