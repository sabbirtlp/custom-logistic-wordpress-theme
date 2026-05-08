<?php
/**
 * Single Post Template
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

<section class="section single-post">
    <div class="container">
        <div class="blog-archive__grid">
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post__article' ); ?> itemscope itemtype="https://schema.org/Article">
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

                <?php logistiq_post_thumbnail( 'logistiq-hero' ); ?>

                <div class="single-post__meta">
                    <span class="single-post__date">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        <?php logistiq_posted_on(); ?>
                    </span>
                    <span class="single-post__author">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <?php logistiq_posted_by(); ?>
                    </span>
                    <?php logistiq_entry_categories(); ?>
                </div>

                <div class="single-post__content entry-content" itemprop="articleBody">
                    <?php the_content(); ?>
                    <?php wp_link_pages( [ 'before' => '<div class="page-links">', 'after' => '</div>' ] ); ?>
                </div>

                <div class="single-post__tags">
                    <?php the_tags( '<div class="tag-list"><span>Tags:</span>', '', '</div>' ); ?>
                </div>

                <div class="single-post__nav">
                    <?php
                    $prev = get_previous_post();
                    $next = get_next_post();
                    if ( $prev ) : ?>
                    <a href="<?php echo esc_url( get_permalink( $prev ) ); ?>" class="post-nav post-nav--prev">
                        <span class="post-nav__label">&laquo; <?php esc_html_e( 'Previous', 'logistiq' ); ?></span>
                        <span class="post-nav__title"><?php echo esc_html( $prev->post_title ); ?></span>
                    </a>
                    <?php endif; if ( $next ) : ?>
                    <a href="<?php echo esc_url( get_permalink( $next ) ); ?>" class="post-nav post-nav--next">
                        <span class="post-nav__label"><?php esc_html_e( 'Next', 'logistiq' ); ?> &raquo;</span>
                        <span class="post-nav__title"><?php echo esc_html( $next->post_title ); ?></span>
                    </a>
                    <?php endif; ?>
                </div>

                <?php endwhile; endif; ?>

                <?php if ( comments_open() || get_comments_number() ) comments_template(); ?>
            </article>
            <aside class="blog-archive__sidebar"><?php get_sidebar(); ?></aside>
        </div>
    </div>
</section>

<?php get_footer();
