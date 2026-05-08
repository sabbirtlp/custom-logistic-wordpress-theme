<?php
/**
 * Customizer Settings
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Logistiq_Customizer {

    /**
     * Register customizer settings
     */
    public static function register( $wp_customize ) {
        // ── Panel: Theme Options ──
        $wp_customize->add_panel( 'logistiq_options', [
            'title'    => __( 'Logistiq Theme Options', 'logistiq' ),
            'priority' => 30,
        ] );

        // ── Section: Header ──
        $wp_customize->add_section( 'logistiq_header', [
            'title' => __( 'Header Settings', 'logistiq' ),
            'panel' => 'logistiq_options',
        ] );

        // Sticky Header
        $wp_customize->add_setting( 'logistiq_sticky_header', [
            'default'           => true,
            'sanitize_callback' => 'wp_validate_boolean',
        ] );
        $wp_customize->add_control( 'logistiq_sticky_header', [
            'label'   => __( 'Enable Sticky Header', 'logistiq' ),
            'section' => 'logistiq_header',
            'type'    => 'checkbox',
        ] );

        // Header Style
        $wp_customize->add_setting( 'logistiq_header_style', [
            'default'           => 'style-1',
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( 'logistiq_header_style', [
            'label'   => __( 'Header Style', 'logistiq' ),
            'section' => 'logistiq_header',
            'type'    => 'select',
            'choices' => [
                'style-1' => __( 'Header Style 1', 'logistiq' ),
                'style-2' => __( 'Header Style 2', 'logistiq' ),
                'style-3' => __( 'Header Style 3', 'logistiq' ),
            ],
        ] );

        // Top Bar Phone
        $wp_customize->add_setting( 'logistiq_topbar_phone', [
            'default'           => '+123 456 789',
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( 'logistiq_topbar_phone', [
            'label'   => __( 'Top Bar Phone Number', 'logistiq' ),
            'section' => 'logistiq_header',
            'type'    => 'text',
        ] );

        // Top Bar Email
        $wp_customize->add_setting( 'logistiq_topbar_email', [
            'default'           => 'support@logistra.com',
            'sanitize_callback' => 'sanitize_email',
        ] );
        $wp_customize->add_control( 'logistiq_topbar_email', [
            'label'   => __( 'Top Bar Email', 'logistiq' ),
            'section' => 'logistiq_header',
            'type'    => 'email',
        ] );

        // ── Section: Colors ──
        $wp_customize->add_section( 'logistiq_colors', [
            'title' => __( 'Color Settings', 'logistiq' ),
            'panel' => 'logistiq_options',
        ] );

        $wp_customize->add_setting( 'logistiq_primary_color', [
            'default'           => '#ff5e14',
            'sanitize_callback' => 'sanitize_hex_color',
        ] );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'logistiq_primary_color', [
            'label'   => __( 'Primary Color', 'logistiq' ),
            'section' => 'logistiq_colors',
        ] ) );

        $wp_customize->add_setting( 'logistiq_secondary_color', [
            'default'           => '#001d23',
            'sanitize_callback' => 'sanitize_hex_color',
        ] );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'logistiq_secondary_color', [
            'label'   => __( 'Secondary Color', 'logistiq' ),
            'section' => 'logistiq_colors',
        ] ) );

        // ── Section: Footer ──
        $wp_customize->add_section( 'logistiq_footer', [
            'title' => __( 'Footer Settings', 'logistiq' ),
            'panel' => 'logistiq_options',
        ] );

        $wp_customize->add_setting( 'logistiq_footer_copyright', [
            'default'           => '© Copyright 2025 Logistiq. All Rights Reserved',
            'sanitize_callback' => 'wp_kses_post',
        ] );
        $wp_customize->add_control( 'logistiq_footer_copyright', [
            'label'   => __( 'Copyright Text', 'logistiq' ),
            'section' => 'logistiq_footer',
            'type'    => 'textarea',
        ] );

        $wp_customize->add_setting( 'logistiq_footer_address', [
            'default'           => '3060 Commercial Street Road Fratton, Australia',
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( 'logistiq_footer_address', [
            'label'   => __( 'Footer Address', 'logistiq' ),
            'section' => 'logistiq_footer',
            'type'    => 'text',
        ] );

        // ── Section: Dark Mode ──
        $wp_customize->add_section( 'logistiq_dark_mode', [
            'title' => __( 'Dark Mode', 'logistiq' ),
            'panel' => 'logistiq_options',
        ] );

        $wp_customize->add_setting( 'logistiq_dark_mode_toggle', [
            'default'           => true,
            'sanitize_callback' => 'wp_validate_boolean',
        ] );
        $wp_customize->add_control( 'logistiq_dark_mode_toggle', [
            'label'   => __( 'Show Dark Mode Toggle', 'logistiq' ),
            'section' => 'logistiq_dark_mode',
            'type'    => 'checkbox',
        ] );

        $wp_customize->add_setting( 'logistiq_default_dark', [
            'default'           => false,
            'sanitize_callback' => 'wp_validate_boolean',
        ] );
        $wp_customize->add_control( 'logistiq_default_dark', [
            'label'   => __( 'Enable Dark Mode by Default', 'logistiq' ),
            'section' => 'logistiq_dark_mode',
            'type'    => 'checkbox',
        ] );

        // ── Section: Performance ──
        $wp_customize->add_section( 'logistiq_performance', [
            'title' => __( 'Performance', 'logistiq' ),
            'panel' => 'logistiq_options',
        ] );

        $wp_customize->add_setting( 'logistiq_lazy_load', [
            'default'           => true,
            'sanitize_callback' => 'wp_validate_boolean',
        ] );
        $wp_customize->add_control( 'logistiq_lazy_load', [
            'label'   => __( 'Enable Lazy Loading', 'logistiq' ),
            'section' => 'logistiq_performance',
            'type'    => 'checkbox',
        ] );

        $wp_customize->add_setting( 'logistiq_smooth_scroll', [
            'default'           => true,
            'sanitize_callback' => 'wp_validate_boolean',
        ] );
        $wp_customize->add_control( 'logistiq_smooth_scroll', [
            'label'   => __( 'Enable Smooth Scrolling', 'logistiq' ),
            'section' => 'logistiq_performance',
            'type'    => 'checkbox',
        ] );

        // ── Section: Social Links ──
        $wp_customize->add_section( 'logistiq_social', [
            'title' => __( 'Social Links', 'logistiq' ),
            'panel' => 'logistiq_options',
        ] );

        $socials = [ 'facebook', 'twitter', 'instagram', 'linkedin', 'youtube' ];
        foreach ( $socials as $social ) {
            $wp_customize->add_setting( "logistiq_social_{$social}", [
                'default'           => '',
                'sanitize_callback' => 'esc_url_raw',
            ] );
            $wp_customize->add_control( "logistiq_social_{$social}", [
                'label'   => sprintf( __( '%s URL', 'logistiq' ), ucfirst( $social ) ),
                'section' => 'logistiq_social',
                'type'    => 'url',
            ] );
        }
    }
}
