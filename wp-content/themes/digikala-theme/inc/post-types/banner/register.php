<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Banner Post Type
 */
function octo_register_banner_post_type()
{
    $labels = [
        'name'               => 'بنرها',
        'singular_name'      => 'بنر',
        'menu_name'          => 'بنرها',
        'add_new'            => 'افزودن بنر',
        'add_new_item'       => 'افزودن بنر جدید',
        'edit_item'          => 'ویرایش بنر',
        'new_item'           => 'بنر جدید',
        'view_item'          => 'مشاهده بنر',
        'search_items'       => 'جست‌وجوی بنر',
        'not_found'          => 'هیچ بنری پیدا نشد',
        'not_found_in_trash' => 'بنری در زباله‌دان پیدا نشد',
    ];

    register_post_type('banner', [
    
        'labels' => $labels,
    
        'public' => false,
    
        'publicly_queryable' => false,
    
        'exclude_from_search' => true,
    
        'show_ui' => true,
    
        'show_in_menu' => true,
    
        'menu_position' => 25,
    
        'menu_icon' => 'dashicons-images-alt2',
    
        'supports' => [
            'title',
            'thumbnail',
        ],
    
        'has_archive' => false,
    
        'rewrite' => false,
    
        'show_in_rest' => true,
    
    ]);
}

add_action('init', 'octo_register_banner_post_type');


/**
 * Banner Category
 */
function octo_register_banner_taxonomy()
{

    register_taxonomy(
        'banner_category',
        'banner',
        [

            'label' => 'گروه‌های بنر',

            'public' => false,

            'show_ui' => true,

            'hierarchical' => true,

            'show_admin_column' => true,

            'rewrite' => false,

            'show_in_rest' => true,

        ]
    );

}

add_action('init', 'octo_register_banner_taxonomy');