<?php
/**
 * Archive Template
 * @package Logistiq
 */
get_header(); ?>

<section class="page-banner">
    <div class="page-banner__overlay"></div>
    <div class="container">
        <h1 class="page-banner__title"><?php the_archive_title(); ?></h1>
        <?php logistiq_breadcrumbs(); ?>
    </div>
</section>

<section class="section blog-archive">
    <div class="container">
        <div class="blog-archive__grid">
            <div class="blog-archive__main">
                <?php if ( have_posts() ) : ?>
                    <?php the_archive_description( '<div class="archive-desc">', '</div>' ); ?>
                    <div class="posts-grid">
                        <?php while ( have_posts() ) : the_post(); ?>
                            <?php get_template_part( 'template-parts/content', get_post_type() ); ?>
                        <?php endwhile; ?>
                    </div>
                    <div class="pagination"><?php the_posts_pagination( [ 'mid_size' => 2, 'prev_text' => '&laquo;', 'next_text' => '&raquo;' ] ); ?></div>
                <?php else : ?>
                    <?php get_template_part( 'template-parts/content', 'none' ); ?>
                <?php endif; ?>
            </div>
            <aside class="blog-archive__sidebar"><?php get_sidebar(); ?></aside>
        </div>
    </div>
</section>

<?php get_footer();
