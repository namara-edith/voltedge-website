<?php
function theme_enqueue_scripts() {
    // Enqueue theme stylesheet
    wp_enqueue_style('theme-style', get_stylesheet_uri());
    
    // Vite dev server URL
    $vite_server = 'http://localhost:5173/main.js';

    if ( defined('WP_DEBUG') && WP_DEBUG ) {
        // Dev mode: hot reload with type module
        wp_enqueue_script('theme-main', $vite_server, [], null, true);
        wp_script_add_data('theme-main', 'type', 'module');
    } else {
        // Production: built file
        wp_enqueue_script('theme-main', get_template_directory_uri() . '/dist/main.js', [], null, true);
    }
}
add_action('wp_enqueue_scripts', 'theme_enqueue_scripts');

// Register menus
function voltedge_register_menus() {
    register_nav_menus(array(
        'header-menu' => __( 'Header Menu' ),
        'footer-menu' => __( 'Footer Menu' ),
    ));
}
add_action('after_setup_theme', 'voltedge_register_menus');

// Custom menu walker to fix menu display
function voltedge_nav_menu_atts( $atts, $item, $depth ) {
    $atts['class'] = 'menu-link';
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'voltedge_nav_menu_atts', 10, 3 );

// Add theme support
function voltedge_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'voltedge_theme_setup');