<?php

namespace WooCartCheckout\module;

if (! defined('ABSPATH')) {
    exit;
}

class MercadoPagoCardModule extends \WC_Payment_Gateway
{

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->id                 = 'mercadopago_card_chile';
        $this->method_title       = __('Mercado Pago – Credit Card (Chile)', 'woo-cart-checkout');
        $this->method_description = __('Pay with Mercado Pago using credit card checkout (Chile).', 'woo-cart-checkout');
        $this->has_fields         = false; // No card fields inline, because you’ll redirect

        // Load the settings.
        $this->init_form_fields();
        $this->init_settings();

        // Title & description seen by customers
        $this->title       = $this->get_option('title', $this->method_title);
        $this->description = $this->get_option('description', $this->method_description);

        // Admin save hook
        add_action('woocommerce_update_options_payment_gateways_' . $this->id, [$this, 'process_admin_options']);
    }

    /**
     * Define settings fields
     */
    public function init_form_fields()
    {
        $this->form_fields = [
            'enabled' => [
                'title'   => __('Enable/Disable', 'woo-cart-checkout'),
                'type'    => 'checkbox',
                'label'   => __('Enable Mercado Pago Credit Card Gateway', 'woo-cart-checkout'),
                'default' => 'no',
            ],
            'title'   => [
                'title'       => __('Title', 'woo-cart-checkout'),
                'type'        => 'text',
                'description' => __('This controls the title which the user sees during checkout.', 'woo-cart-checkout'),
                'default'     => __('Credit Card via Mercado Pago', 'woo-cart-checkout'),
                'desc_tip'    => true,
            ],
            'description' => [
                'title'       => __('Description', 'woo-cart-checkout'),
                'type'        => 'textarea',
                'description' => __('Description that the user sees during checkout.', 'woo-cart-checkout'),
                'default'     => __('You will be redirected to Mercado Pago to complete your payment securely.', 'woo-cart-checkout'),
            ],
        ];
    }
    public function process_payment($order_id)
    {
        $order = wc_get_order($order_id);
        if (! $order) {
            return [
                'result'   => 'fail',
                'redirect' => '',
            ];
        }

        // 1. Gather data from your form (you’ll need these fields in your checkout form)
        $token            = isset($_POST['mp_card_token'])       ? sanitize_text_field($_POST['mp_card_token'])       : '';
        $installments     = isset($_POST['mp_card_installments']) ? intval($_POST['mp_card_installments'])             : 1;
        $payment_method_id = isset($_POST['mp_card_payment_method_id']) ? sanitize_text_field($_POST['mp_card_payment_method_id']) : '';
        $issuer_id        = isset($_POST['mp_card_issuer_id'])    ? sanitize_text_field($_POST['mp_card_issuer_id'])    : '';

        // If token is missing, error out
        if (empty($token)) {
            wc_add_notice(__('Payment error: card token missing.', 'woo-cart-checkout'), 'error');
            return [
                'result'   => 'fail',
                'redirect' => '',
            ];
        }

        // 2. Set up request parameters
        $amount   = floatval($order->get_total());
        $currency = get_woocommerce_currency();
        $email    = $order->get_billing_email();

        $access_token = $this->get_option('access_token_live');  // for live mode
        if ($this->get_option('mode', 'test') === 'test') {
            $access_token = $this->get_option('access_token_test');
        }

        $api_url = 'https://api.mercadopago.com/v1/payments';

        $body = [
            'transaction_amount'  => $amount,
            'token'               => $token,
            'description'         => sprintf(__('Order #%s', 'woo-cart-checkout'), $order_id),
            'installments'        => $installments,
            'payment_method_id'   => $payment_method_id,
            'issuer_id'           => $issuer_id,
            'payer'               => [
                'email' => $email,
                // optionally send identification type/number
            ],
        ];

        $headers = [
            'Authorization'       => 'Bearer ' . $access_token,
            'Content-Type'        => 'application/json',
            'X-Idempotency-Key'   => uniqid('mp_'),
        ];

        $response = wp_remote_post($api_url, [
            'body'       => wp_json_encode($body),
            'headers'    => $headers,
            'timeout'    => 60,
        ]);

        if (is_wp_error($response)) {
            wc_add_notice(__('Payment error: unable to connect to Mercado Pago.', 'woo-cart-checkout'), 'error');
            return [
                'result'   => 'fail',
                'redirect' => '',
            ];
        }

        $response_body = json_decode(wp_remote_retrieve_body($response), true);

        if (isset($response_body['status']) && $response_body['status'] === 'approved') {
            // Payment successful
            $order->payment_complete($response_body['id']);
            $order->add_order_note(sprintf(__('Mercado Pago card payment approved (ID: %s)', 'woo-cart-checkout'), $response_body['id']));
            WC()->cart->empty_cart();

            return [
                'result'   => 'success',
                'redirect' => $this->get_return_url($order),
            ];
        } else {
            // Payment failed or pending
            $error_msg = isset($response_body['status_detail']) ? $response_body['status_detail'] : __('Payment was not successful.', 'woo-cart-checkout');
            wc_add_notice(sprintf(__('Payment error: %s', 'woo-cart-checkout'), esc_html($error_msg)), 'error');
            return [
                'result'   => 'fail',
                'redirect' => '',
            ];
        }
    }
}
