<?php
/**
 * Header Template
 *
 * @package Logistiq
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?> itemscope itemtype="https://schema.org/WebPage">

    <!-- Scroll Progress Indicator -->
    <div class="scroll-progress" id="scrollProgress" aria-hidden="true">
        <div class="scroll-progress__bar"></div>
    </div>

    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader__inner">
            <div class="preloader__logo">
                <span class="logo-logis">Logis</span><span class="logo-tiq">tiq</span>
            </div>
            <div class="preloader__spinner">
                <svg viewBox="0 0 50 50"><circle cx="25" cy="25" r="20" fill="none" stroke-width="4"></circle></svg>
            </div>
        </div>
    </div>

    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'logistiq' ); ?></a>

    <!-- ══════════ TOP BAR ══════════ -->
    <div class="topbar" id="topbar">
        <div class="container">
            <div class="topbar__inner">
                <div class="topbar__left">
                    <a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', get_theme_mod( 'logistiq_topbar_phone', '+123 456 789' ) ) ); ?>" class="topbar__link">
                        <svg class="topbar__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                        <span>Talk to Us</span>
                        <strong><?php echo esc_html( get_theme_mod( 'logistiq_topbar_phone', '+123 456 789' ) ); ?></strong>
                    </a>
                    <a href="mailto:<?php echo esc_attr( get_theme_mod( 'logistiq_topbar_email', 'support@logistra.com' ) ); ?>" class="topbar__link">
                        <svg class="topbar__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 7L2 7"/></svg>
                        <span>Mail Us</span>
                        <strong><?php echo esc_html( get_theme_mod( 'logistiq_topbar_email', 'support@logistra.com' ) ); ?></strong>
                    </a>
                </div>
                <div class="topbar__right">
                    <?php logistiq_social_links( 'topbar__social' ); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ══════════ MAIN HEADER ══════════ -->
    <header class="site-header <?php echo get_theme_mod( 'logistiq_sticky_header', true ) ? 'is-sticky' : ''; ?>" id="siteHeader" itemscope itemtype="https://schema.org/WPHeader">
        <div class="container">
            <div class="header__inner">
                <!-- Logo -->
                <div class="header__logo" itemscope itemtype="https://schema.org/Organization">
                    <?php logistiq_site_logo(); ?>
                </div>

                <!-- Desktop Navigation -->
                <nav class="header__nav" id="mainNav" itemscope itemtype="https://schema.org/SiteNavigationElement" aria-label="<?php esc_attr_e( 'Primary Navigation', 'logistiq' ); ?>">
                    <?php
                    if ( has_nav_menu( 'primary' ) ) {
                        wp_nav_menu( [
                            'theme_location' => 'primary',
                            'menu_class'     => 'nav-menu',
                            'container'      => false,
                            'depth'          => 3,
                            'walker'         => new Logistiq_Mega_Menu_Walker(),
                            'fallback_cb'    => false,
                        ] );
                    }
                    ?>
                </nav>

                <!-- Header Actions -->
                <div class="header__actions">
                    <!-- Search Toggle -->
                    <button class="header__search-btn" id="searchToggle" aria-label="<?php esc_attr_e( 'Toggle Search', 'logistiq' ); ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    </button>

                    <?php if ( get_theme_mod( 'logistiq_dark_mode_toggle', true ) ) : ?>
                    <button class="header__theme-btn" id="darkModeToggle" aria-label="<?php esc_attr_e( 'Toggle Dark Mode', 'logistiq' ); ?>">
                        <svg class="icon-sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                        <svg class="icon-moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
                    </button>
                    <?php endif; ?>

                    <!-- CTA Button -->
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--primary header__cta">
                        <span><?php esc_html_e( 'Track Order', 'logistiq' ); ?></span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>

                    <!-- Mobile Menu Toggle -->
                    <button class="header__hamburger" id="mobileMenuToggle" aria-label="<?php esc_attr_e( 'Toggle Menu', 'logistiq' ); ?>" aria-expanded="false">
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Search Overlay -->
        <div class="search-overlay" id="searchOverlay" aria-hidden="true">
            <div class="container">
                <form role="search" method="get" class="search-overlay__form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <input type="search" class="search-overlay__input" placeholder="<?php esc_attr_e( 'Search...', 'logistiq' ); ?>" value="<?php echo get_search_query(); ?>" name="s" aria-label="<?php esc_attr_e( 'Search', 'logistiq' ); ?>">
                    <button type="submit" class="search-overlay__submit" aria-label="<?php esc_attr_e( 'Submit Search', 'logistiq' ); ?>">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    </button>
                </form>
                <button class="search-overlay__close" id="searchClose" aria-label="<?php esc_attr_e( 'Close Search', 'logistiq' ); ?>">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu" aria-hidden="true">
        <div class="mobile-menu__overlay"></div>
        <div class="mobile-menu__panel">
            <div class="mobile-menu__header">
                <?php logistiq_site_logo(); ?>
                <button class="mobile-menu__close" id="mobileMenuClose" aria-label="<?php esc_attr_e( 'Close Menu', 'logistiq' ); ?>">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="mobile-menu__body">
                <?php
                if ( has_nav_menu( 'mobile' ) ) {
                    wp_nav_menu( [ 'theme_location' => 'mobile', 'menu_class' => 'mobile-nav', 'container' => false, 'depth' => 2 ] );
                } elseif ( has_nav_menu( 'primary' ) ) {
                    wp_nav_menu( [ 'theme_location' => 'primary', 'menu_class' => 'mobile-nav', 'container' => false, 'depth' => 2 ] );
                }
                ?>
            </div>
            <div class="mobile-menu__footer">
                <a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', get_theme_mod( 'logistiq_topbar_phone', '+123 456 789' ) ) ); ?>" class="mobile-menu__contact">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
                    <?php echo esc_html( get_theme_mod( 'logistiq_topbar_phone', '+123 456 789' ) ); ?>
                </a>
                <?php logistiq_social_links( 'mobile-menu__social' ); ?>
            </div>
        </div>
    </div>

    <main id="primary" class="site-main">
