<?php
/**
 * Mall för The Studio-sidan.
 */

get_header();

$page_id = get_queried_object_id();

// 01 – The Studio Hero
$hero_eyebrow = get_field('the_studio_hero_eyebrow', $page_id);
$hero_heading = get_field('the_studio_hero_heading', $page_id);
$hero_description = get_field('the_studio_hero_description', $page_id);
$hero_image = get_field('the_studio_hero_image', $page_id);
$hero_image_label = get_field('the_studio_hero_image_label', $page_id);

// 02 – Rooms & Equipment
$rooms_eyebrow = get_field('rooms_eyebrow', $page_id);
$rooms_heading = get_field('rooms_heading', $page_id);
$rooms_description = get_field('rooms_description', $page_id);

// Live Room
$live_room_image = get_field('live_room_image', $page_id);
$live_room_title = get_field('live_room_title', $page_id);
$live_room_description = get_field('live_room_description', $page_id);

// Mixing Console
$mixing_console_image = get_field('mixing_console_image', $page_id);
$mixing_console_title = get_field('mixing_console_title', $page_id);
$mixing_console_description = get_field('mixing_console_description', $page_id);

// Analog Outboard
$analog_outboard_image = get_field('analog_outboard_image', $page_id);
$analog_outboard_title = get_field('analog_outboard_title', $page_id);
$analog_outboard_description = get_field('analog_outboard_description', $page_id);

// 03 – Contact CTA
$cta_eyebrow = get_field('the_studio_cta_eyebrow', $page_id);
$cta_heading = get_field('the_studio_cta_heading', $page_id);
$cta_description = get_field('the_studio_cta_description', $page_id);
$cta_button_text = get_field('the_studio_cta_button_text', $page_id);
$cta_button_url = get_field('the_studio_cta_button_url', $page_id);
?>

<main class="the-studio-page">


    <!-- 01 / THE STUDIO HERO -->
    <section class="the-studio-hero section">

        <div class="container the-studio-hero-grid">

            <div class="the-studio-hero-content">

                <?php if ($hero_eyebrow) : ?>
                    <p class="eyebrow">
                        <?php echo esc_html($hero_eyebrow); ?>
                    </p>
                <?php endif; ?>

                <?php if ($hero_heading) : ?>
                    <?php
                    $hero_heading_lines = preg_split(
                        '/\r\n|\r|\n/',
                        trim($hero_heading)
                    );
                    ?>

                    <h1>
                        <?php echo esc_html($hero_heading_lines[0]); ?>

                        <?php if (!empty($hero_heading_lines[1])) : ?>
                            <span>
                                <?php echo esc_html($hero_heading_lines[1]); ?>
                            </span>
                        <?php endif; ?>
                    </h1>
                <?php endif; ?>

                <?php if ($hero_description) : ?>
                    <p class="the-studio-hero-description">
                        <?php echo esc_html($hero_description); ?>
                    </p>
                <?php endif; ?>

            </div>


            <?php if ($hero_image) : ?>
                <div class="the-studio-hero-image">

                    <img
                        src="<?php echo esc_url($hero_image['url']); ?>"
                        alt="<?php echo esc_attr($hero_image['alt']); ?>"
                    >

                    <?php if ($hero_image_label) : ?>
                        <span class="the-studio-image-label">
                            <?php echo esc_html($hero_image_label); ?>
                        </span>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

        </div>

    </section>


    <!-- 02 / ROOMS & EQUIPMENT -->
    <section class="rooms-equipment section">

        <div class="container">

            <div class="rooms-equipment-intro">

                <div class="rooms-equipment-heading">

                    <?php if ($rooms_eyebrow) : ?>
                        <p class="eyebrow">
                            <?php echo esc_html($rooms_eyebrow); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($rooms_heading) : ?>
                        <h2>
                            <?php echo esc_html($rooms_heading); ?>
                        </h2>
                    <?php endif; ?>

                </div>

                <?php if ($rooms_description) : ?>
                    <p class="rooms-equipment-description">
                        <?php echo esc_html($rooms_description); ?>
                    </p>
                <?php endif; ?>

            </div>


            <div class="rooms-equipment-grid">


                <!-- LIVE ROOM -->
                <article class="room-card">

                    <?php if ($live_room_image) : ?>
                        <div class="room-card-image">

                            <img
                                src="<?php echo esc_url($live_room_image['url']); ?>"
                                alt="<?php echo esc_attr($live_room_image['alt']); ?>"
                            >

                        </div>
                    <?php endif; ?>

                    <div class="room-card-content">

                        <span class="room-card-number">01 /</span>

                        <?php if ($live_room_title) : ?>
                            <h3>
                                <?php echo esc_html($live_room_title); ?>
                            </h3>
                        <?php endif; ?>

                        <?php if ($live_room_description) : ?>
                            <p>
                                <?php echo esc_html($live_room_description); ?>
                            </p>
                        <?php endif; ?>

                    </div>

                </article>


                <!-- MIXING CONSOLE -->
                <article class="room-card">

                    <?php if ($mixing_console_image) : ?>
                        <div class="room-card-image">

                            <img
                                src="<?php echo esc_url($mixing_console_image['url']); ?>"
                                alt="<?php echo esc_attr($mixing_console_image['alt']); ?>"
                            >

                        </div>
                    <?php endif; ?>

                    <div class="room-card-content">

                        <span class="room-card-number">02 /</span>

                        <?php if ($mixing_console_title) : ?>
                            <h3>
                                <?php echo esc_html($mixing_console_title); ?>
                            </h3>
                        <?php endif; ?>

                        <?php if ($mixing_console_description) : ?>
                            <p>
                                <?php echo esc_html($mixing_console_description); ?>
                            </p>
                        <?php endif; ?>

                    </div>

                </article>


                <!-- ANALOG OUTBOARD -->
                <article class="room-card">

                    <?php if ($analog_outboard_image) : ?>
                        <div class="room-card-image">

                            <img
                                src="<?php echo esc_url($analog_outboard_image['url']); ?>"
                                alt="<?php echo esc_attr($analog_outboard_image['alt']); ?>"
                            >

                        </div>
                    <?php endif; ?>

                    <div class="room-card-content">

                        <span class="room-card-number">03 /</span>

                        <?php if ($analog_outboard_title) : ?>
                            <h3>
                                <?php echo esc_html($analog_outboard_title); ?>
                            </h3>
                        <?php endif; ?>

                        <?php if ($analog_outboard_description) : ?>
                            <p>
                                <?php echo esc_html($analog_outboard_description); ?>
                            </p>
                        <?php endif; ?>

                    </div>

                </article>


            </div>

        </div>

    </section>


    <!-- 03 / CONTACT CTA -->
    <section class="the-studio-cta section">

        <div class="container about-cta-box">

            <div class="about-cta-content">

                <?php if ($cta_eyebrow) : ?>
                    <p class="eyebrow">
                        <?php echo esc_html($cta_eyebrow); ?>
                    </p>
                <?php endif; ?>

                <?php if ($cta_heading) : ?>
                    <h2>
                        <?php echo nl2br(esc_html($cta_heading)); ?>
                    </h2>
                <?php endif; ?>

                <?php if ($cta_description) : ?>
                    <p>
                        <?php echo esc_html($cta_description); ?>
                    </p>
                <?php endif; ?>

            </div>

            <?php if ($cta_button_text && $cta_button_url) : ?>
                <a
                    class="button purple"
                    href="<?php echo esc_url($cta_button_url); ?>"
                >
                    <?php echo esc_html($cta_button_text); ?> ↗
                </a>
            <?php endif; ?>

        </div>

    </section>


</main>

<?php get_footer(); ?>