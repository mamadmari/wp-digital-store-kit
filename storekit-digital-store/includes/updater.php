<?php
/**
 * نشانی‌های منبع به‌روزرسانی: اول آینهٔ bathmanai.ir (سریع، بدون محدودیت) و بعد گیت‌هاب.
 *
 * @return array
 */
function storekit_update_sources() {
    return array(
        'mirror' => 'https://bathmanai.ir/storekit/update.json',
        'github' => (defined('STOREKIT_REPO') && STOREKIT_REPO) ? 'https://api.github.com/repos/' . STOREKIT_REPO . '/releases/latest' : '',
    );
}

/**
 * اطلاعات آخرین نسخه (۳ ساعت کش می‌شود).
 *
 * @return array
 */
function storekit_latest_release() {
    $key    = 'storekit_upd_info';
    $cached = get_site_transient($key);
    if (is_array($cached)) {
        return $cached;
    }

    $out    = array('version' => '', 'url' => '', 'notes' => '', 'plugin' => '', 'theme' => '', 'source' => '');
    $src    = storekit_update_sources();
    $header = array('User-Agent' => 'StoreKit/' . STOREKIT_VERSION);

    // ۱) آینهٔ استاتیک روی bathmanai.ir
    $res = !empty($src['mirror']) ? wp_remote_get($src['mirror'], array('timeout' => 8, 'headers' => $header)) : new WP_Error('storekit_no_source', 'no source');
    if (!is_wp_error($res) && 200 === (int) wp_remote_retrieve_response_code($res)) {
        $j = json_decode(wp_remote_retrieve_body($res), true);
        if (is_array($j) && !empty($j['version'])) {
            $out['version'] = ltrim((string) $j['version'], 'v');
            $out['url']     = isset($j['url']) ? (string) $j['url'] : '';
            $out['notes']   = isset($j['notes']) ? (string) $j['notes'] : '';
            $out['plugin']  = isset($j['plugin']) ? (string) $j['plugin'] : '';
            $out['theme']   = isset($j['theme']) ? (string) $j['theme'] : '';
            $out['source']  = 'mirror';
        }
    }

    // ۲) گیت‌هاب (اگر آینه در دسترس نبود)
    if (empty($out['version']) && !empty($src['github'])) {
        $res = wp_remote_get(
            $src['github'],
            array(
                'timeout' => 12,
                'headers' => array_merge($header, array('Accept' => 'application/vnd.github+json')),
            )
        );
        if (!is_wp_error($res) && 200 === (int) wp_remote_retrieve_response_code($res)) {
            $j = json_decode(wp_remote_retrieve_body($res), true);
            if (is_array($j)) {
                $out['version'] = ltrim((string) ($j['tag_name'] ?? ''), 'v');
                $out['url']     = (string) ($j['html_url'] ?? '');
                $out['notes']   = (string) ($j['body'] ?? '');
                $out['source']  = 'github';
                foreach ((array) ($j['assets'] ?? array()) as $asset) {
                    $name = (string) ($asset['name'] ?? '');
                    $link = (string) ($asset['browser_download_url'] ?? '');
                    if ('.zip' !== substr($name, -4)) {
                        continue;
                    }
                    if (0 === strpos($name, 'storekit-digital-store-')) {
                        $out['plugin'] = $link;
                    } elseif (0 === strpos($name, 'storekit-blocksy-')) {
                        $out['theme'] = $link;
                    }
                }
            }
        }
    }

    if (empty($out['version'])) {
        set_site_transient($key, array('error' => 1), 20 * MINUTE_IN_SECONDS);
        return array('error' => 1);
    }

    set_site_transient($key, $out, 3 * HOUR_IN_SECONDS);
    return $out;
}

/**
 * سازگاری با نام قدیمی تابع.
 *
 * @return array
 */
function storekit_github_release() {
    return storekit_latest_release();
}

/**
 * پاک‌کردن کش به‌روزرسانی وقتی کاربر «بررسی دوباره» را می‌زند.
 */
add_action('admin_init', function () {
    if (isset($_GET['force-check']) || isset($_GET['storekit-recheck'])) {
        delete_site_transient('storekit_upd_info');
        delete_site_transient('storekit_gh_release');
    }
});
add_filter('pre_set_site_transient_update_plugins', function ($transient) {
    if (!is_object($transient) || empty($transient->checked)) {
        return $transient;
    }
    $rel = storekit_github_release();
    if (empty($rel['version']) || empty($rel['plugin'])) {
        return $transient;
    }
    if (version_compare($rel['version'], STOREKIT_VERSION, '>')) {
        $file = plugin_basename(STOREKIT_FILE);
        $transient->response[ $file ] = (object) array(
            'id'           => $file,
            'slug'         => 'storekit-digital-store',
            'plugin'       => $file,
            'new_version'  => $rel['version'],
            'url'          => $rel['url'],
            'package'      => $rel['plugin'],
            'icons'        => array(),
            'banners'      => array(),
            'tested'       => '',
            'requires_php' => '8.0',
        );
    }
    return $transient;
});

/**
 * جزئیات پلاگین در پنجرهٔ «مشاهدهٔ جزئیات نسخه».
 */
add_filter('plugins_api', function ($result, $action, $args) {
    if ('plugin_information' !== $action || empty($args->slug) || 'storekit-digital-store' !== $args->slug) {
        return $result;
    }
    $rel = storekit_github_release();
    if (empty($rel['version'])) {
        return $result;
    }
    return (object) array(
        'name'          => 'StoreKit — Digital Store Kit',
        'slug'          => 'storekit-digital-store',
        'version'       => $rel['version'],
        'author'        => '<a href="https://bathmanai.ir">Batman AI Studio</a>',
        'homepage'      => $rel['url'],
        'download_link' => $rel['plugin'],
        'requires'      => '6.4',
        'requires_php'  => '8.0',
        'sections'      => array(
            'description' => '<p>کیت کامل فروشگاه محصولات دیجیتال روی ووکامرس: حساب کاربری با کد تأیید ایمیل، تسویه‌حساب سه‌فیلدی، کیف پول، تیکت پشتیبانی، قالب ایمیل برند، داشبورد مدیریتی و نصب‌کنندهٔ صفحات و محصولات نمونه.</p>',
            'changelog'   => '<pre style="white-space:pre-wrap">' . esc_html($rel['notes']) . '</pre>',
        ),
    );
}, 10, 3);

/**
 * افزودن نسخهٔ تازهٔ قالب فرزند به فهرست به‌روزرسانی‌های وردپرس.
 */
add_filter('pre_set_site_transient_update_themes', function ($transient) {
    if (!is_object($transient) || empty($transient->checked)) {
        return $transient;
    }
    $rel = storekit_github_release();
    if (empty($rel['version']) || empty($rel['theme'])) {
        return $transient;
    }
    $theme = wp_get_theme('storekit-blocksy');
    $cur   = ($theme && $theme->exists()) ? (string) $theme->get('Version') : '';
    if ($cur && version_compare($rel['version'], $cur, '>')) {
        $transient->response['storekit-blocksy'] = array(
            'theme'       => 'storekit-blocksy',
            'new_version' => $rel['version'],
            'url'         => $rel['url'],
            'package'     => $rel['theme'],
        );
    }
    return $transient;
});

/**
 * پیام «نسخهٔ تازه موجود است» در پیشخوان (برای کاربران دارای دسترسی به‌روزرسانی).
 */
add_action('admin_notices', function () {
    if (!current_user_can('update_plugins')) {
        return;
    }
    $rel = storekit_github_release();
    if (empty($rel['version']) || !version_compare($rel['version'], STOREKIT_VERSION, '>')) {
        return;
    }
    echo '<div class="notice notice-info"><p><b>استورکیت:</b> نسخهٔ ' . esc_html($rel['version']) .
        ' آماده است. از صفحهٔ «افزونه‌ها» دکمهٔ «اکنون به‌روزرسانی کن» را بزنید ' .
        '(قالب فرزند هم در صفحهٔ «پوسته‌ها» به‌روزرسانی می‌شود). <a href="' . esc_url($rel['url']) .
        '" target="_blank" rel="noopener">یادداشت انتشار ↗</a></p></div>';
});
