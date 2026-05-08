<?php
/**
 * Widget Areas Registration
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Logistiq_Widgets {

    /**
     * Register widget areas
     */
    public static function register() {
        // Blog Sidebar
        register_sidebar( [
            'name'          => __( 'Blog Sidebar', 'logistiq' ),
            'id'            => 'sidebar-blog',
            'description'   => __( 'Widgets for blog sidebar.', 'logistiq' ),
            'before_widget' => '<div id="%1$s" class="widget logistiq-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ] );

        // Page Sidebar
        register_sidebar( [
            'name'          => __( 'Page Sidebar', 'logistiq' ),
            'id'            => 'sidebar-page',
            'description'   => __( 'Widgets for page sidebar.', 'logistiq' ),
            'before_widget' => '<div id="%1$s" class="widget logistiq-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ] );

        // Shop Sidebar
        register_sidebar( [
            'name'          => __( 'Shop Sidebar', 'logistiq' ),
            'id'            => 'sidebar-shop',
            'description'   => __( 'Widgets for WooCommerce shop.', 'logistiq' ),
            'before_widget' => '<div id="%1$s" class="widget logistiq-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ] );

        // Footer widgets (4 columns)
        for ( $i = 1; $i <= 4; $i++ ) {
            register_sidebar( [
                'name'          => sprintf( __( 'Footer Column %d', 'logistiq' ), $i ),
                'id'            => 'footer-' . $i,
                'description'   => sprintf( __( 'Footer column %d widgets.', 'logistiq' ), $i ),
                'before_widget' => '<div id="%1$s" class="widget footer-widget %2$s">',
                'after_widget'  => '</div>',
                'before_title'  => '<h4 class="footer-widget-title">',
                'after_title'   => '</h4>',
            ] );
        }

        // Top Bar Widget
        register_sidebar( [
            'name'          => __( 'Top Bar', 'logistiq' ),
            'id'            => 'topbar',
            'description'   => __( 'Top bar widgets area.', 'logistiq' ),
            'before_widget' => '<div id="%1$s" class="topbar-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<span class="topbar-title">',
            'after_title'   => '</span>',
        ] );
    }
}
