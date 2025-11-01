<?php

use WooCartCheckout\controllers\CheckoutController;
use WooCartCheckout\controllers\PaymentController;
use WooCartCheckout\controllers\SettingsController;
use WooCartCheckout\module\FlowGatewayModule;
use WooCartCheckout\module\MercadoPagoCardModule;
use WooCartCheckout\module\MercadoPagoModule;
use WooCartCheckout\services\CartService;
use WooCartCheckout\services\CheckoutService;
use WooCartCheckout\services\ShippingService;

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
add_action('wp_ajax_remove_cart_item', [CartService::class, 'dc_remove_cart_item']);
add_action('wp_ajax_nopriv_remove_cart_item', [CartService::class, 'dc_remove_cart_item']);

// Update cart quantity
add_action('wp_ajax_update_cart_quantity', [CartService::class, 'dc_update_cart_quantity']);
add_action('wp_ajax_nopriv_update_cart_quantity', [CartService::class, 'dc_update_cart_quantity']);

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

add_action('admin_post_save_shipping_selection', [ShippingService::class, 'save_shipping_selection']);
add_action('admin_post_nopriv_save_shipping_selection', [ShippingService::class, 'save_shipping_selection']);


/**
 * Process Payment & Save Order
 */

add_action('admin_post_complete_order', [CheckoutService::class, 'complete_order']);

// Register the gateway.
add_filter('woocommerce_payment_gateways', function ($gateways) {
    $gateways[] = new MercadoPagoModule();
    $gateways[] = new MercadoPagoCardModule();
    $gateways[] = new FlowGatewayModule();
    return $gateways;
});


add_filter('woocommerce_available_payment_gateways', [PaymentController::class, 'reorder_payment_gateway']);

/**
 * Enqueue Frontend Styles & Scripts
 */
add_action('wp_enqueue_scripts', function () {
    CheckoutController::enqueue_style();
    CheckoutController::enqueue_script();
});

