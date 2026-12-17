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

    // WordPress-temats grundläggande stylesheet.
    wp_enqueue_style(
        'sound-studio-style',
        get_stylesheet_uri(),
        array('sound-studio-google-fonts'),
        wp_get_theme()->get('Version')
    );

    // Webbplatsens huvudsakliga design.
    $css_file = get_template_directory() . '/css/style.css';

    if (file_exists($css_file)) {
        wp_enqueue_style(
            'sound-studio-main-style',
            get_template_directory_uri() . '/css/style.css',
            array('sound-studio-style'),
            filemtime($css_file)
        );
    }
}
add_action('wp_enqueue_scripts', 'sound_studio_enqueue_styles');


/**
 * 3. Laddar JavaScript
 */
function sound_studio_enqueue_scripts() {

    $js_file = get_template_directory() . '/js/main.js';

    if (file_exists($js_file)) {
        wp_enqueue_script(
            'sound-studio-main',
            get_template_directory_uri() . '/js/main.js',
            array(),
            filemtime($js_file),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'sound_studio_enqueue_scripts');