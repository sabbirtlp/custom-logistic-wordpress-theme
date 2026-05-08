<?php
/**
 * Template part: No posts found
 * @package Logistiq
 */
?>
<div class="no-results">
    <h2><?php esc_html_e( 'Nothing Found', 'logistiq' ); ?></h2>
    <?php if ( is_search() ) : ?>
        <p><?php esc_html_e( 'Sorry, no results matched your search terms.', 'logistiq' ); ?></p>
        <?php get_search_form(); ?>
    <?php else : ?>
        <p><?php esc_html_e( 'It seems we can\'t find what you\'re looking for.', 'logistiq' ); ?></p>
    <?php endif; ?>
</div>
