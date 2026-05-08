<?php
/**
 * Home Section: Skills Progress Bars
 * @package Logistiq
 */
?>
<section class="section skills-section" id="skillsSection">
    <div class="container">
        <div class="skills__grid">
            <div class="skills__image" data-animate="fade-right">
                <img src="<?php echo esc_url( LOGISTIQ_ASSETS . '/images/skills-bg.jpg' ); ?>" alt="" class="img-fluid" loading="lazy">
            </div>
            <div class="skills__content" data-animate="fade-left">
                <div class="section-tag">
                    <span class="section-tag__icon"></span>
                    <span class="section-tag__text"><?php esc_html_e( 'Our Skills', 'logistiq' ); ?></span>
                </div>
                <h2 class="section-title"><?php esc_html_e( 'Transportation Services We Are Often Considered', 'logistiq' ); ?></h2>
                <p class="section-desc"><?php esc_html_e( 'A logistic service provider company plays a pivotal role in the global supply chain ecosystem by efficiently managing the movement of goods from point of origin to final destination.', 'logistiq' ); ?></p>
                <div class="skills__bars">
                    <div class="skill-bar" data-progress="85">
                        <div class="skill-bar__header"><span class="skill-bar__name"><?php esc_html_e( 'Shipping', 'logistiq' ); ?></span><span class="skill-bar__percent">85%</span></div>
                        <div class="skill-bar__track"><div class="skill-bar__fill"></div></div>
                    </div>
                    <div class="skill-bar" data-progress="90">
                        <div class="skill-bar__header"><span class="skill-bar__name"><?php esc_html_e( 'Management', 'logistiq' ); ?></span><span class="skill-bar__percent">90%</span></div>
                        <div class="skill-bar__track"><div class="skill-bar__fill"></div></div>
                    </div>
                    <div class="skill-bar" data-progress="70">
                        <div class="skill-bar__header"><span class="skill-bar__name"><?php esc_html_e( 'Warehousing', 'logistiq' ); ?></span><span class="skill-bar__percent">70%</span></div>
                        <div class="skill-bar__track"><div class="skill-bar__fill"></div></div>
                    </div>
                </div>
                <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn btn--primary"><?php esc_html_e( 'Book Your Parcel', 'logistiq' ); ?></a>
            </div>
        </div>
    </div>
</section>
