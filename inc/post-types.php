<?php

/**
 * Sound Studio – Custom Post Types
 *
 * Registrerar webbplatsens egna innehållstyper:
 * - Tjänster
 * - Medarbetare
 * - Erbjudanden
 */


/**
 * 1. Tjänster
 *
 * Exempel:
 * Inspelning, Musikproduktion, Mixning och Mastering.
 */
function sound_studio_register_services() {

    $labels = array(
        'name'               => 'Tjänster',
        'singular_name'      => 'Tjänst',
        'menu_name'          => 'Tjänster',
        'add_new'            => 'Lägg till tjänst',
        'add_new_item'       => 'Lägg till ny tjänst',
        'edit_item'          => 'Redigera tjänst',
        'new_item'           => 'Ny tjänst',
        'view_item'          => 'Visa tjänst',
        'search_items'       => 'Sök tjänster',
        'not_found'          => 'Inga tjänster hittades',
        'not_found_in_trash' => 'Inga tjänster i papperskorgen'
    );

    register_post_type('service', array(
        'labels'             => $labels,
        'public'             => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-format-audio',
        'supports'           => array(
            'title',
            'editor',
            'excerpt',
            'thumbnail',
            'revisions'
        ),
        'has_archive'        => true,
        'rewrite'            => array(
            'slug' => 'tjanster'
        ),
        'menu_position'      => 20
    ));
}


/**
 * 2. Medarbetare
 *
 * Presentation av företagets personal och nyckelpersoner.
 */
function sound_studio_register_team() {

    $labels = array(
        'name'               => 'Medarbetare',
        'singular_name'      => 'Medarbetare',
        'menu_name'          => 'Medarbetare',
        'add_new'            => 'Lägg till medarbetare',
        'add_new_item'       => 'Lägg till ny medarbetare',
        'edit_item'          => 'Redigera medarbetare',
        'new_item'           => 'Ny medarbetare',
        'view_item'          => 'Visa medarbetare',
        'search_items'       => 'Sök medarbetare',
        'not_found'          => 'Inga medarbetare hittades',
        'not_found_in_trash' => 'Inga medarbetare i papperskorgen'
    );

    register_post_type('team_member', array(
        'labels'             => $labels,
        'public'             => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-groups',
        'supports'           => array(
            'title',
            'editor',
            'excerpt',
            'thumbnail',
            'revisions'
        ),
        'has_archive'        => true,
        'rewrite'            => array(
            'slug' => 'medarbetare'
        ),
        'menu_position'      => 21
    ));
}


/**
 * 3. Erbjudanden och puffar
 *
 * Används för kampanjer, aktuella erbjudanden
 * och andra viktiga meddelanden på startsidan.
 */
function sound_studio_register_offers() {

    $labels = array(
        'name'               => 'Erbjudanden',
        'singular_name'      => 'Erbjudande',
        'menu_name'          => 'Erbjudanden',
        'add_new'            => 'Lägg till erbjudande',
        'add_new_item'       => 'Lägg till nytt erbjudande',
        'edit_item'          => 'Redigera erbjudande',
        'new_item'           => 'Nytt erbjudande',
        'view_item'          => 'Visa erbjudande',
        'search_items'       => 'Sök erbjudanden',
        'not_found'          => 'Inga erbjudanden hittades',
        'not_found_in_trash' => 'Inga erbjudanden i papperskorgen'
    );

    register_post_type('studio_offer', array(
        'labels'             => $labels,
        'public'             => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-megaphone',
        'supports'           => array(
            'title',
            'editor',
            'excerpt',
            'thumbnail',
            'revisions'
        ),
        'has_archive'        => true,
        'rewrite'            => array(
            'slug' => 'erbjudanden'
        ),
        'menu_position'      => 22
    ));
}


/**
 * 4. Registrera innehållstyperna
 */
function sound_studio_register_post_types() {

    sound_studio_register_services();
    sound_studio_register_team();
    sound_studio_register_offers();

}

add_action('init', 'sound_studio_register_post_types');