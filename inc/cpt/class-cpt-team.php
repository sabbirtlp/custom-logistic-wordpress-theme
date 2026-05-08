<?php
/**
 * CPT: Team Members
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Logistiq_CPT_Team {

    public static function register() {
        $labels = [
            'name'               => __( 'Team Members', 'logistiq' ),
            'singular_name'      => __( 'Team Member', 'logistiq' ),
            'menu_name'          => __( 'Team', 'logistiq' ),
            'add_new'            => __( 'Add New', 'logistiq' ),
            'add_new_item'       => __( 'Add New Team Member', 'logistiq' ),
            'edit_item'          => __( 'Edit Team Member', 'logistiq' ),
            'new_item'           => __( 'New Team Member', 'logistiq' ),
            'view_item'          => __( 'View Team Member', 'logistiq' ),
            'search_items'       => __( 'Search Team Members', 'logistiq' ),
            'not_found'          => __( 'No team members found', 'logistiq' ),
            'not_found_in_trash' => __( 'No team members found in trash', 'logistiq' ),
        ];

        $args = [
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'query_var'          => true,
            'rewrite'            => [ 'slug' => 'team', 'with_front' => false ],
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 6,
            'menu_icon'          => 'dashicons-groups',
            'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        ];

        register_post_type( 'logistiq_team', $args );

        // Department Taxonomy
        register_taxonomy( 'department', 'logistiq_team', [
            'labels'            => [
                'name'          => __( 'Departments', 'logistiq' ),
                'singular_name' => __( 'Department', 'logistiq' ),
            ],
            'hierarchical'      => true,
            'public'            => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => [ 'slug' => 'department' ],
        ] );
    }
}
