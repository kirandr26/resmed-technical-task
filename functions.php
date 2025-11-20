<?php
function style_assets() {
    

    wp_enqueue_style(
        'main',
        get_template_directory_uri() . '/assets/css/main.css'
    );

    wp_enqueue_script(
        'main',
        get_template_directory_uri() . '/assets/js/main.js',
        ['jquery'],
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'style_assets');


//add theme supports

function theme_supports() {
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'theme_supports');
