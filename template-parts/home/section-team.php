<?php
/**
 * Home Section: Team Carousel
 * @package Logistiq
 */
$team = new WP_Query( [
    'post_type'      => 'logistiq_team',
    'posts_per_page' => 9,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
] );
$fallback_team = [
    [ 'name' => 'Courtney Henry', 'role' => 'CEO & Founder' ],
    [ 'name' => 'Jane Cooper', 'role' => 'Operations Manager' ],
    [ 'name' => 'Marvin McKinney', 'role' => 'Logistics Director' ],
];
?>
<section class="section team-section" id="teamSection">
    <div class="container">
        <div class="section-header section-header--center" data-animate="fade-up">
            <div class="section-tag section-tag--center">
                <span class="section-tag__icon"></span>
                <span class="section-tag__text"><?php esc_html_e( 'Team member', 'logistiq' ); ?></span>
            </div>
        </div>
        <div class="team__slider swiper" id="teamSlider" data-animate="fade-up" data-delay="200">
            <div class="swiper-wrapper">
                <?php if ( $team->have_posts() ) : while ( $team->have_posts() ) : $team->the_post(); ?>
                <div class="swiper-slide">
                    <div class="team-card">
                        <div class="team-card__image">
                            <?php if ( has_post_thumbnail() ) the_post_thumbnail( 'logistiq-team', [ 'class' => 'img-fluid', 'loading' => 'lazy' ] ); else echo '<div class="team-card__placeholder"></div>'; ?>
                            <div class="team-card__social">
                                <?php
                                if ( function_exists( 'get_field' ) ) {
                                    $social = get_field( 'team_social' );
                                    if ( $social ) {
                                        foreach ( [ 'facebook' => 'fab fa-facebook-f', 'twitter' => 'fab fa-x-twitter', 'linkedin' => 'fab fa-linkedin-in', 'instagram' => 'fab fa-instagram' ] as $key => $icon ) {
                                            if ( ! empty( $social[ $key ] ) ) echo '<a href="' . esc_url( $social[ $key ] ) . '" target="_blank" rel="noopener"><i class="' . $icon . '"></i></a>';
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <div class="team-card__info">
                            <h3 class="team-card__name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p class="team-card__role"><?php echo esc_html( function_exists( 'get_field' ) ? get_field( 'team_position' ) : '' ); ?></p>
                            <p class="team-card__desc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 12 ) ); ?></p>
                            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="team-card__link"><?php esc_html_e( 'Contact Me', 'logistiq' ); ?></a>
                        </div>
                    </div>
                </div>
                <?php endwhile; wp_reset_postdata(); else :
                    foreach ( $fallback_team as $member ) : ?>
                <div class="swiper-slide">
                    <div class="team-card">
                        <div class="team-card__image"><div class="team-card__placeholder"></div></div>
                        <div class="team-card__info">
                            <h3 class="team-card__name"><a href="#"><?php echo esc_html( $member['name'] ); ?></a></h3>
                            <p class="team-card__role"><?php echo esc_html( $member['role'] ); ?></p>
                            <p class="team-card__desc"><?php esc_html_e( 'Logistic service provider company plays a pivotal role in the global supply chain', 'logistiq' ); ?></p>
                            <a href="#" class="team-card__link"><?php esc_html_e( 'Contact Me', 'logistiq' ); ?></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>
            <div class="swiper-pagination team__pagination"></div>
        </div>
    </div>
</section>
