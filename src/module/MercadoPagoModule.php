<?php

namespace WooCartCheckout\module;

if (! defined('ABSPATH')) {
    exit;
}

class MercadoPagoModule extends \WC_Payment_Gateway
{

    public $mode;
    public $public_key;
    public $access_token;
    
    public function __construct()
    {
        $this->id                 = 'mercadopago_chile';
        $this->method_title       = __('Mercado Pago Chile', 'woo-cart-checkout');
        $this->method_description = __('Pago con Mercado Pago (Chile) – Tarjeta, Wallet, etc.', 'woo-cart-checkout');
        $this->has_fields         = false;

        // Load the settings.
        $this->init_form_fields();
        $this->init_settings();

        // Get settings values.
        $this->enabled       = $this->get_option('enabled');
        $this->title         = $this->get_option('title');
        $this->description   = $this->get_option('description');
        $this->mode          = $this->get_option('mode', 'test');
        $this->public_key    = $this->get_option("public_key_{$this->mode}");
        $this->access_token  = $this->get_option("access_token_{$this->mode}");

        // Save admin options.
        add_action('woocommerce_update_options_payment_gateways_' . $this->id, [$this, 'process_admin_options']);
    }

    public function init_form_fields()
    {
        $this->form_fields = [
            'enabled'            => [
                'title'   => __('Enable/Disable', 'woo-cart-checkout'),
                'type'    => 'checkbox',
                'label'   => __('Enable Mercado Pago Chile Gateway', 'woo-cart-checkout'),
                'default' => 'no',
            ],
            'title'              => [
                'title'       => __('Title', 'woo-cart-checkout'),
                'type'        => 'text',
                'description' => __('This controls the title which the user sees during checkout.', 'woo-cart-checkout'),
                'default'     => __('Mercado Pago', 'woo-cart-checkout'),
                'desc_tip'    => true,
            ],
            'description'        => [
                'title'       => __('Description', 'woo-cart-checkout'),
                'type'        => 'textarea',
                'description' => __('This controls the description which the user sees during checkout.', 'woo-cart-checkout'),
                'default'     => __('Paga con Mercado Pago (Tarjeta, Wallet, etc – Chile).', 'woo-cart-checkout'),
            ],
            'mode'               => [
                'title'       => __('Mode', 'woo-cart-checkout'),
                'type'        => 'select',
                'options'     => [
                    'test' => __('Test / Sandbox', 'woo-cart-checkout'),
                    'live' => __('Live / Production', 'woo-cart-checkout'),
                ],
                'description' => __('Select whether you are in test mode or live mode.', 'woo-cart-checkout'),
                'default'     => 'test',
            ],
            'public_key_test'    => [
                'title'       => __('Public Key (Test)', 'woo-cart-checkout'),
                'type'        => 'text',
                'description' => __('Enter your Mercado Pago Public Key for test mode.', 'woo-cart-checkout'),
                'default'     => '',
            ],
            'access_token_test'  => [
                'title'       => __('Access Token (Test)', 'woo-cart-checkout'),
                'type'        => 'text',
                'description' => __('Enter your Mercado Pago Access Token for test mode.', 'woo-cart-checkout'),
                'default'     => '',
            ],
            'public_key_live'    => [
                'title'       => __('Public Key (Live)', 'woo-cart-checkout'),
                'type'        => 'text',
                'description' => __('Enter your Mercado Pago Public Key for live mode.', 'woo-cart-checkout'),
                'default'     => '',
            ],
            'access_token_live'  => [
                'title'       => __('Access Token (Live)', 'woo-cart-checkout'),
                'type'        => 'text',
                'description' => __('Enter your Mercado Pago Access Token for live mode.', 'woo-cart-checkout'),
                'default'     => '',
            ],
        ];
    }

    public function process_payment($order_id)
    {
        $order = wc_get_order($order_id);
        // Here you would implement your Mercado Pago API call using $this->access_token, etc.
        // On success:
        $order->payment_complete();
        return [
            'result'   => 'success',
            'redirect' => $this->get_return_url($order),
        ];
    }

    // You may want other overrides: payment_fields(), validate_fields(), process_refund(), etc.
}
