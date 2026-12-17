<?php

/**
 * Sound Studio – Temafunktioner
 *
 * Här registreras funktioner och resurser
 * som används av WordPress-temat.
 */


/**
 * 1. Laddar webbplatsens CSS och typsnitt
 */
function sound_studio_enqueue_styles() {

    wp_enqueue_style(
        'sound-studio-google-fonts',
        'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'sound-studio-style',
        get_template_directory_uri() . '/css/style.css',
        array('sound-studio-google-fonts'),
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'sound_studio_enqueue_styles');


/**
 * 2. Aktiverar stöd för WordPress-funktioner
 */
function sound_studio_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));

    register_nav_menus(array(
        'primary' => 'Huvudmeny',
        'footer'  => 'Sidfotsmeny'
    ));
}
add_action('after_setup_theme', 'sound_studio_setup');

add_action('wp_footer', function() {
    echo '<p style="background:red;color:white;padding:30px;font-size:30px;">
        WORDPRESS FOOTER TEST
    </p>';
});