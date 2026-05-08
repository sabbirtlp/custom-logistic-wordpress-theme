<?php
/**
 * Page Template
 * @package Logistiq
 */
get_header(); ?>

<section class="page-banner">
    <div class="page-banner__overlay"></div>
    <div class="container">
        <h1 class="page-banner__title"><?php the_title(); ?></h1>
        <?php logistiq_breadcrumbs(); ?>
    </div>
</section>

<section class="section page-content">
    <div class="container">
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="entry-content">
                <?php the_content(); ?>
                <?php wp_link_pages( [ 'before' => '<div class="page-links">', 'after' => '</div>' ] ); ?>
            </div>
        </article>
        <?php endwhile; endif; ?>
    </div>
</section>

<?php get_footer();
