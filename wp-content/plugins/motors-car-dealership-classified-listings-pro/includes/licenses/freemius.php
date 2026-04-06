<?php

if ( !function_exists( 'mp_fs' ) && file_exists( STM_LISTINGS_PRO_PATH . '/freemius/start.php' ) ) {
    function mp_fs() {
        global $mp_fs;
        if ( !isset( $mp_fs ) ) {
            // Include Freemius SDK.
            require_once STM_LISTINGS_PRO_PATH . '/freemius/start.php';
            $mp_fs = fs_dynamic_init( array(
                'id'              => '16354',
                'slug'            => 'motors-car-dealership-classified-listings-pro',
                'premium_slug'    => 'motors-car-dealership-classified-listings-pro',
                'type'            => 'plugin',
                'public_key'      => 'pk_b0bbe7fa691a422d2d65c3fc906a4',
                'is_premium'      => true,
                'is_premium_only' => true,
                'has_addons'      => false,
                'has_paid_plans'  => true,
                'has_affiliation' => false,
                'menu'            => array(
                    'slug'       => 'mvl_plugin_settings',
                    'first-path' => 'plugins.php',
                    'contact'    => false,
                    'support'    => false,
                ),
                'is_live'         => true,
            ) );
        }
        return $mp_fs;
    }

    mp_fs();
    do_action( 'mp_fs_loaded' );
}