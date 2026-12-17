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
            <span>◈</span> SOUND STUDIO
        </a>

        <button
            class="menu-toggle"
            aria-label="Öppna meny"
            aria-expanded="false"
            aria-controls="site-navigation"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav id="site-navigation" class="main-navigation">

            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'primary-menu',
                'fallback_cb'    => false
            ));
            ?>

        </nav>

        <a href="<?php echo esc_url(home_url('/kontakt/')); ?>"
           class="small-button">
            BOOK A SESSION ↗
        </a>

    </div>

</header>
</body>
</html>