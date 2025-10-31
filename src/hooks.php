<?php

use WooCartCheckout\controllers\CheckoutController;
use WooCartCheckout\Controllers\SettingsController;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register shortcode for displaying the custom cart/checkout flow.
 */
add_shortcode('dc_add_to_cart', [CheckoutController::class, 'render']);

/**
 * Ajax Routes
 */
// Remove item from cart
add_action('wp_ajax_remove_cart_item', [CheckoutController::class, 'dc_remove_cart_item']);
add_action('wp_ajax_nopriv_remove_cart_item', [CheckoutController::class, 'dc_remove_cart_item']);

// Update cart quantity
add_action('wp_ajax_update_cart_quantity', [CheckoutController::class, 'dc_update_cart_quantity']);
add_action('wp_ajax_nopriv_update_cart_quantity', [CheckoutController::class, 'dc_update_cart_quantity']);

/**
 * Register Submenu Page
 */
add_filter('woocommerce_get_settings_pages', [SettingsController::class, 'register_tab']);

/**
 * Add Additional CSS
 */
add_action('wp_head', [CheckoutController::class, 'cascading_styles']);

/**
 * Save Cart Data
 */

add_action('admin_post_save_shipping_selection', [CheckoutController::class, 'save_shipping_selection']);
add_action('admin_post_nopriv_save_shipping_selection', [CheckoutController::class, 'save_shipping_selection']);




/**
 * Enqueue Frontend Styles & Scripts
 */
add_action('wp_enqueue_scripts', function () {
    CheckoutController::enqueue_style();
    CheckoutController::enqueue_script();
});
