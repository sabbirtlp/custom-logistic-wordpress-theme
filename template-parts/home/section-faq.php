<?php
/**
 * Home Section: FAQ Accordion
 * @package Logistiq
 */
$faqs = new WP_Query( [
    'post_type'      => 'logistiq_faq',
    'posts_per_page' => 4,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
] );

$fallback_faqs = [
    [ 'q' => 'How do you handle returns or exchanges?', 'a' => 'We help businesses bring ideas to life in the digital world designing & implementing the technology tools that they need to win.' ],
    [ 'q' => 'What does business consulting do?', 'a' => 'We help businesses bring ideas to life in the digital world designing & implementing the technology tools that they need to win.' ],
    [ 'q' => 'Can I cancel a shipment after it\'s been booked?', 'a' => 'We help businesses bring ideas to life in the digital world designing & implementing the technology tools that they need to win.' ],
    [ 'q' => 'Can you assist with customs clearance procedures?', 'a' => 'We help businesses bring ideas to life in the digital world designing & implementing the technology tools that they need to win.' ],
];
?>
<section class="section faq-section" id="faqSection" itemscope itemtype="https://schema.org/FAQPage">
    <div class="container">
        <div class="faq__grid">
            <div class="faq__image" data-animate="fade-right">
                <img src="<?php echo esc_url( LOGISTIQ_ASSETS . '/images/faq-image.jpg' ); ?>" alt="" class="img-fluid" loading="lazy">
            </div>
            <div class="faq__content" data-animate="fade-left">
                <div class="section-tag">
                    <span class="section-tag__icon"></span>
                    <span class="section-tag__text"><?php esc_html_e( "Company's FAQ", 'logistiq' ); ?></span>
                </div>
                <h2 class="section-title"><?php esc_html_e( 'Frequently Asked Have Any Question?', 'logistiq' ); ?></h2>
                <div class="faq__accordion" id="faqAccordion">
                    <?php if ( $faqs->have_posts() ) : $idx = 0; while ( $faqs->have_posts() ) : $faqs->the_post(); $open = $idx === 0; ?>
                    <div class="accordion-item <?php echo $open ? 'is-active' : ''; ?>" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <button class="accordion-item__header" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>">
                            <span itemprop="name"><?php the_title(); ?></span>
                            <span class="accordion-item__icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg></span>
                        </button>
                        <div class="accordion-item__body" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer" <?php echo $open ? 'style="display:block"' : ''; ?>>
                            <div class="accordion-item__content" itemprop="text"><?php the_content(); ?></div>
                        </div>
                    </div>
                    <?php $idx++; endwhile; wp_reset_postdata(); else :
                        foreach ( $fallback_faqs as $idx => $faq ) : $open = $idx === 0; ?>
                    <div class="accordion-item <?php echo $open ? 'is-active' : ''; ?>" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <button class="accordion-item__header" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>">
                            <span itemprop="name"><?php echo esc_html( $faq['q'] ); ?></span>
                            <span class="accordion-item__icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg></span>
                        </button>
                        <div class="accordion-item__body" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer" <?php echo $open ? 'style="display:block"' : ''; ?>>
                            <div class="accordion-item__content" itemprop="text"><p><?php echo esc_html( $faq['a'] ); ?></p></div>
                        </div>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
