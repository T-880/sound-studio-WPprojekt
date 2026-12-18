<?php get_header(); ?>

<main class="single-news-page">

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <article class="single-news-article">

                <div class="container">

                    <!-- Tillbaka till nyhetsarkivet -->
                    <a class="single-news-back" href="<?php echo esc_url(home_url('/news/')); ?>">
                        ← BACK TO NEWS
                    </a>

                    <!-- Artikelhuvud -->
                    <header class="single-news-header">

                        <div class="news-meta">
                            <span><?php echo get_the_category_list(' / '); ?></span>
                            <span>/</span>
                            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                <?php echo esc_html(get_the_date('d M Y')); ?>
                            </time>
                        </div>

                        <h1><?php the_title(); ?></h1>

                        <?php if (has_excerpt()) : ?>
                            <p class="single-news-excerpt">
                                <?php echo esc_html(get_the_excerpt()); ?>
                            </p>
                        <?php endif; ?>

                    </header>

                    <!-- Utvald bild -->
                    <?php if (has_post_thumbnail()) : ?>

                        <div class="single-news-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>

                    <?php endif; ?>

                    <!-- Artikeltext -->
                    <div class="single-news-content">
                        <?php the_content(); ?>
                    </div>

                    <!-- Föregående och nästa artikel -->
                    <nav class="single-news-navigation">

                        <div class="single-news-nav-item">
                            <?php previous_post_link('%link', '← PREVIOUS ARTICLE'); ?>
                        </div>

                        <div class="single-news-nav-item">
                            <?php next_post_link('%link', 'NEXT ARTICLE →'); ?>
                        </div>

                    </nav>

                </div>

            </article>

        <?php endwhile; ?>

    <?php endif; ?>

</main>

<?php get_footer(); ?>