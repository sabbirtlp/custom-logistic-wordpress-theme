<?php
/**
 * Home Section: Stats Counter + CTA
 * @package Logistiq
 */
$stats = [
    [ 'number' => 120, 'suffix' => '+', 'label' => 'Distribution Center' ],
    [ 'number' => 50, 'suffix' => '+', 'label' => 'Countries & Regions' ],
    [ 'number' => 25, 'suffix' => '+', 'label' => 'Years Of Experience' ],
];
if ( function_exists( 'get_field' ) && get_field( 'stats_items', 'option' ) ) {
    $stats = get_field( 'stats_items', 'option' );
}
?>
<section class="section stats-section" id="statsSection">
    <div class="stats-section__bg">
        <div class="container">
            <div class="stats__cta" data-animate="fade-up">
                <h2 class="stats__cta-title"><?php esc_html_e( 'Recognized as One of The Leading Company!', 'logistiq' ); ?></h2>
                <p><?php esc_html_e( 'Logistic service provider company plays a pivotal role in the global supply chain ecosystem.', 'logistiq' ); ?></p>
                <a href="#" class="btn btn--white"><?php esc_html_e( 'Book Your Parcel', 'logistiq' ); ?></a>
            </div>
            <div class="stats__grid" data-animate="fade-up" data-delay="200">
                <?php foreach ( $stats as $stat ) : ?>
                <div class="stat-card">
                    <span class="stat-card__number" data-count="<?php echo esc_attr( $stat['number'] ); ?>">0</span>
                    <span class="stat-card__suffix"><?php echo esc_html( $stat['suffix'] ?? '+' ); ?></span>
                    <span class="stat-card__label"><?php echo esc_html( $stat['label'] ); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
