<?php
/**
 * Diesel Marketplace - SEO Meta Tags & Schema
 * Migrated from WPCode Snippet #55
 */
if (!defined('ABSPATH')) exit;

/**
 * Diesel Marketplace - Comprehensive SEO
 * Meta titles, descriptions, Open Graph, Twitter Cards, JSON-LD Schema
 */

function dm_get_current_page_id() {
    if (is_front_page()) {
        return (int) get_option('page_on_front');
    }
    if (is_home()) {
        return (int) get_option('page_for_posts');
    }
    if (is_page()) {
        return get_queried_object_id();
    }
    return 0;
}

function dm_seo_meta_output() {
    $page_id = dm_get_current_page_id();
    if (!$page_id) return;

    $site = 'https://wordpress-1605653-6307518.cloudwaysapps.com';
    $brand = 'Diesel Marketplace';
    $logo = $site . '/wp-content/uploads/2026/03/og-image-compressed-.png';

    $seo = array(
        29 => array(
            'title' => 'Diesel Marketplace - Buy & Sell Diesel Trucks Nationwide',
            'desc' => 'The premier online marketplace for diesel trucks. Browse thousands of listings from private sellers and dealers. List your diesel truck for just $49.',
            'keywords' => 'diesel trucks for sale, buy diesel trucks, sell diesel truck, diesel marketplace, diesel truck listings',
            'url' => $site . '/',
        ),
        42 => array(
            'title' => 'Sell Your Diesel Truck - List for $49 | Diesel Marketplace',
            'desc' => 'List your diesel truck on the largest diesel-only marketplace. Reach thousands of serious buyers. Simple listing process, just $49 flat fee.',
            'keywords' => 'sell diesel truck, list truck for sale, diesel truck listing, sell my truck online',
            'url' => $site . '/sell-your-truck/',
        ),
        40 => array(
            'title' => 'Dealer Packages - Unlimited Diesel Truck Listings | Diesel Marketplace',
            'desc' => 'Dealer packages starting at $99/month. Unlimited listings, featured placement, analytics dashboard, and dedicated support for diesel truck dealers.',
            'keywords' => 'diesel truck dealer, dealer listings, dealer packages, bulk truck listings, dealer inventory',
            'url' => $site . '/for-dealers/',
        ),
        41 => array(
            'title' => 'About Diesel Marketplace - Built by Diesel People, for Diesel People',
            'desc' => 'Diesel Marketplace was built by truck enthusiasts who understand the diesel community. Learn about our mission to connect buyers and sellers nationwide.',
            'keywords' => 'about diesel marketplace, diesel truck community, diesel enthusiasts',
            'url' => $site . '/about/',
        ),
        44 => array(
            'title' => 'Contact Diesel Marketplace - Get Help With Listings & Dealer Packages',
            'desc' => 'Have questions about listing your diesel truck or dealer packages? Contact our team for fast, friendly support.',
            'keywords' => 'contact diesel marketplace, diesel truck support, listing help',
            'url' => $site . '/contact/',
        ),
        43 => array(
            'title' => 'Diesel Truck Blog - News, Reviews & Marketplace Tips',
            'desc' => 'Stay up to date with diesel truck news, in-depth reviews, maintenance tips, and marketplace guides from the Diesel Marketplace team.',
            'keywords' => 'diesel truck blog, truck reviews, diesel news, truck maintenance tips',
            'url' => $site . '/blog/',
        ),
        24 => array(
            'title' => 'Browse Diesel Trucks for Sale - Search by Make, Model, Engine | Diesel Marketplace',
            'desc' => 'Search diesel trucks for sale by make, model, year, engine type, and price. Find Cummins, Duramax, and Power Stroke trucks from sellers nationwide.',
            'keywords' => 'diesel trucks for sale, search diesel trucks, cummins trucks, duramax trucks, power stroke trucks',
            'url' => $site . '/listings-page/',
        ),
    );

    if (!isset($seo[$page_id])) return;

    $p = $seo[$page_id];
    $t = esc_attr($p['title']);
    $d = esc_attr($p['desc']);
    $u = esc_url($p['url']);
    $k = esc_attr($p['keywords']);

    echo '<meta name="description" content="' . $d . '">' . PHP_EOL;
    echo '<meta name="keywords" content="' . $k . '">' . PHP_EOL;
    echo '<link rel="canonical" href="' . $u . '">' . PHP_EOL;
    echo '<meta property="og:type" content="website">' . PHP_EOL;
    echo '<meta property="og:title" content="' . $t . '">' . PHP_EOL;
    echo '<meta property="og:description" content="' . $d . '">' . PHP_EOL;
    echo '<meta property="og:url" content="' . $u . '">' . PHP_EOL;
    echo '<meta property="og:site_name" content="' . esc_attr($brand) . '">' . PHP_EOL;
    echo '<meta property="og:image" content="' . esc_url($logo) . '">' . PHP_EOL;
    echo '<meta name="twitter:card" content="summary_large_image">' . PHP_EOL;
    echo '<meta name="twitter:title" content="' . $t . '">' . PHP_EOL;
    echo '<meta name="twitter:description" content="' . $d . '">' . PHP_EOL;
    echo '<meta name="twitter:image" content="' . esc_url($logo) . '">' . PHP_EOL;

    if ($page_id === 29) {
        echo '<script type="application/ld+json">' . PHP_EOL;
        echo json_encode(array(
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $brand,
            'url' => $site,
            'logo' => $logo,
            'description' => $p['desc'],
            'sameAs' => array(
                'https://www.instagram.com/thedieselmarketplace/',
                'https://www.facebook.com/dieseltrucksource',
            ),
        ), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        echo PHP_EOL . '</script>' . PHP_EOL;
    }

    if ($page_id === 24) {
        echo '<script type="application/ld+json">' . PHP_EOL;
        echo json_encode(array(
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => 'Browse Diesel Trucks for Sale',
            'description' => $p['desc'],
            'url' => $u,
            'isPartOf' => array(
                '@type' => 'WebSite',
                'name' => $brand,
                'url' => $site,
            ),
        ), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        echo PHP_EOL . '</script>' . PHP_EOL;
    }
}

add_action('wp_head', 'dm_seo_meta_output', 1);

function dm_seo_title_override($title) {
    $page_id = dm_get_current_page_id();
    $titles = array(
        29 => 'Diesel Marketplace - Buy & Sell Diesel Trucks Nationwide',
        42 => 'Sell Your Diesel Truck - List for $49 | Diesel Marketplace',
        40 => 'Dealer Packages - Unlimited Diesel Truck Listings | Diesel Marketplace',
        41 => 'About Diesel Marketplace - Built by Diesel People, for Diesel People',
        44 => 'Contact Diesel Marketplace - Get Help With Listings & Dealer Packages',
        43 => 'Diesel Truck Blog - News, Reviews & Marketplace Tips',
        24 => 'Browse Diesel Trucks for Sale | Diesel Marketplace',
    );
    if (isset($titles[$page_id])) {
        return $titles[$page_id];
    }
    return $title;
}

add_filter('pre_get_document_title', 'dm_seo_title_override', 999);
add_filter('wp_title', 'dm_seo_title_override', 999);

