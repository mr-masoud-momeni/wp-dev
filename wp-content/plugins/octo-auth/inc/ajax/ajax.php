<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Require a valid nonce before any Octo Auth AJAX handler runs.
 */
function octo_verify_ajax_nonce()
{
    check_ajax_referer('octo_auth', 'nonce');
}

$octo_auth_public_actions = [
    'octo_check_phone',
    'octo_send_otp',
    'octo_verify_otp',
    'octo_login',
    'octo_login_with_otp',
    'octo_register',
    'octo_forgot_password',
    'octo_reset_password',
];

foreach ($octo_auth_public_actions as $action) {
    add_action('wp_ajax_nopriv_' . $action, 'octo_verify_ajax_nonce', 1);
}

add_action('wp_ajax_octo_logout', 'octo_verify_ajax_nonce', 1);

add_action('wp_ajax_nopriv_octo_check_phone', 'octo_check_phone');
add_action('wp_ajax_nopriv_octo_send_otp', 'octo_send_otp');
add_action('wp_ajax_nopriv_octo_verify_otp', 'octo_verify_otp');
add_action('wp_ajax_nopriv_octo_login', 'octo_login');
add_action('wp_ajax_nopriv_octo_login_with_otp', 'octo_login_with_otp');
add_action('wp_ajax_nopriv_octo_register', 'octo_register');
add_action('wp_ajax_nopriv_octo_forgot_password', 'octo_forgot_password');
add_action('wp_ajax_nopriv_octo_reset_password', 'octo_reset_password');

add_action('wp_ajax_octo_logout', 'octo_logout');
