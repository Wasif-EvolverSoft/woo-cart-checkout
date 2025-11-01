<?php

namespace WooCartCheckout\services;

class CartService
{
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


    /**
     * Update Cart Quantity
     * 
     * @return void
     */
    public static function dc_update_cart_quantity(): void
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
}
