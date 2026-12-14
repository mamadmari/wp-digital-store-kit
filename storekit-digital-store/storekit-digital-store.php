<?php
/**
 * Plugin Name:       StoreKit — Digital Store Kit
 * Plugin URI:        https://bathmanai.ir/storekit/
 * Description:       کیت کامل فروشگاه محصولات دیجیتال روی ووکامرس: حساب کاربری اختصاصی با کد تأیید ایمیل، تسویه‌حساب بدون آدرس، کیف پول، تیکت پشتیبانی، قالب ایمیل برند و اسکین صفحهٔ ورود. بدون وابستگی به صفحه‌ساز.
 * Version:           1.1.0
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

define('STOREKIT_VERSION', '1.1.0');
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
        'support_email' => '',
        'support_phone' => '',
        'hours'         => '۹ تا ۱۷ (اداری)',
        'delivery'      => '۳ ساعت تا ۲ روز کاری',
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
    add_submenu_page(
        'woocommerce',
        'StoreKit — تنظیمات کیت',
        'استورکیت',
        'manage_woocommerce',
        'storekit-settings',
        'storekit_render_settings'
    );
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
    foreach (array('brand', 'tagline', 'hours', 'delivery', 'enamad_code') as $k) {
        if (isset($input[$k])) {
            $out[$k] = sanitize_text_field($input[$k]);
        }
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
 * خروجی HTML صفحهٔ تنظیمات.
 */
function storekit_render_settings() {
    if (!current_user_can('manage_woocommerce')) {
        return;
    }
    $o     = wp_parse_args((array) get_option('storekit_settings', array()), storekit_defaults());
    $ready = array(
        'ووکامرس'              => class_exists('WooCommerce'),
        'کیف پول (woo-wallet)' => function_exists('woo_wallet'),
        'فونت وزیرمتن'         => file_exists(STOREKIT_PATH . 'assets/fonts/Vazirmatn-Regular.woff2'),
    );
    ?>
    <div class="wrap">
        <h1>استورکیت — تنظیمات کیت فروشگاه دیجیتال</h1>
        <p>نام برند و اطلاعات تماس سایت از همین صفحه خوانده می‌شود؛ نیازی به ویرایش کد نیست.</p>

        <table class="widefat striped" style="max-width:640px;margin:12px 0 22px">
            <tbody>
            <?php foreach ($ready as $label => $ok) : ?>
                <tr>
                    <td style="width:42%"><?php echo esc_html($label); ?></td>
                    <td><?php echo $ok ? '<span style="color:#0a7c2f;font-weight:700">آماده ✓</span>' : '<span style="color:#b32d2e;font-weight:700">نصب/فعال نیست ✗</span>'; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <form method="post" action="options.php">
            <?php settings_fields('storekit'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="sk-brand">نام برند</label></th>
                    <td>
                        <input id="sk-brand" class="regular-text" name="storekit_settings[brand]" value="<?php echo esc_attr($o['brand']); ?>">
                        <p class="description">در فوتر، صفحهٔ ورود، ایمیل‌ها و پیام کیف پول استفاده می‌شود.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sk-initial">حرف/نشان لوگو</label></th>
                    <td><input id="sk-initial" class="small-text" maxlength="2" name="storekit_settings[brand_initial]" value="<?php echo esc_attr($o['brand_initial']); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="sk-tagline">شعار کوتاه</label></th>
                    <td><input id="sk-tagline" class="regular-text" name="storekit_settings[tagline]" value="<?php echo esc_attr($o['tagline']); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="sk-mail">ایمیل پشتیبانی</label></th>
                    <td>
                        <input id="sk-mail" type="email" dir="ltr" class="regular-text" name="storekit_settings[support_email]" value="<?php echo esc_attr($o['support_email']); ?>" placeholder="<?php echo esc_attr(get_option('admin_email')); ?>">
                        <p class="description">خالی بگذارید تا ایمیل مدیر وردپرس استفاده شود.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sk-phone">شمارهٔ پشتیبانی</label></th>
                    <td>
                        <input id="sk-phone" dir="ltr" class="regular-text" name="storekit_settings[support_phone]" value="<?php echo esc_attr($o['support_phone']); ?>" placeholder="09121234567">
                        <p class="description">خالی بگذارید تا شماره‌ای در فوتر نمایش داده نشود.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sk-hours">ساعات پاسخ‌گویی</label></th>
                    <td><input id="sk-hours" class="regular-text" name="storekit_settings[hours]" value="<?php echo esc_attr($o['hours']); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="sk-delivery">زمان تحویل سفارش</label></th>
                    <td><input id="sk-delivery" class="regular-text" name="storekit_settings[delivery]" value="<?php echo esc_attr($o['delivery']); ?>"></td>
                </tr>
                <tr>
                    <th scope="row">نماد اعتماد</th>
                    <td>
                        <label><input type="checkbox" name="storekit_settings[seal_show]" value="1" <?php checked($o['seal_show'], '1'); ?>> نمایش در فوتر</label><br>
                        <input class="regular-text" dir="ltr" name="storekit_settings[enamad_id]" value="<?php echo esc_attr($o['enamad_id']); ?>" placeholder="شناسهٔ اینماد">
                        <input class="regular-text" dir="ltr" name="storekit_settings[enamad_code]" value="<?php echo esc_attr($o['enamad_code']); ?>" placeholder="کد اینماد">
                        <p class="description">اگر هر دو خالی باشند، هیچ نمادی نمایش داده نمی‌شود.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sk-logo">لوگوی ایمیل (URL)</label></th>
                    <td>
                        <input id="sk-logo" class="large-text" dir="ltr" name="storekit_settings[mail_logo_url]" value="<?php echo esc_attr($o['mail_logo_url']); ?>" placeholder="https://example.com/logo.png">
                        <p class="description">تصویر عمومی با HTTPS (پیشنهاد: ۹۶×۹۶ پیکسل).</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sk-accent">رنگ تأکید</label></th>
                    <td><input id="sk-accent" type="color" name="storekit_settings[mail_accent]" value="<?php echo esc_attr($o['mail_accent']); ?>"></td>
                </tr>
            </table>
            <?php submit_button('ذخیرهٔ تنظیمات'); ?>
        </form>
    </div>
    <?php
}

/* -------------------------------------------------------------------------
 * 3) بارگذاری فایل‌های کیت
 * ---------------------------------------------------------------------- */

$storekit_includes = array('content', 'ui', 'shop', 'auth', 'login', 'mail', 'wallet-checkout', 'tickets', 'footer');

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

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('storekit', STOREKIT_URL . 'assets/css/storekit.css', array(), STOREKIT_VERSION);
}, 20);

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
    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function () {
    flush_rewrite_rules();
});



