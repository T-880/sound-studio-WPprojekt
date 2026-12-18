<?php
get_header();

// Hämta de tre senaste publicerade inläggen
$news_query = new WP_Query(array(
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
));
?>

<main class="news-page">

    <?php if ($news_query->have_posts()) : ?>

        <?php
        // News Hero och Featured Story
        ?>

        <section class="news-featured section">
            <div class="container">
                <!-- Featured story kommer här -->
            </div>
        </section>

        <section class="news-more section">
            <div class="container">
                <!-- More From the Studio kommer här -->
            </div>
        </section>

    <?php endif; ?>

</main>

<?php
wp_reset_postdata();
get_footer();
?>