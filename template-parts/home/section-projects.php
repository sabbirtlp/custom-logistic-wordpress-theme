<?php
/**
 * Home Section: Projects Portfolio
 *
 * @package Logistiq
 */

$projects = new WP_Query( [
    'post_type'      => 'logistiq_project',
    'posts_per_page' => 4,
    'orderby'        => 'date',
    'order'          => 'DESC',
] );
?>

<section class="section projects-section" id="projectsSection">
    <div class="container">
        <div class="projects__header" data-animate="fade-up">
            <div class="section-header">
                <div class="section-tag">
                    <span class="section-tag__icon"></span>
                    <span class="section-tag__text"><?php esc_html_e( 'Latest Project', 'logistiq' ); ?></span>
                </div>
                <h2 class="section-title"><?php esc_html_e( 'The Achievement of Our Project', 'logistiq' ); ?></h2>
            </div>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'logistiq_project' ) ); ?>" class="btn btn--outline">
                <?php esc_html_e( 'See All Project', 'logistiq' ); ?>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="projects__grid" data-animate="fade-up" data-delay="200">
            <?php if ( $projects->have_posts() ) : while ( $projects->have_posts() ) : $projects->the_post(); ?>
            <div class="project-card">
                <div class="project-card__image">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'logistiq-project', [ 'class' => 'img-fluid', 'loading' => 'lazy' ] ); ?>
                    <?php else : ?>
                        <div class="project-card__placeholder"></div>
                    <?php endif; ?>
                    <div class="project-card__overlay">
                        <a href="<?php the_permalink(); ?>" class="project-card__link" aria-label="<?php the_title_attribute(); ?>">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
                <div class="project-card__info">
                    <?php
                    $types = get_the_terms( get_the_ID(), 'project_type' );
                    if ( $types && ! is_wp_error( $types ) ) :
                    ?>
                    <span class="project-card__category"><?php echo esc_html( $types[0]->name ); ?></span>
                    <?php else : ?>
                    <span class="project-card__category"><?php esc_html_e( 'Logistic', 'logistiq' ); ?></span>
                    <?php endif; ?>
                    <h3 class="project-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                </div>
            </div>
            <?php endwhile; wp_reset_postdata(); else : ?>
                <?php for ( $i = 0; $i < 4; $i++ ) : ?>
                <div class="project-card">
                    <div class="project-card__image"><div class="project-card__placeholder"></div></div>
                    <div class="project-card__info">
                        <span class="project-card__category"><?php esc_html_e( 'Logistic', 'logistiq' ); ?></span>
                        <h3 class="project-card__title"><a href="#"><?php esc_html_e( 'Warehouse Inventory', 'logistiq' ); ?></a></h3>
                    </div>
                </div>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
