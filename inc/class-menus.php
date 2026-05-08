<?php
/**
 * Menu Registration & Walker
 *
 * @package Logistiq
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Logistiq_Menus {

    /**
     * Register menus
     */
    public static function register() {
        register_nav_menus( [
            'primary'  => __( 'Primary Menu', 'logistiq' ),
            'mobile'   => __( 'Mobile Menu', 'logistiq' ),
            'footer'   => __( 'Footer Menu', 'logistiq' ),
            'topbar'   => __( 'Top Bar Menu', 'logistiq' ),
        ] );
    }
}

/**
 * Custom Mega Menu Walker
 */
class Logistiq_Mega_Menu_Walker extends Walker_Nav_Menu {

    /**
     * Starts the element output
     */
    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $indent  = ( $depth ) ? str_repeat( "\t", $depth ) : '';
        $classes = empty( $item->classes ) ? [] : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        // Check for mega menu
        $is_mega = get_post_meta( $item->ID, '_logistiq_mega_menu', true );
        if ( $is_mega && $depth === 0 ) {
            $classes[] = 'has-mega-menu';
        }

        // Check for submenu
        if ( in_array( 'menu-item-has-children', $classes ) ) {
            $classes[] = 'has-dropdown';
        }

        $class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
        $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

        $id_attr = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );
        $id_attr = $id_attr ? ' id="' . esc_attr( $id_attr ) . '"' : '';

        $output .= $indent . '<li' . $id_attr . $class_names . '>';

        $atts           = [];
        $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
        $atts['target'] = ! empty( $item->target ) ? $item->target : '';
        $atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
        $atts['href']   = ! empty( $item->url ) ? $item->url : '';

        if ( $depth === 0 ) {
            $atts['class'] = 'nav-link';
        } else {
            $atts['class'] = 'dropdown-link';
        }

        $atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = apply_filters( 'the_title', $item->title, $item->ID );
        $title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

        $item_output  = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . $title . $args->link_after;

        // Add dropdown arrow for items with children
        if ( in_array( 'menu-item-has-children', (array) $item->classes ) && $depth === 0 ) {
            $item_output .= '<svg class="dropdown-arrow" width="10" height="6" viewBox="0 0 10 6" fill="none"><path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        }

        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
    }

    /**
     * Start sub menu
     */
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $indent  = str_repeat( "\t", $depth );
        $classes = [ 'sub-menu' ];

        if ( $depth === 0 ) {
            $classes[] = 'dropdown-menu';
        }

        $output .= "\n{$indent}<ul class=\"" . esc_attr( implode( ' ', $classes ) ) . "\">\n";
    }
}
