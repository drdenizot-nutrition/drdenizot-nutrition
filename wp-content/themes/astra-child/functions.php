<?php
/**
 * Astra Child Theme
 *
 * Customizations for Dr Aurélie Denizot Nutrition.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue child theme stylesheet.
 */
function drdenizot_enqueue_child_styles() {
    $css_path = get_stylesheet_directory() . '/assets/css/style.css';
    $css_uri  = get_stylesheet_directory_uri() . '/assets/css/style.css';

    wp_enqueue_style(
        'drdenizot-astra-child',
        $css_uri,
        array( 'astra-theme-css' ),
        file_exists( $css_path ) ? filemtime( $css_path ) : wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'drdenizot_enqueue_child_styles' );

/**
 * Enqueue booking interactions.
 */
function astra_child_enqueue_booking_script() {
    $script_path = get_stylesheet_directory() . '/assets/js/booking.js';

    wp_enqueue_script(
        'astra-child-booking',
        get_stylesheet_directory_uri() . '/assets/js/booking.js',
        array(),
        file_exists($script_path) ? filemtime($script_path) : '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'astra_child_enqueue_booking_script');
