<?php

namespace WooCartCheckout\services;


class PaymentServices
{
    public static function complete_payment($payment_method)
    {
        // Handle Mercado Pago Card gateway
        if ($payment_method === 'mercadopago_card_chile') {
            $mp_card_number  = isset($_POST['mp_card_number']) ? sanitize_text_field($_POST['mp_card_number']) : '';
            $mp_card_name    = isset($_POST['mp_card_name'])   ? sanitize_text_field($_POST['mp_card_name'])   : '';
            $mp_card_expiry  = isset($_POST['mp_card_expiry']) ? sanitize_text_field($_POST['mp_card_expiry']) : '';
            $mp_card_cvc     = isset($_POST['mp_card_cvc'])    ? sanitize_text_field($_POST['mp_card_cvc'])    : '';
            $mp_terms        = isset($_POST['mp_terms'])       ? sanitize_text_field($_POST['mp_terms'])       : '';

            if (empty($mp_terms)) {
                wp_safe_redirect(wp_get_referer() . '&term=false');
                exit;
            }

            // TODO: Process Mercado Pago card payment with those fields
            // Example: $gateway = new \WooCartCheckout\module\MercadoPagoCardModule();
            // $gateway->process_payment( $order_id, [ 'card_number' => $mp_card_number, ... ] );
            // exit;

        }

        // Handle Mercado Pago (wallet / general) gateway
        if ($payment_method === 'mercadopago_chile') {
            // TODO: Process Mercado Pago general payment
            // Example: $gateway = new \WooCartCheckout\module\MercadoPagoModule();
            // $redirect = $gateway->process_payment( $order_id );
            // wp_safe_redirect( $redirect['redirect'] );
            // exit;
        }

        // Handle Flow (Chile) gateway
        if ($payment_method === 'flow_chile') {
            // TODO: Process Flow payment
            // Example: $gateway = new \WooCartCheckout\module\FlowGatewayModule();
            // $redirect = $gateway->process_payment( $order_id );
            // wp_safe_redirect( $redirect['redirect'] );
            // exit;
        }
    }
}
