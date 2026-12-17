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

        <!-- LOGOTYP -->
        <a href="<?php echo esc_url(home_url('/')); ?>"
           class="logo"
           aria-label="Sound Studio – startsida">

            <span aria-hidden="true">◈</span>
            SOUND STUDIO

        </a>

        <!-- MOBILMENY -->
        <button
            class="menu-toggle"
            type="button"
            aria-label="Öppna meny"
            aria-expanded="false"
            aria-controls="site-navigation"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- HUVUDNAVIGATION -->
        <nav
            id="site-navigation"
            class="main-navigation"
            aria-label="Huvudnavigation"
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

        <!-- BOKNINGSKNAPP -->
        <a
            href="<?php echo esc_url(home_url('/contact/')); ?>"
            class="small-button"
        >
            BOOK A SESSION ↗
        </a>

    </div>

</header>