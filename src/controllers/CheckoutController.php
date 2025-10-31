<?php

namespace WooCartCheckout\Controllers;

use WooCartCheckout\core\Helper;

class CheckoutController
{
    /**
     * Render the appropriate checkout step view.
     *
     * @return void
     */
    public static function render(): void
    {
        $step = isset($_GET['step']) ? sanitize_text_field($_GET['step']) : 'carrito';

        // Map steps to view files
        $views = [
            'carrito' => 'carrito',
            'envio'   => 'envio', // 👈 normalize without accent for file naming safety
            'pago'    => 'pago',
        ];

        // Default to carrito if invalid step
        $view = $views[$step] ?? 'carrito';

        echo Helper::view($view, ['step' => $step]);
    }

    /**
     *  Enqueue Checkout Style
     *
     * @return void
     */
    public static function enqueue_style(): void
    {
        wp_enqueue_style('tailwindcss-tailwind-css', Helper::asset('css/output.css'), []);
    }

    /**
     * Enqueue Cart/Checkout Scripts
     */
    public static function enqueue_script(): void
    {
        wp_enqueue_script('dc-remove-product', Helper::asset('js/remove-product.js'), ['jquery']);
        wp_enqueue_script('dc-update-quantity', Helper::asset('js/update-quantity.js'), ['jquery']);
        wp_enqueue_script('dc-envio', Helper::asset('js/envio.js'), ['jquery']);
    }


    /**
     * Remove Product From Cart / Checkout
     * 
     * @return void
     */

    public static function dc_remove_cart_item(): void
    {
        $cart_item_key = sanitize_text_field($_POST['cart_item_key']);
        $cart = WC()->cart;

        if ($cart->remove_cart_item($cart_item_key)) {
            WC()->cart->calculate_totals();

            wp_send_json_success([
                'cart_count'      => $cart->get_cart_contents_count(),
                'cart_total_html' => wc_price($cart->get_cart_contents_total()),
                'subtotal_html'   => wc_price($cart->get_subtotal()),
                'total_html'      => wc_price($cart->get_total('edit')),
            ]);
        } else {
            wp_send_json_error(['message' => 'Item not found']);
        }

        wp_die();
    }

    public static function dc_update_cart_quantity()
    {
        $cart_item_key = sanitize_text_field($_POST['cart_item_key']);
        $action = sanitize_text_field($_POST['cart_action']);

        $cart = WC()->cart;
        $cart_item = $cart->get_cart_item($cart_item_key);

        if (!$cart_item) {
            wp_send_json_error(['message' => 'Cart item not found']);
        }

        $current_qty = $cart_item['quantity'];

        // Determine new quantity
        if ($action === 'plus') {
            $new_qty = $current_qty + 1;
        } elseif ($action === 'minus') {
            $new_qty = max(1, $current_qty - 1);
        } else {
            wp_send_json_error(['message' => 'Invalid action']);
        }

        // Update quantity
        $cart->set_quantity($cart_item_key, $new_qty);
        WC()->cart->calculate_totals();

        $_product = $cart_item['data'];

        wp_send_json_success([
            'new_qty'         => $new_qty,
            'item_total_html' => wc_price($_product->get_price() * $new_qty),
            'cart_count'      => $cart->get_cart_contents_count(),
            'cart_total_html' => wc_price($cart->get_cart_contents_total()),
            'subtotal_html'   => wc_price($cart->get_subtotal()),
            'total_html'      => wc_price($cart->get_total('edit')),
        ]);

        wp_die();
    }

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

        // Ensure we have a selection
        if (! isset($_POST['shipping_method'])) {
            wc_add_notice(__('Por favor selecciona un método de envío.', 'woo-cart-checkout'), 'error');
            wp_safe_redirect(add_query_arg('step', 'envio', wp_get_referer() ?: home_url('/checkout')));
            exit;
        }

        $shipping_method = sanitize_text_field($_POST['shipping_method']); // 'pickup' | 'blueexpress' | 'starken' | etc.

        // Default fields container
        $fields = [
            'city'      => '',
            'comuna'    => '',
            'address_1' => '',
            'address_2' => '',
        ];

        // If NOT pickup, read posted address inputs and validate
        if ($shipping_method !== 'pickup') {
            $fields['city']      = sanitize_text_field($_POST["{$shipping_method}_city"] ?? '');
            $fields['comuna']    = sanitize_text_field($_POST["{$shipping_method}_comuna"] ?? '');
            $fields['address_1'] = sanitize_text_field($_POST["{$shipping_method}_address"] ?? '');
            $fields['address_2'] = sanitize_text_field($_POST["{$shipping_method}_apartment"] ?? '');

            // Minimal validation for courier flow
            $missing = [];
            if ($fields['city'] === '') {
                $missing[] = __('Ciudad', 'woo-cart-checkout');
            }
            if ($fields['comuna'] === '') {
                $missing[] = __('Comuna', 'woo-cart-checkout');
            }
            if ($fields['address_1'] === '') {
                $missing[] = __('Dirección de la calle', 'woo-cart-checkout');
            }

            if (! empty($missing)) {
                wc_add_notice(
                    sprintf(
                        /* translators: %s is a comma-separated field list */
                        __('Por favor completa: %s', 'woo-cart-checkout'),
                        implode(', ', $missing)
                    ),
                    'error'
                );
                // Stay on Envío
                wp_safe_redirect(add_query_arg('step', 'envio', wp_get_referer() ?: home_url('/checkout')));
                exit;
            }
        } else {
            // PICKUP: ensure we clear any previously stored courier fields
            $fields = [
                'city'      => '',
                'comuna'    => '',
                'address_1' => '',
                'address_2' => '',
            ];
        }

        // Persist in WooCommerce session so it’s available across all steps/pages
        WC()->session->set('dc_shipping_method', $shipping_method);
        WC()->session->set('dc_shipping_fields', $fields);

        // (Optional) keep a simple shipping cost flag for UI; pickup = 0
        if ($shipping_method === 'pickup') {
            WC()->session->set('dc_shipping_cost', 0);
        } else {
            // If you later compute cost server-side, set a placeholder or computed value here.
            // Example placeholder to indicate "calculated at payment":
            WC()->session->set('dc_shipping_cost', null);
        }

        // Redirect back to the SAME URL, changing only the step to 'pago'
        $current_url  = wp_get_referer() ?: home_url('/checkout');
        $redirect_url = add_query_arg('step', 'pago', $current_url);

        wp_safe_redirect($redirect_url);
        exit;
    }


    public static function cascading_styles()
    {
?>
        <style>
            .hidden-address {
                display: none;
            }
        </style>

<?php
    }
}
