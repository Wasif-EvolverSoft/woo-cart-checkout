<?php

namespace WooCartCheckout\services;

class CheckoutService
{
    public static function complete_order()
    {

        wp_send_json_success($_POST);
        // Verify nonce early on
        if (!isset($_POST['complete_order_nonce']) || ! wp_verify_nonce($_POST['complete_order_nonce'], 'complete_order_action')) {
            wp_die(__('Security check failed.', 'woo-cart-checkout'));
        }

        // Retrieve the order
        $order_id = WC()->session->get('current_order_id');


        $billing_first_name = isset($_POST['billing_first_name']) ? sanitize_text_field($_POST['billing_first_name']) : '';
        $billing_last_name = isset($_POST['billing_last_name']) ? sanitize_text_field($_POST['billing_last_name']) : '';
        $billing_email = isset($_POST['billing_email']) ? sanitize_text_field($_POST['billing_email']) : '';
        $billing_phone = isset($_POST['billing_phone']) ? sanitize_text_field($_POST['billing_phone']) : '';
        $order_notes = isset($_POST['order_notes']) ? sanitize_text_field($_POST['order_notes']) : '';
        $marketing_optin = isset($_POST['marketing_optin']) ? sanitize_text_field($_POST['marketing_optin']) : '';
        $remember_data = isset($_POST['remember_data']) ? sanitize_text_field($_POST['remember_data']) : '';
        $terms_agree = isset($_POST['terms_agree']) ? sanitize_text_field($_POST['terms_agree']) : '';



        
        $order    = wc_get_order($order_id);

        if (! $order) {
            wp_die(__('Order not found.', 'woo-cart-checkout'));
        }



        // Get submitted data
        $payment_method = isset($_POST['payment_method']) ? sanitize_text_field($_POST['payment_method']) : '';

        if (empty($payment_method)) {
            wp_die(__('No payment method selected.', 'woo-cart-checkout'));
        }

        PaymentServices::complete_payment($payment_method);

        // Fallback: invalid or unsupported method
        wp_die(__('Invalid payment method.', 'woo-cart-checkout'));
    }
}
