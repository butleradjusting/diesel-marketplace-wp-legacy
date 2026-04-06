<?php
/**
 * Plugin Name: Diesel Marketplace Customizations
 * Description: All custom code for Diesel Marketplace — replaces WPCode snippets for Git-based deployment.
 * Version: 1.0.0
 * Author: Nations Public Adjusting / Kevin Butler
 */

if (!defined('ABSPATH')) exit;

// Load all customization files from this directory
$dm_dir = __DIR__ . '/dm-customizations/';

if (is_dir($dm_dir)) {
    foreach (glob($dm_dir . '*.php') as $file) {
        require_once $file;
    }
}
