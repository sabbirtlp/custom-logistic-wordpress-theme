<?php
/**
 * CPT: Testimonials
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Logistiq_CPT_Testimonials {

    public static function register() {
        $labels = [
            'name'               => __( 'Testimonials', 'logistiq' ),
            'singular_name'      => __( 'Testimonial', 'logistiq' ),
            'menu_name'          => __( 'Testimonials', 'logistiq' ),
            'add_new'            => __( 'Add New', 'logistiq' ),
            'add_new_item'       => __( 'Add New Testimonial', 'logistiq' ),
            'edit_item'          => __( 'Edit Testimonial', 'logistiq' ),
            'new_item'           => __( 'New Testimonial', 'logistiq' ),
            'view_item'          => __( 'View Testimonial', 'logistiq' ),
            'search_items'       => __( 'Search Testimonials', 'logistiq' ),
            'not_found'          => __( 'No testimonials found', 'logistiq' ),
            'not_found_in_trash' => __( 'No testimonials found in trash', 'logistiq' ),
        ];

        $args = [
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'query_var'          => true,
            'rewrite'            => [ 'slug' => 'testimonials', 'with_front' => false ],
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 7,
            'menu_icon'          => 'dashicons-format-quote',
            'supports'           => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
        ];

        register_post_type( 'logistiq_testimonial', $args );
    }
}
