<?php
/**
 * Template Functions
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Body classes
 */
function logistiq_body_classes( $classes ) {
    if ( ! is_singular() ) $classes[] = 'hfeed';
    if ( is_singular() && ! post_password_required() && has_post_thumbnail() ) $classes[] = 'has-post-thumbnail';
    if ( get_theme_mod( 'logistiq_default_dark', false ) ) $classes[] = 'dark-mode';
    if ( get_theme_mod( 'logistiq_sticky_header', true ) ) $classes[] = 'has-sticky-header';
    $classes[] = 'header-' . get_theme_mod( 'logistiq_header_style', 'style-1' );
    return $classes;
}
add_filter( 'body_class', 'logistiq_body_classes' );

/**
 * Excerpt length
 */
function logistiq_excerpt_length( $length ) {
    return is_admin() ? $length : 25;
}
add_filter( 'excerpt_length', 'logistiq_excerpt_length' );

/**
 * Excerpt more
 */
function logistiq_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'logistiq_excerpt_more' );

/**
 * Pingback header
 */
function logistiq_pingback_header() {
    if ( is_singular() && pings_open() ) {
        printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
    }
}
add_action( 'wp_head', 'logistiq_pingback_header' );
