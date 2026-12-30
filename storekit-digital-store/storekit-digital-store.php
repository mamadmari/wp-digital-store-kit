<?php
/**
 * Plugin Name:       StoreKit — Digital Store Kit
 * Plugin URI:        https://bathmanai.ir/storekit/
 * Description:       کیت کامل فروشگاه محصولات دیجیتال روی ووکامرس: حساب کاربری اختصاصی با کد تأیید ایمیل، تسویه‌حساب بدون آدرس، کیف پول، تیکت پشتیبانی، قالب ایمیل برند و اسکین صفحهٔ ورود. همراه با داشبورد مدیریتی (برند، لوگو، رنگ‌ها)، نصب یک‌کلیکی صفحات و محصولات نمونه و راهنمای راه‌اندازی.
 * Version:           2.2.0
 * Update URI:        https://github.com/mamadmari/wp-digital-store-kit
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            Batman AI Studio
 * Author URI:        https://bathmanai.ir/
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       storekit
 * Tags:              woocommerce, digital-downloads, rtl, persian, wallet
 *
 * @package StoreKit
 */

if (!defined('ABSPATH')) {
    exit;
}

define('STOREKIT_VERSION', '2.2.0');
define('STOREKIT_FILE', __FILE__);
define('STOREKIT_PATH', plugin_dir_path(__FILE__));
define('STOREKIT_URL', plugin_dir_url(__FILE__));

/* -------------------------------------------------------------------------
 * 1) تنظیمات: برند، تماس، اینماد
 * ---------------------------------------------------------------------- */

/**
 * مقادیر پیش‌فرض تنظیمات.
 *
 * همهٔ متن‌های برند/تماس از همین‌جا خوانده می‌شوند تا کاربر نهایی بدون
 * دست‌زدن به کد، سایت را با برند خودش بالا بیاورد.
 */
function storekit_defaults() {
    return array(
        'brand'         => 'استورکیت',
        'brand_initial' => 'S',
        'tagline'       => 'اکانت، اشتراک و محصول دیجیتال اورجینال',
        'logo_url'      => '',
        'accent'        => '#6d5efc',
        'accent2'       => '#22d3ee',
        'support_email' => '',
        'support_phone' => '',
        'hours'         => '۹ تا ۱۷ (اداری)',
        'delivery'      => '۳ ساعت تا ۲ روز کاری',
        'owner'         => '',
        'address'       => '',
        'enamad_id'     => '',
        'enamad_code'   => '',
        'seal_show'     => '1',
        'footer_credit' => 'https://bathmanai.ir',
        'mail_logo_url' => '',
        'mail_accent'   => '#6d5efc',
    );
}

/**
 * خواندن یک مقدار از تنظیمات.
 *
 * @param string $key     کلید.
 * @param mixed  $default مقدار بازگشتی وقتی کلید نبود.
 * @return mixed
 */
function storekit_opt($key, $default = '') {
    static $cache = null;
    if ($cache === null) {
        $saved = get_option('storekit_settings', array());
        $cache = wp_parse_args(is_array($saved) ? $saved : array(), storekit_defaults());
    }
    if ($key === 'support_email' && $cache[$key] === '') {
        return get_option('admin_email');
    }
    if (array_key_exists($key, $cache) && $cache[$key] !== '') {
        return $cache[$key];
    }
    return $default !== '' ? $default : (isset($cache[$key]) ? $cache[$key] : '');
}

/**
 * نام برند سایت (قابل تغییر در تنظیمات).
 *
 * @return string
 */
function storekit_brand() {
    $brand = (string) storekit_opt('brand', 'استورکیت');
    return $brand !== '' ? $brand : get_bloginfo('name');
}

/**
 * ایمیل پشتیبانی با پاک‌سازی.
 *
 * @return string
 */
function storekit_support_email() {
    $mail = (string) storekit_opt('support_email');
    return sanitize_email($mail !== '' ? $mail : get_option('admin_email'));
}

/**
 * شمارهٔ پشتیبانی؛ اگر خالی باشد چیزی چاپ نمی‌شود.
 *
 * @return string
 */
function storekit_support_phone() {
    return (string) storekit_opt('support_phone', '');
}

/* -------------------------------------------------------------------------
 * 2) صفحهٔ تنظیمات (ووکامرس ▸ استورکیت)
 * ---------------------------------------------------------------------- */

add_action('admin_menu', function () {
    add_menu_page(
        'StoreKit — فروشگاه دیجیتال',
        'استورکیت',
        'manage_options',
        'storekit-settings',
        'storekit_render_settings',
        'dashicons-cart',
        56
    );
    // میان‌بُر «ووکامرس ▸ استورکیت» فقط وقتی ووکامرس نصب است.
    if (class_exists('WooCommerce')) {
        add_submenu_page(
            'woocommerce',
            'StoreKit — تنظیمات کیت',
            'استورکیت',
            'manage_options',
            'storekit-settings',
            'storekit_render_settings'
        );
    }
});

add_action('admin_init', function () {
    register_setting('storekit', 'storekit_settings', array(
        'type'              => 'array',
        'sanitize_callback' => 'storekit_sanitize_settings',
        'default'           => storekit_defaults(),
    ));
});

/**
 * پاک‌سازی ورودی‌های صفحهٔ تنظیمات.
 *
 * @param array $input ورودی خام.
 * @return array
 */
function storekit_sanitize_settings($input) {
    $out = storekit_defaults();
    if (!is_array($input)) {
        return $out;
    }
    foreach (array('brand', 'tagline', 'hours', 'delivery', 'enamad_code', 'owner', 'address') as $k) {
        if (isset($input[$k])) {
            $out[$k] = sanitize_text_field($input[$k]);
        }
    }
    foreach (array('accent', 'accent2') as $k) {
        if (isset($input[$k]) && preg_match('/^#[0-9a-fA-F]{6}$/', $input[$k])) {
            $out[$k] = strtolower($input[$k]);
        }
    }
    if (isset($input['logo_url'])) {
        $out['logo_url'] = esc_url_raw($input['logo_url']);
    }
    if (isset($input['brand_initial'])) {
        $out['brand_initial'] = mb_substr(sanitize_text_field($input['brand_initial']), 0, 1);
    }
    if (isset($input['support_email'])) {
        $out['support_email'] = sanitize_email($input['support_email']);
    }
    if (isset($input['support_phone'])) {
        $out['support_phone'] = preg_replace('/[^0-9+]/', '', sanitize_text_field($input['support_phone']));
    }
    if (isset($input['enamad_id'])) {
        $out['enamad_id'] = preg_replace('/[^0-9]/', '', sanitize_text_field($input['enamad_id']));
    }
    if (isset($input['mail_logo_url'])) {
        $out['mail_logo_url'] = esc_url_raw($input['mail_logo_url']);
    }
    if (isset($input['footer_credit'])) {
        $out['footer_credit'] = esc_url_raw($input['footer_credit']);
    }
    if (isset($input['mail_accent']) && preg_match('/^#[0-9a-fA-F]{6}$/', $input['mail_accent'])) {
        $out['mail_accent'] = strtolower($input['mail_accent']);
    }
    $out['seal_show'] = empty($input['seal_show']) ? '' : '1';

    return $out;
}

/**
 * خروجی صفحهٔ تنظیمات (نام قدیمی) — به داشبورد جدید هدایت می‌شود.
 */
function storekit_render_settings() {
    storekit_render_admin();
}

/* -------------------------------------------------------------------------
 * 3) بارگذاری فایل‌های کیت
 * ---------------------------------------------------------------------- */

$storekit_includes = array('content', 'ui', 'shop', 'auth', 'login', 'mail', 'wallet-checkout', 'tickets', 'footer', 'demo', 'admin', 'updater');

foreach ($storekit_includes as $storekit_part) {
    $storekit_file = STOREKIT_PATH . 'includes/' . $storekit_part . '.php';
    if (file_exists($storekit_file)) {
        require_once $storekit_file;
    }
}
unset($storekit_includes, $storekit_part, $storekit_file);

/* -------------------------------------------------------------------------
 * 4) استایل و فونت (بدون نیاز به Custom CSS و بدون مشکل سانیتایزر `>`)
 * ---------------------------------------------------------------------- */

/**
 * آیا قالب فعال، Blocksy (یا فرزند آن) است؟
 *
 * استایل کیت روی مارک‌آپ Blocksy نوشته شده؛ اگر قالب دیگری فعال باشد
 * بارگذاری نمی‌شود تا سایت شکل نیمه‌خراب نگیرد و پیام راهنما نشان داده می‌شود.
 *
 * @return bool
 */
function storekit_theme_ready() {
    return ('blocksy' === get_template());
}

add_action('wp_enqueue_scripts', function () {
    if (!storekit_theme_ready()) {
        return;
    }
    wp_enqueue_style('storekit', STOREKIT_URL . 'assets/css/storekit.css', array(), STOREKIT_VERSION);

    $accent  = storekit_opt('accent', '#6d5efc');
    $accent2 = storekit_opt('accent2', '#22d3ee');
    $dark    = storekit_shade($accent, -18);
    wp_add_inline_style(
        'storekit',
        ':root{--sk-primary:' . $accent . ';--sk-primary-dark:' . $dark . ';--sk-cyan:' . $accent2 .
        ';--theme-palette-color-1:' . $accent . ';--theme-palette-color-2:' . $dark . '}'
    );
}, 20);

/**
 * روشن/تیره کردن رنگ HEX (درصد مثبت = روشن‌تر).
 *
 * @param string $hex     رنگ.
 * @param int    $percent درصد.
 * @return string
 */
function storekit_shade($hex, $percent) {
    $hex = ltrim((string) $hex, '#');
    if (strlen($hex) !== 6) {
        return '#' . $hex;
    }
    $out = '#';
    foreach (str_split($hex, 2) as $part) {
        $val = max(0, min(255, (int) round(hexdec($part) + ($percent / 100) * 255)));
        $out .= str_pad(dechex($val), 2, '0', STR_PAD_LEFT);
    }
    return $out;
}

/**
 * ثبت لوگوی انتخابی به‌عنوان لوگوی قالب هنگام ذخیرهٔ تنظیمات.
 */
add_action('update_option_storekit_settings', function ($old, $new) {
    if (!is_array($new)) {
        return;
    }
    if (!empty($new['logo_url'])) {
        $attachment = attachment_url_to_postid($new['logo_url']);
        if ($attachment) {
            set_theme_mod('custom_logo', $attachment);
        }
    }
    // نام و شعار سایت وردپرس هم با برند کیت یکی می‌شود.
    if (!empty($new['brand']) && get_option('blogname') !== $new['brand']) {
        update_option('blogname', sanitize_text_field($new['brand']));
    }
    if (!empty($new['tagline']) && get_option('blogdescription') !== $new['tagline']) {
        update_option('blogdescription', sanitize_text_field($new['tagline']));
    }
}, 10, 2);

/* -------------------------------------------------------------------------
 * 5) فعال‌سازی / غیرفعال‌سازی
 * ---------------------------------------------------------------------- */

register_activation_hook(__FILE__, function () {
    if (get_option('storekit_settings') === false) {
        add_option('storekit_settings', storekit_defaults());
    }
    if (function_exists('storekit_register_ticket_post_type')) {
        storekit_register_ticket_post_type();
    }
    // پس از فعال‌سازی: هدایت به داشبورد استورکیت + اجرای خودکار راه‌اندازی.
    set_transient('storekit_activation_redirect', 1, 180);
    if (get_option('storekit_autosetup_done') !== '1') {
        update_option('storekit_autosetup', 'pending', false);
    }
    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function () {
    flush_rewrite_rules();
});



