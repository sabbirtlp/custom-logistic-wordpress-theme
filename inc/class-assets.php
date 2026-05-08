<?php
/**
 * Asset Management
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Logistiq_Assets {

    /**
     * Enqueue frontend assets
     */
    public static function enqueue_frontend() {
        // ── CSS ──
        wp_enqueue_style(
            'logistiq-fonts',
            'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Kumbh+Sans:wght@300;400;500;600;700;800;900&display=swap',
            [],
            null
        );

        wp_enqueue_style(
            'logistiq-main',
            LOGISTIQ_ASSETS . '/css/main.css',
            [],
            LOGISTIQ_VERSION
        );

        wp_enqueue_style(
            'logistiq-style',
            get_stylesheet_uri(),
            [ 'logistiq-main' ],
            LOGISTIQ_VERSION
        );

        // Conditional WooCommerce styles
        if ( class_exists( 'WooCommerce' ) ) {
            wp_enqueue_style(
                'logistiq-woocommerce',
                LOGISTIQ_ASSETS . '/css/woocommerce.css',
                [ 'logistiq-main' ],
                LOGISTIQ_VERSION
            );
        }

        // ── JavaScript ──

        // GSAP (loaded from CDN for performance)
        wp_enqueue_script(
            'gsap',
            'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js',
            [],
            '3.12.5',
            true
        );

        wp_enqueue_script(
            'gsap-scroll-trigger',
            'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js',
            [ 'gsap' ],
            '3.12.5',
            true
        );

        // Swiper for carousels (lighter than Owl Carousel)
        wp_enqueue_style(
            'swiper',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
            [],
            '11.0.0'
        );

        wp_enqueue_script(
            'swiper',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
            [],
            '11.0.0',
            true
        );

        // Theme main JS
        wp_enqueue_script(
            'logistiq-main',
            LOGISTIQ_ASSETS . '/js/main.js',
            [ 'gsap', 'gsap-scroll-trigger', 'swiper' ],
            LOGISTIQ_VERSION,
            true
        );

        // Animations JS
        wp_enqueue_script(
            'logistiq-animations',
            LOGISTIQ_ASSETS . '/js/animations.js',
            [ 'gsap', 'gsap-scroll-trigger' ],
            LOGISTIQ_VERSION,
            true
        );

        // Localize script
        wp_localize_script( 'logistiq-main', 'logistiqData', [
            'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'logistiq_nonce' ),
            'themeUrl' => LOGISTIQ_URI,
            'homeUrl'  => home_url(),
            'i18n'     => [
                'loading'      => __( 'Loading...', 'logistiq' ),
                'success'      => __( 'Success!', 'logistiq' ),
                'error'        => __( 'Something went wrong.', 'logistiq' ),
                'trackingNotFound' => __( 'Tracking ID not found.', 'logistiq' ),
            ],
        ] );

        // Conditional: Contact Form 7 page
        if ( ! is_page_template( 'templates/contact.php' ) && ! is_page( 'contact' ) ) {
            wp_dequeue_script( 'contact-form-7' );
            wp_dequeue_style( 'contact-form-7' );
        }
    }

    /**
     * Enqueue editor assets
     */
    public static function enqueue_editor() {
        wp_enqueue_style(
            'logistiq-editor',
            LOGISTIQ_ASSETS . '/css/editor-style.css',
            [],
            LOGISTIQ_VERSION
        );

        wp_enqueue_style(
            'logistiq-editor-fonts',
            'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Kumbh+Sans:wght@300;400;500;600;700;800;900&display=swap',
            [],
            null
        );
    }

    /**
     * Add async/defer to scripts
     */
    public static function add_script_attributes( $tag, $handle ) {
        $defer_scripts = [ 'gsap', 'gsap-scroll-trigger', 'swiper', 'logistiq-animations' ];
        $async_scripts = [];

        if ( in_array( $handle, $defer_scripts ) ) {
            return str_replace( ' src', ' defer src', $tag );
        }

        if ( in_array( $handle, $async_scripts ) ) {
            return str_replace( ' src', ' async src', $tag );
        }

        return $tag;
    }
}

// Add script attributes filter
add_filter( 'script_loader_tag', [ 'Logistiq_Assets', 'add_script_attributes' ], 10, 2 );
