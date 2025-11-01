<?php

namespace WooCartCheckout\module;

if (!defined('ABSPATH')) exit;

class FlowGatewayModule extends \WC_Payment_Gateway
{
    public $api_key;
    public $sandbox_mode;
    public $enabled;
    public $title;
    public $description;

    public function __construct()
    {
        error_log('✅ FlowGatewayModule loaded');

        $this->id                 = 'flow_chile';
        $this->method_title       = __('Flow (Chile)', 'woo-cart-checkout');
        $this->method_description = __('Paga mediante Flow – tarjetas, bancos, billeteras (Chile).', 'woo-cart-checkout');
        $this->has_fields         = false;
        $this->supports           = ['products', 'refunds'];

        $this->init_form_fields();
        $this->init_settings();

        $this->enabled        = $this->get_option('enabled', 'no');
        $this->title          = $this->get_option('title', $this->method_title);
        $this->description    = $this->get_option('description', $this->method_description);
        $this->api_key        = trim($this->get_option('api_key', ''));
        $this->sandbox_mode   = $this->get_option('sandbox_mode', 'yes');

        add_action('woocommerce_update_options_payment_gateways_' . $this->id, [$this, 'process_admin_options']);
    }


    /**
     * Initialize form fields for admin settings
     */
    public function init_form_fields()
    {
        $this->form_fields = [
            'enabled'      => [
                'title'       => __('Enable/Disable', 'woo-cart-checkout'),
                'type'        => 'checkbox',
                'label'       => __('Enable Flow Gateway', 'woo-cart-checkout'),
                'default'     => 'no',
            ],
            'title'        => [
                'title'       => __('Title', 'woo-cart-checkout'),
                'type'        => 'text',
                'description' => __('Title shown to customers during checkout.', 'woo-cart-checkout'),
                'default'     => __('Flow – tarjetas, bancos y billeteras', 'woo-cart-checkout'),
                'desc_tip'    => true,
            ],
            'description'  => [
                'title'       => __('Description', 'woo-cart-checkout'),
                'type'        => 'textarea',
                'description' => __('Description shown to customers on checkout page.', 'woo-cart-checkout'),
                'default'     => __('Paga con tarjetas, transferencias, billeteras y más a través de Flow.', 'woo-cart-checkout'),
            ],
            'sandbox_mode' => [
                'title'       => __('Sandbox Mode', 'woo-cart-checkout'),
                'type'        => 'checkbox',
                'label'       => __('Enable sandbox / test mode', 'woo-cart-checkout'),
                'default'     => 'yes',
            ],
            'api_key'      => [
                'title'       => __('API Key', 'woo-cart-checkout'),
                'type'        => 'text',
                'description' => __('Enter your Flow API Key (from your Flow account Integrations section).', 'woo-cart-checkout'),
                'default'     => '',
            ],
            'return_url'   => [
                'title'       => __('Return URL', 'woo-cart-checkout'),
                'type'        => 'text',
                'description' => __('URL where customer will return after payment. Example: your order-received page.', 'woo-cart-checkout'),
                'default'     => '',
            ],
        ];
    }

    /**
     * Process the payment and return redirect result
     *
     * @param int $order_id
     * @return array
     */
    public function process_payment($order_id)
    {
        $order = wc_get_order($order_id);

        // Build the redirect URL to Flow
        // TODO: You need to call Flow API here to create a payment / link or use Flow plugin logic.
        $platform     = $this->sandbox_mode ? 'sandbox.flow.cl' : 'flow.cl';
        $api_key      = $this->api_key;
        $amount       = floatval($order->get_total());
        $currency     = get_woocommerce_currency();
        $return_url   = $this->get_option('return_url', '') ?: $order->get_checkout_order_received_url();

        // Example placeholder URL — replace with actual Flow integration request
        $redirect_url = "https://$platform/checkout?api_key={$api_key}&amount={$amount}&currency={$currency}&order_id={$order_id}&return_url=" . urlencode($return_url);

        // Update order status to on-hold / awaiting payment
        $order->update_status('on-hold', __('Awaiting Flow payment', 'woo-cart-checkout'));
        wc_reduce_stock_levels($order_id);

        return [
            'result'   => 'success',
            'redirect' => esc_url($redirect_url),
        ];
    }

    /**
     * Optionally handle refunds
     *
     * @param int    $order_id
     * @param float  $amount
     * @param string $reason
     * @return bool|WC_Error
     */
    public function process_refund($order_id, $amount = null, $reason = '')
    {
        $order = wc_get_order($order_id);
        // TODO: Add logic to call Flow API to process refund
        return parent::process_refund($order_id, $amount, $reason);
    }
}
