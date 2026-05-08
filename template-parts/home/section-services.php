<?php
/**
 * Home Section: Services Carousel
 *
 * @package Logistiq
 */

$services = new WP_Query( [
    'post_type'      => 'logistiq_service',
    'posts_per_page' => 9,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
] );

// Fallback data
$fallback_services = [
    [ 'title' => 'International Shipping', 'icon' => 'shipping', 'desc' => 'A logistic service provider company plays a pivotal role in the global supply chain logistic service.' ],
    [ 'title' => 'Ocean Freight', 'icon' => 'ocean', 'desc' => 'A logistic service provider company plays a pivotal role in the global supply chain logistic service.' ],
    [ 'title' => 'Rail Freight', 'icon' => 'rail', 'desc' => 'A logistic service provider company plays a pivotal role in the global supply chain logistic service.' ],
];
?>

<section class="section services-section" id="servicesSection">
    <div class="container">
        <div class="section-header section-header--center" data-animate="fade-up">
            <div class="section-tag section-tag--center">
                <span class="section-tag__icon"></span>
                <span class="section-tag__text"><?php esc_html_e( 'Our Service', 'logistiq' ); ?></span>
            </div>
        </div>

        <div class="services__slider swiper" id="servicesSlider" data-animate="fade-up" data-delay="200">
            <div class="swiper-wrapper">
                <?php if ( $services->have_posts() ) : while ( $services->have_posts() ) : $services->the_post(); ?>
                <div class="swiper-slide">
                    <div class="service-card">
                        <div class="service-card__icon">
                            <?php
                            $icon_svg = function_exists( 'get_field' ) ? get_field( 'service_icon_svg' ) : '';
                            if ( $icon_svg ) {
                                echo '<img src="' . esc_url( $icon_svg ) . '" alt="" loading="lazy">';
                            } else {
                                echo '<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="1.5"><rect x="1" y="6" width="15" height="12" rx="2"/><path d="M16 10h4l3 4v4h-7V10zM5.5 22a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM18.5 22a2.5 2.5 0 100-5 2.5 2.5 0 000 5z"/></svg>';
                            }
                            ?>
                        </div>
                        <h3 class="service-card__title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <p class="service-card__desc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
                        <a href="<?php the_permalink(); ?>" class="service-card__link">
                            <?php esc_html_e( 'Read More', 'logistiq' ); ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                <?php endwhile; wp_reset_postdata(); else :
                    foreach ( $fallback_services as $service ) : ?>
                <div class="swiper-slide">
                    <div class="service-card">
                        <div class="service-card__icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="1.5"><rect x="1" y="6" width="15" height="12" rx="2"/><path d="M16 10h4l3 4v4h-7V10zM5.5 22a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM18.5 22a2.5 2.5 0 100-5 2.5 2.5 0 000 5z"/></svg>
                        </div>
                        <h3 class="service-card__title"><a href="#"><?php echo esc_html( $service['title'] ); ?></a></h3>
                        <p class="service-card__desc"><?php echo esc_html( $service['desc'] ); ?></p>
                        <a href="#" class="service-card__link">
                            <?php esc_html_e( 'Read More', 'logistiq' ); ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>
            <div class="swiper-pagination services__pagination"></div>
        </div>
    </div>
</section>
