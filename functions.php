<?php

function bigwaste_assets(){

    // CSS

    wp_enqueue_style(
        'main-style',
        get_template_directory_uri() . '/assets/css/style.css'
    );

    wp_enqueue_style(
        'nav-menu',
        get_template_directory_uri() . '/assets/css/nav-menu.css'
    );

    wp_enqueue_style(
        'slick',
        get_template_directory_uri() . '/assets/css/slick.css'
    );

    wp_enqueue_style(
        'slick-theme',
        get_template_directory_uri() . '/assets/css/slick-theme.css'
    );

    wp_enqueue_style(
        'remixicon',
        get_template_directory_uri() . '/assets/css/remixicon.css'
    );
  wp_enqueue_style(
        'input',
        get_template_directory_uri() . '/assets/css/input.css'
    );


    // JS

    wp_enqueue_script(
        'jquery'
    );

    wp_enqueue_script(
        'slick-js',
        get_template_directory_uri() . '/assets/js/slick.js',
        array('jquery'),
        null,
        true
    );
wp_enqueue_script(
    'superfish',
    get_template_directory_uri() . '/assets/js/superfish.min.js',
    array('jquery'),
    null,
    true
);
    wp_enqueue_script(
        'custom-js',
        get_template_directory_uri() . '/assets/js/custom.js',
        array('jquery'),
        null,
        true
    );

}

add_action('wp_enqueue_scripts', 'bigwaste_assets');