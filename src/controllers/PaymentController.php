<?php

namespace WooCartCheckout\controllers;


class PaymentController
{
    public static function reorder_payment_gateway($available_gateways)
    {
        $priority_order = [
            'cod',             // second place
            'cheque',           // third place
            'mercadopago_card_chile',         // replace with your credit-card gateway ID
            'flow_chile',
            'mercadopago_chile'          // your Mercado Pago gateway ID
        ];

        $ordered = [];
        // First add those in priority order if they exist
        foreach ($priority_order as $id) {
            if (isset($available_gateways[$id])) {
                $ordered[$id] = $available_gateways[$id];
                unset($available_gateways[$id]);
            }
        }

        // Then append all remaining gateways
        foreach ($available_gateways as $id => $gateway) {
            $ordered[$id] = $gateway;
        }

        return $ordered;
    }
}
