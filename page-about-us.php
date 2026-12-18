<?php
/**
 * Mall för "Om oss"-sidan.
 */

get_header();

$page_id = get_queried_object_id();

$hero_eyebrow = get_field('about_hero_eyebrow', $page_id);
$hero_heading = get_field('about_hero_heading', $page_id);
$hero_description = get_field('about_hero_description', $page_id);
$hero_image = get_field('about_hero_image', $page_id);
$hero_image_label = get_field('about_hero_image_label', $page_id);

$team_eyebrow = get_field('team_section_eyebrow', $page_id);
$team_heading = get_field('team_section_heading', $page_id);
$team_description = get_field('team_section_description', $page_id);

$space_eyebrow = get_field('space_eyebrow', $page_id);
$space_heading = get_field('space_heading', $page_id);
$space_description = get_field('space_description', $page_id);
$space_image = get_field('space_image', $page_id);
$space_image_label = get_field('space_image_label', $page_id);
$space_features = get_field('space_features', $page_id);

$cta_eyebrow = get_field('about_cta_eyebrow', $page_id);
$cta_heading = get_field('about_cta_heading', $page_id);
$cta_description = get_field('about_cta_description', $page_id);
$cta_button_text = get_field('about_cta_button_text', $page_id);
$cta_button_url = get_field('about_cta_button_url', $page_id);


// Hjälpfunktion för ACF bilder.
$get_about_image_url = function ($image) {
    if (is_array($image) && !empty($image['url'])) {
        return $image['url'];
    }

    if (is_numeric($image)) {
        return wp_get_attachment_image_url($image, 'full');
    }

    return '';
};
?>

<main class="about-page">

    <!-- 01 / ABOUT HERO -->
    <section class="about-hero section">
        <div class="container">

            <?php if ($hero_eyebrow) : ?>
                <p class="eyebrow">
                    <?php echo esc_html($hero_eyebrow); ?>
                </p>
            <?php endif; ?>

            <?php if ($hero_heading) : ?>
                <h1>
                    <?php echo nl2br(esc_html($hero_heading)); ?>
                </h1>
            <?php endif; ?>

            <?php if ($hero_description) : ?>
                <p class="about-hero-description">
                    <?php echo esc_html($hero_description); ?>
                </p>
            <?php endif; ?>

            <?php
            $hero_image_url = $get_about_image_url($hero_image);
            ?>

            <?php if ($hero_image_url) : ?>
                <div class="about-hero-image">
                    <img
                        src="<?php echo esc_url($hero_image_url); ?>"
                        alt="<?php echo esc_attr($hero_image_label ?: 'Sound Studio recording studio'); ?>"
                    >

                    <?php if ($hero_image_label) : ?>
                        <p class="image-label">
                            <?php echo esc_html($hero_image_label); ?>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        </div>
    </section>


    <!-- 02 / THIS IS US -->
    <section class="about-team section">
        <div class="container">

            <div class="about-section-heading">

                <?php if ($team_eyebrow) : ?>
                    <p class="eyebrow">
                        <?php echo esc_html($team_eyebrow); ?>
                    </p>
                <?php endif; ?>

                <?php if ($team_heading) : ?>
                    <h2>
                        <?php echo esc_html($team_heading); ?>
                    </h2>
                <?php endif; ?>

                <?php if ($team_description) : ?>
                    <p>
                        <?php echo esc_html($team_description); ?>
                    </p>
                <?php endif; ?>

            </div>

            <?php
            $team_query = new WP_Query(array(
                'post_type'      => 'team_member',
                'post_status'    => 'publish',
                'posts_per_page' => 3,
                'meta_key'       => 'team_order',
                'orderby'        => 'meta_value_num',
                'order'          => 'ASC'
            ));
            ?>

            <?php if ($team_query->have_posts()) : ?>

                <div class="about-team-grid">

                    <?php while ($team_query->have_posts()) : $team_query->the_post(); ?>

                        <?php
                        $team_role = get_field('team_role');
                        $team_bio = get_field('team_bio');
                        ?>

                        <article class="about-team-card">

                            <?php if (has_post_thumbnail()) : ?>
                                <div class="team-image">
                                    <?php the_post_thumbnail('large'); ?>
                                </div>
                            <?php endif; ?>

                            <div class="team-card-content">

                                <h3><?php the_title(); ?></h3>

                                <?php if ($team_role) : ?>
                                    <p class="team-role">
                                        <?php echo esc_html($team_role); ?>
                                    </p>
                                <?php endif; ?>

                                <?php if ($team_bio) : ?>
                                    <p class="team-bio">
                                        <?php echo esc_html($team_bio); ?>
                                    </p>
                                <?php endif; ?>

                            </div>

                        </article>

                    <?php endwhile; ?>

                </div>

            <?php else : ?>

                <p>No team members have been added yet.</p>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>
    </section>


    <!-- 03 / THE SPACE -->
    <section class="about-space section">
        <div class="container">

            <?php if ($space_eyebrow) : ?>
                <p class="eyebrow">
                    <?php echo esc_html($space_eyebrow); ?>
                </p>
            <?php endif; ?>

            <div class="about-space-grid">

                <?php
                $space_image_url = $get_about_image_url($space_image);
                ?>

                <?php if ($space_image_url) : ?>
                    <div class="about-space-image">
                        <img
                            src="<?php echo esc_url($space_image_url); ?>"
                            alt="<?php echo esc_attr($space_image_label ?: 'Sound Studio recording space'); ?>"
                        >

                        <?php if ($space_image_label) : ?>
                            <p class="image-label">
                                <?php echo esc_html($space_image_label); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="about-space-content">

                    <?php if ($space_heading) : ?>
                        <h2>
                            <?php echo esc_html($space_heading); ?>
                        </h2>
                    <?php endif; ?>

                    <?php if ($space_description) : ?>
                        <p>
                            <?php echo esc_html($space_description); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($space_features) : ?>
                        <p class="space-features">
                            <?php echo esc_html($space_features); ?>
                        </p>
                    <?php endif; ?>

                </div>

            </div>

        </div>
    </section>


<!-- 04 / CONTACT -->
<section class="about-cta section">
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
            <a class="button purple" href="<?php echo esc_url($cta_button_url); ?>">
                <?php echo esc_html($cta_button_text); ?> ↗
            </a>
        <?php endif; ?>

    </div>
</section>

</main>

<?php get_footer(); ?>