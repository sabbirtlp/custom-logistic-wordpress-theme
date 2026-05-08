<?php
/**
 * ACF Field Groups
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Logistiq_ACF_Fields {

    /**
     * Register ACF field groups
     */
    public static function register() {
        if ( ! function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

        self::register_service_fields();
        self::register_team_fields();
        self::register_testimonial_fields();
        self::register_project_fields();
        self::register_faq_fields();
        self::register_tracking_fields();
        self::register_theme_options();
    }

    /**
     * Service Fields
     */
    private static function register_service_fields() {
        acf_add_local_field_group( [
            'key'    => 'group_service_details',
            'title'  => __( 'Service Details', 'logistiq' ),
            'fields' => [
                [
                    'key'   => 'field_service_icon',
                    'label' => __( 'Service Icon', 'logistiq' ),
                    'name'  => 'service_icon',
                    'type'  => 'text',
                    'instructions' => __( 'Enter icon class (e.g., flaticon-shipping) or upload SVG', 'logistiq' ),
                ],
                [
                    'key'   => 'field_service_icon_svg',
                    'label' => __( 'Icon SVG Upload', 'logistiq' ),
                    'name'  => 'service_icon_svg',
                    'type'  => 'image',
                    'return_format' => 'url',
                    'mime_types'    => 'svg,png',
                ],
                [
                    'key'   => 'field_service_short_desc',
                    'label' => __( 'Short Description', 'logistiq' ),
                    'name'  => 'service_short_desc',
                    'type'  => 'textarea',
                    'rows'  => 3,
                ],
                [
                    'key'   => 'field_service_features',
                    'label' => __( 'Key Features', 'logistiq' ),
                    'name'  => 'service_features',
                    'type'  => 'repeater',
                    'layout' => 'table',
                    'sub_fields' => [
                        [
                            'key'   => 'field_feature_text',
                            'label' => __( 'Feature', 'logistiq' ),
                            'name'  => 'feature_text',
                            'type'  => 'text',
                        ],
                    ],
                ],
                [
                    'key'   => 'field_service_cta_text',
                    'label' => __( 'CTA Button Text', 'logistiq' ),
                    'name'  => 'service_cta_text',
                    'type'  => 'text',
                    'default_value' => 'Read More',
                ],
                [
                    'key'   => 'field_service_color',
                    'label' => __( 'Service Card Color', 'logistiq' ),
                    'name'  => 'service_color',
                    'type'  => 'color_picker',
                    'default_value' => '#ff5e14',
                ],
            ],
            'location' => [
                [
                    [ 'param' => 'post_type', 'operator' => '==', 'value' => 'logistiq_service' ],
                ],
            ],
            'position' => 'normal',
            'style'    => 'default',
        ] );
    }

    /**
     * Team Member Fields
     */
    private static function register_team_fields() {
        acf_add_local_field_group( [
            'key'    => 'group_team_details',
            'title'  => __( 'Team Member Details', 'logistiq' ),
            'fields' => [
                [
                    'key'   => 'field_team_position',
                    'label' => __( 'Position/Role', 'logistiq' ),
                    'name'  => 'team_position',
                    'type'  => 'text',
                ],
                [
                    'key'   => 'field_team_email',
                    'label' => __( 'Email', 'logistiq' ),
                    'name'  => 'team_email',
                    'type'  => 'email',
                ],
                [
                    'key'   => 'field_team_phone',
                    'label' => __( 'Phone', 'logistiq' ),
                    'name'  => 'team_phone',
                    'type'  => 'text',
                ],
                [
                    'key'     => 'field_team_social',
                    'label'   => __( 'Social Links', 'logistiq' ),
                    'name'    => 'team_social',
                    'type'    => 'group',
                    'layout'  => 'table',
                    'sub_fields' => [
                        [
                            'key'   => 'field_social_facebook',
                            'label' => __( 'Facebook', 'logistiq' ),
                            'name'  => 'facebook',
                            'type'  => 'url',
                        ],
                        [
                            'key'   => 'field_social_twitter',
                            'label' => __( 'Twitter/X', 'logistiq' ),
                            'name'  => 'twitter',
                            'type'  => 'url',
                        ],
                        [
                            'key'   => 'field_social_linkedin',
                            'label' => __( 'LinkedIn', 'logistiq' ),
                            'name'  => 'linkedin',
                            'type'  => 'url',
                        ],
                        [
                            'key'   => 'field_social_instagram',
                            'label' => __( 'Instagram', 'logistiq' ),
                            'name'  => 'instagram',
                            'type'  => 'url',
                        ],
                    ],
                ],
                [
                    'key'   => 'field_team_bio',
                    'label' => __( 'Short Bio', 'logistiq' ),
                    'name'  => 'team_bio',
                    'type'  => 'textarea',
                    'rows'  => 4,
                ],
            ],
            'location' => [
                [
                    [ 'param' => 'post_type', 'operator' => '==', 'value' => 'logistiq_team' ],
                ],
            ],
        ] );
    }

    /**
     * Testimonial Fields
     */
    private static function register_testimonial_fields() {
        acf_add_local_field_group( [
            'key'    => 'group_testimonial_details',
            'title'  => __( 'Testimonial Details', 'logistiq' ),
            'fields' => [
                [
                    'key'   => 'field_testimonial_rating',
                    'label' => __( 'Rating (1-5)', 'logistiq' ),
                    'name'  => 'testimonial_rating',
                    'type'  => 'number',
                    'min'   => 1,
                    'max'   => 5,
                    'default_value' => 5,
                ],
                [
                    'key'   => 'field_testimonial_position',
                    'label' => __( 'Client Position', 'logistiq' ),
                    'name'  => 'testimonial_position',
                    'type'  => 'text',
                ],
                [
                    'key'   => 'field_testimonial_company',
                    'label' => __( 'Company', 'logistiq' ),
                    'name'  => 'testimonial_company',
                    'type'  => 'text',
                ],
            ],
            'location' => [
                [
                    [ 'param' => 'post_type', 'operator' => '==', 'value' => 'logistiq_testimonial' ],
                ],
            ],
        ] );
    }

    /**
     * Project Fields
     */
    private static function register_project_fields() {
        acf_add_local_field_group( [
            'key'    => 'group_project_details',
            'title'  => __( 'Project Details', 'logistiq' ),
            'fields' => [
                [
                    'key'   => 'field_project_client',
                    'label' => __( 'Client Name', 'logistiq' ),
                    'name'  => 'project_client',
                    'type'  => 'text',
                ],
                [
                    'key'   => 'field_project_date',
                    'label' => __( 'Project Date', 'logistiq' ),
                    'name'  => 'project_date',
                    'type'  => 'date_picker',
                    'return_format' => 'F j, Y',
                ],
                [
                    'key'   => 'field_project_location',
                    'label' => __( 'Location', 'logistiq' ),
                    'name'  => 'project_location',
                    'type'  => 'text',
                ],
                [
                    'key'     => 'field_project_gallery',
                    'label'   => __( 'Project Gallery', 'logistiq' ),
                    'name'    => 'project_gallery',
                    'type'    => 'gallery',
                    'return_format' => 'array',
                ],
            ],
            'location' => [
                [
                    [ 'param' => 'post_type', 'operator' => '==', 'value' => 'logistiq_project' ],
                ],
            ],
        ] );
    }

    /**
     * FAQ Fields (answer stored in post content)
     */
    private static function register_faq_fields() {
        acf_add_local_field_group( [
            'key'    => 'group_faq_details',
            'title'  => __( 'FAQ Settings', 'logistiq' ),
            'fields' => [
                [
                    'key'   => 'field_faq_order',
                    'label' => __( 'Display Order', 'logistiq' ),
                    'name'  => 'faq_order',
                    'type'  => 'number',
                    'default_value' => 0,
                ],
                [
                    'key'   => 'field_faq_open',
                    'label' => __( 'Open by Default', 'logistiq' ),
                    'name'  => 'faq_open_default',
                    'type'  => 'true_false',
                    'default_value' => 0,
                ],
            ],
            'location' => [
                [
                    [ 'param' => 'post_type', 'operator' => '==', 'value' => 'logistiq_faq' ],
                ],
            ],
        ] );
    }

    /**
     * Tracking Fields
     */
    private static function register_tracking_fields() {
        acf_add_local_field_group( [
            'key'    => 'group_tracking_details',
            'title'  => __( 'Tracking Details', 'logistiq' ),
            'fields' => [
                [
                    'key'   => 'field_tracking_number',
                    'label' => __( 'Tracking Number', 'logistiq' ),
                    'name'  => '_tracking_number',
                    'type'  => 'text',
                    'required' => 1,
                ],
                [
                    'key'   => 'field_tracking_status',
                    'label' => __( 'Status', 'logistiq' ),
                    'name'  => 'tracking_status',
                    'type'  => 'select',
                    'choices' => [
                        'pending'    => 'Pending',
                        'picked_up'  => 'Picked Up',
                        'in_transit' => 'In Transit',
                        'out_delivery' => 'Out for Delivery',
                        'delivered'  => 'Delivered',
                        'returned'   => 'Returned',
                    ],
                ],
                [
                    'key'   => 'field_tracking_origin',
                    'label' => __( 'Origin', 'logistiq' ),
                    'name'  => 'tracking_origin',
                    'type'  => 'text',
                ],
                [
                    'key'   => 'field_tracking_destination',
                    'label' => __( 'Destination', 'logistiq' ),
                    'name'  => 'tracking_destination',
                    'type'  => 'text',
                ],
                [
                    'key'   => 'field_estimated_delivery',
                    'label' => __( 'Estimated Delivery', 'logistiq' ),
                    'name'  => 'estimated_delivery',
                    'type'  => 'date_picker',
                    'return_format' => 'F j, Y',
                ],
                [
                    'key'     => 'field_tracking_locations',
                    'label'   => __( 'Tracking Locations', 'logistiq' ),
                    'name'    => 'tracking_locations',
                    'type'    => 'repeater',
                    'layout'  => 'block',
                    'sub_fields' => [
                        [
                            'key'   => 'field_location_city',
                            'label' => __( 'City', 'logistiq' ),
                            'name'  => 'city',
                            'type'  => 'text',
                        ],
                        [
                            'key'   => 'field_location_date',
                            'label' => __( 'Date & Time', 'logistiq' ),
                            'name'  => 'datetime',
                            'type'  => 'date_time_picker',
                        ],
                        [
                            'key'   => 'field_location_status',
                            'label' => __( 'Status', 'logistiq' ),
                            'name'  => 'status',
                            'type'  => 'text',
                        ],
                    ],
                ],
            ],
            'location' => [
                [
                    [ 'param' => 'post_type', 'operator' => '==', 'value' => 'logistiq_tracking' ],
                ],
            ],
        ] );
    }

    /**
     * Theme Options (ACF Options Page)
     */
    private static function register_theme_options() {
        if ( function_exists( 'acf_add_options_page' ) ) {
            acf_add_options_page( [
                'page_title' => __( 'Logistiq Options', 'logistiq' ),
                'menu_title' => __( 'Logistiq Options', 'logistiq' ),
                'menu_slug'  => 'logistiq-options',
                'capability' => 'edit_theme_options',
                'redirect'   => false,
                'icon_url'   => 'dashicons-screenoptions',
                'position'   => 3,
            ] );

            acf_add_options_sub_page( [
                'page_title'  => __( 'Header Settings', 'logistiq' ),
                'menu_title'  => __( 'Header', 'logistiq' ),
                'parent_slug' => 'logistiq-options',
            ] );

            acf_add_options_sub_page( [
                'page_title'  => __( 'Footer Settings', 'logistiq' ),
                'menu_title'  => __( 'Footer', 'logistiq' ),
                'parent_slug' => 'logistiq-options',
            ] );

            acf_add_options_sub_page( [
                'page_title'  => __( 'General Settings', 'logistiq' ),
                'menu_title'  => __( 'General', 'logistiq' ),
                'parent_slug' => 'logistiq-options',
            ] );
        }

        // Hero Section Options
        acf_add_local_field_group( [
            'key'    => 'group_hero_options',
            'title'  => __( 'Hero Section', 'logistiq' ),
            'fields' => [
                [
                    'key'     => 'field_hero_slides',
                    'label'   => __( 'Hero Slides', 'logistiq' ),
                    'name'    => 'hero_slides',
                    'type'    => 'repeater',
                    'layout'  => 'block',
                    'sub_fields' => [
                        [
                            'key'   => 'field_hero_subtitle',
                            'label' => __( 'Subtitle', 'logistiq' ),
                            'name'  => 'subtitle',
                            'type'  => 'text',
                        ],
                        [
                            'key'   => 'field_hero_title',
                            'label' => __( 'Title', 'logistiq' ),
                            'name'  => 'title',
                            'type'  => 'text',
                        ],
                        [
                            'key'   => 'field_hero_desc',
                            'label' => __( 'Description', 'logistiq' ),
                            'name'  => 'description',
                            'type'  => 'textarea',
                            'rows'  => 3,
                        ],
                        [
                            'key'   => 'field_hero_bg',
                            'label' => __( 'Background Image', 'logistiq' ),
                            'name'  => 'bg_image',
                            'type'  => 'image',
                            'return_format' => 'url',
                        ],
                        [
                            'key'   => 'field_hero_btn_text',
                            'label' => __( 'Button Text', 'logistiq' ),
                            'name'  => 'btn_text',
                            'type'  => 'text',
                            'default_value' => 'About Us',
                        ],
                        [
                            'key'   => 'field_hero_btn_url',
                            'label' => __( 'Button URL', 'logistiq' ),
                            'name'  => 'btn_url',
                            'type'  => 'url',
                        ],
                    ],
                ],
            ],
            'location' => [
                [
                    [ 'param' => 'options_page', 'operator' => '==', 'value' => 'logistiq-options' ],
                ],
            ],
        ] );

        // Statistics Options
        acf_add_local_field_group( [
            'key'    => 'group_stats_options',
            'title'  => __( 'Statistics Section', 'logistiq' ),
            'fields' => [
                [
                    'key'     => 'field_stats_items',
                    'label'   => __( 'Statistics', 'logistiq' ),
                    'name'    => 'stats_items',
                    'type'    => 'repeater',
                    'layout'  => 'table',
                    'sub_fields' => [
                        [
                            'key'   => 'field_stat_number',
                            'label' => __( 'Number', 'logistiq' ),
                            'name'  => 'number',
                            'type'  => 'number',
                        ],
                        [
                            'key'   => 'field_stat_suffix',
                            'label' => __( 'Suffix (+, K, etc)', 'logistiq' ),
                            'name'  => 'suffix',
                            'type'  => 'text',
                        ],
                        [
                            'key'   => 'field_stat_label',
                            'label' => __( 'Label', 'logistiq' ),
                            'name'  => 'label',
                            'type'  => 'text',
                        ],
                    ],
                ],
            ],
            'location' => [
                [
                    [ 'param' => 'options_page', 'operator' => '==', 'value' => 'logistiq-options' ],
                ],
            ],
        ] );
    }
}
