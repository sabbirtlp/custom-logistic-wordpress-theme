<?php
/**
 * Footer Template
 *
 * @package Logistiq
 */
?>
    </main><!-- #primary -->

    <!-- ══════════ FOOTER ══════════ -->
    <footer class="site-footer" id="siteFooter" itemscope itemtype="https://schema.org/WPFooter">

        <!-- Footer Main -->
        <div class="footer__main">
            <div class="container">
                <div class="footer__grid">
                    <!-- Column 1: About -->
                    <div class="footer__col footer__about" data-animate="fade-up">
                        <?php logistiq_site_logo(); ?>
                        <p class="footer__desc">
                            <?php echo esc_html( get_theme_mod( 'logistiq_footer_desc', 'Logistic service provider company plays a pivotal role in the global supply chain logistic service provider.' ) ); ?>
                        </p>
                        <div class="footer__contact-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            <div>
                                <span><?php esc_html_e( 'Make a Call', 'logistiq' ); ?></span>
                                <a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', get_theme_mod( 'logistiq_topbar_phone', '+880 123 456 789' ) ) ); ?>">
                                    <strong><?php echo esc_html( get_theme_mod( 'logistiq_topbar_phone', '+880 123 456 789' ) ); ?></strong>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Quick Links -->
                    <div class="footer__col" data-animate="fade-up" data-delay="100">
                        <h4 class="footer__title"><?php esc_html_e( 'Quick Links', 'logistiq' ); ?></h4>
                        <?php
                        if ( has_nav_menu( 'footer' ) ) {
                            wp_nav_menu( [
                                'theme_location' => 'footer',
                                'menu_class'     => 'footer__links',
                                'container'      => false,
                                'depth'          => 1,
                            ] );
                        } else {
                            echo '<ul class="footer__links">';
                            echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'logistiq' ) . '</a></li>';
                            echo '<li><a href="' . esc_url( home_url( '/about' ) ) . '">' . esc_html__( 'About Us', 'logistiq' ) . '</a></li>';
                            echo '<li><a href="' . esc_url( home_url( '/services' ) ) . '">' . esc_html__( 'Services', 'logistiq' ) . '</a></li>';
                            echo '<li><a href="' . esc_url( home_url( '/projects' ) ) . '">' . esc_html__( 'Projects', 'logistiq' ) . '</a></li>';
                            echo '<li><a href="' . esc_url( home_url( '/contact' ) ) . '">' . esc_html__( 'Contact Us', 'logistiq' ) . '</a></li>';
                            echo '</ul>';
                        }
                        ?>
                    </div>

                    <!-- Column 3: Contact Info -->
                    <div class="footer__col" data-animate="fade-up" data-delay="200">
                        <h4 class="footer__title"><?php esc_html_e( 'Get In Touch', 'logistiq' ); ?></h4>
                        <ul class="footer__contact">
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span><?php echo esc_html( get_theme_mod( 'logistiq_footer_address', '3060 Commercial Street Road Fratton, Australia' ) ); ?></span>
                            </li>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 7L2 7"/></svg>
                                <a href="mailto:<?php echo esc_attr( get_theme_mod( 'logistiq_topbar_email', 'support@logistra.com' ) ); ?>">
                                    <?php echo esc_html( get_theme_mod( 'logistiq_topbar_email', 'support@logistra.com' ) ); ?>
                                </a>
                            </li>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                                <a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', get_theme_mod( 'logistiq_topbar_phone', '+880 123 456 789' ) ) ); ?>">
                                    <?php echo esc_html( get_theme_mod( 'logistiq_topbar_phone', '+880 123 456 789' ) ); ?>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Column 4: Newsletter -->
                    <div class="footer__col" data-animate="fade-up" data-delay="300">
                        <h4 class="footer__title"><?php esc_html_e( 'Subscribe Us', 'logistiq' ); ?></h4>
                        <p class="footer__newsletter-desc"><?php esc_html_e( 'Sign up for alerts, our latest blogs, thoughts, and insights.', 'logistiq' ); ?></p>
                        <form class="footer__newsletter" id="footerNewsletter" aria-label="<?php esc_attr_e( 'Newsletter Signup', 'logistiq' ); ?>">
                            <div class="footer__newsletter-input">
                                <input type="email" placeholder="<?php esc_attr_e( 'Enter your email', 'logistiq' ); ?>" required aria-label="<?php esc_attr_e( 'Email address', 'logistiq' ); ?>">
                                <button type="submit" class="btn btn--primary" aria-label="<?php esc_attr_e( 'Subscribe', 'logistiq' ); ?>">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                                </button>
                            </div>
                        </form>
                        <?php logistiq_social_links( 'footer__social' ); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer__bottom">
            <div class="container">
                <div class="footer__bottom-inner">
                    <p class="footer__copyright">
                        <?php echo wp_kses_post( get_theme_mod( 'logistiq_footer_copyright', '&copy; Copyright ' . date( 'Y' ) . ' <a href="' . home_url() . '">Logistiq</a>. All Rights Reserved' ) ); ?>
                    </p>
                    <div class="footer__bottom-links">
                        <a href="mailto:needhelp@logistiq.com">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 7L2 7"/></svg>
                            needhelp@logistiq.com
                        </a>
                        <a href="tel:6668880000">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                            666 888 0000
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <button class="back-to-top" id="backToTop" aria-label="<?php esc_attr_e( 'Back to top', 'logistiq' ); ?>">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 15l-6-6-6 6"/></svg>
    </button>

    <?php wp_footer(); ?>
</body>
</html>
