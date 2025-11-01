<?php

namespace WooCartCheckout\services;

class ShipitService
{
    /**
     * Fetch and cache Shipit communes list.
     *
     * @return array List of communes (each with id, name, region_id)
     */
    public static function get_shipit_communes()
    {
        $email = get_option('shipit_email', true);
        $token = get_option('shipit_token', true);

        if (empty($email) || empty($token)) {
            error_log('[Shipit] Missing email or token in settings.');
            return ['error' => 'Shipit credentials missing.'];
        }

        $endpoint = 'https://api.shipit.cl/v/communes';

        // Check for cached data (24h cache)
        $cached = get_transient('shipit_communes_cache');
        if ($cached !== false) {
            return $cached;
        }

        $response = wp_remote_get($endpoint, [
            'headers' => [
                'X-Shipit-Email'        => $email,
                'X-Shipit-Access-Token' => $token,
                'Content-Type'          => 'application/json',
                'Accept'                => 'application/vnd.shipit.v4',
            ],
            'timeout' => 45,
        ]);

        if (is_wp_error($response)) {
            error_log('[Shipit] Commune fetch error: ' . $response->get_error_message());
            return ['error' => 'Connection failed to Shipit API.'];
        }

        $status = wp_remote_retrieve_response_code($response);
        $data   = json_decode(wp_remote_retrieve_body($response), true);

        if ($status !== 200 || !is_array($data)) {
            error_log('[Shipit] Invalid communes response: ' . wp_remote_retrieve_body($response));
            return ['error' => 'Invalid response from Shipit API.'];
        }

        // Sort alphabetically
        usort($data, fn($a, $b) => strcasecmp($a['name'], $b['name']));

        // Cache for 1 day
        set_transient('shipit_communes_cache', $data, DAY_IN_SECONDS);

        return $data;
    }


    /**
     * Fetach and return the Shipit Quotes.
     *  
     */
    public static function get_shipit_quote($commune_id, $width, $height, $length, $weight)
    {
        $token = get_option('shipit_token', true);
        $endpoint  = 'https://api.shipit.cl/v1.0/quotations';  // confirm exact URL
        $body      = [
            'width'      => (float)$width,
            'height'     => (float)$height,
            'length'     => (float)$length,
            'weight'     => (float)$weight,
            'commune_id' => (int)$commune_id,
        ];

        $resp = wp_remote_post($endpoint, [
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Content-Type'  => 'application/json',
            ],
            'body'    => wp_json_encode($body),
            'timeout' => 30,
        ]);

        if (is_wp_error($resp)) {
            return false;
        }
        $data = json_decode(wp_remote_retrieve_body($resp), true);
        return $data;
    }
}
