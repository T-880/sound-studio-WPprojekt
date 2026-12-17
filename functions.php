
<?php

/**
 * Sound Studio – Temafunktioner
 *
 * Här registreras funktioner och resurser
 * som används av WordPress-temat.
 */


/**
 * 1. Grundläggande temainställningar
 */
function sound_studio_setup() {

    // WordPress hanterar sidtitlar automatiskt.
    add_theme_support('title-tag');

    // Aktiverar utvalda bilder.
    add_theme_support('post-thumbnails');

    // Stöd för egen logotyp.
    add_theme_support('custom-logo');

    // Stöd för HTML5-markup.
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));

    // Registrerar webbplatsens menyer.
    register_nav_menus(array(
        'primary' => 'Huvudmeny',
        'footer'  => 'Sidfotsmeny'
    ));
}
add_action('after_setup_theme', 'sound_studio_setup');


/**
 * 2. Laddar CSS och typsnitt
 */
function sound_studio_enqueue_styles() {

    // Google Fonts.
    wp_enqueue_style(
        'sound-studio-google-fonts',
        'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    // Temats huvudsakliga CSS.
    wp_enqueue_style(
        'sound-studio-style',
        get_template_directory_uri() . '/css/style.css',
        array('sound-studio-google-fonts'),
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'sound_studio_enqueue_styles');


/**
 * 3. Laddar JavaScript
 */
function sound_studio_enqueue_scripts() {

    wp_enqueue_script(
        'sound-studio-main',
        get_template_directory_uri() . '/js/main.js',
        array(),
        '1.0.0',
        true
    );

}
add_action('wp_enqueue_scripts', 'sound_studio_enqueue_scripts');
