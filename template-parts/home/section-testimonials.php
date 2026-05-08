<?php
/**
 * Home Section: Testimonials Slider
 * @package Logistiq
 */
$testimonials = new WP_Query( [
    'post_type'      => 'logistiq_testimonial',
    'posts_per_page' => 6,
    'orderby'        => 'date',
    'order'          => 'DESC',
] );

$fallback = [
    [ 'name' => 'Ronald Richards', 'role' => 'MANAGER', 'text' => 'A logistic service provider company plays a pivotal role in the global supply chain. A logistic service provider company plays a pivotal role in the global supply chain.' ],
    [ 'name' => 'Ronald Richards', 'role' => 'MANAGER', 'text' => 'A logistic service provider company plays a pivotal role in the global supply chain. A logistic service provider company plays a pivotal role in the global supply chain.' ],
    [ 'name' => 'Ronald Richards', 'role' => 'MANAGER', 'text' => 'A logistic service provider company plays a pivotal role in the global supply chain. A logistic service provider company plays a pivotal role in the global supply chain.' ],
];
?>
<section class="section testimonials-section" id="testimonialsSection">
    <div class="container">
        <div class="section-header section-header--center" data-animate="fade-up">
            <span class="section-overline"><?php esc_html_e( 'TESTIMONIALS', 'logistiq' ); ?></span>
            <div class="section-tag section-tag--center">
                <span class="section-tag__icon"></span>
                <span class="section-tag__text"><?php esc_html_e( 'Client Testimonial', 'logistiq' ); ?></span>
            </div>
        </div>
        <div class="testimonials__slider swiper" id="testimonialsSlider" data-animate="fade-up" data-delay="200">
            <div class="swiper-wrapper">
                <?php if ( $testimonials->have_posts() ) : while ( $testimonials->have_posts() ) : $testimonials->the_post(); ?>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-card__quote">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="var(--color-primary)" opacity="0.15"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        </div>
                        <div class="testimonial-card__stars">
                            <?php
                            $rating = function_exists( 'get_field' ) ? (int) get_field( 'testimonial_rating' ) : 5;
                            for ( $i = 0; $i < $rating; $i++ ) echo '★';
                            ?>
                        </div>
                        <p class="testimonial-card__text"><?php echo esc_html( get_the_content() ); ?></p>
                        <div class="testimonial-card__author">
                            <div class="testimonial-card__avatar">
                                <?php if ( has_post_thumbnail() ) the_post_thumbnail( 'logistiq-testimonial', [ 'loading' => 'lazy' ] ); ?>
                            </div>
                            <div>
                                <h4 class="testimonial-card__name"><?php the_title(); ?></h4>
                                <span class="testimonial-card__role">
                                    <?php echo esc_html( function_exists( 'get_field' ) ? get_field( 'testimonial_position' ) : '' ); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; wp_reset_postdata(); else :
                    foreach ( $fallback as $t ) : ?>
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="testimonial-card__quote"><svg width="40" height="40" viewBox="0 0 24 24" fill="var(--color-primary)" opacity="0.15"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg></div>
                        <div class="testimonial-card__stars">★★★★★</div>
                        <p class="testimonial-card__text"><?php echo esc_html( $t['text'] ); ?></p>
                        <div class="testimonial-card__author">
                            <div class="testimonial-card__avatar"></div>
                            <div><h4 class="testimonial-card__name"><?php echo esc_html( $t['name'] ); ?></h4><span class="testimonial-card__role"><?php echo esc_html( $t['role'] ); ?></span></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>
            <div class="swiper-pagination testimonials__pagination"></div>
        </div>
        <div class="testimonials__rating" data-animate="fade-up" data-delay="300">
            <div class="testimonials__rating-badge">
                <strong><?php esc_html_e( 'Customer Satisfied', 'logistiq' ); ?></strong>
                <span>4.8 (15k Reviews)</span>
            </div>
        </div>
    </div>
</section>
