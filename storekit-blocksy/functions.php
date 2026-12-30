<?php
/**
 * StoreKit Blocksy Child — توابع قالب فرزند.
 *
 * ظاهر سایت را پلاگین «StoreKit — Digital Store Kit» می‌سازد؛ این فایل فقط
 * تنظیمات پایهٔ ووکامرس و صف کردن استایل فرزند را انجام می‌دهد.
 *
 * @package StoreKit_Blocksy
 */

if (!defined('ABSPATH')) {
    exit;
}

define('STOREKIT_BLOCKSY_VERSION', '2.3.1');

/**
 * پشتیبانی‌های قالب.
 */
function storekit_blocksy_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('custom-logo', array('height' => 64, 'width' => 200, 'flex-height' => true, 'flex-width' => true));

    add_theme_support('woocommerce', array(
        'thumbnail_image_width' => 400,
        'single_image_width'    => 800,
        'product_grid'          => array('default_rows' => 3, 'min_rows' => 1, 'max_rows' => 8, 'default_columns' => 4, 'min_columns' => 2, 'max_columns' => 6),
    ));
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'storekit_blocksy_setup');

/**
 * استایل قالب فرزند (بعد از Blocksy و استورکیت).
 */
function storekit_blocksy_assets() {
    wp_enqueue_style('storekit-blocksy', get_stylesheet_uri(), array(), STOREKIT_BLOCKSY_VERSION);
}
add_action('wp_enqueue_scripts', 'storekit_blocksy_assets', 30);

/**
 * شبکهٔ محصولات از تنظیمات داشبورد استورکیت خوانده می‌شود (پیش‌فرض: ۴ ستون، ۲۴ محصول در صفحه).
 */
add_filter('loop_shop_columns', function () {
    return function_exists('storekit_opt') ? max(2, min(6, (int) storekit_opt('shop_cols', '4'))) : 4;
}, 20);
add_filter('loop_shop_per_page', function () {
    return function_exists('storekit_opt') ? max(6, min(60, (int) storekit_opt('shop_per_page', '24'))) : 24;
}, 20);

/**
 * متن دکمهٔ افزودن به سبد.
 */
add_filter('woocommerce_product_add_to_cart_text', function () {
    return 'افزودن به سبد';
});

/**
 * اگر پلاگین استورکیت فعال نباشد، پیام راهنما در پیشخوان.
 */
add_action('admin_notices', function () {
    if (function_exists('storekit_brand')) {
        return;
    }
    echo '<div class="notice notice-warning"><p>قالب StoreKit Blocksy Child بدون پلاگین «StoreKit — Digital Store Kit» ظاهر سایت را نمی‌سازد؛ لطفاً پلاگین را نصب و فعال کنید.</p></div>';
});
