<?php
/**
 * Logistiq Theme Functions
 *
 * @package Logistiq
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Theme constants
define( 'LOGISTIQ_VERSION', '1.0.0' );
define( 'LOGISTIQ_DIR', get_template_directory() );
define( 'LOGISTIQ_URI', get_template_directory_uri() );
define( 'LOGISTIQ_INC', LOGISTIQ_DIR . '/inc' );
define( 'LOGISTIQ_ASSETS', LOGISTIQ_URI . '/assets' );

/**
 * Main Logistiq Theme Class
 */
final class Logistiq_Theme {

    /**
     * Singleton instance
     */
    private static $instance = null;

    /**
     * Get singleton instance
     */
    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    /**
     * Load required files
     */
    private function load_dependencies() {
        // Core
        require_once LOGISTIQ_INC . '/class-theme-setup.php';
        require_once LOGISTIQ_INC . '/class-assets.php';
        require_once LOGISTIQ_INC . '/class-menus.php';
        require_once LOGISTIQ_INC . '/class-widgets.php';
        require_once LOGISTIQ_INC . '/class-customizer.php';

        // Custom Post Types
        require_once LOGISTIQ_INC . '/cpt/class-cpt-services.php';
        require_once LOGISTIQ_INC . '/cpt/class-cpt-team.php';
        require_once LOGISTIQ_INC . '/cpt/class-cpt-testimonials.php';
        require_once LOGISTIQ_INC . '/cpt/class-cpt-projects.php';
        require_once LOGISTIQ_INC . '/cpt/class-cpt-faq.php';
        require_once LOGISTIQ_INC . '/cpt/class-cpt-tracking.php';

        // ACF Fields
        if ( class_exists( 'ACF' ) ) {
            require_once LOGISTIQ_INC . '/acf/class-acf-fields.php';
        }

        // Template tags
        require_once LOGISTIQ_INC . '/template-tags.php';
        require_once LOGISTIQ_INC . '/template-functions.php';

        // Elementor Integration
        if ( did_action( 'elementor/loaded' ) ) {
            require_once LOGISTIQ_INC . '/elementor/class-elementor-integration.php';
        }

        // Gutenberg Blocks
        require_once LOGISTIQ_INC . '/gutenberg/class-gutenberg-blocks.php';

        // WooCommerce
        if ( class_exists( 'WooCommerce' ) ) {
            require_once LOGISTIQ_INC . '/woocommerce/class-woocommerce-setup.php';
        }

        // Theme Options
        require_once LOGISTIQ_INC . '/class-theme-options.php';

        // Performance
        require_once LOGISTIQ_INC . '/class-performance.php';

        // Demo Import
        require_once LOGISTIQ_INC . '/class-demo-import.php';
    }

    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Initialize core modules
        add_action( 'after_setup_theme', [ 'Logistiq_Theme_Setup', 'init' ] );
        add_action( 'wp_enqueue_scripts', [ 'Logistiq_Assets', 'enqueue_frontend' ] );
        add_action( 'enqueue_block_editor_assets', [ 'Logistiq_Assets', 'enqueue_editor' ] );
        add_action( 'after_setup_theme', [ 'Logistiq_Menus', 'register' ] );
        add_action( 'widgets_init', [ 'Logistiq_Widgets', 'register' ] );
        add_action( 'customize_register', [ 'Logistiq_Customizer', 'register' ] );

        // Initialize CPTs
        add_action( 'init', [ 'Logistiq_CPT_Services', 'register' ] );
        add_action( 'init', [ 'Logistiq_CPT_Team', 'register' ] );
        add_action( 'init', [ 'Logistiq_CPT_Testimonials', 'register' ] );
        add_action( 'init', [ 'Logistiq_CPT_Projects', 'register' ] );
        add_action( 'init', [ 'Logistiq_CPT_FAQ', 'register' ] );
        add_action( 'init', [ 'Logistiq_CPT_Tracking', 'register' ] );

        // ACF
        if ( class_exists( 'ACF' ) ) {
            add_action( 'acf/init', [ 'Logistiq_ACF_Fields', 'register' ] );
        }

        // Elementor
        add_action( 'elementor/init', function() {
            if ( class_exists( 'Logistiq_Elementor_Integration' ) ) {
                Logistiq_Elementor_Integration::instance();
            }
        });

        // Gutenberg
        add_action( 'init', [ 'Logistiq_Gutenberg_Blocks', 'register' ] );

        // WooCommerce
        if ( class_exists( 'WooCommerce' ) ) {
            Logistiq_WooCommerce_Setup::init();
        }

        // Performance
        add_action( 'wp', [ 'Logistiq_Performance', 'init' ] );

        // Theme Options
        add_action( 'admin_menu', [ 'Logistiq_Theme_Options', 'add_menu' ] );

        // AJAX handlers
        add_action( 'wp_ajax_logistiq_tracking', [ $this, 'handle_tracking' ] );
        add_action( 'wp_ajax_nopriv_logistiq_tracking', [ $this, 'handle_tracking' ] );
        add_action( 'wp_ajax_logistiq_quote', [ $this, 'handle_quote' ] );
        add_action( 'wp_ajax_nopriv_logistiq_quote', [ $this, 'handle_quote' ] );
    }

    /**
     * Handle AJAX tracking form
     */
    public function handle_tracking() {
        check_ajax_referer( 'logistiq_nonce', 'nonce' );

        $tracking_id = sanitize_text_field( $_POST['tracking_id'] ?? '' );

        if ( empty( $tracking_id ) ) {
            wp_send_json_error( [ 'message' => __( 'Please enter a tracking ID.', 'logistiq' ) ] );
        }

        // Query tracking CPT
        $args = [
            'post_type'  => 'logistiq_tracking',
            'meta_query' => [
                [
                    'key'   => '_tracking_number',
                    'value' => $tracking_id,
                ],
            ],
            'posts_per_page' => 1,
        ];

        $query = new WP_Query( $args );

        if ( $query->have_posts() ) {
            $query->the_post();
            $status    = get_field( 'tracking_status' );
            $locations = get_field( 'tracking_locations' );
            $eta       = get_field( 'estimated_delivery' );

            wp_send_json_success( [
                'status'    => $status,
                'locations' => $locations,
                'eta'       => $eta,
                'title'     => get_the_title(),
            ] );
            wp_reset_postdata();
        } else {
            wp_send_json_error( [ 'message' => __( 'Tracking ID not found.', 'logistiq' ) ] );
        }
    }

    /**
     * Handle AJAX quote request
     */
    public function handle_quote() {
        check_ajax_referer( 'logistiq_nonce', 'nonce' );

        $name     = sanitize_text_field( $_POST['name'] ?? '' );
        $email    = sanitize_email( $_POST['email'] ?? '' );
        $phone    = sanitize_text_field( $_POST['phone'] ?? '' );
        $service  = sanitize_text_field( $_POST['service'] ?? '' );
        $distance = absint( $_POST['distance'] ?? 0 );
        $message  = sanitize_textarea_field( $_POST['message'] ?? '' );

        if ( empty( $name ) || empty( $email ) ) {
            wp_send_json_error( [ 'message' => __( 'Name and email are required.', 'logistiq' ) ] );
        }

        // Send email notification
        $admin_email = get_option( 'admin_email' );
        $subject     = sprintf( __( 'New Quote Request from %s', 'logistiq' ), $name );
        $body        = sprintf(
            "Name: %s\nEmail: %s\nPhone: %s\nService: %s\nDistance: %d km\nMessage: %s",
            $name, $email, $phone, $service, $distance, $message
        );

        $headers = [ 'Content-Type: text/plain; charset=UTF-8' ];

        wp_mail( $admin_email, $subject, $body, $headers );

        wp_send_json_success( [ 'message' => __( 'Quote request sent successfully!', 'logistiq' ) ] );
    }

    /**
     * Prevent cloning
     */
    private function __clone() {}

    /**
     * Prevent unserialization
     */
    public function __wakeup() {
        throw new \Exception( 'Cannot unserialize singleton' );
    }
}

// Initialize theme
Logistiq_Theme::instance();
