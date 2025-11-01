<?php

namespace WooCartCheckout\controllers;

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
