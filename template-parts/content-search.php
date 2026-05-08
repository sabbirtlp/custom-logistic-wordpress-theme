<?php
/**
 * Template part: Search result item
 * @package Logistiq
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'search-result' ); ?>>
    <div class="search-result__body">
        <h3 class="search-result__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <div class="search-result__meta"><?php logistiq_posted_on(); ?> | <?php logistiq_posted_by(); ?></div>
        <p class="search-result__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
    </div>
</article>
