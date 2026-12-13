<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Record a failed OTP verification and expire the code at the attempt limit.
 *
 * Returns true when the current code has reached its maximum failed attempts.
 */
function octo_register_failed_otp_attempt($phone, array $otpData)
{
    $maxAttempts = defined('OCTO_OTP_MAX_ATTEMPTS')
        ? OCTO_OTP_MAX_ATTEMPTS
        : 5;

    $otpData['attempts'] = (int) ($otpData['attempts'] ?? 0) + 1;
    $otpKey = 'octo_otp_' . md5($phone);

    if ($otpData['attempts'] >= $maxAttempts) {
        delete_transient($otpKey);
        return true;
    }

    $expiresAt = (int) ($otpData['created_at'] ?? time()) + OCTO_OTP_TTL;
    $remainingTtl = max(1, $expiresAt - time());

    set_transient($otpKey, $otpData, $remainingTtl);

    return false;
}
