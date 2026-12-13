<?php

function octo_register_post_types()
{
    register_post_type('octo_block', [

        'labels' => [

            'name'          => 'بلوک‌های محتوا',
            'singular_name' => 'بلوک محتوا',

        ],

        'public' => false,

        // این پست‌تایپ داخلی است و صفحه عمومی ندارد.
        'publicly_queryable' => false,

        'show_ui' => true,

        'show_in_menu' => true,

        'show_in_rest' => true,

        'menu_icon' => 'dashicons-screenoptions',

        'supports' => [
            'title',
            'editor',
            'revisions',
        ],

        'has_archive' => false,

        'exclude_from_search' => true,

        'rewrite' => false,

    ]);
}

add_action('init', 'octo_register_post_types');
