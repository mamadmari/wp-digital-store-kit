<?php
/**
 * BatmanAI Store — توابع قالب.
 *
 * @package BatmanAI_Store
 */

if (!defined('ABSPATH')) {
    exit;
}

define('BATMANAI_STORE_VERSION', '1.1.0');

/**
 * راه‌اندازی قالب: منوها، تصویر شاخص، ووکامرس و پشتیبانی از فوتر استورکیت.
 */
function batmanai_store_setup() {
    load_theme_textdomain('batmanai-store', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo', array('height' => 64, 'width' => 200, 'flex-height' => true, 'flex-width' => true));
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');

    /* کیت استورکیت فوتر را از توابع خودش می‌سازد؛ جلوگیری از تکرار فوتر. */
    add_theme_support('storekit_footer');

    register_nav_menus(array(
        'primary' => 'منوی اصلی',
        'footer'  => 'منوی فوتر',
    ));

    add_theme_support('woocommerce', array(
        'thumbnail_image_width' => 400,
        'single_image_width'    => 800,
        'product_grid'          => array('default_rows' => 3, 'min_rows' => 1, 'max_rows' => 8, 'default_columns' => 4, 'min_columns' => 2, 'max_columns' => 6),
    ));
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'batmanai_store_setup');

/**
 * استایل و اسکریپت قالب.
 */
function batmanai_store_assets() {
    wp_enqueue_style(
        'batmanai-store',
        get_template_directory_uri() . '/assets/css/theme.css',
        array(),
        BATMANAI_STORE_VERSION
    );

    wp_enqueue_script(
        'batmanai-store',
        get_template_directory_uri() . '/assets/js/theme.js',
        array(),
        BATMANAI_STORE_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'batmanai_store_assets', 30);

/**
 * ناحیهٔ ابزارک‌ها (سایدبار بلاگ).
 */
function batmanai_store_widgets() {
    register_sidebar(array(
        'name'          => 'ستون کنار نوشته‌ها',
        'id'            => 'blog-sidebar',
        'description'   => 'ابزارک‌های کنار مطالب وبلاگ.',
        'before_widget' => '<section class="bm-widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="bm-widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'batmanai_store_widgets');

/**
 * نام برند برای هدر/فوتر؛ اگر پلاگین استورکیت فعال است از تنظیمات آن می‌آید.
 *
 * @return string
 */
function batmanai_store_brand() {
    if (function_exists('storekit_brand')) {
        return storekit_brand();
    }
    return get_bloginfo('name');
}

/**
 * حرف نشان لوگو.
 *
 * @return string
 */
function batmanai_store_mark() {
    $mark = function_exists('storekit_opt') ? (string) storekit_opt('brand_initial', 'S') : '';
    if ($mark === '') {
        $mark = mb_substr(batmanai_store_brand(), 0, 1);
    }
    return mb_substr($mark, 0, 1);
}

/**
 * تعداد ستون‌های محصولات.
 *
 * @return int
 */
function batmanai_store_loop_columns() {
    return 4;
}
add_filter('loop_shop_columns', 'batmanai_store_loop_columns');

/**
 * تعداد محصول در هر صفحه.
 *
 * @return int
 */
function batmanai_store_products_per_page() {
    return 24;
}
add_filter('loop_shop_per_page', 'batmanai_store_products_per_page', 20);

/**
 * متن دکمهٔ افزودن به سبد خرید.
 *
 * @return string
 */
function batmanai_store_add_to_cart_text() {
    return 'افزودن به سبد';
}
add_filter('woocommerce_product_add_to_cart_text', 'batmanai_store_add_to_cart_text');

/**
 * منوی جایگزین وقتی هنوز منویی ساخته نشده است.
 */
function batmanai_store_menu_fallback() {
    $links = array(
        home_url('/')       => 'خانه',
        home_url('/shop/')  => 'فروشگاه',
        home_url('/blog/')  => 'وبلاگ',
        home_url('/faq/')   => 'سوالات متداول',
        home_url('/about/') => 'درباره و تماس',
    );
    echo '<ul class="bm-menu">';
    foreach ($links as $url => $label) {
        echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
    }
    echo '</ul>';
}

/**
 * حذف پیش‌بارگذاری ایموجی برای سبک‌تر شدن صفحه.
 */
function batmanai_store_disable_emoji() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
}
add_action('init', 'batmanai_store_disable_emoji');
