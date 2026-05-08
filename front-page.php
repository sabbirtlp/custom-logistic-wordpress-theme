<?php
/**
 * Front Page Template
 *
 * @package Logistiq
 */

get_header();
?>

<!-- ══════════ HERO SECTION ══════════ -->
<section class="hero" id="heroSection">
    <div class="hero__slider swiper" id="heroSlider">
        <div class="swiper-wrapper">
            <?php
            $slides = [];
            if ( function_exists( 'get_field' ) ) {
                $slides = get_field( 'hero_slides', 'option' );
            }
            if ( empty( $slides ) ) {
                $slides = [
                    [ 'subtitle' => 'London', 'title' => 'Modern Logistic Transport', 'description' => 'Specialist In Modern Transportation. Logistic service provider company plays a pivotal role in the global supply chain ecosystem managing.', 'btn_text' => 'About Us', 'btn_url' => home_url( '/about' ) ],
                ];
            }
            foreach ( $slides as $i => $slide ) :
            ?>
            <div class="swiper-slide hero__slide">
                <div class="hero__bg" <?php if ( ! empty( $slide['bg_image'] ) ) echo 'style="background-image:url(' . esc_url( $slide['bg_image'] ) . ')"'; ?>></div>
                <div class="hero__overlay"></div>
                <div class="container hero__content">
                    <div class="hero__location-badge" data-animate="fade-right">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?php echo esc_html( $slide['subtitle'] ?? 'London' ); ?>
                    </div>
                    <h1 class="hero__title" data-animate="fade-up" data-delay="200"><?php echo esc_html( $slide['title'] ?? '' ); ?></h1>
                    <p class="hero__subtitle" data-animate="fade-up" data-delay="300"><?php echo esc_html( $slide['description'] ?? '' ); ?></p>
                    <div class="hero__actions" data-animate="fade-up" data-delay="400">
                        <?php if ( ! empty( $slide['btn_text'] ) ) : ?>
                        <a href="<?php echo esc_url( $slide['btn_url'] ?? '#' ); ?>" class="btn btn--primary btn--lg">
                            <span><?php echo esc_html( $slide['btn_text'] ); ?></span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <?php endif; ?>
                    </div>
                    <div class="hero__rating" data-animate="fade-up" data-delay="500">
                        <div class="hero__stars">★★★★★</div>
                        <div class="hero__rating-text">
                            <strong>Customer Satisfied</strong>
                            <span>4.8 (15k Reviews)</span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="hero__pagination swiper-pagination"></div>
    </div>

    <!-- Location Slider -->
    <div class="hero__locations" data-animate="fade-up">
        <div class="hero__locations-slider swiper" id="locationsSlider">
            <div class="swiper-wrapper">
                <?php
                $locations = [ 'London', 'Alexander City', 'Birmingham', 'Guntersville', 'Montgomery', 'California', 'Colorado', 'Berlin' ];
                foreach ( $locations as $loc ) :
                ?>
                <div class="swiper-slide hero__location-card">
                    <h4><?php echo esc_html( $loc ); ?></h4>
                    <p><?php esc_html_e( 'Logistic service provider', 'logistiq' ); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ══════════ ABOUT / EXPERTISE ══════════ -->
<section class="section about-section" id="aboutSection">
    <div class="container">
        <div class="about__grid">
            <div class="about__image" data-animate="fade-right">
                <div class="about__image-main">
                    <img src="<?php echo esc_url( LOGISTIQ_ASSETS . '/images/about-main.jpg' ); ?>" alt="<?php esc_attr_e( 'About Logistiq', 'logistiq' ); ?>" class="img-fluid" loading="lazy">
                </div>
                <div class="about__image-badge">
                    <div class="about__experience-badge">
                        <span class="about__experience-number" data-count="25">0</span>
                        <span class="about__experience-text"><?php esc_html_e( 'Years Experience', 'logistiq' ); ?></span>
                    </div>
                </div>
            </div>
            <div class="about__content" data-animate="fade-left">
                <div class="section-tag">
                    <span class="section-tag__icon"></span>
                    <span class="section-tag__text"><?php esc_html_e( 'Our Company', 'logistiq' ); ?></span>
                </div>
                <h2 class="section-title"><?php esc_html_e( 'Our Expertise Stands in Logistics Solutions', 'logistiq' ); ?></h2>
                <p class="section-desc"><?php esc_html_e( 'Logistic service provider company plays a pivotal role in the global supply chain ecosystem by efficiently managing the movement of goods from origin to final destination.', 'logistiq' ); ?></p>

                <div class="about__features">
                    <div class="about__feature">
                        <div class="about__feature-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                        </div>
                        <div>
                            <h4><?php esc_html_e( 'Worldwide Service', 'logistiq' ); ?></h4>
                            <p><?php esc_html_e( 'Logistic service provider company plays a pivotal role in the global', 'logistiq' ); ?></p>
                        </div>
                    </div>
                    <div class="about__feature">
                        <div class="about__feature-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </div>
                        <div>
                            <h4><?php esc_html_e( '24/7 Online Support', 'logistiq' ); ?></h4>
                            <p><?php esc_html_e( 'Logistic service provider company plays a pivotal role in the global', 'logistiq' ); ?></p>
                        </div>
                    </div>
                </div>

                <div class="about__actions">
                    <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn btn--primary">
                        <span><?php esc_html_e( 'More About Us', 'logistiq' ); ?></span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="tel:+880123456789" class="about__phone">
                        <div class="about__phone-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                        </div>
                        <div>
                            <span><?php esc_html_e( 'Make A Phone Call', 'logistiq' ); ?></span>
                            <strong>+880 123 456 789</strong>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════ SERVICES ══════════ -->
<?php get_template_part( 'template-parts/home/section', 'services' ); ?>

<!-- ══════════ PROJECTS ══════════ -->
<?php get_template_part( 'template-parts/home/section', 'projects' ); ?>

<!-- ══════════ WHY CHOOSE US + QUOTE ══════════ -->
<?php get_template_part( 'template-parts/home/section', 'why-choose' ); ?>

<!-- ══════════ SKILLS ══════════ -->
<?php get_template_part( 'template-parts/home/section', 'skills' ); ?>

<!-- ══════════ TESTIMONIALS ══════════ -->
<?php get_template_part( 'template-parts/home/section', 'testimonials' ); ?>

<!-- ══════════ FAQ ══════════ -->
<?php get_template_part( 'template-parts/home/section', 'faq' ); ?>

<!-- ══════════ MARQUEE BANNER ══════════ -->
<?php get_template_part( 'template-parts/home/section', 'marquee' ); ?>

<!-- ══════════ STATS + CTA ══════════ -->
<?php get_template_part( 'template-parts/home/section', 'stats' ); ?>

<!-- ══════════ TEAM ══════════ -->
<?php get_template_part( 'template-parts/home/section', 'team' ); ?>

<!-- ══════════ FLEET MANAGEMENT ══════════ -->
<?php get_template_part( 'template-parts/home/section', 'fleet' ); ?>

<!-- ══════════ BLOG ══════════ -->
<?php get_template_part( 'template-parts/home/section', 'blog' ); ?>

<?php
get_footer();
