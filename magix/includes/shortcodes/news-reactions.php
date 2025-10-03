<?php
function magix_news_reactions_handler() {
    // In a real implementation, this would fetch reaction counts via AJAX.
    return '<div class="news-reactions"><span>Like</span><span>Love</span><span>Haha</span></div>';
}
add_shortcode( 'magix_news_reactions', 'magix_news_reactions_handler' );
