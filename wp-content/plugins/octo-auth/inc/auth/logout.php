<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Log out the current WordPress user.
 */
function octo_logout()
{
    if (!is_user_logged_in()) {
        wp_send_json_error([
            'message' => 'کاربری وارد حساب نشده است.'
        ], 401);
    }

    wp_logout();

    wp_send_json_success([
        'redirect' => home_url('/')
    ]);
}
