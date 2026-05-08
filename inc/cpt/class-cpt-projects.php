<?php
/**
 * CPT: Projects
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Logistiq_CPT_Projects {

    public static function register() {
        $labels = [
            'name'               => __( 'Projects', 'logistiq' ),
            'singular_name'      => __( 'Project', 'logistiq' ),
            'menu_name'          => __( 'Projects', 'logistiq' ),
            'add_new'            => __( 'Add New', 'logistiq' ),
            'add_new_item'       => __( 'Add New Project', 'logistiq' ),
            'edit_item'          => __( 'Edit Project', 'logistiq' ),
            'new_item'           => __( 'New Project', 'logistiq' ),
            'view_item'          => __( 'View Project', 'logistiq' ),
            'search_items'       => __( 'Search Projects', 'logistiq' ),
            'not_found'          => __( 'No projects found', 'logistiq' ),
            'not_found_in_trash' => __( 'No projects found in trash', 'logistiq' ),
        ];

        $args = [
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'query_var'          => true,
            'rewrite'            => [ 'slug' => 'projects', 'with_front' => false ],
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 8,
            'menu_icon'          => 'dashicons-portfolio',
            'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions' ],
        ];

        register_post_type( 'logistiq_project', $args );

        // Project Type Taxonomy
        register_taxonomy( 'project_type', 'logistiq_project', [
            'labels'            => [
                'name'          => __( 'Project Types', 'logistiq' ),
                'singular_name' => __( 'Project Type', 'logistiq' ),
            ],
            'hierarchical'      => true,
            'public'            => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => [ 'slug' => 'project-type' ],
        ] );
    }
}
