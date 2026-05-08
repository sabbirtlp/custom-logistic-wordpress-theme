<?php
/**
 * Theme Setup
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Logistiq_Theme_Setup {

    /**
     * Initialize theme setup
     */
    public static function init() {
        // Make theme available for translation
        load_theme_textdomain( 'logistiq', LOGISTIQ_DIR . '/languages' );

        // Theme supports
        self::add_theme_supports();

        // Image sizes
        self::register_image_sizes();

        // Editor styles
        add_editor_style( 'assets/css/editor-style.css' );
    }

    /**
     * Register theme supports
     */
    private static function add_theme_supports() {
        // Core supports
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
            'navigation-widgets',
        ] );
        add_theme_support( 'custom-logo', [
            'height'      => 60,
            'width'       => 200,
            'flex-height' => true,
            'flex-width'  => true,
            'header-text' => [ 'site-title', 'site-description' ],
        ] );
        add_theme_support( 'custom-header', [
            'default-image'      => '',
            'width'              => 1920,
            'height'             => 800,
            'flex-height'        => true,
            'flex-width'         => true,
            'header-text'        => true,
            'default-text-color' => '001d23',
        ] );
        add_theme_support( 'custom-background', [
            'default-color' => 'ffffff',
        ] );

        // Gutenberg supports
        add_theme_support( 'align-wide' );
        add_theme_support( 'editor-styles' );
        add_theme_support( 'responsive-embeds' );
        add_theme_support( 'custom-spacing' );
        add_theme_support( 'custom-line-height' );
        add_theme_support( 'custom-units' );
        add_theme_support( 'wp-block-styles' );
        add_theme_support( 'editor-font-sizes' );
        add_theme_support( 'editor-color-palette' );
        add_theme_support( 'appearance-tools' );

        // WooCommerce supports
        add_theme_support( 'woocommerce', [
            'thumbnail_image_width' => 400,
            'gallery_thumbnail_image_width' => 100,
            'single_image_width' => 600,
            'product_grid' => [
                'default_rows'    => 3,
                'min_rows'        => 1,
                'max_rows'        => 10,
                'default_columns' => 3,
                'min_columns'     => 1,
                'max_columns'     => 6,
            ],
        ] );
        add_theme_support( 'wc-product-gallery-zoom' );
        add_theme_support( 'wc-product-gallery-lightbox' );
        add_theme_support( 'wc-product-gallery-slider' );

        // Starter content
        add_theme_support( 'starter-content', self::get_starter_content() );
    }

    /**
     * Register custom image sizes
     */
    private static function register_image_sizes() {
        add_image_size( 'logistiq-hero', 1920, 800, true );
        add_image_size( 'logistiq-service', 600, 400, true );
        add_image_size( 'logistiq-project', 800, 600, true );
        add_image_size( 'logistiq-team', 400, 500, true );
        add_image_size( 'logistiq-blog', 800, 500, true );
        add_image_size( 'logistiq-testimonial', 100, 100, true );
        add_image_size( 'logistiq-fleet', 600, 450, true );
    }

    /**
     * Get starter content
     */
    private static function get_starter_content() {
        return [
            'widgets' => [
                'sidebar-1' => [
                    'search',
                    'recent-posts',
                    'categories',
                ],
                'footer-1' => [
                    'text_about' => [
                        'text',
                        [
                            'title' => __( 'About Logistiq', 'logistiq' ),
                            'text'  => __( 'Logistic service provider company plays a pivotal role in the global supply chain logistic service provider.', 'logistiq' ),
                        ],
                    ],
                ],
            ],
            'nav_menus' => [
                'primary' => [
                    'name'  => __( 'Primary Menu', 'logistiq' ),
                    'items' => [
                        'home'     => [ 'type' => 'custom', 'title' => __( 'Home', 'logistiq' ), 'url' => home_url( '/' ) ],
                        'about'    => [ 'type' => 'custom', 'title' => __( 'About Us', 'logistiq' ), 'url' => home_url( '/about' ) ],
                        'services' => [ 'type' => 'custom', 'title' => __( 'Services', 'logistiq' ), 'url' => home_url( '/services' ) ],
                        'pages'    => [ 'type' => 'custom', 'title' => __( 'Pages', 'logistiq' ), 'url' => '#' ],
                        'blog'     => [ 'type' => 'custom', 'title' => __( 'Blog', 'logistiq' ), 'url' => home_url( '/blog' ) ],
                        'contact'  => [ 'type' => 'custom', 'title' => __( 'Contact', 'logistiq' ), 'url' => home_url( '/contact' ) ],
                    ],
                ],
            ],
        ];
    }
}
