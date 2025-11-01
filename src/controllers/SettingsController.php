<?php

namespace WooCartCheckout\controllers;

use WooCartCheckout\core\Helper;
use WC_Settings_Page;
use WC_Admin_Settings;

class SettingsController extends WC_Settings_Page
{
    public function __construct()
    {
        $this->id    = 'woo_cart_checkout';
        $this->label = __('Woo Cart & Checkout', 'woo-cart-checkout');
        parent::__construct();
    }

    /**
     * Output the custom settings page (using WooCommerce settings API)
     */
    public function output()
    {
        echo '<div class="wrap">';
        echo '<h1 class="wp-heading-inline">Woo Cart & Checkout</h1>';
        echo '<p>Configure how Woo Cart & Checkout behaves in your store.</p>';
        echo '<hr class="dc:my-4">';

        WC_Admin_Settings::output_fields($this->get_settings());

        echo '</div>';
    }

    /**
     * Define settings fields
     */
    public function get_settings()
    {
        return [
            [
                'title' => __('General Settings', 'woo-cart-checkout'),
                'type'  => 'title',
                'id'    => 'woo_cart_checkout_settings_title',
                'desc'  => __('Control pickup visibility and API credentials.', 'woo-cart-checkout'),
            ],

            // ✅ Enable Local Pickup
            [
                'title'   => __('Enable Local Pickup', 'woo-cart-checkout'),
                'id'      => 'woo_cart_checkout_enable_pickup',
                'type'    => 'checkbox',
                'default' => 'yes',
                'desc'    => __('Enable the “Retiro gratis en bodega” option on the cart and checkout pages.', 'woo-cart-checkout'),
            ],

            // ✅ Client ID
            [
                'title'       => __('Client ID', 'woo-cart-checkout'),
                'id'          => 'woo_cart_checkout_client_id',
                'type'        => 'text',
                'default'     => '',
                'placeholder' => __('Enter your API Client ID', 'woo-cart-checkout'),
                'desc_tip'    => true,
            ],

            // ✅ Client Secret
            [
                'title'       => __('Client Secret', 'woo-cart-checkout'),
                'id'          => 'woo_cart_checkout_client_secret',
                'type'        => 'password',
                'default'     => '',
                'placeholder' => __('Enter your API Client Secret', 'woo-cart-checkout'),
                'desc_tip'    => true,
            ],

            // ✅ Shipit API Token (new)
            [
                'title'       => __('Shipit API Token', 'woo-cart-checkout'),
                'id'          => 'shipit_token',
                'type'        => 'password',
                'default'     => '',
                'placeholder' => __('Enter your Shipit Bearer Token', 'woo-cart-checkout'),
                'desc'        => __('Get this token from your <a href="https://app.shipit.cl/" target="_blank">Shipit.cl dashboard</a> under Integraciones → API Keys.', 'woo-cart-checkout'),
                'desc_tip'    => true,
            ],

            [
                'title'       => __('Shipit Account Email', 'woo-cart-checkout'),
                'id'          => 'shipit_email',
                'type'        => 'email',
                'default'     => '',
                'placeholder' => __('Enter your Shipit account email', 'woo-cart-checkout'),
                'desc'        => __('Email linked to your Shipit account (required for API authentication).', 'woo-cart-checkout'),
                'desc_tip'    => true,
            ],

            [
                'type' => 'sectionend',
                'id'   => 'woo_cart_checkout_settings_title',
            ],
        ];
    }


    /**
     * Save the settings
     */
    public function save()
    {
        WC_Admin_Settings::save_fields($this->get_settings());
    }

    /**
     * Register this settings tab
     */
    public static function register_tab($pages)
    {
        $pages[] = new self();
        return $pages;
    }
}
