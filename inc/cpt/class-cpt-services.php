<?php
/**
 * CPT: Services
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Logistiq_CPT_Services {

    public static function register() {
        $labels = [
            'name'               => __( 'Services', 'logistiq' ),
            'singular_name'      => __( 'Service', 'logistiq' ),
            'menu_name'          => __( 'Services', 'logistiq' ),
            'add_new'            => __( 'Add New', 'logistiq' ),
            'add_new_item'       => __( 'Add New Service', 'logistiq' ),
            'edit_item'          => __( 'Edit Service', 'logistiq' ),
            'new_item'           => __( 'New Service', 'logistiq' ),
            'view_item'          => __( 'View Service', 'logistiq' ),
            'search_items'       => __( 'Search Services', 'logistiq' ),
            'not_found'          => __( 'No services found', 'logistiq' ),
            'not_found_in_trash' => __( 'No services found in trash', 'logistiq' ),
        ];

        $args = [
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'query_var'          => true,
            'rewrite'            => [ 'slug' => 'services', 'with_front' => false ],
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 5,
            'menu_icon'          => 'dashicons-admin-multisite',
            'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ],
            'template'           => [],
        ];

        register_post_type( 'logistiq_service', $args );

        // Service Categories Taxonomy
        register_taxonomy( 'service_category', 'logistiq_service', [
            'labels'            => [
                'name'          => __( 'Service Categories', 'logistiq' ),
                'singular_name' => __( 'Service Category', 'logistiq' ),
            ],
            'hierarchical'      => true,
            'public'            => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => [ 'slug' => 'service-category' ],
        ] );
    }
}
