<?php

if (!defined('OCTO_THEME_VERSION')) {
    define('OCTO_THEME_VERSION', '1.0.0');
}

function octo_theme_assets()
{
    wp_enqueue_style('bootstrap', get_theme_file_uri('/assets/css/bootstrap.min.css'), [], '5.3.8');
    wp_enqueue_style('bootstrap-icons', get_theme_file_uri('/assets/css/bootstrap-icons.min.css'), [], '1.11.3');

    wp_enqueue_style('octo-base', get_theme_file_uri('/assets/css/base.css'), ['bootstrap'], OCTO_THEME_VERSION);
    wp_enqueue_style('octo-header', get_theme_file_uri('/assets/css/header.css'), ['octo-base'], OCTO_THEME_VERSION);
    wp_enqueue_style('octo-product', get_theme_file_uri('/assets/css/product.css'), ['octo-base'], OCTO_THEME_VERSION);
    wp_enqueue_style('octo-app', get_theme_file_uri('/assets/css/app.css'), ['octo-base', 'octo-header', 'octo-product'], OCTO_THEME_VERSION);

    wp_enqueue_script(
        'bootstrap',
        get_theme_file_uri('/assets/js/bootstrap.min.js'),
        [],
        '5.3.8',
        true
    );

    wp_enqueue_script(
        'octo-app',
        get_theme_file_uri('/assets/js/app.js'),
        ['bootstrap'],
        OCTO_THEME_VERSION,
        true
    );

    // Product carousel component assets are safe to load globally because
    // the script initializes only components that actually exist on a page.
    wp_enqueue_style(
        'octo-product-carousel',
        get_theme_file_uri('/template-parts/components/product-carousel/product-carousel.css'),
        ['octo-product'],
        OCTO_THEME_VERSION
    );

    wp_enqueue_script(
        'octo-product-carousel',
        get_theme_file_uri('/template-parts/components/product-carousel/product-carousel.js'),
        [],
        OCTO_THEME_VERSION,
        true
    );

    if (function_exists('is_product') && is_product()) {
        wp_enqueue_style(
            'octo-single-product',
            get_theme_file_uri('/assets/css/single-product.css'),
            ['octo-app'],
            OCTO_THEME_VERSION
        );
    }

    // The custom AJAX handler is only required on single product pages.
    if (class_exists('WooCommerce') && function_exists('is_product') && is_product()) {
        wp_enqueue_script('wc-add-to-cart');

        wp_enqueue_script(
            'octo-cart',
            get_theme_file_uri('/assets/js/cart.js'),
            ['jquery', 'wc-add-to-cart', 'bootstrap'],
            OCTO_THEME_VERSION,
            true
        );

        wp_localize_script('octo-cart', 'octoCart', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('octo_auth'),
        ]);
    }
}
add_action('wp_enqueue_scripts', 'octo_theme_assets');

function octo_auth_assets()
{
    if (is_page('auth')) {
        wp_enqueue_style(
            'octo-auth',
            get_theme_file_uri('/assets/css/auth.css'),
            [],
            OCTO_THEME_VERSION
        );

        wp_enqueue_script(
            'octo-auth',
            get_theme_file_uri('/assets/js/auth.js'),
            [],
            OCTO_THEME_VERSION,
            true
        );

        wp_localize_script('octo-auth', 'octoAuth', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('octo_auth'),
        ]);
    }
}
add_action('wp_enqueue_scripts', 'octo_auth_assets');

add_action('wp_enqueue_scripts', function () {
    wp_dequeue_script('devicepx');
    wp_deregister_script('devicepx');

    wp_dequeue_script('stats-js');
    wp_deregister_script('stats-js');
}, 100);
