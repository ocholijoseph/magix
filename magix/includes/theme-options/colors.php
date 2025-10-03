<?php
// This file would contain the Kirki framework configuration for color options.

function magix_sanitize_hex_color( $color ) {
    if ( '' === $color ) {
        return '';
    }

    // 3 or 6 hex digits, or the empty string.
    if ( preg_match( '|^#([A-Fa-f0-9]{3}){1,2}$|', $color ) ) {
        return $color;
    }

    return '#ffffff'; // Return a default color on failure.
}

// Example Kirki implementation:
/*
Kirki::add_section( 'color_section', array(
    'title'          => esc_html__( 'Color Scheme', 'magix' ),
    'panel'          => 'magix_options',
) );

Kirki::add_field( 'magix_theme', [
    'type'        => 'color',
    'settings'    => 'primary_color',
    'label'       => __( 'Primary Color', 'magix' ),
    'section'     => 'color_section',
    'default'     => '#000000',
    'sanitize_callback' => 'magix_sanitize_hex_color',
] );
*/
