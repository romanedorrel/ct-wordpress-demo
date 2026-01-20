<?php
function ct_demo_enqueue_assets() {
    wp_enqueue_style(
        'ct-demo-style',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        '1.0'
    );

    wp_enqueue_script(
        'ct-demo-script',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'ct_demo_enqueue_assets');

add_theme_support('title-tag');
add_theme_support('post-thumbnails');

function ct_register_projects_cpt() {
    register_post_type('project', [
        'labels' => [
            'name' => 'Projects',
            'singular_name' => 'Project'
        ],
        'public' => true,
        'has_archive' => true,
        'rewrite' => ['slug' => 'projects'],
        'supports' => ['title', 'editor', 'thumbnail']
    ]);
}
add_action('init', 'ct_register_projects_cpt');
