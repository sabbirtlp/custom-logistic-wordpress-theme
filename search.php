<?php
/**
 * Search Results Template
 * @package Logistiq
 */
get_header(); ?>

<section class="page-banner">
    <div class="page-banner__overlay"></div>
    <div class="container">
        <h1 class="page-banner__title"><?php printf( esc_html__( 'Search Results for: %s', 'logistiq' ), '<span>' . get_search_query() . '</span>' ); ?></h1>
        <?php logistiq_breadcrumbs(); ?>
    </div>
</section>

<section class="section blog-archive">
    <div class="container">
        <div class="blog-archive__grid">
            <div class="blog-archive__main">
                <?php if ( have_posts() ) : ?>
                    <div class="posts-grid">
                        <?php while ( have_posts() ) : the_post(); ?>
                            <?php get_template_part( 'template-parts/content', 'search' ); ?>
                        <?php endwhile; ?>
                    </div>
                    <div class="pagination"><?php the_posts_pagination( [ 'mid_size' => 2 ] ); ?></div>
                <?php else : ?>
                <div class="no-results">
                    <h2><?php esc_html_e( 'Nothing Found', 'logistiq' ); ?></h2>
                    <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with different keywords.', 'logistiq' ); ?></p>
                    <?php get_search_form(); ?>
                </div>
                <?php endif; ?>
            </div>
            <aside class="blog-archive__sidebar"><?php get_sidebar(); ?></aside>
        </div>
    </div>
</section>

<?php get_footer();
