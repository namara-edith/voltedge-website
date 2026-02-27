<?php
function theme_enqueue_scripts() {
    // Vite dev server URL
    $vite_server = 'http://localhost:5173/main.js';

    if ( defined('WP_DEBUG') && WP_DEBUG ) {
        // Dev mode: hot reload
        wp_enqueue_script('theme-main', $vite_server, [], null, true);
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
?>