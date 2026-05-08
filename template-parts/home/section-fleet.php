<?php
/**
 * Home Section: Fleet Management
 * @package Logistiq
 */
$fleet = [
    [ 'title' => 'Aviation Freight', 'desc' => 'It is a long established fact that a reader will be distracted by the readable...', 'icon' => 'plane' ],
    [ 'title' => 'Rail Freight', 'desc' => 'It is a long established fact that a reader will be distracted by the readable...', 'icon' => 'train' ],
    [ 'title' => 'Ocean Freight', 'desc' => 'It is a long established fact that a reader will be distracted by the readable...', 'icon' => 'ship' ],
    [ 'title' => 'Roadway Cargo', 'desc' => 'It is a long established fact that a reader will be distracted by the readable...', 'icon' => 'truck' ],
];
?>
<section class="section fleet-section" id="fleetSection">
    <div class="container">
        <div class="fleet__header" data-animate="fade-up">
            <div class="section-header">
                <div class="section-tag">
                    <span class="section-tag__icon"></span>
                    <span class="section-tag__text"><?php esc_html_e( 'Fleet Management', 'logistiq' ); ?></span>
                </div>
                <h2 class="section-title"><?php esc_html_e( 'Trustworthy, Swift, and Safe Logistics Options', 'logistiq' ); ?></h2>
            </div>
            <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn btn--outline"><?php esc_html_e( 'Our Solutions', 'logistiq' ); ?></a>
        </div>
        <div class="fleet__grid" data-animate="fade-up" data-delay="200">
            <?php foreach ( $fleet as $item ) : ?>
            <div class="fleet-card">
                <div class="fleet-card__icon">
                    <?php if ( $item['icon'] === 'plane' ) : ?>
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17.8 19.2L16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5 0 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.3.8.5 1.3.3l.5-.3c.4-.2.6-.7.5-1.1z"/></svg>
                    <?php elseif ( $item['icon'] === 'train' ) : ?>
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="4" y="3" width="16" height="16" rx="2"/><path d="M4 11h16M12 3v8M8 19l-2 3M16 19l2 3M8 15h0M16 15h0"/></svg>
                    <?php elseif ( $item['icon'] === 'ship' ) : ?>
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.5 0 2.5 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1M12 3v6M4 13l8 4 8-4M4 13V7l8-4 8 4v6"/></svg>
                    <?php else : ?>
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="6" width="15" height="12" rx="2"/><path d="M16 10h4l3 4v4h-7V10z"/><circle cx="5.5" cy="18" r="2.5"/><circle cx="18.5" cy="18" r="2.5"/></svg>
                    <?php endif; ?>
                </div>
                <h3 class="fleet-card__title"><a href="#"><?php echo esc_html( $item['title'] ); ?></a></h3>
                <p class="fleet-card__desc"><?php echo esc_html( $item['desc'] ); ?></p>
                <a href="#" class="fleet-card__link" aria-label="<?php echo esc_attr( $item['title'] ); ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
