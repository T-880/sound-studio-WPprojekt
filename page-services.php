<?php
/**
 * Mall för Services-sidan.
 */

get_header();

$page_id = get_queried_object_id();

// 01 – Services Hero
$hero_eyebrow = get_field('services_hero_eyebrow', $page_id);
$hero_heading = get_field('services_hero_heading', $page_id);
$hero_description = get_field('services_hero_description', $page_id);

// 02 – Plan Your Session
$plan_eyebrow = get_field('plan_eyebrow', $page_id);
$plan_heading = get_field('plan_heading', $page_id);
$plan_description = get_field('plan_description', $page_id);

// 03 – Contact CTA
$cta_eyebrow = get_field('services_cta_eyebrow', $page_id);
$cta_heading = get_field('services_cta_heading', $page_id);
$cta_description = get_field('services_cta_description', $page_id);
$cta_button_text = get_field('services_cta_button_text', $page_id);
$cta_button_url = get_field('services_cta_button_url', $page_id);
?>

<main class="services-page">

    <!-- 01 / SERVICES HERO -->
    <section class="services-hero section">
        <div class="container">

            <?php if ($hero_eyebrow): ?>
                <p class="eyebrow">
                    <?php echo esc_html($hero_eyebrow); ?>
                </p>
            <?php endif; ?>

            <div class="services-hero-grid">

                <?php if ($hero_heading): ?>
                    <h1>
                        <?php echo nl2br(esc_html($hero_heading)); ?>
                    </h1>
                <?php endif; ?>

                <?php if ($hero_description): ?>
                    <p class="services-hero-description">
                        <?php echo esc_html($hero_description); ?>
                    </p>
                <?php endif; ?>

            </div>

        </div>
    </section>


    <!-- 02 / SERVICE CARDS -->
    <section class="services-list section">
        <div class="container">

            <?php
            $service_query = new WP_Query(array(
                'post_type' => 'service',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'orderby' => 'menu_order',
                'order' => 'ASC'
            ));
            ?>

            <?php if ($service_query->have_posts()): ?>

                <div class="services-page-grid">

                    <?php while ($service_query->have_posts()):
                        $service_query->the_post(); ?>

                        <?php
                        $service_number = get_field('service_number');
                        $service_short_description = get_field('service_short_description');
                        $service_category = get_field('service_category');
                        $service_button_text = get_field('service_button_text');
                        $service_button_url = get_field('service_button_url');
                        ?>

                        <article class="services-page-card">

                            <?php if (has_post_thumbnail()): ?>
                                <div class="services-page-card-image">
                                    <?php the_post_thumbnail('large'); ?>
                                </div>
                            <?php endif; ?>

                            <div class="services-page-card-content">

                                <div class="services-page-card-meta">

                                    <?php if ($service_number): ?>
                                        <span>
                                            <?php echo esc_html($service_number); ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if ($service_category): ?>
                                        <span>
                                            <?php echo esc_html($service_category); ?>
                                        </span>
                                    <?php endif; ?>

                                </div>

                                <h2>
                                    <?php the_title(); ?>
                                </h2>

                                <?php if ($service_short_description): ?>
                                    <p>
                                        <?php echo esc_html($service_short_description); ?>
                                    </p>
                                <?php endif; ?>

                                <?php if ($service_button_text && $service_button_url): ?>
                                    <a class="button outline" href="<?php echo esc_url($service_button_url); ?>">
                                        <?php echo esc_html($service_button_text); ?> ↗
                                    </a>
                                <?php endif; ?>

                            </div>

                        </article>

                    <?php endwhile; ?>

                </div>

            <?php else: ?>

                <p>No services have been added yet.</p>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>
    </section>


    <!-- 03 / PLAN YOUR SESSION -->
    <section class="plan-session section">
        <div class="container plan-session-box">

            <div class="plan-session-content">

                <?php if ($plan_eyebrow): ?>
                    <p class="eyebrow">
                        <?php echo esc_html($plan_eyebrow); ?>
                    </p>
                <?php endif; ?>

                <?php if ($plan_heading): ?>
                    <h2>
                        <?php echo esc_html($plan_heading); ?>
                    </h2>
                <?php endif; ?>

            </div>

            <?php if ($plan_description): ?>
                <p class="plan-session-description">
                    <?php echo esc_html($plan_description); ?>
                </p>
            <?php endif; ?>

        </div>
    </section>


    <!-- 04 / CONTACT CTA -->
    <section class="services-cta section">
        <div class="container about-cta-box">

            <div class="about-cta-content">

                <?php if ($cta_eyebrow): ?>
                    <p class="eyebrow">
                        <?php echo esc_html($cta_eyebrow); ?>
                    </p>
                <?php endif; ?>

                <?php if ($cta_heading): ?>
                    <h2>
                        <?php echo nl2br(esc_html($cta_heading)); ?>
                    </h2>
                <?php endif; ?>

                <?php if ($cta_description): ?>
                    <p>
                        <?php echo esc_html($cta_description); ?>
                    </p>
                <?php endif; ?>

            </div>

            <?php if ($cta_button_text && $cta_button_url): ?>
                <a class="button purple" href="<?php echo esc_url($cta_button_url); ?>">
                    <?php echo esc_html($cta_button_text); ?> ↗
                </a>
            <?php endif; ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>