<?php
/**
 * Front Page – Sound Studio
 *
 * Startsidan för Sound Studio WordPress Theme.
 */

get_header();
?>

<main id="main-content">

    <!-- HERO -->
    <?php
    $hero_eyebrow = get_field('hero_eyebrow');
    $hero_title = get_field('hero_title');
    $hero_description = get_field('hero_description');

    $hero_image = get_field('hero_image');
    $hero_image_label = get_field('hero_image_label');

    $hero_button_primary_text = get_field('hero_button_primary_text');
    $hero_button_primary_url = get_field('hero_button_primary_url');

    $hero_button_secondary_text = get_field('hero_button_secondary_text');
    $hero_button_secondary_url = get_field('hero_button_secondary_url');

    // Hantera bildfältet (Image Array eller bild-ID)
    $image_url = '';
    $image_alt = '';

    if (is_array($hero_image)) {
        $image_url = $hero_image['url'] ?? '';
        $image_alt = $hero_image['alt'] ?? '';
    } elseif (is_numeric($hero_image)) {
        $image_data = wp_get_attachment_image_src($hero_image, 'full');

        if ($image_data) {
            $image_url = $image_data[0];
            $image_alt = get_post_meta($hero_image, '_wp_attachment_image_alt', true);
        }
    }

    // Dela upp rubriken rad för rad
    $title_lines = preg_split('/\r\n|\r|\n/', trim((string) $hero_title));
    $last_line = array_pop($title_lines);
    ?>

    <section class="hero" id="home">
        <div class="container hero-grid">

            <div>
                <?php if ($hero_eyebrow): ?>
                    <p class="eyebrow">
                        <?php echo esc_html($hero_eyebrow); ?>
                    </p>
                <?php endif; ?>

                <?php if ($hero_title): ?>
                    <h1>
                        <?php foreach ($title_lines as $line): ?>
                            <?php echo esc_html($line); ?><br>
                        <?php endforeach; ?>
                        <span><?php echo esc_html($last_line); ?></span>
                    </h1>
                <?php endif; ?>

                <?php if ($hero_description): ?>
                    <p class="hero-text">
                        <?php echo esc_html($hero_description); ?>
                    </p>
                <?php endif; ?>

                <div class="buttons">
                    <?php if ($hero_button_primary_text && $hero_button_primary_url): ?>
                        <a href="<?php echo esc_url($hero_button_primary_url); ?>" class="button purple">
                            <?php echo esc_html($hero_button_primary_text); ?> ↗
                        </a>
                    <?php endif; ?>

                    <?php if ($hero_button_secondary_text && $hero_button_secondary_url): ?>
                        <a href="<?php echo esc_url($hero_button_secondary_url); ?>" class="button outline">
                            <?php echo esc_html($hero_button_secondary_text); ?> →
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($image_url): ?>
                <div class="hero-image">
                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>">

                    <?php if ($hero_image_label): ?>
                        <span class="image-label">
                            <?php echo esc_html($hero_image_label); ?>
                        </span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </section>


    <!-- SERVICES -->
    <section class="services section" id="services">
        <div class="container">

            <?php
            $services_eyebrow = get_field('services_eyebrow');
            $services_intro = get_field('services_intro');
            $services_heading = get_field('services_heading');
            ?>

            <div class="intro">
                <?php if ($services_eyebrow): ?>
                    <p class="eyebrow">
                        <?php echo esc_html($services_eyebrow); ?>
                    </p>
                <?php endif; ?>

                <?php if ($services_intro): ?>
                    <p>
                        <?php echo esc_html($services_intro); ?>
                    </p>
                <?php endif; ?>
            </div>

            <?php if ($services_heading): ?>
                <h2>
                    <?php echo nl2br(esc_html($services_heading)); ?>
                </h2>
            <?php endif; ?>

            <div class="service-grid">

                <?php
                $service_query = new WP_Query(array(
                    'post_type' => 'service',
                    'post_status' => 'publish',
                    'posts_per_page' => -1,
                    'orderby' => 'menu_order title',
                    'order' => 'ASC'
                ));

                if ($service_query->have_posts()):

                    while ($service_query->have_posts()):
                        $service_query->the_post();

                        $service_id = get_the_ID();

                        // ACF-fält
                        $service_number = get_field('service_number', $service_id);
                        $service_category = get_field('service_category', $service_id);
                        $service_description = get_field('service_short_description', $service_id);
                        $service_button_text = get_field('service_button_text', $service_id);
                        $service_button_url = get_field('service_button_url', $service_id);

                        // Reservlösning om kort beskrivning saknas
                        if (!$service_description) {
                            $service_description = get_the_excerpt();
                        }
                        ?>

                        <article class="service-card">

                            <?php if (has_post_thumbnail()): ?>
                                <?php
                                the_post_thumbnail('large', array(
                                    'alt' => get_the_title()
                                ));
                                ?>
                            <?php endif; ?>

                            <div class="card-content">

                                <small>
                                    <?php
                                    echo esc_html($service_number ?: '—');
                                    ?>

                                    /

                                    <?php
                                    echo esc_html($service_category ?: 'SERVICE');
                                    ?>
                                </small>

                                <h3><?php the_title(); ?></h3>

                                <?php if ($service_description): ?>
                                    <p>
                                        <?php echo esc_html($service_description); ?>
                                    </p>
                                <?php endif; ?>

                                <?php if ($service_button_text && $service_button_url): ?>
                                    <a href="<?php echo esc_url($service_button_url); ?>" class="button outline">
                                        <?php echo esc_html($service_button_text); ?> →
                                    </a>
                                <?php endif; ?>

                            </div>

                        </article>

                        <?php
                    endwhile;

                    wp_reset_postdata();

                else:
                    ?>

                    <p>Inga tjänster har publicerats ännu.</p>

                <?php endif; ?>

            </div>
        </div>
    </section>


    <!-- ABOUT -->
    <?php
    $about_eyebrow = get_field('about_eyebrow');
    $about_heading = get_field('about_heading');
    $about_description_1 = get_field('about_description_1');
    $about_description_2 = get_field('about_description_2');
    $about_image = get_field('about_image');
    $about_button_text = get_field('about_button_text');
    $about_button_url = get_field('about_button_url');

    // Hantera ACF-bilden
    $about_image_url = '';
    $about_image_alt = '';

    if (is_array($about_image)) {
        $about_image_url = $about_image['url'] ?? '';
        $about_image_alt = $about_image['alt'] ?? '';
    } elseif (is_numeric($about_image)) {
        $about_image_data = wp_get_attachment_image_src($about_image, 'full');

        if ($about_image_data) {
            $about_image_url = $about_image_data[0];
            $about_image_alt = get_post_meta($about_image, '_wp_attachment_image_alt', true);
        }
    }
    ?>

    <section class="about section" id="about">
        <div class="container about-grid">

            <?php if ($about_image_url): ?>
                <img src="<?php echo esc_url($about_image_url); ?>" alt="<?php echo esc_attr($about_image_alt); ?>">
            <?php endif; ?>

            <div>
                <?php if ($about_eyebrow): ?>
                    <p class="eyebrow">
                        <?php echo esc_html($about_eyebrow); ?>
                    </p>
                <?php endif; ?>

                <?php if ($about_heading): ?>
                    <h2>
                        <?php echo nl2br(esc_html($about_heading)); ?>
                    </h2>
                <?php endif; ?>

                <?php if ($about_description_1): ?>
                    <p>
                        <?php echo esc_html($about_description_1); ?>
                    </p>
                <?php endif; ?>

                <?php if ($about_description_2): ?>
                    <p>
                        <?php echo esc_html($about_description_2); ?>
                    </p>
                <?php endif; ?>

                <?php if ($about_button_text && $about_button_url): ?>
                    <a href="<?php echo esc_url($about_button_url); ?>" class="button outline">
                        <?php echo esc_html($about_button_text); ?> →
                    </a>
                <?php endif; ?>
            </div>

        </div>
    </section>


    <!-- THE STUDIO -->
    <?php
    $studio_eyebrow = get_field('studio_eyebrow');
    $studio_intro = get_field('studio_intro');
    $studio_heading = get_field('studio_heading');

    $studio_main_image = get_field('studio_main_image');
    $studio_main_label = get_field('studio_main_label');

    $studio_control_image = get_field('studio_control_image');
    $studio_control_label = get_field('studio_control_label');

    $studio_recording_image = get_field('studio_recording_image');
    $studio_recording_label = get_field('studio_recording_label');

    // Funktion för att hantera ACF-bilder
    $get_studio_image = function ($image) {
        if (is_array($image)) {
            return array(
                'url' => $image['url'] ?? '',
                'alt' => $image['alt'] ?? ''
            );
        }

        if (is_numeric($image)) {
            $image_data = wp_get_attachment_image_src($image, 'full');

            if ($image_data) {
                return array(
                    'url' => $image_data[0],
                    'alt' => get_post_meta($image, '_wp_attachment_image_alt', true)
                );
            }
        }

        return array(
            'url' => '',
            'alt' => ''
        );
    };

    $main_image_data = $get_studio_image($studio_main_image);
    $control_image_data = $get_studio_image($studio_control_image);
    $recording_image_data = $get_studio_image($studio_recording_image);
    ?>

    <section class="studio section" id="studio">
        <div class="container">

            <div class="intro">
                <?php if ($studio_eyebrow): ?>
                    <p class="eyebrow">
                        <?php echo esc_html($studio_eyebrow); ?>
                    </p>
                <?php endif; ?>

                <?php if ($studio_intro): ?>
                    <p>
                        <?php echo esc_html($studio_intro); ?>
                    </p>
                <?php endif; ?>
            </div>

            <?php if ($studio_heading): ?>
                <h2><?php echo esc_html($studio_heading); ?></h2>
            <?php endif; ?>

            <div class="gallery">

                <?php if ($main_image_data['url']): ?>
                    <div class="gallery-main">
                        <img src="<?php echo esc_url($main_image_data['url']); ?>"
                            alt="<?php echo esc_attr($main_image_data['alt']); ?>">

                        <?php if ($studio_main_label): ?>
                            <span><?php echo esc_html($studio_main_label); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="gallery-side">

                    <?php if ($control_image_data['url']): ?>
                        <div class="gallery-item">
                            <img src="<?php echo esc_url($control_image_data['url']); ?>"
                                alt="<?php echo esc_attr($control_image_data['alt']); ?>">

                            <?php if ($studio_control_label): ?>
                                <span><?php echo esc_html($studio_control_label); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($recording_image_data['url']): ?>
                        <div class="gallery-item">
                            <img src="<?php echo esc_url($recording_image_data['url']); ?>"
                                alt="<?php echo esc_attr($recording_image_data['alt']); ?>">

                            <?php if ($studio_recording_label): ?>
                                <span><?php echo esc_html($studio_recording_label); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                </div>

            </div>
        </div>
    </section>


    <!-- NEWS -->
    <?php
    $news_eyebrow = get_field('news_eyebrow');
    $news_heading = get_field('news_heading');
    $news_button_text = get_field('news_button_text');
    $news_button_url = get_field('news_button_url');

    // Hämta de tre senaste publicerade inläggen
    $news_query = new WP_Query(array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 3,
        'orderby' => 'date',
        'order' => 'DESC'
    ));
    ?>

    <section class="news section" id="news">
        <div class="container">

            <div class="news-heading">

                <div>
                    <?php if ($news_eyebrow): ?>
                        <p class="eyebrow">
                            <?php echo esc_html($news_eyebrow); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($news_heading): ?>
                        <h2><?php echo esc_html($news_heading); ?></h2>
                    <?php endif; ?>
                </div>

                <?php if ($news_button_text): ?>
                    <a href="<?php echo esc_url($news_button_url ?: '#news'); ?>" class="button outline">
                        <?php echo esc_html($news_button_text); ?> →
                    </a>
                <?php endif; ?>

            </div>

            <div class="news-grid">

                <?php if ($news_query->have_posts()): ?>

                    <?php
                    $news_number = 1;

                    while ($news_query->have_posts()):
                        $news_query->the_post();

                        $categories = get_the_category();
                        $news_category = !empty($categories)
                            ? $categories[0]->name
                            : 'NEWS';

                        $news_excerpt = get_the_excerpt();

                        if (!$news_excerpt) {
                            $news_excerpt = wp_trim_words(
                                wp_strip_all_tags(get_the_content()),
                                24
                            );
                        }

                        $thumbnail_id = get_post_thumbnail_id();
                        $thumbnail_alt = $thumbnail_id
                            ? get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true)
                            : '';

                        if (!$thumbnail_alt) {
                            $thumbnail_alt = get_the_title();
                        }
                        ?>

                        <article class="news-card">

                            <?php if (has_post_thumbnail()): ?>
                                <?php
                                the_post_thumbnail('large', array(
                                    'alt' => $thumbnail_alt
                                ));
                                ?>
                            <?php endif; ?>

                            <div>
                                <small>
                                    <?php echo esc_html(strtoupper($news_category)); ?>
                                    /
                                    <?php echo esc_html(sprintf('%02d', $news_number)); ?>
                                </small>

                                <h3>
                                    <a href="<?php echo esc_url(get_permalink()); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                                <?php if ($news_excerpt): ?>
                                    <p>
                                        <?php echo esc_html($news_excerpt); ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                        </article>

                        <?php
                        $news_number++;
                    endwhile;

                    wp_reset_postdata();

                else:
                    ?>

                    <p>Inga nyheter har publicerats ännu.</p>

                <?php endif; ?>

            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <?php
    $contact_eyebrow = get_field('contact_eyebrow');
    $contact_heading = get_field('contact_heading');
    $contact_description = get_field('contact_description');
    $contact_button_text = get_field('contact_button_text');
    $contact_email = get_field('contact_email');
    ?>

    <section class="contact-section" id="contact">
        <div class="container contact-box">
            <div>
                <?php if ($contact_eyebrow): ?>
                    <p class="eyebrow">
                        <?php echo esc_html($contact_eyebrow); ?>
                    </p>
                <?php endif; ?>

                <?php if ($contact_heading): ?>
                    <h2>
                        <?php echo nl2br(esc_html($contact_heading)); ?>
                    </h2>
                <?php endif; ?>

                <?php if ($contact_description): ?>
                    <p>
                        <?php echo esc_html($contact_description); ?>
                    </p>
                <?php endif; ?>
            </div>

            <?php if ($contact_button_text && $contact_email): ?>
                <a href="<?php echo esc_url('mailto:' . sanitize_email($contact_email)); ?>" class="button purple">
                    <?php echo esc_html($contact_button_text); ?> ↗
                </a>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>