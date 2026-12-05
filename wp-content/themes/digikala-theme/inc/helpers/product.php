<?php

defined('ABSPATH') || exit;

/**
 * Get WooCommerce products.
 *
 * @param array $args
 * @return array
 */
function octo_get_products(array $args = []): array
{
    if (!function_exists('wc_get_products') || !function_exists('wc_get_product_ids_on_sale')) {
        return [];
    }

    $defaults = [
        'category' => '',
        'limit'    => 18,
        'status'   => 'publish',
        'on_sale'  => false,
        'featured' => false,
        'orderby'  => 'date',
        'order'    => 'DESC',
    ];

    $args = wp_parse_args($args, $defaults);

    $query = [
        'status'  => sanitize_key($args['status']),
        'limit'   => max(1, absint($args['limit'])),
        'orderby' => sanitize_key($args['orderby']),
        'order'   => strtoupper($args['order']) === 'ASC' ? 'ASC' : 'DESC',
    ];

    if (!empty($args['category'])) {
        $query['category'] = array_map('sanitize_title', (array) $args['category']);
    }

    if (!empty($args['featured'])) {
        $query['featured'] = true;
    }

    if (!empty($args['on_sale'])) {
        $sale_ids = wc_get_product_ids_on_sale();

        if (empty($sale_ids)) {
            return [];
        }

        $query['include'] = array_map('absint', $sale_ids);
    }

    return wc_get_products($query);
}

/**
 * Build product archive URL based on query.
 */
function octo_get_products_url(array $args = []): string
{
    if (!function_exists('wc_get_page_permalink')) {
        return home_url('/');
    }

    $defaults = [
        'category' => '',
        'on_sale'  => false,
    ];

    $args = wp_parse_args($args, $defaults);

    if (!empty($args['category'])) {
        $link = get_term_link(sanitize_title($args['category']), 'product_cat');

        if (is_wp_error($link)) {
            return get_post_type_archive_link('product') ?: home_url('/');
        }

        return !empty($args['on_sale'])
            ? add_query_arg('sale', '1', $link)
            : $link;
    }

    $archive_url = get_post_type_archive_link('product');

    if (!empty($args['on_sale'])) {
        return add_query_arg('sale', '1', $archive_url ?: home_url('/'));
    }

    return $archive_url ?: home_url('/');
}
