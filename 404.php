<?php
/**
 * 404 Error Template
 * @package Logistiq
 */
get_header(); ?>

<section class="error-404-section">
    <div class="container">
        <div class="error-404">
            <div class="error-404__graphic">
                <span class="error-404__number">4</span>
                <div class="error-404__circle">
                    <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="1"><circle cx="12" cy="12" r="10"/><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <span class="error-404__number">4</span>
            </div>
            <h2 class="error-404__title"><?php esc_html_e( 'Page Not Found', 'logistiq' ); ?></h2>
            <p class="error-404__desc"><?php esc_html_e( 'Sorry, the page you are looking for does not exist. It might have been moved or deleted.', 'logistiq' ); ?></p>
            <div class="error-404__actions">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    <?php esc_html_e( 'Back to Home', 'logistiq' ); ?>
                </a>
            </div>
            <div class="error-404__search">
                <?php get_search_form(); ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer();
