<?php
/**
 * The main template file (fallback)
 * @package Logistiq
 */
get_header(); ?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="page-banner__overlay"></div>
    <div class="container">
        <h1 class="page-banner__title"><?php esc_html_e( 'Blog', 'logistiq' ); ?></h1>
        <?php logistiq_breadcrumbs(); ?>
    </div>
</section>

<section class="section blog-archive">
    <div class="container">
        <div class="blog-archive__grid">
            <div class="blog-archive__main">
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                    <?php get_template_part( 'template-parts/content', get_post_type() ); ?>
                <?php endwhile; ?>
                <div class="pagination"><?php the_posts_pagination( [ 'mid_size' => 2, 'prev_text' => '&laquo;', 'next_text' => '&raquo;' ] ); ?></div>
                <?php else : ?>
                    <?php get_template_part( 'template-parts/content', 'none' ); ?>
                <?php endif; ?>
            </div>
            <aside class="blog-archive__sidebar" itemscope itemtype="https://schema.org/WPSideBar">
                <?php get_sidebar(); ?>
            </aside>
        </div>
    </div>
</section>

<?php get_footer();
