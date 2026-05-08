<?php
/**
 * Sidebar Template
 * @package Logistiq
 */
if ( is_active_sidebar( 'sidebar-blog' ) ) {
    dynamic_sidebar( 'sidebar-blog' );
} elseif ( is_active_sidebar( 'sidebar-page' ) ) {
    dynamic_sidebar( 'sidebar-page' );
}
