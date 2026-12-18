<?php
$front_page_id = get_option('page_on_front');

$footer_description = get_field('footer_description', $front_page_id);
$footer_email = get_field('footer_email', $front_page_id);
$footer_contact_text = get_field('footer_contact_text', $front_page_id);
$footer_instagram_url = get_field('footer_instagram_url', $front_page_id);
$footer_facebook_url = get_field('footer_facebook_url', $front_page_id);
$footer_youtube_url = get_field('footer_youtube_url', $front_page_id);
$footer_bottom_tagline = get_field('footer_bottom_tagline', $front_page_id);

$footer_contact_url = get_field('header_button_url', $front_page_id);
?>

<footer class="footer">

    <div class="container footer-grid">

        <!-- LOGOTYP OCH BESKRIVNING -->
        <div>

            <div class="logo">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>">
                        <span>◈</span> SOUND STUDIO
                    </a>
                <?php endif; ?>
            </div>

            <?php if ($footer_description) : ?>
                <p>
                    <?php echo esc_html($footer_description); ?>
                </p>
            <?php endif; ?>

        </div>


        <!-- EXPLORE -->
        <div>

            <h4>EXPLORE</h4>

            <?php
            wp_nav_menu(array(
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'footer-menu',
                'fallback_cb'    => false
            ));
            ?>

        </div>


        <!-- CONTACT -->
        <div>

            <h4>CONTACT</h4>

            <?php if ($footer_contact_text && $footer_contact_url) : ?>
                <a href="<?php echo esc_url($footer_contact_url); ?>">
                    <?php echo esc_html($footer_contact_text); ?>
                </a>
            <?php endif; ?>

            <?php if ($footer_email) : ?>
                <a href="mailto:<?php echo esc_attr(sanitize_email($footer_email)); ?>">
                    EMAIL US
                </a>
            <?php endif; ?>

        </div>


        <!-- SOCIAL MEDIA -->
        <div>

            <h4>FOLLOW US</h4>

            <?php if ($footer_instagram_url) : ?>
                <a href="<?php echo esc_url($footer_instagram_url); ?>" target="_blank" rel="noopener noreferrer">
                    Instagram ↗
                </a>
            <?php endif; ?>

            <?php if ($footer_facebook_url) : ?>
                <a href="<?php echo esc_url($footer_facebook_url); ?>" target="_blank" rel="noopener noreferrer">
                    Facebook ↗
                </a>
            <?php endif; ?>

            <?php if ($footer_youtube_url) : ?>
                <a href="<?php echo esc_url($footer_youtube_url); ?>" target="_blank" rel="noopener noreferrer">
                    YouTube ↗
                </a>
            <?php endif; ?>

        </div>

    </div>


    <!-- FOOTER BOTTOM -->
    <div class="container footer-bottom">

        <p>
            © <?php echo esc_html(wp_date('Y')); ?>
            <?php echo esc_html(get_bloginfo('name')); ?>. ALL RIGHTS RESERVED.
        </p>

        <?php if ($footer_bottom_tagline) : ?>
            <p>
                <?php echo esc_html($footer_bottom_tagline); ?>
            </p>
        <?php endif; ?>

    </div>

</footer>


<?php wp_footer(); ?>

</body>
</html>