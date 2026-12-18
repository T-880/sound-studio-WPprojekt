<?php
get_header();

// Aktuell arkivsida
$paged = max(1, get_query_var('paged'));

// Hämta tre inlägg per sida
$news_query = new WP_Query(array(
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
    'paged'          => $paged,
));

?>

<main class="news-page">

    <?php if ($news_query->have_posts()) : ?>

        <?php
        // =================================
        // 01. LATEST NEWS – FEATURED STORY
        // =================================

        $news_query->the_post();
        ?>

        <section class="news-featured section">
            <div class="container">

                <div class="news-hero-intro">
                    <div>
                        <span class="eyebrow">NEWS / THE JOURNAL</span>
                        <h1>LATEST <span>NEWS.</span></h1>
                    </div>

                    <p class="news-hero-description">
                        Notes from the studio, a closer look at the gear we use,
                        and practical guides for your next session.
                    </p>
                </div>

                <article class="featured-news-card">

                    <a class="featured-news-image" href="<?php the_permalink(); ?>">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('large'); ?>
                        <?php endif; ?>
                    </a>

                    <div class="featured-news-content">

                        <span class="featured-label">FEATURED STORY</span>

                        <div class="news-meta">
                            <span><?php echo get_the_category_list(' / '); ?></span>
                            <span>/</span>
                            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                <?php echo esc_html(get_the_date('d M Y')); ?>
                            </time>
                        </div>

                        <h2><?php the_title(); ?></h2>

                        <p><?php echo esc_html(get_the_excerpt()); ?></p>

                        <a class="button outline" href="<?php the_permalink(); ?>">
                            READ ARTICLE <span>→</span>
                        </a>

                    </div>

                </article>

            </div>
        </section>


        <?php if ($news_query->have_posts()) : ?>

            <!-- =================================
                 02. MORE FROM THE STUDIO
            ================================== -->

            <section class="news-more section">
                <div class="container">

                    <div class="news-more-heading">
                        <span class="eyebrow">02 / FROM THE JOURNAL</span>
                        <h2>MORE FROM THE STUDIO.</h2>
                    </div>

                    <div class="news-grid">

                        <?php while ($news_query->have_posts()) : $news_query->the_post(); ?>

                            <article class="news-card">

                                <a class="news-card-image" href="<?php the_permalink(); ?>">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('large'); ?>
                                    <?php endif; ?>
                                </a>

                                <div class="news-card-content">

                                    <div class="news-meta">
                                        <span><?php echo get_the_category_list(' / '); ?></span>
                                        <span>/</span>
                                        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                            <?php echo esc_html(get_the_date('d M Y')); ?>
                                        </time>
                                    </div>

                                    <h3>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>

                                    <p><?php echo esc_html(get_the_excerpt()); ?></p>

                                    <a class="button outline" href="<?php the_permalink(); ?>">
                                        READ ARTICLE <span>→</span>
                                    </a>

                                </div>

                            </article>

                        <?php endwhile; ?>

                    </div>

                </div>
            </section>

        <?php endif; ?>


        <!-- =================================
             03. PAGINATION
        ================================== -->

        <?php if ($news_query->max_num_pages > 1) : ?>

            <nav class="news-pagination" aria-label="News pages">

                <?php
                echo paginate_links(array(
                    'total'     => $news_query->max_num_pages,
                    'current'   => $paged,
                    'prev_text' => '← NEWER',
                    'next_text' => 'OLDER →',
                    'type'      => 'list',
                ));
                ?>

            </nav>

        <?php endif; ?>

    <?php else : ?>

        <section class="news-empty section">
            <div class="container">
                <h1>NO NEWS YET.</h1>
                <p>Check back soon for updates from the studio.</p>
            </div>
        </section>

    <?php endif; ?>

</main>

<?php
wp_reset_postdata();
get_footer();
?>