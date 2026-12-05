<?php

defined('ABSPATH') || exit;

add_action('woocommerce_product_query', 'octo_filter_archive_products');

function octo_filter_archive_products($query)
{
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    if (!is_post_type_archive('product') && !is_product_taxonomy()) {
        return;
    }

    $sale_filter = isset($_GET['sale']) && is_scalar($_GET['sale'])
        ? sanitize_text_field(wp_unslash($_GET['sale']))
        : '';

    if ('1' !== $sale_filter) {
        return;
    }

    $sale_ids = function_exists('wc_get_product_ids_on_sale')
        ? array_map('absint', wc_get_product_ids_on_sale())
        : [];

    // WP_Query ignores an empty post__in; [0] correctly returns no products.
    $query->set('post__in', $sale_ids ?: [0]);
}
