<?php
/**
 * Plugin Name: Motors – Car Dealer, Classifieds & Listing Pro
 * Description: Manage classified listings from the WordPress admin panel, and allow users to post classified listings directly to your website.
 * Author: StylemixThemes
 * Author URI: https://stylemixthemes.com/
 * License: GNU General Public License v2 or later
 * License URI: http://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: motors-car-dealership-classified-listings-pro
 * Version: 1.2.28
 * Update URI: https://api.freemius.com
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

define( 'STM_LISTINGS_PRO_FILE', __FILE__ );
define( 'STM_LISTINGS_PRO_PATH', dirname( STM_LISTINGS_PRO_FILE ) );
define( 'STM_LISTINGS_PRO_INCLUDES', STM_LISTINGS_PRO_PATH . '/includes' );
define( 'STM_LISTINGS_PRO_ADDONS', STM_LISTINGS_PRO_PATH . '/addons' );
define( 'STM_LISTINGS_PRO_PLUS_ADDONS', STM_LISTINGS_PRO_PATH . '/addons-plus' );
define( 'STM_LISTINGS_PRO_URL', plugins_url( '', STM_LISTINGS_PRO_FILE ) );
define( 'STM_LISTINGS_PRO_ASSETS_URL', STM_LISTINGS_PRO_URL . '/assets' );
define( 'STM_LISTINGS_PRO_ADDON_URL', STM_LISTINGS_PRO_URL . '/addons' );
define( 'STM_LISTINGS_PRO', 'motors-car-dealership-classified-listings-pro' );
define( 'STM_LISTINGS_PRO_V', '1.2.28' );
define( 'STM_LISTINGS_FREE_V_NEED', '1.4.25' );

require_once STM_LISTINGS_PRO_PATH . '/vendor/autoload.php';
require_once STM_LISTINGS_PRO_INCLUDES . '/init.php';
