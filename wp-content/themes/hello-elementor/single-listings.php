<?php
/**
 * Diesel Marketplace — WORLD CLASS Single Listing Template
 * Full custom design using Motors data layer
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$post_id = get_the_ID();
$title   = get_the_title( $post_id );

// ── Pull all vehicle data ──
$price        = get_post_meta( $post_id, 'price', true );
$sale_price   = get_post_meta( $post_id, 'sale_price', true );
$mileage      = get_post_meta( $post_id, 'mileage', true );
$vin          = get_post_meta( $post_id, 'vin_number', true );
$stock        = get_post_meta( $post_id, 'stock_number', true );
$engine       = get_post_meta( $post_id, 'engine', true );
$transmission = get_post_meta( $post_id, 'transmission', true );
$drive        = get_post_meta( $post_id, 'drive', true );
$fuel         = get_post_meta( $post_id, 'fuel', true );
$ext_color    = get_post_meta( $post_id, 'exterior-color', true );
$condition    = get_post_meta( $post_id, 'condition', true );
$body         = get_post_meta( $post_id, 'body', true );
$year         = get_post_meta( $post_id, 'ca-year', true );

// Taxonomy lookups for display names
function dm_term_name( $post_id, $tax, $fallback = '' ) {
    $terms = wp_get_object_terms( $post_id, $tax, array( 'fields' => 'names' ) );
    return ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0] : $fallback;
}
$make_name   = dm_term_name( $post_id, 'make' );
$model_name  = dm_term_name( $post_id, 'serie' );
$body_name   = dm_term_name( $post_id, 'body', $body );
$engine_name = dm_term_name( $post_id, 'engine', $engine );
$trans_name  = dm_term_name( $post_id, 'transmission', $transmission );
$drive_name  = dm_term_name( $post_id, 'drive', $drive );
$fuel_name   = dm_term_name( $post_id, 'fuel', $fuel );
$color_name  = dm_term_name( $post_id, 'exterior-color', $ext_color );
$cond_name   = dm_term_name( $post_id, 'condition', $condition );

// Gallery
$gallery = get_post_meta( $post_id, 'gallery', true );
if ( ! is_array( $gallery ) ) $gallery = array();
$thumb_id = get_post_thumbnail_id( $post_id );
$hero_url = '';
if ( $thumb_id ) {
    $hero_src = wp_get_attachment_image_src( $thumb_id, 'full' );
    if ( $hero_src ) $hero_url = $hero_src[0];
} elseif ( ! empty( $gallery ) ) {
    $first = wp_get_attachment_image_src( $gallery[0], 'full' );
    if ( $first ) $hero_url = $first[0];
}

// Gallery URLs
$gallery_images = array();
foreach ( $gallery as $att_id ) {
    $src = wp_get_attachment_image_src( $att_id, 'full' );
    $thumb = wp_get_attachment_image_src( $att_id, 'medium' );
    if ( $src ) {
        $gallery_images[] = array( 'full' => $src[0], 'thumb' => $thumb ? $thumb[0] : $src[0] );
    }
}

// Features
$features = array();
$taxonomies = get_object_taxonomies( 'listings', 'objects' );

// Seller notes
$seller_notes = get_post_meta( $post_id, 'seller_notes', true );
$post_content = get_post_field( 'post_content', $post_id );

// Price formatting
$display_price = '';
if ( $sale_price ) {
    $display_price = number_format( (float) $sale_price );
} elseif ( $price ) {
    $display_price = number_format( (float) $price );
}

// Build spec array
$specs = array();
if ( $year )       $specs[] = array( 'label' => 'Year',         'value' => $year,       'icon' => 'calendar' );
if ( $make_name )  $specs[] = array( 'label' => 'Make',         'value' => $make_name,  'icon' => 'shield' );
if ( $model_name ) $specs[] = array( 'label' => 'Model',        'value' => $model_name, 'icon' => 'tag' );
if ( $body_name )  $specs[] = array( 'label' => 'Body',         'value' => $body_name,  'icon' => 'truck' );
if ( $mileage )    $specs[] = array( 'label' => 'Mileage',      'value' => number_format( (float) $mileage ) . ' mi', 'icon' => 'gauge' );
if ( $engine_name) $specs[] = array( 'label' => 'Engine',       'value' => $engine_name,'icon' => 'zap' );
if ( $trans_name ) $specs[] = array( 'label' => 'Transmission', 'value' => $trans_name, 'icon' => 'settings' );
if ( $drive_name ) $specs[] = array( 'label' => 'Drivetrain',   'value' => $drive_name, 'icon' => 'disc' );
if ( $fuel_name )  $specs[] = array( 'label' => 'Fuel',         'value' => $fuel_name,  'icon' => 'droplet' );
if ( $color_name ) $specs[] = array( 'label' => 'Color',        'value' => $color_name, 'icon' => 'palette' );
if ( $cond_name )  $specs[] = array( 'label' => 'Condition',    'value' => $cond_name,  'icon' => 'check-circle' );
if ( $vin )        $specs[] = array( 'label' => 'VIN',          'value' => $vin,        'icon' => 'hash' );

get_header();
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<style>
/* ============================================================
   DIESEL MARKETPLACE — WORLD CLASS LISTING
   ============================================================ */
:root {
    --dm-black: #050505;
    --dm-dark: #0a0a0a;
    --dm-card: #111111;
    --dm-card-hover: #151515;
    --dm-elevated: #1a1a1a;
    --dm-surface: #1e1e1e;
    --dm-red: #C41230;
    --dm-red-bright: #E8153A;
    --dm-red-glow: rgba(196,18,48,0.35);
    --dm-red-subtle: rgba(196,18,48,0.08);
    --dm-gold: #D4A853;
    --dm-gold-dim: rgba(212,168,83,0.15);
    --dm-white: #ffffff;
    --dm-text: #e8e8e8;
    --dm-text-mid: #999999;
    --dm-text-dim: #555555;
    --dm-border: rgba(255,255,255,0.06);
    --dm-border-light: rgba(255,255,255,0.12);
    --dm-radius: 16px;
    --dm-radius-sm: 10px;
    --dm-radius-xs: 6px;
    --dm-ease: cubic-bezier(0.4, 0, 0.2, 1);
    --dm-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
}

*, *::before, *::after { box-sizing: border-box; }

body.single-listings {
    background: var(--dm-black) !important;
    color: var(--dm-text) !important;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    -webkit-font-smoothing: antialiased;
    overflow-x: hidden;
}

body.single-listings #wrapper,
body.single-listings .site-content,
body.single-listings main,
body.single-listings #content,
body.single-listings .entry-content {
    background: var(--dm-black) !important;
    max-width: 100% !important;
    padding: 0 !important;
}

/* Hide Motors default stuff if it leaks through */
body.single-listings .stm_single_car_wrapper { display: none !important; }

/* Hide default theme header — we inject our own */
body.single-listings #site-header,
body.single-listings .site-header,
body.single-listings header.dynamic-header,
body.single-listings .dm-live-bar { display: none !important; }
body.single-listings { padding-top: 0 !important; margin-top: 0 !important; }

/* ── CUSTOM NAV BAR ── */
.dm-nav {
    background: rgba(5, 5, 5, 0.92);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border-bottom: 1px solid rgba(255,255,255,0.06);
    padding: 0 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 68px;
    position: sticky;
    top: 0;
    z-index: 9999;
    transition: background 0.3s;
}

.dm-nav.scrolled { background: rgba(5, 5, 5, 0.98); }

.dm-nav-logo img {
    height: 48px;
    width: auto;
    display: block;
}

.dm-nav-links {
    display: flex;
    align-items: center;
    gap: 32px;
}

.dm-nav-links a {
    color: #999 !important;
    text-decoration: none !important;
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: 0.3px;
    transition: color 0.2s;
    position: relative;
}

.dm-nav-links a:hover { color: #fff !important; }

.dm-nav-links a::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--dm-red);
    transition: width 0.25s var(--dm-ease);
}

.dm-nav-links a:hover::after { width: 100%; }

.dm-nav-links a.dm-nav-cta {
    background: var(--dm-red) !important;
    color: #fff !important;
    padding: 10px 24px;
    border-radius: 6px;
    font-weight: 600 !important;
    letter-spacing: 0.5px !important;
    box-shadow: 0 4px 16px rgba(196,18,48,0.25);
    transition: all 0.25s var(--dm-ease) !important;
}

.dm-nav-links a.dm-nav-cta:hover {
    background: var(--dm-red-bright) !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 24px rgba(196,18,48,0.4) !important;
}

.dm-nav-links a.dm-nav-cta::after { display: none; }

/* Mobile nav */
.dm-nav-mobile-btn {
    display: none;
    background: none;
    border: none;
    color: #fff;
    font-size: 26px;
    cursor: pointer;
    padding: 8px;
    line-height: 1;
}

.dm-mobile-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    z-index: 9998;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s, visibility 0.3s;
}

.dm-mobile-overlay.open { opacity: 1; visibility: visible; }

.dm-mobile-drawer {
    position: fixed;
    top: 0;
    right: -300px;
    width: 280px;
    height: 100%;
    background: #111;
    z-index: 10000;
    transition: right 0.3s ease;
    padding: 80px 24px 40px;
    display: flex;
    flex-direction: column;
    gap: 0;
    border-left: 1px solid rgba(255,255,255,0.08);
}

.dm-mobile-drawer.open { right: 0; }

.dm-mobile-drawer a {
    color: #fff !important;
    text-decoration: none !important;
    font-family: 'Oswald', sans-serif;
    font-size: 18px;
    font-weight: 500;
    padding: 16px 0;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    transition: color 0.2s;
}

.dm-mobile-drawer a:hover { color: var(--dm-red) !important; }

.dm-mobile-drawer .dm-mob-cta {
    background: var(--dm-red) !important;
    color: #fff !important;
    text-align: center;
    border-radius: 8px;
    margin-top: 16px;
    border-bottom: none;
}

.dm-mobile-close {
    position: absolute;
    top: 24px;
    right: 24px;
    background: none;
    border: none;
    color: #999;
    font-size: 24px;
    cursor: pointer;
}

@media (max-width: 768px) {
    .dm-nav { padding: 0 20px; height: 60px; }
    .dm-nav-links { display: none; }
    .dm-nav-mobile-btn { display: block; }
    .dm-nav-logo img { height: 40px; }
}

/* ── HERO SECTION ── */
.dm-hero {
    position: relative;
    width: 100%;
    min-height: 75vh;
    overflow: hidden;
    background: var(--dm-black);
}

.dm-hero-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    filter: brightness(0.4) saturate(1.1);
    transform: scale(1.05);
    transition: transform 8s ease-out;
}

.dm-hero.loaded .dm-hero-bg {
    transform: scale(1);
}

.dm-hero-gradient {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to bottom,
        rgba(5,5,5,0.3) 0%,
        rgba(5,5,5,0.1) 40%,
        rgba(5,5,5,0.6) 70%,
        rgba(5,5,5,1) 100%
    );
    z-index: 1;
}

.dm-hero-content {
    position: relative;
    z-index: 2;
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 40px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    min-height: 75vh;
    padding-bottom: 60px;
}

.dm-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--dm-red);
    color: #fff;
    font-family: 'Oswald', sans-serif;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    padding: 8px 20px;
    border-radius: 100px;
    margin-bottom: 20px;
    width: fit-content;
    animation: dm-slideUp 0.6s var(--dm-ease) 0.3s both;
}

.dm-hero-title {
    font-family: 'Oswald', sans-serif;
    font-size: clamp(2.5rem, 6vw, 5rem);
    font-weight: 700;
    color: var(--dm-white);
    text-transform: uppercase;
    letter-spacing: -0.01em;
    line-height: 1.05;
    margin: 0 0 16px 0;
    animation: dm-slideUp 0.6s var(--dm-ease) 0.4s both;
}

.dm-hero-title .dm-accent { color: var(--dm-red); }

.dm-hero-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 24px;
    align-items: center;
    animation: dm-slideUp 0.6s var(--dm-ease) 0.5s both;
}

.dm-hero-meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--dm-text-mid);
    font-size: 0.95rem;
    font-weight: 500;
}

.dm-hero-meta-item i {
    color: var(--dm-red);
    font-size: 0.85rem;
    width: 16px;
    text-align: center;
}

.dm-hero-price-tag {
    display: inline-flex;
    align-items: baseline;
    gap: 6px;
    margin-top: 20px;
    animation: dm-slideUp 0.6s var(--dm-ease) 0.6s both;
}

.dm-hero-price-tag .currency {
    font-family: 'Oswald', sans-serif;
    font-size: 1.5rem;
    font-weight: 400;
    color: var(--dm-red);
}

.dm-hero-price-tag .amount {
    font-family: 'Oswald', sans-serif;
    font-size: clamp(2.5rem, 5vw, 3.8rem);
    font-weight: 700;
    color: var(--dm-white);
    letter-spacing: -0.02em;
}

<?php if ( $sale_price && $price ) : ?>
.dm-hero-price-tag .original {
    font-family: 'Oswald', sans-serif;
    font-size: 1.5rem;
    color: var(--dm-text-dim);
    text-decoration: line-through;
    margin-left: 12px;
}
<?php endif; ?>

/* ── GALLERY SECTION (Swiper) ── */
.dm-gallery-section {
    background: var(--dm-black);
    padding: 0 0 30px;
}

.dm-gallery-wrap {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 24px;
}

/* Main Swiper */
.dm-swiper-main {
    border-radius: var(--dm-radius);
    overflow: hidden;
    background: var(--dm-card);
    aspect-ratio: 16/9;
    max-height: 600px;
}

.dm-swiper-main .swiper-slide {
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--dm-card);
}

.dm-swiper-main .swiper-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Swiper nav arrows */
.dm-swiper-main .swiper-button-next,
.dm-swiper-main .swiper-button-prev {
    width: 50px;
    height: 50px;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 50%;
    color: #fff;
    transition: all 0.3s var(--dm-ease);
}

.dm-swiper-main .swiper-button-next:hover,
.dm-swiper-main .swiper-button-prev:hover {
    background: var(--dm-red);
    border-color: var(--dm-red);
}

.dm-swiper-main .swiper-button-next::after,
.dm-swiper-main .swiper-button-prev::after {
    font-size: 18px;
    font-weight: 700;
}

/* Counter / pagination */
.dm-swiper-main .swiper-pagination {
    bottom: 16px !important;
    right: 20px !important;
    left: auto !important;
    width: auto !important;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(8px);
    padding: 6px 14px;
    border-radius: 20px;
    font-family: 'Oswald', sans-serif;
    font-size: 0.85rem;
    color: var(--dm-text-mid);
    letter-spacing: 0.08em;
}

/* Thumbs Swiper */
.dm-swiper-thumbs {
    margin-top: 12px;
    padding: 0 4px;
}

.dm-swiper-thumbs .swiper-slide {
    width: 100px;
    height: 68px;
    border-radius: 6px;
    overflow: hidden;
    cursor: pointer;
    border: 2px solid transparent;
    opacity: 0.5;
    transition: all 0.25s var(--dm-ease);
    flex-shrink: 0;
}

.dm-swiper-thumbs .swiper-slide-thumb-active {
    border-color: var(--dm-red);
    opacity: 1;
}

.dm-swiper-thumbs .swiper-slide:hover {
    opacity: 0.85;
    border-color: rgba(255,255,255,0.3);
}

.dm-swiper-thumbs .swiper-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Lightbox overlay */
.dm-lightbox {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.97);
    z-index: 99999;
    align-items: center;
    justify-content: center;
}
.dm-lightbox.active { display: flex; }

.dm-lightbox-swiper { width: 100%; height: 100%; }
.dm-lightbox-swiper .swiper-slide {
    display: flex;
    align-items: center;
    justify-content: center;
}
.dm-lightbox-swiper .swiper-slide img {
    max-width: 92vw;
    max-height: 90vh;
    object-fit: contain;
    border-radius: 8px;
}

.dm-lightbox-close {
    position: absolute;
    top: 24px;
    right: 24px;
    width: 48px;
    height: 48px;
    background: rgba(255,255,255,0.1);
    border: none;
    border-radius: 50%;
    color: #fff;
    font-size: 1.4rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    z-index: 100000;
}
.dm-lightbox-close:hover { background: var(--dm-red); }

.dm-lightbox-swiper .swiper-button-next,
.dm-lightbox-swiper .swiper-button-prev {
    color: #fff;
}
.dm-lightbox-swiper .swiper-button-next::after,
.dm-lightbox-swiper .swiper-button-prev::after {
    font-size: 24px;
}

.dm-lightbox-count {
    position: absolute;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%);
    color: var(--dm-text-mid);
    font-family: 'Oswald', sans-serif;
    font-size: 1rem;
    letter-spacing: 0.1em;
    z-index: 100000;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .dm-swiper-main .swiper-button-next,
    .dm-swiper-main .swiper-button-prev {
        width: 36px;
        height: 36px;
    }
    .dm-swiper-main .swiper-button-next::after,
    .dm-swiper-main .swiper-button-prev::after {
        font-size: 14px;
    }
    .dm-swiper-thumbs .swiper-slide {
        width: 72px;
        height: 50px;
    }
    .dm-gallery-wrap {
        padding: 0 12px;
    }
}

/* ── LIGHTBOX ── */
.dm-lightbox {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.97);
    z-index: 99999;
    align-items: center;
    justify-content: center;
}

.dm-lightbox.active { display: flex; }

.dm-lightbox img {
    max-width: 92vw;
    max-height: 90vh;
    object-fit: contain;
    border-radius: 8px;
}

.dm-lightbox-close {
    position: absolute;
    top: 24px;
    right: 24px;
    width: 48px;
    height: 48px;
    background: rgba(255,255,255,0.1);
    border: none;
    border-radius: 50%;
    color: #fff;
    font-size: 1.4rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.dm-lightbox-close:hover { background: var(--dm-red); }

.dm-lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 56px;
    height: 56px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    color: #fff;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    transition: all 0.2s;
}

.dm-lightbox-nav:hover { background: var(--dm-red); border-color: var(--dm-red); }
.dm-lightbox-prev { left: 24px; }
.dm-lightbox-next { right: 24px; }

.dm-lightbox-count {
    position: absolute;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%);
    color: var(--dm-text-mid);
    font-family: 'Oswald', sans-serif;
    font-size: 1rem;
    letter-spacing: 0.1em;
}

/* ── SPECS GRID ── */
.dm-specs-section {
    background: var(--dm-black);
    padding: 60px 0;
}

.dm-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 40px;
}

.dm-section-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 36px;
}

.dm-section-line {
    width: 40px;
    height: 3px;
    background: var(--dm-red);
    border-radius: 2px;
}

.dm-section-title {
    font-family: 'Oswald', sans-serif;
    font-size: 1.6rem;
    font-weight: 600;
    color: var(--dm-white);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin: 0;
}

.dm-specs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 12px;
}

.dm-spec-card {
    background: var(--dm-card);
    border: 1px solid var(--dm-border);
    border-radius: var(--dm-radius-sm);
    padding: 20px 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.35s var(--dm-ease);
    position: relative;
    overflow: hidden;
    opacity: 0;
    transform: translateY(16px);
}

.dm-spec-card.visible {
    opacity: 1;
    transform: translateY(0);
}

.dm-spec-card::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: var(--dm-red);
    opacity: 0;
    transition: opacity 0.3s var(--dm-ease);
}

.dm-spec-card:hover {
    background: var(--dm-card-hover);
    border-color: var(--dm-border-light);
    transform: translateX(4px);
}

.dm-spec-card:hover::before { opacity: 1; }

.dm-spec-icon {
    width: 44px;
    height: 44px;
    background: var(--dm-red-subtle);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.3s var(--dm-ease);
}

.dm-spec-card:hover .dm-spec-icon {
    background: var(--dm-red);
}

.dm-spec-icon i {
    color: var(--dm-red);
    font-size: 1rem;
    transition: color 0.3s;
}

.dm-spec-card:hover .dm-spec-icon i { color: #fff; }

.dm-spec-info { min-width: 0; }

.dm-spec-label {
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: var(--dm-text-dim);
    margin-bottom: 4px;
}

.dm-spec-value {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--dm-white);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.dm-spec-value.dm-vin {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.82rem;
    font-weight: 400;
    letter-spacing: 0.06em;
    color: var(--dm-text-mid);
}

/* ── DESCRIPTION / NOTES ── */
.dm-description-section {
    background: var(--dm-black);
    padding: 0 0 60px;
}

.dm-description-box {
    background: var(--dm-card);
    border: 1px solid var(--dm-border);
    border-radius: var(--dm-radius);
    padding: 40px;
    position: relative;
    overflow: hidden;
}

.dm-description-box::before {
    content: '\201C';
    position: absolute;
    top: 16px;
    right: 30px;
    font-family: 'Oswald', sans-serif;
    font-size: 8rem;
    color: var(--dm-red-subtle);
    line-height: 1;
    pointer-events: none;
}

.dm-description-text {
    font-size: 1rem;
    line-height: 1.8;
    color: var(--dm-text-mid);
    max-width: 800px;
}

.dm-description-text p { margin: 0 0 16px; }
.dm-description-text p:last-child { margin-bottom: 0; }

/* ── CTA / CONTACT SECTION ── */
.dm-cta-section {
    background: var(--dm-dark);
    padding: 60px 0;
    border-top: 1px solid var(--dm-border);
    border-bottom: 1px solid var(--dm-border);
}

.dm-cta-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    max-width: 800px;
}

.dm-cta-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 20px 32px;
    border-radius: var(--dm-radius-sm);
    font-family: 'Oswald', sans-serif;
    font-size: 1.05rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    cursor: pointer;
    transition: all 0.35s var(--dm-ease);
    text-decoration: none !important;
    border: none;
    position: relative;
    overflow: hidden;
}

.dm-cta-btn::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent);
    transition: left 0.5s ease;
}

.dm-cta-btn:hover::after { left: 100%; }

.dm-cta-primary {
    background: var(--dm-red);
    color: #fff !important;
}

.dm-cta-primary:hover {
    background: var(--dm-red-bright);
    transform: translateY(-3px);
    box-shadow: 0 12px 36px var(--dm-red-glow);
}

.dm-cta-secondary {
    background: transparent;
    border: 2px solid var(--dm-border-light) !important;
    color: var(--dm-white) !important;
}

.dm-cta-secondary:hover {
    border-color: var(--dm-red) !important;
    background: var(--dm-red-subtle);
    transform: translateY(-3px);
}

.dm-cta-btn i { font-size: 1.1rem; }

/* ── FINANCING CALCULATOR ── */
.dm-calc-section {
    background: var(--dm-black);
    padding: 60px 0;
}

.dm-calc-card {
    background: var(--dm-card);
    border: 1px solid var(--dm-border);
    border-radius: var(--dm-radius);
    padding: 40px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: center;
}

.dm-calc-form { display: flex; flex-direction: column; gap: 20px; }

.dm-calc-field label {
    display: block;
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: var(--dm-text-dim);
    margin-bottom: 8px;
}

.dm-calc-field input,
.dm-calc-field select {
    width: 100%;
    background: var(--dm-elevated);
    border: 1px solid var(--dm-border);
    color: var(--dm-white);
    padding: 14px 18px;
    border-radius: var(--dm-radius-xs);
    font-family: 'Inter', sans-serif;
    font-size: 0.95rem;
    outline: none;
    transition: border-color 0.2s;
}

.dm-calc-field input:focus,
.dm-calc-field select:focus {
    border-color: var(--dm-red);
    box-shadow: 0 0 0 3px var(--dm-red-subtle);
}

.dm-calc-result {
    text-align: center;
    padding: 30px;
    background: linear-gradient(135deg, var(--dm-red-subtle), transparent);
    border-radius: var(--dm-radius);
    border: 1px solid var(--dm-border);
}

.dm-calc-result-label {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.15em;
    color: var(--dm-text-dim);
    margin-bottom: 8px;
}

.dm-calc-result-amount {
    font-family: 'Oswald', sans-serif;
    font-size: 3.5rem;
    font-weight: 700;
    color: var(--dm-white);
    line-height: 1;
    margin-bottom: 8px;
}

.dm-calc-result-amount .per-mo {
    font-size: 1rem;
    font-weight: 400;
    color: var(--dm-text-mid);
}

.dm-calc-result-detail {
    font-size: 0.85rem;
    color: var(--dm-text-dim);
    margin-top: 12px;
}

.dm-calc-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: var(--dm-red);
    color: #fff;
    border: none;
    border-radius: var(--dm-radius-xs);
    padding: 16px 32px;
    font-family: 'Oswald', sans-serif;
    font-size: 1rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    cursor: pointer;
    transition: all 0.3s var(--dm-ease);
}

.dm-calc-btn:hover {
    background: var(--dm-red-bright);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px var(--dm-red-glow);
}

/* ── STOCK / VIN BAR ── */
.dm-info-bar {
    background: var(--dm-card);
    border-top: 1px solid var(--dm-border);
    border-bottom: 1px solid var(--dm-border);
    padding: 16px 0;
}

.dm-info-bar-inner {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

.dm-info-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    color: var(--dm-text-dim);
}

.dm-info-item span {
    color: var(--dm-text-mid);
    font-weight: 500;
}

.dm-info-item i {
    color: var(--dm-red);
    width: 14px;
    text-align: center;
}

/* ── BACK TO LISTINGS ── */
.dm-back-bar {
    padding: 60px 0;
    text-align: center;
    background: var(--dm-black);
}

.dm-back-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-family: 'Oswald', sans-serif;
    font-size: 1rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--dm-text-mid) !important;
    text-decoration: none !important;
    padding: 14px 36px;
    border: 1px solid var(--dm-border-light);
    border-radius: 100px;
    transition: all 0.3s var(--dm-ease);
}

.dm-back-link:hover {
    color: var(--dm-white) !important;
    border-color: var(--dm-red);
    background: var(--dm-red-subtle);
}

/* ── ANIMATIONS ── */
@keyframes dm-slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes dm-pulse {
    0%, 100% { box-shadow: 0 0 0 0 var(--dm-red-glow); }
    50% { box-shadow: 0 0 0 12px rgba(196,18,48,0); }
}

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
    .dm-calc-card { grid-template-columns: 1fr; }
}

@media (max-width: 768px) {
    .dm-hero-content,
    .dm-gallery-wrap,
    .dm-container,
    .dm-info-bar-inner {
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
    .dm-hero { min-height: 60vh; }
    .dm-cta-grid { grid-template-columns: 1fr; }
    .dm-specs-grid { grid-template-columns: 1fr 1fr; }
    .dm-description-box { padding: 24px; }

}

@media (max-width: 480px) {
    .dm-specs-grid { grid-template-columns: 1fr; }
    .dm-hero-title { font-size: 2rem; }
}

/* ── PRINT ── */
@media print {
    body.single-listings { background: #fff !important; color: #000 !important; }
    .dm-hero { min-height: auto; }
    .dm-hero-bg { display: none; }
    .dm-spec-card { opacity: 1; transform: none; break-inside: avoid; }
    .dm-lightbox { display: none !important; }
}
</style>

<!-- ═══════════════════════════════════════════════════
     NAV BAR
     ═══════════════════════════════════════════════════ -->
<nav class="dm-nav" id="dmNav">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dm-nav-logo">
        <img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/03/Diesel-Marketplace-Logo-Transparent.png' ) ); ?>" alt="Diesel Marketplace">
    </a>
    <div class="dm-nav-links">
        <a href="/listings-page/">Browse Trucks</a>
        <a href="/sell-your-truck/">Sell Your Truck</a>
        <a href="/for-dealers/">For Dealers</a>
        <a href="/sell-your-truck/" class="dm-nav-cta">List My Truck &mdash; $49</a>
    </div>
    <button class="dm-nav-mobile-btn" onclick="document.querySelector('.dm-mobile-drawer').classList.add('open');document.querySelector('.dm-mobile-overlay').classList.add('open');document.body.style.overflow='hidden';">&#9776;</button>
</nav>
<div class="dm-mobile-overlay" onclick="this.classList.remove('open');document.querySelector('.dm-mobile-drawer').classList.remove('open');document.body.style.overflow='';"></div>
<div class="dm-mobile-drawer">
    <button class="dm-mobile-close" onclick="document.querySelector('.dm-mobile-drawer').classList.remove('open');document.querySelector('.dm-mobile-overlay').classList.remove('open');document.body.style.overflow='';">&times;</button>
    <a href="/listings-page/">Browse Trucks</a>
    <a href="/sell-your-truck/">Sell Your Truck</a>
    <a href="/for-dealers/">For Dealers</a>
    <a href="/sell-your-truck/" class="dm-mob-cta">List My Truck &mdash; $49</a>
</div>

<!-- ═══════════════════════════════════════════════════
     HERO
     ═══════════════════════════════════════════════════ -->
<div class="dm-hero" id="dmHero">
    <?php if ( $hero_url ) : ?>
        <div class="dm-hero-bg" style="background-image: url('<?php echo esc_url( $hero_url ); ?>')"></div>
    <?php endif; ?>
    <div class="dm-hero-gradient"></div>
    <div class="dm-hero-content">
        <div class="dm-hero-badge">
            <i class="fas fa-bolt"></i>
            <?php echo esc_html( $cond_name ?: 'Premium' ); ?> <?php echo esc_html( $fuel_name ?: 'Diesel' ); ?>
        </div>
        <h1 class="dm-hero-title">
            <?php
            // Split title for accent styling
            $parts = explode( ' ', $title, 2 );
            echo '<span class="dm-accent">' . esc_html( $parts[0] ) . '</span>';
            if ( isset( $parts[1] ) ) echo ' ' . esc_html( $parts[1] );
            ?>
        </h1>
        <div class="dm-hero-meta">
            <?php if ( $year ) : ?><div class="dm-hero-meta-item"><i class="fas fa-calendar"></i> <?php echo esc_html( $year ); ?></div><?php endif; ?>
            <?php if ( $mileage ) : ?><div class="dm-hero-meta-item"><i class="fas fa-tachometer-alt"></i> <?php echo esc_html( number_format( (float) $mileage ) ); ?> miles</div><?php endif; ?>
            <?php if ( $engine_name ) : ?><div class="dm-hero-meta-item"><i class="fas fa-cog"></i> <?php echo esc_html( $engine_name ); ?></div><?php endif; ?>
            <?php if ( $drive_name ) : ?><div class="dm-hero-meta-item"><i class="fas fa-road"></i> <?php echo esc_html( $drive_name ); ?></div><?php endif; ?>
        </div>
        <?php if ( $display_price ) : ?>
            <div class="dm-hero-price-tag">
                <span class="currency">$</span>
                <span class="amount"><?php echo esc_html( $display_price ); ?></span>
                <?php if ( $sale_price && $price && $sale_price !== $price ) : ?>
                    <span class="original">$<?php echo esc_html( number_format( (float) $price ) ); ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════
     GALLERY (Swiper.js)
     ═══════════════════════════════════════════════════ -->
<?php if ( ! empty( $gallery_images ) ) : ?>
<div class="dm-gallery-section">
    <div class="dm-gallery-wrap">
        <!-- Main Gallery Slider -->
        <div class="swiper dm-swiper-main" id="dmSwiperMain">
            <div class="swiper-wrapper">
                <?php foreach ( $gallery_images as $i => $img ) : ?>
                <div class="swiper-slide">
                    <img src="<?php echo esc_url( $img['full'] ); ?>" alt="<?php echo esc_attr( $title ); ?>" <?php echo $i === 0 ? '' : 'loading="lazy"'; ?>>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-pagination"></div>
        </div>

        <!-- Thumbnail Slider -->
        <div class="swiper dm-swiper-thumbs" id="dmSwiperThumbs">
            <div class="swiper-wrapper">
                <?php foreach ( $gallery_images as $i => $img ) : ?>
                <div class="swiper-slide">
                    <img src="<?php echo esc_url( $img['thumb'] ); ?>" alt="" loading="lazy">
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════
     INFO BAR
     ═══════════════════════════════════════════════════ -->
<div class="dm-info-bar">
    <div class="dm-info-bar-inner">
        <?php if ( $stock ) : ?>
            <div class="dm-info-item"><i class="fas fa-barcode"></i> Stock # <span><?php echo esc_html( $stock ); ?></span></div>
        <?php endif; ?>
        <?php if ( $vin ) : ?>
            <div class="dm-info-item"><i class="fas fa-fingerprint"></i> VIN <span><?php echo esc_html( $vin ); ?></span></div>
        <?php endif; ?>
        <div class="dm-info-item"><i class="fas fa-eye"></i> <?php echo esc_html( get_post_meta( $post_id, 'stm_car_views', true ) ?: '0' ); ?> views</div>
        <div class="dm-info-item"><i class="fas fa-map-marker-alt"></i> <span>Diesel Marketplace</span></div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════
     SPECS GRID
     ═══════════════════════════════════════════════════ -->
<?php if ( ! empty( $specs ) ) : ?>
<div class="dm-specs-section">
    <div class="dm-container">
        <div class="dm-section-header">
            <div class="dm-section-line"></div>
            <h2 class="dm-section-title">Vehicle Specifications</h2>
        </div>
        <div class="dm-specs-grid">
            <?php
            $icon_map = array(
                'calendar' => 'fa-calendar-alt', 'shield' => 'fa-shield-alt', 'tag' => 'fa-tag',
                'truck' => 'fa-truck', 'gauge' => 'fa-tachometer-alt', 'zap' => 'fa-bolt',
                'settings' => 'fa-cogs', 'disc' => 'fa-compact-disc', 'droplet' => 'fa-gas-pump',
                'palette' => 'fa-palette', 'check-circle' => 'fa-check-circle', 'hash' => 'fa-hashtag',
            );
            foreach ( $specs as $idx => $spec ) :
                $fa = isset( $icon_map[ $spec['icon'] ] ) ? $icon_map[ $spec['icon'] ] : 'fa-info-circle';
                $vin_class = $spec['label'] === 'VIN' ? ' dm-vin' : '';
            ?>
                <div class="dm-spec-card" data-delay="<?php echo $idx * 60; ?>">
                    <div class="dm-spec-icon"><i class="fas <?php echo esc_attr( $fa ); ?>"></i></div>
                    <div class="dm-spec-info">
                        <div class="dm-spec-label"><?php echo esc_html( $spec['label'] ); ?></div>
                        <div class="dm-spec-value<?php echo $vin_class; ?>"><?php echo esc_html( $spec['value'] ); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════
     DESCRIPTION
     ═══════════════════════════════════════════════════ -->
<?php if ( $seller_notes || $post_content ) : ?>
<div class="dm-description-section">
    <div class="dm-container">
        <div class="dm-section-header">
            <div class="dm-section-line"></div>
            <h2 class="dm-section-title">About This Vehicle</h2>
        </div>
        <div class="dm-description-box">
            <div class="dm-description-text">
                <?php
                if ( $seller_notes ) {
                    echo wp_kses_post( wpautop( $seller_notes ) );
                } elseif ( $post_content ) {
                    echo wp_kses_post( wpautop( $post_content ) );
                }
                ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════
     CTA BUTTONS
     ═══════════════════════════════════════════════════ -->
<div class="dm-cta-section">
    <div class="dm-container">
        <div class="dm-section-header">
            <div class="dm-section-line"></div>
            <h2 class="dm-section-title">Interested?</h2>
        </div>
        <div class="dm-cta-grid">
            <a href="mailto:<?php echo esc_attr( get_option( 'admin_email' ) ); ?>?subject=Inquiry: <?php echo esc_attr( $title ); ?>" class="dm-cta-btn dm-cta-primary">
                <i class="fas fa-envelope"></i> Send Inquiry
            </a>
            <a href="tel:" class="dm-cta-btn dm-cta-secondary" id="dmCallBtn">
                <i class="fas fa-phone"></i> Call Now
            </a>
            <a href="mailto:<?php echo esc_attr( get_option( 'admin_email' ) ); ?>?subject=Schedule Test Drive: <?php echo esc_attr( $title ); ?>" class="dm-cta-btn dm-cta-secondary">
                <i class="fas fa-steering-wheel"></i> Schedule Test Drive
            </a>
            <a href="mailto:<?php echo esc_attr( get_option( 'admin_email' ) ); ?>?subject=Trade-In: <?php echo esc_attr( $title ); ?>" class="dm-cta-btn dm-cta-secondary">
                <i class="fas fa-exchange-alt"></i> Trade-In Value
            </a>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════
     FINANCING CALCULATOR
     ═══════════════════════════════════════════════════ -->
<?php if ( $display_price ) : ?>
<div class="dm-calc-section">
    <div class="dm-container">
        <div class="dm-section-header">
            <div class="dm-section-line"></div>
            <h2 class="dm-section-title">Payment Calculator</h2>
        </div>
        <div class="dm-calc-card">
            <div class="dm-calc-form">
                <div class="dm-calc-field">
                    <label>Vehicle Price</label>
                    <input type="text" id="calcPrice" value="$<?php echo esc_attr( $display_price ); ?>" readonly>
                </div>
                <div class="dm-calc-field">
                    <label>Down Payment</label>
                    <input type="number" id="calcDown" value="5000" min="0" step="500">
                </div>
                <div class="dm-calc-field">
                    <label>Interest Rate (%)</label>
                    <input type="number" id="calcRate" value="6.9" min="0" max="30" step="0.1">
                </div>
                <div class="dm-calc-field">
                    <label>Loan Term</label>
                    <select id="calcTerm">
                        <option value="36">36 Months</option>
                        <option value="48">48 Months</option>
                        <option value="60" selected>60 Months</option>
                        <option value="72">72 Months</option>
                        <option value="84">84 Months</option>
                    </select>
                </div>
                <button class="dm-calc-btn" onclick="dmCalc()">
                    <i class="fas fa-calculator"></i> Calculate Payment
                </button>
            </div>
            <div class="dm-calc-result">
                <div class="dm-calc-result-label">Estimated Monthly Payment</div>
                <div class="dm-calc-result-amount" id="calcResult">$--- <span class="per-mo">/mo</span></div>
                <div class="dm-calc-result-detail" id="calcDetail">Enter details and click calculate</div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ═══════════════════════════════════════════════════
     BACK LINK
     ═══════════════════════════════════════════════════ -->
<div class="dm-back-bar">
    <a href="<?php echo esc_url( home_url( '/listings/' ) ); ?>" class="dm-back-link">
        <i class="fas fa-arrow-left"></i> Browse All Listings
    </a>
</div>

<!-- ═══════════════════════════════════════════════════
     LIGHTBOX
     ═══════════════════════════════════════════════════ -->
<!-- Fullscreen Lightbox -->
<div class="dm-lightbox" id="dmLightbox">
    <button class="dm-lightbox-close" onclick="dmCloseLightbox()"><i class="fas fa-times"></i></button>
    <div class="swiper dm-lightbox-swiper" id="dmLightboxSwiper">
        <div class="swiper-wrapper">
            <?php foreach ( $gallery_images as $i => $img ) : ?>
            <div class="swiper-slide">
                <img src="<?php echo esc_url( $img['full'] ); ?>" alt="<?php echo esc_attr( $title ); ?>">
            </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
    <div class="dm-lightbox-count"><span id="dmLightboxPos">1</span> / <?php echo count( $gallery_images ); ?></div>
</div>

<!-- ═══════════════════════════════════════════════════
     JAVASCRIPT
     ═══════════════════════════════════════════════════ -->
<script>
(function(){
    /* ── Swiper Gallery Init ── */
    var swiperThumbs = new Swiper('#dmSwiperThumbs', {
        spaceBetween: 8,
        slidesPerView: 'auto',
        freeMode: true,
        watchSlidesProgress: true,
    });

    var swiperMain = new Swiper('#dmSwiperMain', {
        spaceBetween: 0,
        effect: 'fade',
        fadeEffect: { crossFade: true },
        navigation: {
            nextEl: '#dmSwiperMain .swiper-button-next',
            prevEl: '#dmSwiperMain .swiper-button-prev',
        },
        pagination: {
            el: '#dmSwiperMain .swiper-pagination',
            type: 'fraction',
        },
        thumbs: {
            swiper: swiperThumbs,
        },
        autoplay: {
            delay: 5000,
            disableOnInteraction: true,
            pauseOnMouseEnter: true,
        },
        keyboard: { enabled: true },
        loop: false,
    });

    /* Click main slide to open lightbox */
    var lightboxSwiper = null;
    var lightboxEl = document.getElementById('dmLightbox');

    if (lightboxEl) {
        document.getElementById('dmSwiperMain').addEventListener('click', function(e) {
            if (e.target.closest('.swiper-button-next') || e.target.closest('.swiper-button-prev')) return;
            var idx = swiperMain.activeIndex;
            lightboxEl.classList.add('active');
            document.body.style.overflow = 'hidden';

            if (!lightboxSwiper) {
                lightboxSwiper = new Swiper('#dmLightboxSwiper', {
                    spaceBetween: 0,
                    navigation: {
                        nextEl: '#dmLightboxSwiper .swiper-button-next',
                        prevEl: '#dmLightboxSwiper .swiper-button-prev',
                    },
                    keyboard: { enabled: true },
                    initialSlide: idx,
                    loop: false,
                    on: {
                        slideChange: function() {
                            var pos = document.getElementById('dmLightboxPos');
                            if (pos) pos.textContent = this.activeIndex + 1;
                        }
                    }
                });
            } else {
                lightboxSwiper.slideTo(idx, 0);
            }
            var pos = document.getElementById('dmLightboxPos');
            if (pos) pos.textContent = idx + 1;
        });
    }

    window.dmCloseLightbox = function() {
        if (lightboxEl) {
            lightboxEl.classList.remove('active');
            document.body.style.overflow = '';
            /* Sync main slider to lightbox position */
            if (lightboxSwiper) swiperMain.slideTo(lightboxSwiper.activeIndex, 0);
        }
    };

    /* ESC to close lightbox */
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && lightboxEl && lightboxEl.classList.contains('active')) {
            dmCloseLightbox();
        }
    });

    /* Hero Ken Burns load */
    setTimeout(function(){
        var hero = document.getElementById('dmHero');
        if (hero) hero.classList.add('loaded');
    }, 100);

    /* Nav scroll effect */
    var nav = document.getElementById('dmNav');
    if (nav) {
        window.addEventListener('scroll', function() {
            nav.classList.toggle('scrolled', window.scrollY > 50);
        }, {passive: true});
    }

    /* Spec cards — scroll reveal */
    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                var delay = parseInt(entry.target.dataset.delay) || 0;
                setTimeout(function() {
                    entry.target.classList.add('visible');
                }, delay);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.dm-spec-card').forEach(function(card) {
        observer.observe(card);
    });

    /* Financing Calculator */
    window.dmCalc = function() {
        var priceRaw = <?php echo $sale_price ? (float) $sale_price : ( $price ? (float) $price : 0 ); ?>;
        var down = parseFloat(document.getElementById('calcDown').value) || 0;
        var rate = parseFloat(document.getElementById('calcRate').value) || 0;
        var term = parseInt(document.getElementById('calcTerm').value) || 60;

        var principal = priceRaw - down;
        if (principal <= 0) {
            document.getElementById('calcResult').innerHTML = '$0 <span class="per-mo">/mo</span>';
            document.getElementById('calcDetail').textContent = 'Fully paid with down payment';
            return;
        }

        var monthly;
        if (rate === 0) {
            monthly = principal / term;
        } else {
            var r = (rate / 100) / 12;
            monthly = principal * (r * Math.pow(1 + r, term)) / (Math.pow(1 + r, term) - 1);
        }

        var total = monthly * term;
        var interest = total - principal;

        document.getElementById('calcResult').innerHTML = '$' + Math.round(monthly).toLocaleString() + ' <span class="per-mo">/mo</span>';
        document.getElementById('calcDetail').textContent =
            '$' + Math.round(principal).toLocaleString() + ' financed · $' + Math.round(interest).toLocaleString() + ' total interest · $' + Math.round(total).toLocaleString() + ' total cost';
    };

    /* Auto-calc on load */
    dmCalc();


})();
</script>

<?php get_footer(); ?>
