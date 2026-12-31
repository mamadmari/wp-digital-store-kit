<?php
/**
 * Plugin Name:       StoreKit — Digital Store Kit
 * Plugin URI:        https://bathmanai.ir/storekit/
 * Description:       کیت کامل فروشگاه محصولات دیجیتال روی ووکامرس: حساب کاربری اختصاصی با کد تأیید ایمیل، تسویه‌حساب بدون آدرس، کیف پول، تیکت پشتیبانی، قالب ایمیل برند و اسکین صفحهٔ ورود. همراه با داشبورد مدیریتی (برند، لوگو، رنگ‌ها)، نصب یک‌کلیکی صفحات و محصولات نمونه و راهنمای راه‌اندازی.
 * Version:           2.4.1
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

define('STOREKIT_VERSION', '2.4.1');
define('STOREKIT_FILE', __FILE__);
define('STOREKIT_PATH', plugin_dir_path(__FILE__));
define('STOREKIT_URL', plugin_dir_url(__FILE__));
if (!defined('STOREKIT_REPO')) {
    define('STOREKIT_REPO', 'mamadmari/wp-digital-store-kit');
}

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
        'header_bg'     => '#0a1322',
        'announce_text' => '',
        'announce_link' => '',
        'social_telegram'  => '',
        'social_instagram' => '',
        'social_whatsapp'  => '',
        'shop_cols'     => '4',
        'shop_per_page' => '24',
        'require_login' => '1',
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
    if ($cache === null || !empty($GLOBALS['storekit_opt_dirty'])) {
        $saved = get_option('storekit_settings', array());
        $cache = wp_parse_args(is_array($saved) ? $saved : array(), storekit_defaults());
        $GLOBALS['storekit_opt_dirty'] = false;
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
    $menuLabel = 'استورکیت';
    if (function_exists('storekit_count_open_tickets')) {
        $openTickets = storekit_count_open_tickets();
        if ($openTickets > 0) {
            $menuLabel .= ' <span class="awaiting-mod">' . (int) $openTickets . '</span>';
        }
    }
    add_menu_page(
        'StoreKit — فروشگاه دیجیتال',
        $menuLabel,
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
    foreach (array('brand', 'tagline', 'hours', 'delivery', 'enamad_code', 'owner', 'address', 'announce_text') as $k) {
        if (isset($input[$k])) {
            $out[$k] = sanitize_text_field($input[$k]);
        }
    }
    foreach (array('accent', 'accent2', 'header_bg') as $k) {
        if (isset($input[$k]) && preg_match('/^#[0-9a-fA-F]{6}$/', $input[$k])) {
            $out[$k] = strtolower($input[$k]);
        }
    }
    foreach (array('announce_link', 'social_telegram', 'social_instagram', 'social_whatsapp') as $k) {
        if (isset($input[$k])) {
            $out[$k] = esc_url_raw(trim($input[$k]));
        }
    }
    if (isset($input['shop_cols'])) {
        $out['shop_cols'] = (string) max(2, min(6, (int) $input['shop_cols']));
    }
    if (isset($input['shop_per_page'])) {
        $out['shop_per_page'] = (string) max(6, min(60, (int) $input['shop_per_page']));
    }
    $out['require_login'] = empty($input['require_login']) ? '' : '1';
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
    // اولویت ۹۹۹: آخرین <link> استایل‌های سایت تا همیشه بعد از Blocksy چاپ شود.
    wp_enqueue_style('storekit', STOREKIT_URL . 'assets/css/storekit.css', array(), STOREKIT_VERSION);
    // لایهٔ یکسان‌سازی UI/UX (فونت بی‌نازنین، هدر، کیف پول، پرداخت) — نسخهٔ ۲.۴
    wp_enqueue_style('storekit-ui2', STOREKIT_URL . 'assets/css/ui2-layer.css', array('storekit'), STOREKIT_VERSION);
}, 999);

/**
 * متغیرهای رنگ کیت، در انتهای <head> چاپ می‌شوند.
 *
 * چرا این‌جا و نه با wp_add_inline_style؟ چون Blocksy پالت رنگ خودش را
 * (`--theme-palette-color-1..8`) در head و بعد از استایل کیت چاپ می‌کند و
 * مقدار روشن (سفید) آن هدر و فوتر را سفید می‌کرد. با چاپ در wp_head با
 * اولویت ۹۹۹ این متغیرها بعد از همهٔ استایل‌های قالب می‌نشینند و برنده‌اند.
 */
add_action('wp_head', function () {
    if (!storekit_theme_ready()) {
        return;
    }
    $accent  = (string) storekit_opt('accent', '#6d5efc');
    $accent2 = (string) storekit_opt('accent2', '#22d3ee');
    $dark    = storekit_shade($accent, -18);
    $head    = (string) storekit_opt('header_bg', '#0a1322');

    $vars = array(
        '--sk-primary'              => $accent,
        '--sk-primary-dark'         => $dark,
        '--sk-cyan'                 => $accent2,
        '--sk-header-bg'            => $head,
        '--theme-palette-color-1'   => $accent,
        '--theme-palette-color-2'   => $dark,
        '--theme-palette-color-3'   => '#e8eefb',
        '--theme-palette-color-5'   => '#24334f',
        '--theme-palette-color-6'   => '#0f1a2e',
        '--theme-palette-color-7'   => '#0b1220',
        '--theme-palette-color-8'   => $head,
    );
    $css = '';
    foreach ($vars as $k => $v) {
        $css .= $k . ':' . $v . ';';
    }
    echo '<style id="storekit-vars">:root{' . $css . '}</style>' . "\n";
}, 999);

/**
 * شبکهٔ محصولات و تعداد محصول در صفحه (از تنظیمات داشبورد).
 */
add_filter('loop_shop_columns', function () {
    return max(2, min(6, (int) storekit_opt('shop_cols', '4')));
}, 20);

add_filter('loop_shop_per_page', function () {
    return max(6, min(60, (int) storekit_opt('shop_per_page', '24')));
}, 20);

/**
 * خرید مهمان: پیش‌فرض خاموش (فقط کاربران وارد‌شده). با گزینهٔ تنظیمات قابل باز کردن.
 */
add_filter('pre_option_woocommerce_enable_guest_checkout', function ($value) {
    return ('1' === (string) storekit_opt('require_login', '1')) ? 'no' : $value;
});

/**
 * نوار اعلان بالای سایت (بالای هدر) — از تنظیمات داشبورد.
 */
add_action('wp_body_open', function () {
    if (is_admin() || !storekit_theme_ready()) {
        return;
    }
    $text = trim((string) storekit_opt('announce_text', ''));
    if ($text === '') {
        return;
    }
    $link = trim((string) storekit_opt('announce_link', ''));
    echo '<div class="sk-announce" role="region" aria-label="اطلاعیه">'
        . ($link !== '' ? '<a href="' . esc_url($link) . '">' : '<span>')
        . esc_html($text)
        . ($link !== '' ? '</a>' : '</span>')
        . '</div>';
}, 1);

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
    $GLOBALS['storekit_opt_dirty'] = true;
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



