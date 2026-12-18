<?php
/*
Kontaktsida mall för Sound Studio WordPress-temat.
*/

get_header();

$eyebrow = get_field('contact_hero_eyebrow');
$heading = get_field('contact_heading_line');
$intro = get_field('contact_intro');

$email_eyebrow = get_field('contact_email_eyebrow');
$email = get_field('contact_email');
$email_note = get_field('contact_email_note');

$studio_image = get_field('contact_studio_image');
$studio_image_alt = get_field('contact_studio_image_alt');

$form_heading = get_field('contact_form_heading');
$form_description = get_field('contact_form_description');
$form_shortcode = get_field('contact_form_shortcode');
?>

<main class="contact-page">

    <div class="container contact-layout">

        <!-- VÄNSTERKOLUMN -->
        <div class="contact-left-column">

            <section class="contact-info">

                <?php if ($eyebrow): ?>
                    <p class="eyebrow">
                        <?php echo esc_html($eyebrow); ?>
                    </p>
                <?php endif; ?>

                <?php if ($heading): ?>
                    <?php
                    $heading_lines = explode("\n", str_replace("\r", '', $heading));
                    ?>

                    <h1>
                        <?php echo esc_html($heading_lines[0]); ?>

                        <?php if (!empty($heading_lines[1])): ?>
                            <br>
                            <span><?php echo esc_html($heading_lines[1]); ?></span>
                        <?php endif; ?>
                    </h1>
                <?php endif; ?>

                <?php if ($intro): ?>
                    <p class="contact-intro">
                        <?php echo esc_html($intro); ?>
                    </p>
                <?php endif; ?>

                <div class="contact-divider"></div>

                <div class="contact-email">

                    <?php if ($email_eyebrow): ?>
                        <p class="eyebrow">
                            <?php echo esc_html($email_eyebrow); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($email): ?>
                        <a href="mailto:<?php echo esc_attr($email); ?>">
                            <?php echo esc_html($email); ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($email_note): ?>
                        <p><?php echo esc_html($email_note); ?></p>
                    <?php endif; ?>

                </div>

            </section>

            <?php if ($studio_image): ?>
                <div class="contact-studio-image">
                    <img
                        src="<?php echo esc_url($studio_image['url']); ?>"
                        alt="<?php echo esc_attr($studio_image_alt ?: $studio_image['alt']); ?>"
                    >
                </div>
            <?php endif; ?>

        </div>


        <!-- HÖGERKOLUMN -->
        <section class="contact-form-section">

            <?php if ($form_heading): ?>
                <h2><?php echo esc_html($form_heading); ?></h2>
            <?php endif; ?>

            <?php if ($form_description): ?>
                <p class="contact-form-description">
                    <?php echo esc_html($form_description); ?>
                </p>
            <?php endif; ?>

            <div class="contact-form-divider"></div>

            <?php
            if ($form_shortcode) {
                echo do_shortcode($form_shortcode);
            }
            ?>

        </section>

    </div>

</main>

<?php get_footer(); ?>