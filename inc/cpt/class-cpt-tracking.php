<?php
/**
 * CPT: Tracking Locations
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Logistiq_CPT_Tracking {

    public static function register() {
        $labels = [
            'name'               => __( 'Tracking', 'logistiq' ),
            'singular_name'      => __( 'Tracking Entry', 'logistiq' ),
            'menu_name'          => __( 'Tracking', 'logistiq' ),
            'add_new'            => __( 'Add New', 'logistiq' ),
            'add_new_item'       => __( 'Add New Tracking Entry', 'logistiq' ),
            'edit_item'          => __( 'Edit Tracking Entry', 'logistiq' ),
            'new_item'           => __( 'New Tracking Entry', 'logistiq' ),
            'view_item'          => __( 'View Tracking Entry', 'logistiq' ),
            'search_items'       => __( 'Search Tracking', 'logistiq' ),
            'not_found'          => __( 'No tracking entries found', 'logistiq' ),
            'not_found_in_trash' => __( 'No tracking entries found in trash', 'logistiq' ),
        ];

        $args = [
            'labels'             => $labels,
            'public'             => false,
            'publicly_queryable' => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'show_in_rest'       => true,
            'query_var'          => false,
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'menu_position'      => 10,
            'menu_icon'          => 'dashicons-location-alt',
            'supports'           => [ 'title', 'custom-fields' ],
        ];

        register_post_type( 'logistiq_tracking', $args );
    }
}
