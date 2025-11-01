<?php

namespace WooCartCheckout\services;

class ShippingService
{
    public static function save_shipping_selection()
    {
        // (Optional) Nonce check
        if (
            isset($_POST['save_shipping_selection_nonce']) &&
            ! wp_verify_nonce($_POST['save_shipping_selection_nonce'], 'save_shipping_selection_action')
        ) {
            wc_add_notice(__('Error de seguridad. Inténtalo de nuevo.', 'woo-cart-checkout'), 'error');
            wp_safe_redirect(wp_get_referer() ?: home_url('/checkout'));
            exit;
        }

        // ✅ Ensure WooCommerce session exists
        if ( ! WC()->session ) {
            if ( isset(WC()->session_handler) ) {
                WC()->session = WC()->session_handler;
                WC()->session->init();
            } elseif ( function_exists('wc_load_cart') ) {
                wc_load_cart();
            }
        }

        // Ensure a method was selected
        if ( ! isset($_POST['shipping_method']) ) {
            wc_add_notice(__('Por favor selecciona un método de envío.', 'woo-cart-checkout'), 'error');
            wp_safe_redirect(add_query_arg('step', 'envio', wp_get_referer() ?: home_url('/checkout')));
            exit;
        }

        $shipping_method = sanitize_text_field($_POST['shipping_method']);

        // Pickup short-circuit
        if ($shipping_method === 'pickup') {
            WC()->session->set('dc_shipping_method', 'pickup');
            WC()->session->set('dc_shipping_cost', 0);
            $redirect_url = add_query_arg('step', 'pago', wp_get_referer() ?: home_url('/checkout'));
            wp_safe_redirect($redirect_url);
            exit;
        }

        // Map method -> form prefix (your form uses "blue_*" for blueexpress)
        $prefix = self::get_method_prefix($shipping_method); // "blue" | "starken"
        if ($prefix === null) {
            wc_add_notice(__('Método de envío inválido.', 'woo-cart-checkout'), 'error');
            wp_safe_redirect(add_query_arg('step', 'envio', wp_get_referer() ?: home_url('/checkout')));
            exit;
        }

        // Read fields using the determined prefix
        $fields = [
            'city'      => sanitize_text_field($_POST["{$prefix}_city"] ?? ''),
            'comuna'    => sanitize_text_field($_POST["{$prefix}_comuna"] ?? ''),   // <- commune_id
            'address_1' => sanitize_text_field($_POST["{$prefix}_address"] ?? ''),
            'address_2' => sanitize_text_field($_POST["{$prefix}_apartment"] ?? ''),
        ];

        // Validate required
        $missing = [];
        if ($fields['city'] === '')      $missing[] = __('Ciudad', 'woo-cart-checkout');
        if ($fields['comuna'] === '')    $missing[] = __('Comuna', 'woo-cart-checkout');
        if ($fields['address_1'] === '') $missing[] = __('Dirección de la calle', 'woo-cart-checkout');

        if (!empty($missing)) {
            wc_add_notice(sprintf(__('Por favor completa: %s', 'woo-cart-checkout'), implode(', ', $missing)), 'error');
            wp_safe_redirect(add_query_arg('step', 'envio', wp_get_referer() ?: home_url('/checkout')));
            exit;
        }

        // Build package from cart
        $package = self::get_cart_package_dimensions();
        if (!$package) {
            wc_add_notice(__('No se pudo calcular el paquete del carrito.', 'woo-cart-checkout'), 'error');
            wp_safe_redirect(add_query_arg('step', 'envio', wp_get_referer() ?: home_url('/checkout')));
            exit;
        }

        // Commune ID (destiny_id for Shipit)
        $destiny_id = (int) $fields['comuna'];

        // Map the selected method to Shipit's courier code
        $courier_code = self::map_method_to_courier($shipping_method); // e.g. blueexpress -> bluexpress

        // Call Shipit for all rates
        $quote = ShipitService::get_shipit_quote(
            $destiny_id,
            $package['width'],
            $package['height'],
            $package['length'],
            $package['weight']
        );

        if (isset($quote['error']) || empty($quote) || !is_array($quote)) {
            wc_add_notice(__('Error al obtener cotización de Shipit. Inténtalo de nuevo.', 'woo-cart-checkout'), 'error');
            wp_safe_redirect(add_query_arg('step', 'envio', wp_get_referer() ?: home_url('/checkout')));
            exit;
        }

        // Find the selected courier's specific rate
        $selected_rate = null;
        foreach ($quote as $rate) {
            if (!is_array($rate)) continue;
            if (isset($rate['courier']) && strtolower($rate['courier']) === strtolower($courier_code)) {
                $selected_rate = $rate;
                break;
            }
        }

        if (!$selected_rate) {
            // Fallback: pick the cheapest as a safeguard
            $sorted = $quote;
            usort($sorted, function($a, $b) {
                return ($a['price'] ?? PHP_INT_MAX) <=> ($b['price'] ?? PHP_INT_MAX);
            });
            $selected_rate = $sorted[0] ?? null;
        }

        if (!$selected_rate || !isset($selected_rate['price'])) {
            wc_add_notice(__('No se encontró tarifa para el courier seleccionado.', 'woo-cart-checkout'), 'error');
            wp_safe_redirect(add_query_arg('step', 'envio', wp_get_referer() ?: home_url('/checkout')));
            exit;
        }

        // ✅ Persist to session
        WC()->session->set('dc_shipping_method', $shipping_method);                 // e.g. blueexpress
        WC()->session->set('dc_shipping_fields', $fields);                          // address details
        WC()->session->set('dc_shipping_quote', $quote);                            // full quote array
        WC()->session->set('dc_shipping_courier', $courier_code);                   // e.g. bluexpress
        WC()->session->set('dc_shipping_cost', (float) $selected_rate['price']);    // price for the courier

        // Go to payment
        $current_url  = wp_get_referer() ?: home_url('/checkout');
        $redirect_url = add_query_arg('step', 'pago', $current_url);
        wp_safe_redirect($redirect_url);
        exit;
    }

    /**
     * Map selected shipping method to your form prefix.
     * "blueexpress" (radio) -> "blue" (fields), "starken" -> "starken"
     */
    private static function get_method_prefix(string $method): ?string
    {
        $method = strtolower($method);
        $map = [
            'blueexpress' => 'blue',
            'starken'     => 'starken',
        ];
        return $map[$method] ?? null;
    }

    /**
     * Normalize Woo method -> Shipit courier code.
     * Shipit uses "bluexpress" (without 'e').
     */
    private static function map_method_to_courier(string $method): string
    {
        $method = strtolower($method);
        $map = [
            'blueexpress' => 'bluexpress',
            'starken'     => 'starken',
        ];
        return $map[$method] ?? $method;
    }

    public static function get_cart_package_dimensions()
    {
        $cart = WC()->cart;

        $total_weight = 0;
        $total_width  = 0;
        $total_height = 0;
        $total_length = 0;

        if (! $cart) {
            return false;
        }

        foreach ($cart->get_cart() as $cart_item) {
            $product = $cart_item['data'];
            $qty     = $cart_item['quantity'];

            $weight = (float) $product->get_weight();
            $width  = (float) $product->get_width();
            $height = (float) $product->get_height();
            $length = (float) $product->get_length();

            $total_weight += $weight * $qty;
            $total_width  += $width * $qty;
            $total_height += $height * $qty;
            $total_length += $length * $qty;
        }

        return [
            'weight' => $total_weight ?: 0.5,
            'width'  => $total_width ?: 10,
            'height' => $total_height ?: 10,
            'length' => $total_length ?: 10,
        ];
    }
}
