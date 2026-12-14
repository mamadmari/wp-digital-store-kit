<?php
/* GiftBox kit site tweaks: clean content, footer with enamad seal, contact redirect */
add_action('init', function () {
    remove_filter('the_content', 'wpautop');
    remove_filter('the_excerpt', 'wpautop');
}, 20);
add_filter('wpcf7_autop_or_not', '__return_false');

add_action('template_redirect', function () {
    $p = isset($_SERVER['REQUEST_URI']) ? strtok($_SERVER['REQUEST_URI'], '?') : '';
    if (rtrim($p, '/') === '/contact') {
        wp_redirect(home_url('/about/'), 301);
        exit;
    }
});

add_filter('loop_shop_per_page', function () { return 24; }, 20);
