<?php

defined('ABSPATH') || exit;

/**
 * Return the current cart item count for the theme header.
 */
add_action('wp_ajax_octo_get_cart_count', 'octo_get_cart_count');
add_action('wp_ajax_nopriv_octo_get_cart_count', 'octo_get_cart_count');

function octo_get_cart_count()
{
    if (!function_exists('WC') || !WC() || !WC()->cart) {
        wp_send_json_error([
            'message' => __('Cart is unavailable.', 'octo'),
        ], 503);
    }

    wp_send_json_success([
        'cart_count' => WC()->cart->get_cart_contents_count(),
    ]);
}
