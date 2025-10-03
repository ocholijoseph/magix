<?php
// Start the engine.
require_once get_template_directory() . '/lib/init.php';

// Theme setup.
add_action( 'after_setup_theme', 'magix_theme_setup' );
function magix_theme_setup() {
    // Add theme support for various features.
}

require_once get_template_directory() . '/includes/class-tgm-plugin-activation.php';

add_action( 'tgmpa_register', 'magix_register_required_plugins' );
function magix_register_required_plugins() {
    $plugins = [
        [
            'name'      => 'WPBakery Page Builder',
            'slug'      => 'js_composer',
            'required'  => false,
        ],
        [
            'name'      => 'Slider Revolution',
            'slug'      => 'revslider',
            'required'  => false,
        ],
    ];
    tgmpa( $plugins );
}

function magix_social_login_integration() {
    // This function would check if the WordPress Social Login plugin is active
    // and then add the login buttons to the appropriate hooks.
    if ( function_exists( 'wsl_render_auth_widget' ) ) {
        // Example: add_action( 'woocommerce_login_form_end', 'wsl_render_auth_widget' );
    }
}
add_action( 'init', 'magix_social_login_integration' );

// Enqueue scripts and styles.
add_action( 'wp_enqueue_scripts', 'magix_enqueue_scripts_styles' );
function magix_enqueue_scripts_styles() {
    wp_enqueue_style( 'magix-style', get_stylesheet_uri() );
}
