<?php
/**
 * Template part: Blog post card
 * @package Logistiq
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-card' ); ?> itemscope itemtype="https://schema.org/Article">
    <div class="blog-card__image">
        <?php logistiq_post_thumbnail( 'logistiq-blog' ); ?>
        <div class="blog-card__date">
            <span class="blog-card__day"><?php echo esc_html( get_the_date( 'd' ) ); ?></span>
            <span class="blog-card__month"><?php echo esc_html( get_the_date( 'M' ) ); ?></span>
        </div>
    </div>
    <div class="blog-card__body">
        <div class="blog-card__meta">
            <span class="blog-card__author"><?php logistiq_posted_by(); ?></span>
            <span class="blog-card__comments"><?php logistiq_comment_count(); ?></span>
        </div>
        <h3 class="blog-card__title" itemprop="headline"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <p class="blog-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 16 ) ); ?></p>
        <a href="<?php the_permalink(); ?>" class="blog-card__link"><?php esc_html_e( 'Read More', 'logistiq' ); ?> →</a>
    </div>
</article>
