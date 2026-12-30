<?php
/**
 * StoreKit — داشبورد مدیریتی: برند و ظاهر، راه‌اندازی سریع، راهنما.
 *
 * @package StoreKit
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * نشانی صفحهٔ داشبورد.
 *
 * @param string $tab برگه.
 * @return string
 */
function storekit_admin_url($tab = 'brand') {
    return admin_url('admin.php?page=storekit-settings&tab=' . $tab);
}

/**
 * پیام ابزارها (ذخیرهٔ موقت برای کاربر جاری).
 *
 * @param array|null $set پیام تازه.
 * @return array
 */
function storekit_admin_notice($set = null) {
    $key = 'storekit_tool_msg_' . get_current_user_id();
    if ($set !== null) {
        set_transient($key, $set, 180);
        return $set;
    }
    $msg = get_transient($key);
    if ($msg) {
        delete_transient($key);
    }
    return is_array($msg) ? $msg : array();
}

/**
 * اجرای ابزارهای راه‌اندازی (نصب افزونه‌ها، صفحات، منو، محصولات نمونه).
 */
add_action('admin_post_storekit_tool', function () {
    if (!current_user_can('manage_options')) {
        wp_die('دسترسی لازم را ندارید.');
    }
    check_admin_referer('storekit_tool');
    $tool = isset($_POST['tool']) ? sanitize_key($_POST['tool']) : '';
    $lines = array();

    if (in_array($tool, array('deps', 'all'), true)) {
        $lines = array_merge($lines, storekit_install_required());
    }

    $ids = array();
    if (in_array($tool, array('pages', 'menu', 'all'), true)) {
        $ids   = storekit_install_pages();
        $lines[] = sprintf('صفحات ساخته/به‌روزرسانی شد: %d صفحه.', count(array_filter($ids)));
    }
    if (in_array($tool, array('menu', 'all'), true)) {
        $lines[] = storekit_install_menu($ids);
    }
    if (in_array($tool, array('products', 'all'), true)) {
        $res     = storekit_import_products();
        $lines[] = $res['msg'];
    }

    storekit_admin_notice(array('type' => 'success', 'lines' => $lines));
    wp_safe_redirect(storekit_admin_url('setup'));
    exit;
});

/**
 * خروجی داشبورد استورکیت.
 */
function storekit_render_admin() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $tab  = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'brand';
    $tabs = array(
        'brand' => 'برند و ظاهر',
        'setup' => 'راه‌اندازی سریع',
        'guide' => 'راهنما و وضعیت',
    );
    if (!isset($tabs[ $tab ])) {
        $tab = 'brand';
    }
    $notice = storekit_admin_notice();
    ?>
    <div class="wrap sk-admin">
        <h1>استورکیت — داشبورد فروشگاه دیجیتال</h1>
        <nav class="nav-tab-wrapper" style="margin-bottom:14px">
            <?php foreach ($tabs as $key => $label) : ?>
                <a class="nav-tab <?php echo $key === $tab ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(storekit_admin_url($key)); ?>"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
        </nav>

        <?php if (!empty($notice['lines'])) : ?>
            <div class="notice notice-<?php echo esc_attr($notice['type'] === 'error' ? 'error' : 'success'); ?>">
                <?php foreach ($notice['lines'] as $line) : ?>
                    <p><?php echo esc_html($line); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php
        if ($tab === 'brand') {
            storekit_render_brand_form();
        } elseif ($tab === 'setup') {
            storekit_render_setup_tab();
        } else {
            storekit_render_guide_tab();
        }
        ?>
    </div>
    <?php
}

/**
 * برگهٔ «برند و ظاهر»: فرم تنظیمات.
 */
function storekit_render_brand_form() {
    $o = wp_parse_args((array) get_option('storekit_settings', array()), storekit_defaults());
    wp_enqueue_media();
    ?>
    <p>نام برند، لوگو، رنگ‌ها و اطلاعات تماس از همین صفحه خوانده می‌شود؛ نیازی به ویرایش کد یا Custom CSS نیست.</p>
    <form method="post" action="options.php">
        <?php settings_fields('storekit'); ?>
        <h2 class="title">هویت برند</h2>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><label for="sk-brand">نام برند</label></th>
                <td>
                    <input id="sk-brand" class="regular-text" name="storekit_settings[brand]" value="<?php echo esc_attr($o['brand']); ?>">
                    <p class="description">در هدر، فوتر، ایمیل‌ها، صفحهٔ ورود و پیام کیف پول استفاده می‌شود.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="sk-tagline">شعار کوتاه</label></th>
                <td><input id="sk-tagline" class="regular-text" name="storekit_settings[tagline]" value="<?php echo esc_attr($o['tagline']); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="sk-initial">حرف نشان (اگر لوگو ندارید)</label></th>
                <td><input id="sk-initial" class="small-text" maxlength="2" name="storekit_settings[brand_initial]" value="<?php echo esc_attr($o['brand_initial']); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="sk-logo-url">لوگوی سایت</label></th>
                <td>
                    <input id="sk-logo-url" class="large-text" dir="ltr" name="storekit_settings[logo_url]" value="<?php echo esc_attr($o['logo_url']); ?>" placeholder="https://example.com/logo.png">
                    <button type="button" class="button" id="sk-logo-pick">انتخاب از کتابخانهٔ رسانه</button>
                    <?php if (!empty($o['logo_url'])) : ?>
                        <p><img src="<?php echo esc_url($o['logo_url']); ?>" alt="" style="max-height:52px;background:#0b1020;padding:8px;border-radius:10px"></p>
                    <?php endif; ?>
                    <p class="description">با ذخیره، همین تصویر به‌عنوان لوگوی قالب (Blocksy) هم ثبت می‌شود.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="sk-accent">رنگ اصلی سایت</label></th>
                <td>
                    <input id="sk-accent" type="color" name="storekit_settings[accent]" value="<?php echo esc_attr($o['accent']); ?>">
                    <p class="description">دکمه‌ها، لینک‌ها، هاله‌ها و رنگ تأکید قالب را عوض می‌کند.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="sk-cyan">رنگ مکمل (گرادیان)</label></th>
                <td><input id="sk-cyan" type="color" name="storekit_settings[accent2]" value="<?php echo esc_attr($o['accent2']); ?>"></td>
            </tr>
        </table>

        <h2 class="title">اطلاعات تماس و اعتماد</h2>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><label for="sk-mail">ایمیل پشتیبانی</label></th>
                <td>
                    <input id="sk-mail" type="email" dir="ltr" class="regular-text" name="storekit_settings[support_email]" value="<?php echo esc_attr($o['support_email']); ?>" placeholder="<?php echo esc_attr(get_option('admin_email')); ?>">
                    <p class="description">خالی بگذارید تا ایمیل مدیر وردپرس استفاده شود.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="sk-phone">شمارهٔ پشتیبانی</label></th>
                <td><input id="sk-phone" dir="ltr" class="regular-text" name="storekit_settings[support_phone]" value="<?php echo esc_attr($o['support_phone']); ?>" placeholder="09121234567"></td>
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
                <th scope="row"><label for="sk-owner">نام صاحب کسب‌وکار</label></th>
                <td><input id="sk-owner" class="regular-text" name="storekit_settings[owner]" value="<?php echo esc_attr($o['owner']); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="sk-address">نشانی</label></th>
                <td><input id="sk-address" class="large-text" name="storekit_settings[address]" value="<?php echo esc_attr($o['address']); ?>"></td>
            </tr>
            <tr>
                <th scope="row">نماد اعتماد</th>
                <td>
                    <label><input type="checkbox" name="storekit_settings[seal_show]" value="1" <?php checked($o['seal_show'], '1'); ?>> نمایش در فوتر</label><br>
                    <input class="regular-text" dir="ltr" name="storekit_settings[enamad_id]" value="<?php echo esc_attr($o['enamad_id']); ?>" placeholder="شناسهٔ نماد اعتماد">
                    <input class="regular-text" dir="ltr" name="storekit_settings[enamad_code]" value="<?php echo esc_attr($o['enamad_code']); ?>" placeholder="کد نماد اعتماد">
                    <p class="description">اگر هر دو خالی باشند هیچ نمادی نمایش داده نمی‌شود.</p>
                </td>
            </tr>
        </table>

        <h2 class="title">قالب ایمیل</h2>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><label for="sk-mail-logo">لوگوی ایمیل (URL)</label></th>
                <td>
                    <input id="sk-mail-logo" class="large-text" dir="ltr" name="storekit_settings[mail_logo_url]" value="<?php echo esc_attr($o['mail_logo_url']); ?>" placeholder="https://example.com/logo.png">
                    <p class="description">تصویر عمومی با HTTPS (پیشنهاد: ۹۶×۹۶ پیکسل).</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="sk-mail-accent">رنگ تأکید ایمیل</label></th>
                <td><input id="sk-mail-accent" type="color" name="storekit_settings[mail_accent]" value="<?php echo esc_attr($o['mail_accent']); ?>"></td>
            </tr>
        </table>
        <script>
        (function () {
            var btn = document.getElementById('sk-logo-pick');
            if (!btn || !window.wp || !wp.media) { return; }
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var frame = wp.media({ title: 'انتخاب لوگو', multiple: false, library: { type: 'image' } });
                frame.on('select', function () {
                    var att = frame.state().get('selection').first().toJSON();
                    document.getElementById('sk-logo-url').value = att.url;
                });
                frame.open();
            });
        })();
        </script>
        <?php submit_button('ذخیرهٔ تنظیمات'); ?>
    </form>
    <?php
}

/**
 * برگهٔ «راه‌اندازی سریع»: ابزارهای یک‌کلیکی.
 */
function storekit_render_setup_tab() {
    $tools = array(
        'deps'     => array('افزونه‌ها و قالب', 'ووکامرس، کیف پول (woo-wallet)، WP Mail SMTP و قالب Blocksy را از مخزن رسمی وردپرس نصب می‌کند و قالب فرزند استورکیت را فعال می‌کند.'),
        'pages'    => array('صفحات فروشگاه', 'صفحه‌های خانه، فروشگاه، سبد خرید، تسویه‌حساب، حساب کاربری (ورود/ثبت‌نام)، وبلاگ، سوالات متداول، قوانین، بازگشت وجه و حریم خصوصی را می‌سازد یا محتوایشان را به‌روز می‌کند.'),
        'menu'     => array('منوی اصلی', 'منوی «خانه، فروشگاه، وبلاگ، سوالات متداول، درباره ما» را می‌سازد و به جایگاه‌های قالب وصل می‌کند.'),
        'products' => array('محصولات نمونه', '۱۰ دسته و ۱۴ محصول نمایشی با توضیح و تصویر شاخص می‌سازد تا فروشگاه شکل واقعی بگیرد.'),
    );
    ?>
    <?php storekit_render_requirements_table(); ?>
    <p>هر ابزار را جداگانه اجرا کنید یا با یک کلیک همهٔ مراحل را به ترتیب انجام دهید.</p>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="margin:14px 0 22px">
        <input type="hidden" name="action" value="storekit_tool">
        <input type="hidden" name="tool" value="all">
        <?php wp_nonce_field('storekit_tool'); ?>
        <button type="submit" class="button button-primary button-hero">نصب خودکار همه‌چیز (افزونه‌ها ← قالب ← صفحات ← منو ← محصولات ← تنظیمات ووکامرس)</button>
    </form>

    <div class="sk-tools" style="display:grid;gap:12px;max-width:900px">
        <?php foreach ($tools as $tool => $info) : ?>
            <div class="card" style="padding:14px 16px;max-width:none">
                <h2 style="margin:0 0 6px;font-size:15px"><?php echo esc_html($info[0]); ?></h2>
                <p style="margin:0 0 10px;color:#50575e"><?php echo esc_html($info[1]); ?></p>
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <input type="hidden" name="action" value="storekit_tool">
                    <input type="hidden" name="tool" value="<?php echo esc_attr($tool); ?>">
                    <?php wp_nonce_field('storekit_tool'); ?>
                    <button type="submit" class="button">اجرا: <?php echo esc_html($info[0]); ?></button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
}

/**
 * برگهٔ «راهنما و وضعیت»: چک‌لیست نصب + راهنمای گام‌به‌گام و ایمیل.
 */
function storekit_render_guide_tab() {
    $theme   = wp_get_theme();
    $child   = (get_stylesheet() === 'storekit-blocksy') || (get_template() === 'blocksy' && get_stylesheet() !== 'blocksy');
    $checks  = array(
        'قالب Blocksy (یا فرزند آن) فعال است' => (get_template() === 'blocksy'),
        'قالب فرزند storekit-blocksy فعال است' => (get_stylesheet() === 'storekit-blocksy'),
        'ووکامرس نصب و فعال است'               => class_exists('WooCommerce'),
        'کیف پول (woo-wallet) فعال است'        => function_exists('woo_wallet'),
        'WP Mail SMTP فعال است'                => defined('WPMS_PLUGIN_VER') || class_exists('WPMailSMTP\\Core'),
        'صفحهٔ فروشگاه ساخته شده'              => (class_exists('WooCommerce') && wc_get_page_id('shop') > 0),
        'صفحهٔ سبد خرید ساخته شده'             => (class_exists('WooCommerce') && wc_get_page_id('cart') > 0),
        'صفحهٔ تسویه‌حساب ساخته شده'           => (class_exists('WooCommerce') && wc_get_page_id('checkout') > 0),
        'صفحهٔ حساب کاربری ساخته شده'          => (class_exists('WooCommerce') && wc_get_page_id('myaccount') > 0),
        'محصول نمایشی وجود دارد'               => (int) wp_count_posts('product')->publish > 0,
        'پیوند یکتا روی «نام نوشته» است'       => (get_option('permalink_structure') !== ''),
        'لوگوی سایت ثبت شده'                   => (!empty(storekit_opt('logo_url')) || get_theme_mod('custom_logo')),
    );
    ?>
    <h2 class="title">وضعیت نصب</h2>
    <table class="widefat striped" style="max-width:760px;margin-bottom:22px">
        <tbody>
        <?php foreach ($checks as $label => $ok) : ?>
            <tr>
                <td style="width:55%"><?php echo esc_html($label); ?></td>
                <td><?php echo $ok ? '<span style="color:#0a7c2f;font-weight:700">آماده ✓</span>' : '<span style="color:#b32d2e;font-weight:700">انجام نشده ✗</span>'; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php storekit_render_update_status(); ?>

    <h2 class="title">راهنمای راه‌اندازی (به ترتیب)</h2>
    <ol style="max-width:900px;line-height:2">
        <li><b>افزونه‌ها و قالب:</b> به برگهٔ «راه‌اندازی سریع» بروید و دکمهٔ «اجرای همهٔ مراحل» را بزنید. اگر هاست اجازهٔ نصب نداد، این چهار مورد را دستی نصب کنید: <code>WooCommerce</code>، <code>Blocksy</code> (قالب) + پوشهٔ <code>storekit-blocksy</code> در <code>wp-content/themes</code>، <code>woo-wallet</code> و <code>WP Mail SMTP</code>.</li>
        <li><b>صفحات و منو:</b> پس از اجرای ابزارها، «تنظیمات ← پیوندهای یکتا» را یک‌بار ذخیره کنید تا نشانی‌ها درست شوند.</li>
        <li><b>برند و رنگ:</b> در برگهٔ «برند و ظاهر» نام برند، لوگو، رنگ اصلی و رنگ مکمل را بگذارید و ذخیره کنید؛ همهٔ بخش‌ها (دکمه‌ها، هاله‌ها، ایمیل‌ها) خودکار عوض می‌شوند.</li>
        <li><b>لوگوی هدر:</b> قالب Blocksy لوگو را از «نمایش ← سفارشی‌سازی ← سربرگ» می‌خواند؛ با ذخیرهٔ لوگو در استورکیت همان تصویر به‌عنوان لوگوی قالب هم ثبت می‌شود.</li>
        <li><b>محصولات:</b> ابزار «محصولات نمونه» ۱۴ محصول نمایشی می‌سازد تا صفحه‌ها و فیلترها را ببینید؛ سپس آن‌ها را ویرایش کنید یا حذف کنید و محصولات واقعی را اضافه کنید.</li>
        <li><b>پرداخت:</b> در «ووکامرس ← تنظیمات ← پرداخت‌ها» درگاه خود (زرین‌پال، آیدی‌پی، کارت‌به‌کارت و…) را فعال کنید و واحد پول را «تومان» بگذارید.</li>
    </ol>

    <h2 class="title">فعال‌سازی سرویس ایمیل</h2>
    <ol style="max-width:900px;line-height:2">
        <li>افزونهٔ <code>WP Mail SMTP</code> را فعال کنید (در ابزار «افزونه‌ها و قالب» نصب می‌شود).</li>
        <li>در <b>ایمیل ← راه‌اندازی</b> یکی از روش‌ها را انتخاب کنید:
            <ul>
                <li><b>SMTP هاست (ساده‌ترین):</b> میزبان <code>localhost</code> یا <code>smtp.دامنه‌شما</code>، پورت <code>587</code> (یا ۴۶۵ با SSL)، نام کاربری و رمز همان صندوق <code>support@دامنه</code> که در cPanel ساخته‌اید.</li>
                <li><b>سرویس‌های تراکنشی:</b> Brevo، Mailgun، SendGrid و… که کلید API و تأیید دامنه (SPF/DKIM) می‌خواهند.</li>
            </ul>
        </li>
        <li>در همان صفحه «از ایمیل» را <code>support@دامنه</code> و نام فرستنده را نام برند بگذارید و «ذخیره و ادامه» را بزنید.</li>
        <li>با ابزار «ارسال ایمیل آزمایشی» به خودتان تست کنید؛ اگر رسید، سراغ <b>ایمیل ← تنظیمات</b> بروید و گزینه‌های «فرستنده» را بررسی کنید.</li>
        <li>صندوق ایمیل را در cPanel بسازید: <b>ایمیل بر اساس دامنه ← حساب‌های ایمیل ← افزودن</b> (مثلاً <code>support@</code> و <code>info@</code>). اگر DNS دامنه دست شما نیست، از پشتیبانی هاست بخواهید رکوردهای SPF/DKIM را ست کند تا ایمیل‌ها اسپم نشوند.</li>
        <li>همهٔ ایمیل‌های سایت (کد تأیید ثبت‌نام، بازیابی رمز، سفارش‌های ووکامرس) با قالب برند شما و رنگ تأکید انتخابی ارسال می‌شوند؛ رنگ و لوگوی ایمیل را در برگهٔ «برند و ظاهر» ببینید.</li>
    </ol>
    <?php
}

/**
 * وضعیت پیش‌نیازها و مراحل راه‌اندازی.
 *
 * @return array برچسب => آماده؟
 */
function storekit_requirements() {
    $wc = class_exists('WooCommerce');
    return array(
        'افزونهٔ ووکامرس'                 => $wc,
        'افزونهٔ کیف پول (woo-wallet)'    => function_exists('woo_wallet'),
        'افزونهٔ WP Mail SMTP'            => defined('WPMS_PLUGIN_VER') || class_exists('WPMailSMTP\\Core'),
        'قالب پایه Blocksy'               => wp_get_theme('blocksy')->exists(),
        'قالب فرزند storekit-blocksy'     => ('storekit-blocksy' === get_stylesheet()),
        'صفحهٔ فروشگاه'                   => $wc && wc_get_page_id('shop') > 0,
        'صفحهٔ سبد خرید'                  => $wc && wc_get_page_id('cart') > 0,
        'صفحهٔ تسویه‌حساب'                => $wc && wc_get_page_id('checkout') > 0,
        'صفحهٔ حساب کاربری'               => $wc && wc_get_page_id('myaccount') > 0,
        'محصولات نمونه'                   => (int) wp_count_posts('product')->publish > 0,
        'پیوند یکتا (نام نوشته)'          => (get_option('permalink_structure') !== ''),
        'لوگوی سایت'                      => (!empty(storekit_opt('logo_url')) || get_theme_mod('custom_logo')),
    );
}

/**
 * آیا همهٔ پیش‌نیازها آماده است؟
 *
 * @return bool
 */
function storekit_setup_complete() {
    foreach (storekit_requirements() as $ok) {
        if (!$ok) {
            return false;
        }
    }
    return true;
}

/**
 * جدول وضعیت پیش‌نیازها در برگهٔ «راه‌اندازی سریع».
 */
function storekit_render_requirements_table() {
    $items = storekit_requirements();
    ?>
    <h2 class="title">وضعیت پیش‌نیازها</h2>
    <table class="widefat striped" style="max-width:820px;margin-bottom:18px">
        <tbody>
        <?php foreach ($items as $label => $ok) : ?>
            <tr>
                <td style="width:55%"><?php echo esc_html($label); ?></td>
                <td><?php echo $ok
                    ? '<span style="color:#0a7c2f;font-weight:700">آماده ✓</span>'
                    : '<span style="color:#b32d2e;font-weight:700">انجام نشده ✗</span>'; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php
}

/**
 * بنر راه‌اندازی در همهٔ صفحات پیشخوان تا وقتی همهٔ مراحل انجام نشده.
 */
add_action('admin_notices', function () {
    if (!current_user_can('manage_options')) {
        return;
    }
    if (isset($_GET['page']) && 'storekit-settings' === $_GET['page']) {
        return;
    }
    if (storekit_setup_complete()) {
        return;
    }
    $missing = array();
    foreach (storekit_requirements() as $label => $ok) {
        if (!$ok) {
            $missing[] = $label;
        }
    }
    ?>
    <div class="notice notice-warning" style="padding:12px 16px">
        <h2 style="margin:0 0 6px;font-size:15px">استورکیت: راه‌اندازی کامل نشده است</h2>
        <p>برای رسیدن به فروشگاه کامل (همان چیزی که در پیش‌نمایش می‌بینید) این موارد مانده است: <?php echo esc_html(implode('، ', $missing)); ?></p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="display:inline-block;margin:4px 8px 10px 0">
            <input type="hidden" name="action" value="storekit_tool">
            <input type="hidden" name="tool" value="all">
            <?php wp_nonce_field('storekit_tool'); ?>
            <button class="button button-primary button-hero" type="submit">نصب خودکار همه‌چیز (افزونه‌ها ← قالب ← صفحات ← منو ← محصولات)</button>
        </form>
        <a class="button" href="<?php echo esc_url(storekit_admin_url('setup')); ?>">باز کردن داشبورد استورکیت</a>
    </div>
    <?php
});

/**
 * اجرای خودکار راه‌اندازی، یک‌بار بلافاصله بعد از فعال‌سازی پلاگین.
 */
add_action('admin_init', function () {
    if (!current_user_can('manage_options')) {
        return;
    }
    if ('pending' !== get_option('storekit_autosetup')) {
        return;
    }
    if (wp_doing_ajax() || (isset($_POST['action']) && 'storekit_tool' === $_POST['action'])) {
        return;
    }
    update_option('storekit_autosetup', 'running', false);

    $lines   = storekit_install_required();
    $ids     = storekit_install_pages();
    $lines[] = sprintf('صفحات ساخته/به‌روزرسانی شد: %d صفحه.', count(array_filter($ids)));
    $lines[] = storekit_install_menu($ids);
    if (class_exists('WooCommerce')) {
        $res     = storekit_import_products();
        $lines[] = $res['msg'];
    } else {
        $lines[] = 'ووکامرس هنوز بارگذاری نشده؛ صفحهٔ «راه‌اندازی سریع» را یک‌بار دیگر اجرا کنید تا محصولات نمونه ساخته شوند.';
    }

    update_option('storekit_autosetup', 'done', false);
    update_option('storekit_autosetup_done', '1', false);
    storekit_admin_notice(array('type' => 'success', 'lines' => $lines));
    wp_safe_redirect(storekit_admin_url('setup'));
    exit;
});

/**
 * هدایت به داشبورد استورکیت در اولین ورود به پیشخوان بعد از فعال‌سازی.
 */
add_action('admin_init', function () {
    if (!get_transient('storekit_activation_redirect')) {
        return;
    }
    delete_transient('storekit_activation_redirect');
    if (wp_doing_ajax() || isset($_GET['activate-multi']) || !current_user_can('manage_options')) {
        return;
    }
    if (isset($_GET['page']) && 'storekit-settings' === $_GET['page']) {
        return;
    }
    wp_safe_redirect(storekit_admin_url('setup'));
    exit;
});

/**
 * وضعیت به‌روزرسانی خودکار در برگهٔ «راهنما».
 */
function storekit_render_update_status() {
    $cur = STOREKIT_VERSION;
    $rel = function_exists('storekit_latest_release') ? storekit_latest_release() : array();
    $new = !empty($rel['version']) ? (string) $rel['version'] : '';
    $has = ($new && version_compare($new, $cur, '>'));
    ?>
    <h2 class="title">به‌روزرسانی خودکار</h2>
    <div class="card" style="padding:14px 16px;max-width:820px">
        <p style="margin:0 0 8px">
            نسخهٔ نصب‌شده: <b><?php echo esc_html($cur); ?></b>
            <?php if ($has) : ?>
                — نسخهٔ تازه: <b style="color:#b32d2e"><?php echo esc_html($new); ?></b>
                <a class="button button-primary" href="<?php echo esc_url(admin_url('update-core.php')); ?>">رفتن به صفحهٔ به‌روزرسانی‌ها</a>
            <?php elseif ($new) : ?>
                — آخرین نسخه: <b><?php echo esc_html($new); ?></b> (به‌روز هستید ✓)
            <?php else : ?>
                — الان نتوانستیم نسخهٔ تازه را بگیریم؛ کمی بعد دوباره بررسی کنید.
            <?php endif; ?>
        </p>
        <p style="margin:0"><a class="button" href="<?php echo esc_url(admin_url('update-core.php?force-check=1')); ?>">بررسی دوبارهٔ به‌روزرسانی‌ها</a></p>
        <p class="description" style="margin-top:8px">منبع به‌روزرسانی: آینهٔ bathmanai.ir و در صورت در دسترس نبودن، Releaseهای گیت‌هاب. پلاگین را از «افزونه‌ها» و قالب فرزند را از «پوسته‌ها» با یک کلیک می‌توانید به‌روز کنید.</p>
    </div>
    <?php
}