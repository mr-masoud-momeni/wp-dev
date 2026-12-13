<?php
/* Template Name: Auth Page */

// کاربران واردشده نباید دوباره فرم ورود و ثبت‌نام را ببینند.
if (is_user_logged_in()) {
    wp_safe_redirect(home_url('/'));
    exit;
}

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class('auth-page'); ?>>
    <?php wp_body_open(); ?>

    <?php
        // UI احراز هویت
        get_template_part('template-parts/auth/auth-ui');
    ?>

    <?php wp_footer(); ?>

</body>
</html>
