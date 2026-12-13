<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Check a phone number and return the next authentication step.
 *
 * The plugin owns this decision; the theme only renders the returned step.
 */
function octo_check_phone()
{
    $phone = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));

    if (!octo_validate_phone($phone)) {
        wp_send_json_error([
            'message' => 'شماره موبایل معتبر نیست.'
        ]);
    }

    $result = octo_find_user_by_phone($phone);

    if ($result) {
        $user = $result['user'] ?? null;

        // An existing account without a password must authenticate by OTP.
        // It must not enter the registration flow and create a duplicate user.
        if ($user instanceof WP_User && empty($user->user_pass)) {
            $token = octo_set_auth_state($phone, 'login');

            wp_send_json_success([
                'step'  => 'otp',
                'flow'  => 'login',
                'token' => $token
            ]);
        }

        $token = octo_set_auth_state($phone, 'login');

        wp_send_json_success([
            'step'  => 'password',
            'token' => $token
        ]);
    }

    $token = octo_set_auth_state($phone, 'register');

    wp_send_json_success([
        'step'  => 'otp',
        'flow'  => 'register',
        'token' => $token
    ]);
}
