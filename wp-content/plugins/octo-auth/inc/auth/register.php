<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * ثبت نام کاربر
 */
function octo_register()
{
    $token    = sanitize_text_field(wp_unslash($_POST['token'] ?? ''));
    $name     = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $password = wp_unslash($_POST['password'] ?? '');
    $confirm  = wp_unslash($_POST['password_confirmation'] ?? '');

    // اعتبارسنجی توکن
    $state = octo_get_auth_state($token);

    if (!$state) {
        wp_send_json_error([
            'message' => 'نشست احراز هویت منقضی شده است.'
        ]);
    }

    if (($state['flow'] ?? '') !== 'register') {
        wp_send_json_error([
            'message' => 'این نشست برای ثبت‌نام معتبر نیست.'
        ]);
    }

    if (octo_find_user_by_phone($state['phone'])) {
        wp_send_json_error([
            'message' => 'برای این شماره موبایل حساب کاربری وجود دارد. از مسیر ورود استفاده کنید.'
        ]);
    }

    // OTP باید قبلاً تأیید شده باشد
    if (empty($state['verified'])) {
        wp_send_json_error([
            'message' => 'ابتدا شماره موبایل خود را تأیید کنید.'
        ]);
    }

    // اعتبارسنجی نام
    if (strlen($name) < 3) {
        wp_send_json_error([
            'message' => 'نام و نام خانوادگی را وارد کنید.'
        ]);
    }

    // اعتبارسنجی رمز با همان سیاست مورد استفاده در بازیابی رمز
    $validation = octo_validate_password($password);

    if (!$validation['valid']) {
        wp_send_json_error([
            'errors' => $validation['errors']
        ]);
    }

    if ($password !== $confirm) {
        wp_send_json_error([
            'message' => 'رمز عبور و تکرار آن یکسان نیستند.'
        ]);
    }

    // ساخت کاربر
    $userId = wp_insert_user([
        'user_login'   => $state['phone'],
        'user_pass'    => $password,
        'display_name' => $name,
        'nickname'     => $name,
        'role'         => 'subscriber'
    ]);
    
    if (is_wp_error($userId)) {
    
        wp_send_json_error([
            'message' => $userId->get_error_message()
        ]);
    
    }
    
    // ذخیره شماره موبایل
    update_user_meta(
        $userId,
        'octo_auth_phone',
        $state['phone']
    );
    
    // ورود کاربر
    wp_set_current_user($userId);
    wp_set_auth_cookie($userId);
    
    // حذف نشست احراز هویت
    octo_clear_auth_state($token);
    
    // پاسخ
    wp_send_json_success([
        'message'  => 'حساب کاربری با موفقیت ایجاد شد.',
        'redirect' => home_url()
    ]);
}