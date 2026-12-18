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

            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                <?php
                if (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    ?>
                    <span>◈</span> SOUND STUDIO
                    <?php
                }
                ?>
            </a>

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

            <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="small-button">
                BOOK A SESSION ↗
            </a>

            <button class="menu-toggle" aria-label="Öppna meny" aria-expanded="false" aria-controls="primary-menu">

                <span></span>
                <span></span>
                <span></span>

            </button>

        </div>
    </header>