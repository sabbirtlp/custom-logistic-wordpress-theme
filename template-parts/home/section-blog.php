<?php
/**
 * Home Section: Blog Cards
 * @package Logistiq
 */
$blog = new WP_Query( [
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'orderby'        => 'date',
    'order'          => 'DESC',
    'ignore_sticky_posts' => true,
] );
?>
<section class="section blog-section" id="blogSection">
    <div class="container">
        <div class="section-header section-header--center" data-animate="fade-up">
            <div class="section-tag section-tag--center">
                <span class="section-tag__icon"></span>
                <span class="section-tag__text"><?php esc_html_e( 'Blog & News', 'logistiq' ); ?></span>
            </div>
        </div>
        <div class="blog__grid" data-animate="fade-up" data-delay="200">
            <?php if ( $blog->have_posts() ) : while ( $blog->have_posts() ) : $blog->the_post(); ?>
            <article class="blog-card" itemscope itemtype="https://schema.org/Article">
                <div class="blog-card__image">
                    <?php logistiq_post_thumbnail( 'logistiq-blog' ); ?>
                    <div class="blog-card__date">
                        <span class="blog-card__day"><?php echo esc_html( get_the_date( 'd' ) ); ?></span>
                        <span class="blog-card__month"><?php echo esc_html( get_the_date( 'M' ) ); ?></span>
                    </div>
                </div>
                <div class="blog-card__body">
                    <div class="blog-card__meta">
                        <span class="blog-card__author">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <?php logistiq_posted_by(); ?>
                        </span>
                        <span class="blog-card__comments">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                            <?php logistiq_comment_count(); ?>
                        </span>
                    </div>
                    <h3 class="blog-card__title" itemprop="headline"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <p class="blog-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 16 ) ); ?></p>
                    <a href="<?php the_permalink(); ?>" class="blog-card__link">
                        <?php esc_html_e( 'Read More', 'logistiq' ); ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </article>
            <?php endwhile; wp_reset_postdata(); else : ?>
            <p class="no-posts"><?php esc_html_e( 'No blog posts yet.', 'logistiq' ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
