<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content">
    Hoppa till innehållet
</a>

<header class="header">

    <div class="container nav">

        <!-- LOGO -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
            <span>◈</span> SOUND STUDIO
        </a>

        <!-- MOBILE MENU BUTTON -->
        <button
            class="menu-toggle"
            aria-label="Öppna meny"
            aria-expanded="false"
            aria-controls="site-navigation"
            type="button"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- MAIN NAVIGATION -->
        <nav
            id="site-navigation"
            class="main-navigation"
            aria-label="Huvudmeny"
        >

            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'primary-menu',
                'fallback_cb'    => false
            ));
            ?>

        </nav>

        <!-- BOOKING BUTTON -->
        <a
            href="<?php echo esc_url(home_url('/kontakt/')); ?>"
            class="small-button"
        >
            BOOK A SESSION ↗
        </a>

    </div>

</header>