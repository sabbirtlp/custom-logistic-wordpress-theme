<?php
/**
 * Home Section: Marquee Banner
 * @package Logistiq
 */
?>
<section class="marquee-section" id="marqueeSection" aria-hidden="true">
    <div class="marquee">
        <div class="marquee__track">
            <?php for ( $i = 0; $i < 8; $i++ ) : ?>
            <div class="marquee__item">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 22 12 18.27 5.82 22 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
                <span><?php esc_html_e( '100% TRUSTED TRANSPORT', 'logistiq' ); ?></span>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
