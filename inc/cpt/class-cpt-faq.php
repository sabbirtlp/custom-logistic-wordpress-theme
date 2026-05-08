<?php
/**
 * CPT: FAQ
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Logistiq_CPT_FAQ {

    public static function register() {
        $labels = [
            'name'               => __( 'FAQs', 'logistiq' ),
            'singular_name'      => __( 'FAQ', 'logistiq' ),
            'menu_name'          => __( 'FAQs', 'logistiq' ),
            'add_new'            => __( 'Add New', 'logistiq' ),
            'add_new_item'       => __( 'Add New FAQ', 'logistiq' ),
            'edit_item'          => __( 'Edit FAQ', 'logistiq' ),
            'new_item'           => __( 'New FAQ', 'logistiq' ),
            'view_item'          => __( 'View FAQ', 'logistiq' ),
            'search_items'       => __( 'Search FAQs', 'logistiq' ),
            'not_found'          => __( 'No FAQs found', 'logistiq' ),
            'not_found_in_trash' => __( 'No FAQs found in trash', 'logistiq' ),
        ];

        $args = [
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'query_var'          => true,
            'rewrite'            => [ 'slug' => 'faq', 'with_front' => false ],
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 9,
            'menu_icon'          => 'dashicons-editor-help',
            'supports'           => [ 'title', 'editor', 'custom-fields' ],
        ];

        register_post_type( 'logistiq_faq', $args );

        // FAQ Category
        register_taxonomy( 'faq_category', 'logistiq_faq', [
            'labels'            => [
                'name'          => __( 'FAQ Categories', 'logistiq' ),
                'singular_name' => __( 'FAQ Category', 'logistiq' ),
            ],
            'hierarchical'      => true,
            'public'            => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => [ 'slug' => 'faq-category' ],
        ] );
    }
}
