<?php
/**
 * Custom Header for All Pages
 * Migrated from WPCode Snippet #175
 * Includes: custom nav, mobile drawer, listings hero, filter styling
 */
if (!defined('ABSPATH')) exit;

// Rename "Cars for sale" to "Trucks for Sale"
add_filter('gettext', function($translated, $text, $domain) {
    if ($text === 'Cars for sale' || $translated === 'Cars for sale') return 'Trucks for Sale';
    return $translated;
}, 20, 3);

add_action('wp_head', function() {
    if (is_front_page() || is_singular('listings') || is_page_template('elementor_canvas')) return;
    $is_listings_page = is_page(24);
    ?>
    <style>
        #site-header, .site-header, header.dynamic-header { display: none !important; }
        body { padding-top: 0 !important; margin-top: 0 !important; }
        .entry-title, .page-title, .page-header h1, h1.entry-title, .elementor-page-title { display: none !important; }
        .dm-custom-header {
            background: rgba(5,5,5,0.92); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            position: sticky; top: 0; z-index: 9999;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 40px; height: 68px; box-sizing: border-box; transition: background 0.3s;
        }
        body.admin-bar .dm-custom-header { top: 32px; }
        .dm-custom-header.scrolled { background: rgba(5,5,5,0.98); }
        .dm-custom-header .dm-logo img { height: 48px; width: auto; display: block; }
        .dm-custom-header nav { display: flex; align-items: center; gap: 32px; }
        .dm-custom-header nav a { color: #999; text-decoration: none; font-size: 13px; font-weight: 500; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; transition: color 0.2s; position: relative; }
        .dm-custom-header nav a:hover { color: #fff; }
        .dm-custom-header nav a::after { content: ''; position: absolute; bottom: -4px; left: 0; width: 0; height: 2px; background: #c41230; transition: width 0.25s ease; }
        .dm-custom-header nav a:hover::after { width: 100%; }
        .dm-custom-header nav a.dm-cta { background: #c41230 !important; color: #fff !important; padding: 10px 24px; border-radius: 6px; font-weight: 600; box-shadow: 0 4px 16px rgba(196,18,48,0.25); }
        .dm-custom-header nav a.dm-cta:hover { background: #e8153a !important; transform: translateY(-1px); }
        .dm-custom-header nav a.dm-cta::after { display: none; }
        .dm-hdr-mob-btn { display: none; background: none; border: none; color: #fff; font-size: 26px; cursor: pointer; padding: 8px; line-height: 1; }
        .dm-hdr-mob-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.6); z-index: 9998; opacity: 0; visibility: hidden; transition: opacity 0.3s, visibility 0.3s; }
        .dm-hdr-mob-overlay.open { opacity: 1; visibility: visible; }
        .dm-hdr-mob-drawer { position: fixed; top: 0; right: -300px; width: 280px; height: 100%; background: #111; z-index: 10000; transition: right 0.3s ease; padding: 80px 24px 40px; display: flex; flex-direction: column; border-left: 1px solid rgba(255,255,255,0.08); }
        .dm-hdr-mob-drawer.open { right: 0; }
        .dm-hdr-mob-drawer a { color: #fff; text-decoration: none; font-family: 'Oswald', sans-serif; font-size: 18px; font-weight: 500; padding: 16px 0; border-bottom: 1px solid rgba(255,255,255,0.06); }
        .dm-hdr-mob-drawer a:hover { color: #c41230; }
        .dm-hdr-mob-drawer .dm-mob-cta { background: #c41230; color: #fff !important; text-align: center; border-radius: 8px; margin-top: 16px; border-bottom: none; }
        .dm-hdr-mob-close { position: absolute; top: 24px; right: 24px; background: none; border: none; color: #999; font-size: 24px; cursor: pointer; }
        @media (max-width: 768px) { .dm-custom-header { padding: 0 20px; height: 60px; } .dm-custom-header nav { display: none; } .dm-hdr-mob-btn { display: block; } .dm-custom-header .dm-logo img { height: 40px; } }

        <?php if ($is_listings_page): ?>
        /* ===== LISTINGS PAGE HERO ===== */
        @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap');

        body.page-id-24 { background: #0a0a0a; }
        body.page-id-24 #wrapper { background: #0a0a0a; }
        body.page-id-24 .stm-template-flavor { background: #0a0a0a; }

        /* Hide default breadcrumbs and page header on listings page */
        body.page-id-24 .stm-breadcrumbs,
        body.page-id-24 .breadcrumbs,
        body.page-id-24 .stm-breadcrumbs_unit,
        body.page-id-24 nav.woocommerce-breadcrumb,
        body.page-id-24 .listing-directory-title,
        body.page-id-24 .stm-listing-directory-title { display: none !important; }

        .dm-listings-hero {
            position: relative;
            padding: 22px 0 18px;
            text-align: left;
            overflow: hidden;
            background: #0a0a0a;
        }
        /* Layered background — matches homepage hero */
        .dm-listings-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 50% 40%, rgba(196, 18, 48, 0.07) 0%, transparent 70%),
                radial-gradient(ellipse 60% 50% at 80% 20%, rgba(30, 30, 60, 0.25) 0%, transparent 60%),
                linear-gradient(180deg, #0a0a0a 0%, #0d0d12 50%, #0a0a0a 100%);
            z-index: 0;
        }
        /* Subtle grid pattern */
        .dm-listings-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 60px 60px;
            z-index: 0;
        }
        .dm-listings-hero-inner {
            position: relative;
            z-index: 2;
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 15px;
        }
        .dm-listings-hero .dm-hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(196, 18, 48, 0.12);
            border: 1px solid rgba(196, 18, 48, 0.25);
            color: #e8344f;
            padding: 6px 16px;
            border-radius: 100px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 14px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            animation: dmFadeInDown 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .dm-hero-live-dot {
            width: 6px; height: 6px;
            background: #22c55e;
            border-radius: 50%;
            animation: dmPulseDot 2s infinite;
        }
        @keyframes dmPulseDot {
            0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(34,197,94,0.4); }
            50% { opacity: 0.8; box-shadow: 0 0 0 6px rgba(34,197,94,0); }
        }
        @keyframes dmFadeInDown {
            from { opacity: 0; transform: translateY(-12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes dmFadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .dm-listings-hero h1 {
            font-family: 'Oswald', sans-serif;
            font-size: clamp(16px, 2vw, 23px);
            font-weight: 700;
            line-height: 1.15;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: -0.2px;
            margin: 0 0 7px 0;
            animation: dmFadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }
        .dm-listings-hero h1 .dm-highlight {
            background: linear-gradient(135deg, #c41230 0%, #e8344f 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .dm-listings-hero .dm-hero-subtitle {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 11px;
            color: #b0b0b0;
            line-height: 1.5;
            max-width: 400px;
            margin: 0 0 10px;
            animation: dmFadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
        }
        /* Divider line at bottom of hero */
        .dm-listings-hero .dm-hero-divider {
            width: 30px;
            height: 2px;
            background: linear-gradient(90deg, #c41230, #e8344f);
            border-radius: 2px;
            margin: 0;
            animation: dmFadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.3s both;
        }

        /* Dark theme for the listings grid area */
        body.page-id-24 .stm_listing_list_row,
        body.page-id-24 .stm-listing-directory-title,
        body.page-id-24 .listing-list-loop,
        body.page-id-24 .stm-inventory-content,
        body.page-id-24 #content,
        body.page-id-24 .content-area,
        body.page-id-24 .site-content {
            background: #0a0a0a !important;
        }

        @media (max-width: 768px) {
            .dm-listings-hero { padding: 16px 0 14px; }
            .dm-listings-hero-inner { padding: 0 15px; }
            .dm-listings-hero h1 { font-size: 15px; }
            .dm-listings-hero .dm-hero-subtitle { font-size: 10px; }
        }

        /* ================================================================
           WORLD-CLASS SEARCH FILTER STYLING
           ================================================================ */

        /* === FILTER SIDEBAR CONTAINER === */
        body.page-id-24 .archive-listing-page .filter-sidebar {
            background: #111114 !important;
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px) !important;
            border: 1px solid #1e1e22 !important;
            border-radius: 16px !important;
            padding: 0 24px 28px !important;
            box-shadow: 0 8px 32px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.02) !important;
            position: relative;
            overflow: hidden;
        }
        body.page-id-24 .archive-listing-page .filter-sidebar::before {
            content: '';
            position: absolute;
            top: 0; left: 20%; right: 20%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(196,18,48,0.4), transparent);
            z-index: 1;
        }

        /* === SEARCH OPTIONS HEADER === */
        body.page-id-24 .sidebar-entry-header {
            background: transparent !important;
            margin: 0 -24px 16px !important;
            padding: 22px 24px 16px 24px !important;
            border-bottom: 1px solid #1e1e22 !important;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        body.page-id-24 .sidebar-entry-header i {
            position: static !important;
            font-size: 22px !important;
            color: #c41230 !important;
            filter: drop-shadow(0 0 8px rgba(196,18,48,0.3));
        }
        body.page-id-24 .sidebar-entry-header .h4 {
            padding: 0 !important;
            font-family: 'Oswald', sans-serif !important;
            font-size: 15px !important;
            font-weight: 600 !important;
            letter-spacing: 1.5px !important;
            text-transform: uppercase !important;
            color: #ffffff !important;
        }

        /* === FORM GROUPS === */
        body.page-id-24 .archive-listing-page .row .col-md-12 { margin: 5px 0 !important; }
        body.page-id-24 .archive-listing-page .form-group { margin: 0 !important; }

        /* === FIELD LABELS === */
        body.page-id-24 .filter-sidebar h5,
        body.page-id-24 .filter-sidebar .number-field-label .pull-left {
            font-family: 'Inter', -apple-system, sans-serif !important;
            font-size: 11px !important;
            font-weight: 600 !important;
            letter-spacing: 0.8px !important;
            text-transform: uppercase !important;
            color: #666666 !important;
            margin-bottom: 6px !important;
        }

        /* === SELECT2 DROPDOWNS === */
        body.page-id-24 .filter-sidebar .select2-container--default .select2-selection--single {
            background: #1a1a1e !important;
            border: 1px solid #2a2a2e !important;
            border-radius: 10px !important;
            height: 44px !important;
            transition: all 0.25s cubic-bezier(0.16,1,0.3,1) !important;
        }
        body.page-id-24 .filter-sidebar .select2-container--default .select2-selection--single:hover {
            border-color: #3a3a3e !important;
            background: #222226 !important;
        }
        body.page-id-24 .filter-sidebar .select2-container--default.select2-container--open .select2-selection--single {
            border-color: rgba(196,18,48,0.5) !important;
            box-shadow: 0 0 0 3px rgba(196,18,48,0.1), 0 4px 12px rgba(0,0,0,0.3) !important;
            background: #222226 !important;
        }
        body.page-id-24 .filter-sidebar .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #888888 !important;
            font-family: 'Inter', -apple-system, sans-serif !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            line-height: 44px !important;
            padding-left: 14px !important;
        }
        body.page-id-24 .filter-sidebar .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 44px !important;
            right: 10px !important;
        }
        body.page-id-24 .filter-sidebar .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #555 transparent transparent transparent !important;
        }

        /* === MULTI-SELECT === */
        body.page-id-24 .filter-sidebar .select2-container--default .select2-selection--multiple {
            background: #1a1a1e !important;
            border: 1px solid #2a2a2e !important;
            border-radius: 10px !important;
            min-height: 44px !important;
            transition: all 0.25s cubic-bezier(0.16,1,0.3,1) !important;
        }
        body.page-id-24 .filter-sidebar .select2-container--default .select2-selection--multiple:hover {
            border-color: #3a3a3e !important;
        }
        body.page-id-24 .filter-sidebar .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background: rgba(196,18,48,0.15) !important;
            border: 1px solid rgba(196,18,48,0.3) !important;
            border-radius: 6px !important;
            color: #e8344f !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            padding: 3px 8px !important;
        }
        body.page-id-24 .filter-sidebar .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: #e8344f !important;
        }

        /* === TEXT INPUTS === */
        body.page-id-24 .filter-sidebar input[type="text"],
        body.page-id-24 .filter-sidebar input[type="search"],
        body.page-id-24 .filter-sidebar input[type="number"],
        body.page-id-24 .filter-sidebar #stm_keywords {
            background: #1a1a1e !important;
            border: 1px solid #2a2a2e !important;
            border-radius: 10px !important;
            height: 44px !important;
            color: #888888 !important;
            font-family: 'Inter', -apple-system, sans-serif !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            padding: 0 14px !important;
            transition: all 0.25s cubic-bezier(0.16,1,0.3,1) !important;
            outline: none !important;
        }
        body.page-id-24 .filter-sidebar input[type="text"]:hover,
        body.page-id-24 .filter-sidebar input[type="search"]:hover,
        body.page-id-24 .filter-sidebar input[type="number"]:hover,
        body.page-id-24 .filter-sidebar #stm_keywords:hover {
            border-color: #3a3a3e !important;
            background: #222226 !important;
        }
        body.page-id-24 .filter-sidebar input[type="text"]:focus,
        body.page-id-24 .filter-sidebar input[type="search"]:focus,
        body.page-id-24 .filter-sidebar input[type="number"]:focus,
        body.page-id-24 .filter-sidebar #stm_keywords:focus {
            border-color: rgba(196,18,48,0.5) !important;
            box-shadow: 0 0 0 3px rgba(196,18,48,0.1), 0 4px 12px rgba(0,0,0,0.3) !important;
            background: #222226 !important;
        }
        body.page-id-24 .filter-sidebar input::placeholder,
        body.page-id-24 .filter-sidebar #stm_keywords::placeholder {
            color: #555555 !important;
            font-weight: 400 !important;
        }

        /* === PRICE / RANGE SLIDERS === */
        body.page-id-24 .stm-slider-filter-type-unit .ui-slider {
            height: 5px !important;
            background: #1e1e22 !important;
            border-radius: 4px !important;
            border: none !important;
        }
        body.page-id-24 .stm-slider-filter-type-unit .ui-slider .ui-widget-header {
            background: linear-gradient(90deg, #c41230, #e8344f) !important;
            border: none !important;
            border-radius: 4px !important;
        }
        body.page-id-24 .stm-slider-filter-type-unit .ui-slider .ui-slider-handle {
            width: 18px !important;
            height: 18px !important;
            top: -7px !important;
            background: #ffffff !important;
            border: 3px solid #c41230 !important;
            border-radius: 50% !important;
            box-shadow: 0 2px 8px rgba(196,18,48,0.3) !important;
            transition: transform 0.2s cubic-bezier(0.16,1,0.3,1), box-shadow 0.2s !important;
            cursor: grab !important;
        }
        body.page-id-24 .stm-slider-filter-type-unit .ui-slider .ui-slider-handle:hover {
            transform: scale(1.2) !important;
            box-shadow: 0 4px 16px rgba(196,18,48,0.4) !important;
        }
        body.page-id-24 .stm-slider-filter-type-unit .ui-slider .ui-slider-handle:active {
            cursor: grabbing !important;
            transform: scale(1.1) !important;
        }
        body.page-id-24 .stm-slider-filter-type-unit .ui-slider .ui-slider-handle::after { display: none !important; }
        body.page-id-24 .number-field-label .stm-current-slider-labels {
            color: #e8344f !important;
            font-weight: 600 !important;
            font-size: 13px !important;
        }

        /* === ACTION BUTTONS === */
        body.page-id-24 .sidebar-action-units {
            margin-top: 20px !important;
            padding-top: 16px !important;
            border-top: 1px solid #1e1e22 !important;
        }
        body.page-id-24 .sidebar-action-units .button {
            background: linear-gradient(135deg, #c41230 0%, #e8344f 100%) !important;
            color: #ffffff !important;
            border: none !important;
            border-radius: 10px !important;
            font-family: 'Oswald', sans-serif !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            letter-spacing: 1.5px !important;
            text-transform: uppercase !important;
            padding: 14px 24px !important;
            transition: all 0.3s cubic-bezier(0.16,1,0.3,1) !important;
            box-shadow: 0 4px 16px rgba(196,18,48,0.25) !important;
            cursor: pointer !important;
        }
        body.page-id-24 .sidebar-action-units .button:hover {
            opacity: 1 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 28px rgba(196,18,48,0.4) !important;
        }
        body.page-id-24 .sidebar-action-units a[data-action="reset"],
        body.page-id-24 .stm-reset-filters-link,
        body.page-id-24 a.reset-btn {
            color: #555555 !important;
            font-family: 'Inter', -apple-system, sans-serif !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            letter-spacing: 0.5px !important;
            text-transform: uppercase !important;
            transition: color 0.2s !important;
            text-decoration: none !important;
        }
        body.page-id-24 .sidebar-action-units a[data-action="reset"]:hover,
        body.page-id-24 .stm-reset-filters-link:hover,
        body.page-id-24 a.reset-btn:hover { color: #e8344f !important; }
        body.page-id-24 .stm-save-search {
            background: #1a1a1e !important;
            border: 1px solid #2a2a2e !important;
            border-radius: 10px !important;
            color: #777777 !important;
            font-family: 'Inter', -apple-system, sans-serif !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            letter-spacing: 0.5px !important;
            padding: 10px 16px !important;
            transition: all 0.25s cubic-bezier(0.16,1,0.3,1) !important;
            cursor: pointer !important;
        }
        body.page-id-24 .stm-save-search:hover {
            border-color: rgba(196,18,48,0.3) !important;
            color: #e8344f !important;
            background: rgba(196,18,48,0.08) !important;
        }

        /* === SORT BAR / RESULTS HEADER === */
        body.page-id-24 .stm-filter-top-wrap {
            background: #111114 !important;
            border: 1px solid #1e1e22 !important;
            border-radius: 12px !important;
            padding: 14px 20px !important;
            margin-bottom: 20px !important;
            backdrop-filter: blur(12px) !important;
        }
        body.page-id-24 .stm-listing-directory-title .title {
            font-family: 'Oswald', sans-serif !important;
            font-size: 16px !important;
            font-weight: 600 !important;
            color: #ffffff !important;
            letter-spacing: 0.5px !important;
        }
        body.page-id-24 .stm-sort-by-options { color: #666666 !important; font-size: 13px !important; }
        body.page-id-24 .stm-sort-by-options span { color: #555555 !important; }
        body.page-id-24 .stm-view-by a { color: #444444 !important; transition: color 0.2s !important; }
        body.page-id-24 .stm-view-by a.active,
        body.page-id-24 .stm-view-by a:hover { color: #c41230 !important; }

        /* === SELECT2 DROPDOWN PANELS === */
        .select2-container--default .select2-dropdown {
            background: #141418 !important;
            border: 1px solid #2a2a2e !important;
            border-radius: 12px !important;
            box-shadow: 0 16px 48px rgba(0,0,0,0.6) !important;
            overflow: hidden !important;
        }
        .select2-container--default .select2-results__option {
            color: #777777 !important;
            font-family: 'Inter', -apple-system, sans-serif !important;
            font-size: 13px !important;
            padding: 10px 14px !important;
            transition: all 0.15s !important;
        }
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background: rgba(196,18,48,0.15) !important;
            color: #ffffff !important;
        }
        .select2-container--default .select2-results__option[aria-selected="true"] {
            background: rgba(196,18,48,0.25) !important;
            color: #e8344f !important;
            font-weight: 600 !important;
        }
        .select2-container--default .select2-search--dropdown .select2-search__field {
            background: #222226 !important;
            border: 1px solid #2a2a2e !important;
            border-radius: 8px !important;
            color: #ffffff !important;
            font-family: 'Inter', -apple-system, sans-serif !important;
            font-size: 13px !important;
            padding: 8px 12px !important;
            margin: 8px !important;
            width: calc(100% - 16px) !important;
            outline: none !important;
        }
        .select2-container--default .select2-search--dropdown .select2-search__field:focus {
            border-color: rgba(196,18,48,0.4) !important;
            box-shadow: 0 0 0 2px rgba(196,18,48,0.1) !important;
        }
        .select2-container--default .select2-results { max-height: 280px !important; }
        .select2-container--default .select2-results::-webkit-scrollbar { width: 6px; }
        .select2-container--default .select2-results::-webkit-scrollbar-track { background: transparent; }
        .select2-container--default .select2-results::-webkit-scrollbar-thumb { background: #2a2a2e; border-radius: 3px; }
        .select2-container--default .select2-results::-webkit-scrollbar-thumb:hover { background: #3a3a3e; }

        /* === LISTING CARDS === */
        body.page-id-24 .stm-listing-card,
        body.page-id-24 .listing-list-loop .listing-list-item,
        body.page-id-24 .listing-list-loop > div {
            border: 1px solid #1e1e22 !important;
            border-radius: 14px !important;
            overflow: hidden !important;
            transition: all 0.35s cubic-bezier(0.16,1,0.3,1) !important;
        }
        body.page-id-24 .stm-listing-card:hover,
        body.page-id-24 .listing-list-loop .listing-list-item:hover,
        body.page-id-24 .listing-list-loop > div:hover {
            border-color: rgba(196,18,48,0.2) !important;
            transform: translateY(-3px) !important;
            box-shadow: 0 12px 40px rgba(0,0,0,0.4), 0 0 0 1px rgba(196,18,48,0.1) !important;
        }

        /* === COMPARE === */
        body.page-id-24 .stm-compare-link {
            background: #1a1a1e !important;
            border: 1px solid #2a2a2e !important;
            border-radius: 8px !important;
            color: #666666 !important;
            transition: all 0.2s !important;
        }
        body.page-id-24 .stm-compare-link:hover { border-color: rgba(196,18,48,0.3) !important; color: #e8344f !important; }

        /* === PAGINATION === */
        body.page-id-24 .stm_ajax_pagination .page-numbers {
            background: #1a1a1e !important;
            border: 1px solid #2a2a2e !important;
            border-radius: 8px !important;
            color: #777777 !important;
            font-family: 'Inter', -apple-system, sans-serif !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            transition: all 0.2s !important;
            min-width: 40px !important;
            height: 40px !important;
            line-height: 40px !important;
        }
        body.page-id-24 .stm_ajax_pagination .page-numbers:hover {
            border-color: rgba(196,18,48,0.3) !important;
            color: #ffffff !important;
            background: rgba(196,18,48,0.1) !important;
        }
        body.page-id-24 .stm_ajax_pagination .page-numbers.current {
            background: linear-gradient(135deg, #c41230, #e8344f) !important;
            border-color: transparent !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(196,18,48,0.3) !important;
        }

        /* === PER PAGE / FILTER TAGS === */
        body.page-id-24 .stm-per-page-links a { color: #555555 !important; transition: color 0.2s !important; }
        body.page-id-24 .stm-per-page-links a:hover,
        body.page-id-24 .stm-per-page-links a.active { color: #e8344f !important; }
        body.page-id-24 .stm-filter-chosen-units-list li {
            background: rgba(196,18,48,0.12) !important;
            border: 1px solid rgba(196,18,48,0.25) !important;
            border-radius: 8px !important;
            color: #e8344f !important;
            font-family: 'Inter', -apple-system, sans-serif !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            padding: 6px 12px !important;
            transition: all 0.2s !important;
        }
        body.page-id-24 .stm-filter-chosen-units-list li:hover {
            background: rgba(196,18,48,0.2) !important;
            border-color: rgba(196,18,48,0.4) !important;
        }
        body.page-id-24 .stm-search_keywords .stm-icon-search { color: #444444 !important; }
        body.page-id-24 .filter-sidebar::-webkit-scrollbar { width: 4px; }
        body.page-id-24 .filter-sidebar::-webkit-scrollbar-thumb { background: #2a2a2e; border-radius: 2px; }
        <?php endif; ?>
    </style>
    <?php
});

add_action('wp_body_open', function() {
    if (is_front_page() || is_singular('listings') || is_page_template('elementor_canvas')) return;
    $logo = home_url('/wp-content/uploads/2026/03/Diesel-Marketplace-Logo-Transparent.png');
    $home = esc_url(home_url('/'));
    echo '<header class="dm-custom-header" id="dmCustomHeader">';
    echo '<a href="' . $home . '" class="dm-logo"><img src="' . esc_url($logo) . '" alt="Diesel Marketplace"></a>';
    echo '<nav>';
    echo '<a href="/listings-page/">Browse Trucks</a>';
    echo '<a href="/sell-your-truck/">Sell Your Truck</a>';
    echo '<a href="/for-dealers/">For Dealers</a>';
    echo '<a href="/listings/">All Listings</a>';
    echo '<a href="/sell-your-truck/" class="dm-cta">List My Truck &mdash; $49</a>';
    echo '</nav>';
    echo '<button class="dm-hdr-mob-btn" onclick="document.querySelector(\'.dm-hdr-mob-drawer\').classList.add(\'open\');document.querySelector(\'.dm-hdr-mob-overlay\').classList.add(\'open\');document.body.style.overflow=\'hidden\';">&#9776;</button>';
    echo '</header>';
    echo '<div class="dm-hdr-mob-overlay" onclick="this.classList.remove(\'open\');document.querySelector(\'.dm-hdr-mob-drawer\').classList.remove(\'open\');document.body.style.overflow=\'\';"></div>';
    echo '<div class="dm-hdr-mob-drawer">';
    echo '<button class="dm-hdr-mob-close" onclick="document.querySelector(\'.dm-hdr-mob-drawer\').classList.remove(\'open\');document.querySelector(\'.dm-hdr-mob-overlay\').classList.remove(\'open\');document.body.style.overflow=\'\';">&times;</button>';
    echo '<a href="/listings-page/">Browse Trucks</a>';
    echo '<a href="/sell-your-truck/">Sell Your Truck</a>';
    echo '<a href="/for-dealers/">For Dealers</a>';
    echo '<a href="/listings/">All Listings</a>';
    echo '<a href="/sell-your-truck/" class="dm-mob-cta">List My Truck &mdash; $49</a>';
    echo '</div>';

    // Listings page hero section
    if (is_page(24)) {
        echo '<section class="dm-listings-hero">';
        echo '<div class="dm-listings-hero-inner">';
        echo '<h1>Browse Our<br><span class="dm-highlight">Diesel Inventory</span></h1>';
        echo '<p class="dm-hero-subtitle">Every truck listed here reaches our 14M+ social media audience. Find your next diesel — from heavy-duty workhorses to premium lifted builds.</p>';
        echo '<div class="dm-hero-divider"></div>';
        echo '</div>';
        echo '</section>';
    }

    echo '<script>(function(){var h=document.getElementById("dmCustomHeader");if(h)window.addEventListener("scroll",function(){h.classList.toggle("scrolled",window.scrollY>50)},{passive:true});function r(){document.querySelectorAll("h3.title,.stm-listing-directory-title .title").forEach(function(e){if(e.textContent.trim()==="Cars for sale")e.textContent="Trucks for Sale"});}if(document.readyState==="complete")r();else window.addEventListener("load",r);setTimeout(r,500);})();</script>';
});

