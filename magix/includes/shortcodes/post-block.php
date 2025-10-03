<?php
function magix_post_block_handler( $atts ) {
    $atts = shortcode_atts( [
        'count' => 5,
        'category' => 'all',
        'layout' => 'grid',
        'columns' => 3,
    ], $atts, 'magix_post_block' );

    $count = absint( $atts['count'] );
    $count = max(1, min( $count, 20 ) );

    $columns = absint( $atts['columns'] );
    $columns = max(1, min( $columns, 6 ) );

    $category = sanitize_text_field( $atts['category'] );

    $allowed_layouts = [ 'grid', 'list' ];
    $layout = in_array( $atts['layout'], $allowed_layouts, true ) ? $atts['layout'] : 'grid';

    // In a real implementation, a WP_Query would be performed here.
    $output = sprintf(
        '<div class="post-block-layout-%s post-block-columns-%d">Post Block Shortcode Output: %d posts in %s</div>',
        esc_attr( $layout ),
        esc_attr( $columns ),
        esc_attr( $count ),
        esc_html( $category )
    );

    return wp_kses_post( $output );
}
add_shortcode( 'magix_post_block', 'magix_post_block_handler' );
