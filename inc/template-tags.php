<?php
/**
 * Template Tags
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function logistiq_posted_on() {
    $time = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
    echo '<span class="posted-on">' . sprintf( $time, esc_attr( get_the_date( DATE_W3C ) ), esc_html( get_the_date() ) ) . '</span>';
}

function logistiq_posted_by() {
    echo '<span class="byline"><a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>';
}

function logistiq_entry_categories() {
    if ( 'post' === get_post_type() ) {
        $cats = get_the_category_list( ', ' );
        if ( $cats ) echo '<span class="cat-links">' . $cats . '</span>';
    }
}

function logistiq_comment_count() {
    if ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
        echo '<span class="comments-link">';
        comments_popup_link( __( '0 Comment', 'logistiq' ), __( '1 Comment', 'logistiq' ), __( '% Comments', 'logistiq' ) );
        echo '</span>';
    }
}

function logistiq_post_thumbnail( $size = 'logistiq-blog' ) {
    if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) return;
    if ( is_singular() ) {
        echo '<div class="post-thumbnail">';
        the_post_thumbnail( $size, [ 'class' => 'img-fluid', 'loading' => 'eager' ] );
        echo '</div>';
    } else {
        echo '<a class="post-thumbnail" href="' . esc_url( get_permalink() ) . '">';
        the_post_thumbnail( $size, [ 'class' => 'img-fluid', 'alt' => the_title_attribute( [ 'echo' => false ] ) ] );
        echo '</a>';
    }
}

function logistiq_site_logo() {
    if ( has_custom_logo() ) {
        the_custom_logo();
    } else {
        echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="site-logo-text" rel="home">';
        echo '<span class="logo-logis">Logis</span><span class="logo-tiq">tiq</span></a>';
    }
}

function logistiq_social_links( $class = '' ) {
    $socials = [ 'facebook' => 'fab fa-facebook-f', 'twitter' => 'fab fa-x-twitter', 'instagram' => 'fab fa-instagram', 'linkedin' => 'fab fa-linkedin-in', 'youtube' => 'fab fa-youtube' ];
    echo '<div class="social-links ' . esc_attr( $class ) . '">';
    foreach ( $socials as $name => $icon ) {
        $url = get_theme_mod( "logistiq_social_{$name}", '' );
        if ( $url ) echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( ucfirst( $name ) ) . '"><i class="' . esc_attr( $icon ) . '"></i></a>';
    }
    echo '</div>';
}

function logistiq_breadcrumbs() {
    if ( is_front_page() ) return;
    echo '<nav class="breadcrumbs" aria-label="Breadcrumb"><ol class="breadcrumb-list">';
    echo '<li class="breadcrumb-item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'logistiq' ) . '</a></li>';
    if ( is_single() || is_page() ) {
        echo '<li class="breadcrumb-item active">' . esc_html( get_the_title() ) . '</li>';
    } elseif ( is_archive() ) {
        echo '<li class="breadcrumb-item active">' . esc_html( get_the_archive_title() ) . '</li>';
    } elseif ( is_search() ) {
        echo '<li class="breadcrumb-item active">' . sprintf( esc_html__( 'Search: %s', 'logistiq' ), get_search_query() ) . '</li>';
    }
    echo '</ol></nav>';
}
