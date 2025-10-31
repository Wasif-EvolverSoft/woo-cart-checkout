<?php
/**
 * Plugin Name: Woo Cart Checkout
 * Plugin URI:  https://danishcode.com
 * Description: Woo Cart Checkout Plugin is developed by Danish Code for Bebsure.
 * Version:     1.0
 * Author:      Danish Code
 * Author URI:  https://danishcode.com
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: woo-cart-checkout
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit( 'What are you doing hooman?' );
}

// Composer autoload
require_once __DIR__ . '/vendor/autoload.php';

// Load hooks
require_once __DIR__ . '/src/hooks.php';
