<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <?php wp_body_open(); ?>

    <header class="header">
        <div class="container nav">

            <?php if (has_custom_logo()): ?>
                <div class="logo">
                    <?php the_custom_logo(); ?>
                </div>
            <?php else: ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                    <span>◈</span> SOUND STUDIO
                </a>
            <?php endif; ?>

            <nav class="main-navigation" aria-label="Huvudmeny">

                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'primary-menu',
                    'fallback_cb' => false
                ));
                ?>

            </nav>

            <?php
            $front_page_id = get_option('page_on_front');

            $header_button_text = get_field('header_button_text', $front_page_id);
            $header_button_url = get_field('header_button_url', $front_page_id);
            ?>

            <?php if ($header_button_text && $header_button_url): ?>
                <a href="<?php echo esc_url($header_button_url); ?>" class="small-button">
                    <?php echo esc_html($header_button_text); ?> ↗
                </a>
            <?php endif; ?>

            <button class="menu-toggle" aria-label="Öppna meny" aria-expanded="false" aria-controls="primary-menu">

                <span></span>
                <span></span>
                <span></span>

            </button>

        </div>
    </header>