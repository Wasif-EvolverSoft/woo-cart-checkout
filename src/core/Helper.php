<?php

namespace WooCartCheckout\core;

use WooCartCheckout\services\ShipitService;

class Helper
{
    /**
     * Generate a plugin asset URL.
     *
     * Builds a fully qualified URL for assets stored under the plugin’s
     * `includes/assets/` directory, and appends a version query-string if provided.
     *
     * @param string      $path    Relative path to the asset file (e.g. 'css/admin.css').
     * @param string|bool $version Optional. Version string or false to omit. Default null.
     * 
     * @return string Escaped URL to the requested asset, with optional `?ver=` parameter.
     */
    public static function asset($path = '', $version = null)
    {
        // Get plugin root directory instead of current file directory
        $plugin_url = plugin_dir_url(dirname(__DIR__));

        $url = trailingslashit($plugin_url . 'src/assets') . ltrim($path, '/');

        if ($version) {
            $url = add_query_arg('ver', $version, $url);
        }

        return esc_url($url);
    }


    /**
     * Render a front-end template.
     *
     * Locates a PHP view file under `includes/Frontend/Views/{template_name}.php`,
     * injects the provided variables, and returns the rendered markup.
     *
     * @param string $template_name Filename (without `.php`) inside Frontend/Views.
     * @param array  $args          Associative array of variables to extract for the view.
     *
     * @return string The rendered HTML output, or an error message if the file is missing.
     */
    public static function view($template_name, $args = [])
    {
        $file = plugin_dir_path(__DIR__) . 'views/' . $template_name . '.php';
        return self::render_template($file, $args);
    }

    /**
     * Include a PHP template file and capture its output.
     *
     * Safely checks for file existence, extracts the provided $args into
     * the local symbol table, includes the file, and returns everything
     * that it prints (via output buffering).
     *
     * @param string $file Absolute path to the PHP template file.
     * @param array  $args Variables to extract for use in the template.
     *
     * @return string The buffered output of the template, or a styled error string if not found.
     */
    public static function render_template($file, $args = [])
    {
        if (! file_exists($file)) {
            return sprintf(
                '<div style="color:red;">View not found: %s</div>',
                esc_html($file)
            );
        }

        extract($args, EXTR_SKIP);
        ob_start();
        include $file;
        return ob_get_clean();
    }

    /**
     * Render the breadcrumb bar for checkout steps.
     *
     * @param string $step Current step slug (e.g., 'carrito', 'envio', 'pago').
     * @return string HTML markup for breadcrumb.
     */
    public static function render_breadcrumb($step)
    {
        $labels = [
            'carrito' => 'Carrito',
            'envio'   => 'Envío',
            'pago'    => 'Pago',
        ];

        $label = isset($labels[$step]) ? $labels[$step] : 'Carrito';
        $svg = self::asset('icon/right.svg');
        ob_start();
        echo self::view('components/breadcrums', ['label' => $label, 'svg' => $svg]);
        return ob_get_clean();
    }

    public static function render_progress($step)
    {
        $labels = [
            'carrito' => 'Carrito',
            'envio'   => 'Envío',
            'pago'    => 'Pago',
        ];

        $label = isset($labels[$step]) ? $labels[$step] : 'Carrito';


        ob_start();
        echo self::view('components/progress', ['label' => $label]);
        return ob_get_clean();
    }

    public static function render_summary($cart, $step)
    {
        if ($step == 'envio') {
            $step = 'pago';
        } else if ($step == 'carrito') {
            $step = 'envio';
        } else if ($step == 'pago') {
            $step = 'checkout_now';
        }
        ob_start();
        echo self::view('components/summary', ['cart' => $cart, 'page' => $step]);
    }

    public static function render_checkout_form()
    {
        ob_start();
        echo self::view('components/checkout_form');
    }

    public static function render_communes($commune_for)
    {
        $communes = ShipitService::get_shipit_communes();

        echo self::view('components/communas', compact('communes', 'commune_for'));
    }
}
