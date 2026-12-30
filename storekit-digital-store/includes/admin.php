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
    $open   = storekit_count_open_tickets();
    $tabs = array(
        'brand'   => 'برند و ظاهر',
        'setup'   => 'راه‌اندازی سریع',
        'tickets' => 'تیکت‌های پشتیبانی' . ($open ? ' (' . $open . ')' : ''),
        'guide'   => 'راهنما و وضعیت',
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
        } elseif ($tab === 'tickets') {
            storekit_render_tickets_tab();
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

        <h2 class="title">هدر، نوار اعلان و شبکه‌های اجتماعی</h2>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><label for="sk-header-bg">رنگ هدر</label></th>
                <td>
                    <input id="sk-header-bg" type="color" name="storekit_settings[header_bg]" value="<?php echo esc_attr($o['header_bg']); ?>">
                    <p class="description">پس‌زمینهٔ هدر چسبان بالای سایت (پیش‌فرض: سرمه‌ای تیره <code>#0a1322</code>).</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="sk-announce">نوار اعلان بالای سایت</label></th>
                <td>
                    <input id="sk-announce" class="large-text" name="storekit_settings[announce_text]" value="<?php echo esc_attr($o['announce_text']); ?>" placeholder="مثلاً: جشنوارهٔ تخفیف تا پایان هفته…">
                    <input class="large-text" dir="ltr" name="storekit_settings[announce_link]" value="<?php echo esc_attr($o['announce_link']); ?>" placeholder="https://example.com/offers/ (اختیاری)">
                    <p class="description">خالی بگذارید تا نواری نمایش داده نشود. اگر لینک بدهید تمام نوار قابل کلیک می‌شود.</p>
                </td>
            </tr>
            <tr>
                <th scope="row">شبکه‌های اجتماعی (فوتر)</th>
                <td>
                    <input class="regular-text" dir="ltr" name="storekit_settings[social_telegram]" value="<?php echo esc_attr($o['social_telegram']); ?>" placeholder="https://t.me/username">
                    <input class="regular-text" dir="ltr" name="storekit_settings[social_instagram]" value="<?php echo esc_attr($o['social_instagram']); ?>" placeholder="https://instagram.com/username">
                    <input class="regular-text" dir="ltr" name="storekit_settings[social_whatsapp]" value="<?php echo esc_attr($o['social_whatsapp']); ?>" placeholder="https://wa.me/98912...">
                    <p class="description">هر لینکی که پر شود به‌صورت چیپ کنار نشان برند در فوتر نمایش داده می‌شود.</p>
                </td>
            </tr>
        </table>

        <h2 class="title">فروشگاه</h2>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><label for="sk-cols">ستون‌های شبکهٔ محصولات</label></th>
                <td>
                    <select id="sk-cols" name="storekit_settings[shop_cols]">
                        <?php foreach (array('2' => '۲ ستون', '3' => '۳ ستون', '4' => '۴ ستون (پیش‌فرض)', '5' => '۵ ستون', '6' => '۶ ستون') as $scv => $scl) : ?>
                            <option value="<?php echo esc_attr($scv); ?>" <?php selected((string) $o['shop_cols'], (string) $scv); ?>><?php echo esc_html($scl); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="sk-ppp">تعداد محصول در هر صفحه</label></th>
                <td>
                    <input id="sk-ppp" type="number" min="6" max="60" step="1" class="small-text" name="storekit_settings[shop_per_page]" value="<?php echo esc_attr($o['shop_per_page']); ?>">
                    <span class="description">بین ۶ تا ۶۰ (پیش‌فرض ۲۴)</span>
                </td>
            </tr>
            <tr>
                <th scope="row">خرید مهمان</th>
                <td>
                    <label><input type="checkbox" name="storekit_settings[require_login]" value="1" <?php checked($o['require_login'], '1'); ?>> خرید و پرداخت فقط برای کاربران وارد‌شده</label>
                    <p class="description">با برداشتن تیک، مهمان‌ها هم می‌توانند بدون ثبت‌نام خرید کنند؛ پیش‌فرض تیک‌دار است تا سفارش همه در حساب کاربری ثبت شود.</p>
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

    <?php storekit_render_links_status(); ?>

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
    update_option('storekit_menu_rev', 2, false);
    storekit_admin_notice(array('type' => 'success', 'lines' => $lines));
    wp_safe_redirect(storekit_admin_url('setup'));
    exit;
});

/**
 * تعمیر یک‌بارهٔ منو و قواعد پیوند یکتا پس از ارتقا به ۲.۳.۱.
 *
 * در نصب‌های قبلی آیتم‌های منو با نشانی ثابت ساخته می‌شدند؛ اگر پیوند یکتا
 * بعداً عوض می‌شد یا قواعد بازنویسی کهنه می‌ماند، لینک‌های هدر (مثلاً «فروشگاه»)
 * به صفحهٔ اشتباه می‌رفتند یا ۴۰۴ می‌دادند. این‌جا یک‌بار منو با آیتم‌های «برگه»
 * بازساخته و قواعد بازنویسی تازه می‌شود.
 */
add_action('admin_init', function () {
    if (!current_user_can('manage_options') || wp_doing_ajax()) {
        return;
    }
    if ((int) get_option('storekit_menu_rev', 0) >= 2) {
        return;
    }
    if ('pending' === get_option('storekit_autosetup')) {
        return;
    }
    update_option('storekit_menu_rev', 2, false);
    if (!wp_get_nav_menu_object('منوی اصلی استورکیت')) {
        return;
    }
    $ids = array();
    foreach (array('shop', 'blog', 'faq', 'about') as $slug) {
        $page = get_page_by_path($slug, OBJECT, 'page');
        if ($page) {
            $ids[ $slug ] = (int) $page->ID;
        }
    }
    storekit_install_menu($ids);
    flush_rewrite_rules(false);
}, 30);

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
 * کارت «پیوندهای منو» در برگهٔ راهنما — برای عیب‌یابی لینک‌های هدر.
 */
function storekit_render_links_status() {
    $menu    = wp_get_nav_menu_object('منوی اصلی استورکیت');
    $items   = $menu ? wp_get_nav_menu_items($menu->term_id) : array();
    $perm    = (string) get_option('permalink_structure');
    $rules   = get_option('rewrite_rules');
    $shop_id = class_exists('WooCommerce') ? (int) wc_get_page_id('shop') : 0;
    ?>
    <h2 class="title">پیوندهای منو (عیب‌یابی لینک‌های هدر)</h2>
    <div class="card" style="padding:14px 16px;max-width:900px">
        <p style="margin:0 0 8px">
            پیوند یکتا: <code><?php echo $perm !== '' ? esc_html($perm) : 'ساده (پیشنهادی نیست)'; ?></code>
            · قواعد بازنویسی: <?php echo (!empty($rules) ? 'موجود ✓' : 'خالی ✗'); ?>
            · صفحهٔ فروشگاه ووکامرس: <?php echo $shop_id > 0 ? '<code>#' . (int) $shop_id . '</code> (' . esc_html(get_permalink($shop_id)) . ')' : 'تعیین نشده ✗'; ?>
        </p>
        <?php if (!$items) : ?>
            <p style="margin:0">منوی «منوی اصلی استورکیت» هنوز ساخته نشده؛ از برگهٔ «راه‌اندازی سریع» دکمهٔ «نصب همه‌چیز» را بزنید.</p>
        <?php else : ?>
            <table class="widefat striped" style="max-width:100%">
                <thead>
                    <tr><th>عنوان</th><th>نوع</th><th>نشانی</th><th>نتیجه</th></tr>
                </thead>
                <tbody>
                <?php foreach ($items as $it) : ?>
                    <?php
                    $url  = (string) $it->url;
                    $path = (string) wp_parse_url($url, PHP_URL_PATH);
                    $ok   = ($path === '/' || $path === '');
                    if (!$ok) {
                        $pid = url_to_postid($url);
                        $ok  = ($pid > 0);
                    }
                    ?>
                    <tr>
                        <td><?php echo esc_html($it->title); ?></td>
                        <td><code><?php echo esc_html($it->type . ($it->object ? '/' . $it->object : '')); ?></code></td>
                        <td style="word-break:break-all"><code><?php echo esc_html($url); ?></code></td>
                        <td><?php echo $ok ? '<span style="color:#0a7c2f;font-weight:700">باز می‌شود ✓</span>' : '<span style="color:#b32d2e;font-weight:700">پیدا نشد ✗</span>'; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <p class="description" style="margin-top:8px">اگر لینکی «پیدا نشد» بود یا نوعش <code>custom</code> است (نه <code>post_type/page</code>)، در برگهٔ «راه‌اندازی سریع» دکمهٔ «اجرا: منوی اصلی» را بزنید تا آیتم‌ها به‌صورت برگه ساخته شوند.</p>
        <?php endif; ?>
    </div>
    <?php
}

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

/* -------------------------------------------------------------------------
 * تیکت‌های پشتیبانی: پاسخ‌دهی مدیر از داشبورد استورکیت
 * ---------------------------------------------------------------------- */

/**
 * شمارش تیکت‌ها بر اساس وضعیت (open / answered / closed).
 *
 * @return array
 */
function storekit_ticket_status_counts() {
    $out = array('open' => 0, 'answered' => 0, 'closed' => 0, 'all' => 0);
    $ids = get_posts(array(
        'post_type'   => 'storekit_ticket',
        'post_status' => array('publish', 'private'),
        'numberposts' => -1,
        'fields'      => 'ids',
    ));
    foreach ($ids as $pid) {
        $s = (string) get_post_meta($pid, '_storekit_status', true);
        if (!isset($out[$s]) || $s === 'all') {
            $s = 'open';
        }
        $out[$s]++;
        $out['all']++;
    }
    return $out;
}

/**
 * تعداد تیکت‌های منتظر پاسخ (برای حباب منو و برچسب برگه).
 *
 * @return int
 */
function storekit_count_open_tickets() {
    $c = storekit_ticket_status_counts();
    return (int) $c['open'];
}

/**
 * برچسب فارسی وضعیت تیکت.
 *
 * @param string $status وضعیت.
 * @return string
 */
function storekit_ticket_status_label($status) {
    $labels = array('open' => 'باز (منتظر پاسخ)', 'answered' => 'پاسخ داده شد', 'closed' => 'بسته');
    return isset($labels[$status]) ? $labels[$status] : $labels['open'];
}

/**
 * پردازش فرم پاسخ/تغییر وضعیت تیکت از داشبورد.
 */
add_action('admin_post_storekit_ticket_admin', function () {
    if (!current_user_can('manage_options')) {
        wp_die('دسترسی لازم را ندارید.');
    }
    check_admin_referer('storekit_ticket_admin');

    $id = isset($_POST['ticket']) ? (int) $_POST['ticket'] : 0;
    $do = isset($_POST['do']) ? sanitize_key($_POST['do']) : '';
    $t  = get_post($id);
    if (!$t || 'storekit_ticket' !== $t->post_type) {
        storekit_admin_notice(array('type' => 'error', 'lines' => array('تیکت پیدا نشد.')));
        wp_safe_redirect(storekit_admin_url('tickets'));
        exit;
    }

    $lines = array();
    $type  = 'success';

    if ($do === 'reply') {
        $msg = isset($_POST['message']) ? wp_kses_post(wp_unslash($_POST['message'])) : '';
        if (trim(wp_strip_all_tags($msg)) === '') {
            $type    = 'error';
            $lines[] = 'متن پاسخ خالی است.';
        } else {
            $GLOBALS['storekit_ticket_no_notify'] = true;
            storekit_ticket_add_reply($id, $msg, get_current_user_id());
            storekit_ticket_set_status($id, 'answered');
            storekit_ticket_notify_user($id, $msg);
            $lines[] = 'پاسخ ثبت شد؛ در صفحهٔ تیکت مشتری دیده می‌شود و ایمیل اطلاع‌رسانی هم ارسال شد.';
            update_post_meta($id, '_storekit_last_reply_at', current_time('mysql'));
        }
    } elseif ($do === 'status') {
        $st = isset($_POST['status']) ? sanitize_key($_POST['status']) : 'open';
        storekit_ticket_set_status($id, $st);
        $lines[] = 'وضعیت تیکت به «' . storekit_ticket_status_label($st) . '» تغییر کرد.';
    } elseif ($do === 'delete') {
        wp_trash_post($id);
        $lines[] = 'تیکت به سطل زباله منتقل شد.';
        $id = 0;
    } else {
        $type    = 'error';
        $lines[] = 'درخواست نامعتبر.';
    }

    storekit_admin_notice(array('type' => $type, 'lines' => $lines));
    wp_safe_redirect(storekit_admin_url('tickets') . ($id ? '&t=' . $id : ''));
    exit;
});

/**
 * خروجی برگهٔ «تیکت‌های پشتیبانی»: فهرست تیکت‌ها + گفتگو + فرم پاسخ مدیر.
 */
function storekit_render_tickets_tab() {
    $counts  = storekit_ticket_status_counts();
    $status  = isset($_GET['status']) ? sanitize_key($_GET['status']) : 'all';
    $open_id = isset($_GET['t']) ? (int) $_GET['t'] : 0;
    if (!in_array($status, array('all', 'open', 'answered', 'closed'), true)) {
        $status = 'all';
    }

    $tickets = get_posts(array(
        'post_type'   => 'storekit_ticket',
        'post_status' => array('publish', 'private'),
        'numberposts' => 100,
        'orderby'     => 'date',
        'order'       => 'DESC',
    ));
    if ($status !== 'all') {
        $tickets = array_values(array_filter($tickets, function ($t) use ($status) {
            $s = (string) get_post_meta($t->ID, '_storekit_status', true);
            if ($s === '') { $s = 'open'; }
            return $s === $status;
        }));
    }
    ?>
    <style>
        .sk-tk-admin-intro{margin:0 0 14px;color:#50575e}
        .sk-tk-admin-filters{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 14px}
        .sk-tk-admin-filters a{display:inline-block;padding:5px 12px;border-radius:999px;background:#f0f0f1;color:#2c3338;text-decoration:none;font-size:13px}
        .sk-tk-admin-filters a.on{background:#6d5efc;color:#fff}
        .sk-tk-admin{background:#fff;border:1px solid #dcdcde;border-radius:10px;margin:0 0 12px;padding:14px 16px}
        .sk-tk-admin.is-open{border-inline-start:4px solid #d63638}
        .sk-tk-admin-head{display:flex;flex-wrap:wrap;align-items:center;gap:10px;font-size:13px;color:#50575e}
        .sk-tk-admin-head b{font-size:14.5px;color:#1d2327}
        .sk-tk-admin-st{display:inline-block;padding:2px 10px;border-radius:999px;font-size:12px;background:#f0f0f1;color:#2c3338}
        .sk-tk-admin-st.open{background:#fcf0f1;color:#b32d2e}
        .sk-tk-admin-st.answered{background:#edfaef;color:#007017}
        .sk-tk-admin-st.closed{background:#e7eff9;color:#185a9d}
        .sk-tk-admin-body{margin-top:12px;border-top:1px solid #f0f0f1;padding-top:12px}
        .sk-tk-msg-admin{background:#f6f7f7;border:1px solid #e3e5e8;border-radius:10px;padding:10px 14px;margin:0 0 10px}
        .sk-tk-msg-admin .who{display:block;font-size:12px;color:#7a7f87;margin-bottom:4px}
        .sk-tk-msg-admin.staff{background:#f2f0ff;border-color:#d9d3ff}
        .sk-tk-admin textarea{width:100%;min-height:90px;border-radius:8px;border:1px solid #8c8f94;padding:10px}
        .sk-tk-admin-actions{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-top:10px}
        .sk-tk-admin-actions form{display:inline-flex;align-items:center;gap:8px;margin:0}
        .sk-tk-open{font-weight:600;color:#6d5efc;text-decoration:none}
    </style>
    <p class="sk-tk-admin-intro">تیکت‌های ثبت‌شده از صفحهٔ «تیکت‌های پشتیبانی» حساب کاربری این‌جا می‌آید. با «پاسخ» متن شما در همان صفحه در بخش «پشتیبانی» دیده می‌شود، وضعیت تیکت «پاسخ داده شد» می‌شود و ایمیل اطلاع‌رسانی برای مشتری می‌رود (با قالب برند از تب «برند و ظاهر»).</p>

    <nav class="sk-tk-admin-filters" aria-label="فیلتر وضعیت">
        <?php
        $filters = array(
            'all'      => 'همه (' . $counts['all'] . ')',
            'open'     => 'منتظر پاسخ (' . $counts['open'] . ')',
            'answered' => 'پاسخ داده شد (' . $counts['answered'] . ')',
            'closed'   => 'بسته (' . $counts['closed'] . ')',
        );
        foreach ($filters as $fk => $fl) :
            $url = storekit_admin_url('tickets') . ($fk === 'all' ? '' : '&status=' . $fk);
            ?>
            <a class="<?php echo $fk === $status ? 'on' : ''; ?>" href="<?php echo esc_url($url); ?>"><?php echo esc_html($fl); ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if (!$tickets) : ?>
        <div class="sk-tk-admin"><p style="margin:0">تیکتی با این وضعیت وجود ندارد. تیکت‌ها از حساب کاربری مشتری (صفحهٔ «تیکت‌های پشتیبانی») ثبت می‌شوند.</p></div>
        <?php
        return;
    endif;

    foreach ($tickets as $t) {
        $st = (string) get_post_meta($t->ID, '_storekit_status', true);
        if ($st === '') { $st = 'open'; }
        $author = get_userdata((int) $t->post_author);
        $aname  = $author ? $author->display_name : 'کاربر حذف‌شده';
        $amail  = $author ? $author->user_email : '';
        $isOpen = ($open_id === (int) $t->ID);
        $turl   = storekit_admin_url('tickets') . '&t=' . (int) $t->ID;
        ?>
        <div class="sk-tk-admin <?php echo $st === 'open' ? 'is-open' : ''; ?>">
            <div class="sk-tk-admin-head">
                <b>#<?php echo (int) $t->ID; ?> — <?php echo esc_html($t->post_title); ?></b>
                <span class="sk-tk-admin-st <?php echo esc_attr($st); ?>"><?php echo esc_html(storekit_ticket_status_label($st)); ?></span>
                <span><?php echo esc_html($aname); ?><?php echo $amail ? ' (' . esc_html($amail) . ')' : ''; ?></span>
                <span><?php echo esc_html(get_the_date('Y/m/d H:i', $t)); ?></span>
                <a class="sk-tk-open" href="<?php echo esc_url($turl); ?>"><?php echo $isOpen ? 'بستن گفتگو' : 'نمایش و پاسخ'; ?></a>
                <a href="<?php echo esc_url(get_edit_post_link($t->ID)); ?>">ویرایش در پیشخوان وردپرس</a>
            </div>

            <?php if ($isOpen) : ?>
                <div class="sk-tk-admin-body">
                    <div class="sk-tk-msg-admin customer">
                        <span class="who"><?php echo esc_html($aname); ?> · <?php echo esc_html(get_the_date('Y/m/d H:i', $t)); ?></span>
                        <?php echo wpautop(wp_kses_post($t->post_content)); ?>
                    </div>

                    <?php
                    $comments = get_comments(array('post_id' => $t->ID, 'status' => 'approve', 'order' => 'ASC'));
                    foreach ($comments as $c) :
                        $cid   = (int) $c->user_id;
                        $staff = ($cid && user_can($cid, 'manage_options'));
                        $cname = $c->comment_author !== '' ? $c->comment_author : ($staff ? 'پشتیبانی' : $aname);
                        ?>
                        <div class="sk-tk-msg-admin <?php echo $staff ? 'staff' : 'customer'; ?>">
                            <span class="who"><?php echo esc_html($staff ? $cname . ' (پشتیبانی)' : $cname); ?> · <?php echo esc_html(get_comment_date('Y/m/d H:i', $c)); ?></span>
                            <?php echo wpautop(wp_kses_post($c->comment_content)); ?>
                        </div>
                    <?php endforeach; ?>

                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="storekit_ticket_admin">
                        <input type="hidden" name="do" value="reply">
                        <input type="hidden" name="ticket" value="<?php echo (int) $t->ID; ?>">
                        <?php wp_nonce_field('storekit_ticket_admin'); ?>
                        <textarea name="message" rows="4" required placeholder="پاسخ پشتیبانی را بنویسید…"></textarea>
                        <div class="sk-tk-admin-actions">
                            <button type="submit" class="button button-primary">ارسال پاسخ و ایمیل به مشتری</button>
                        </div>
                    </form>

                    <div class="sk-tk-admin-actions">
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                            <input type="hidden" name="action" value="storekit_ticket_admin">
                            <input type="hidden" name="do" value="status">
                            <input type="hidden" name="ticket" value="<?php echo (int) $t->ID; ?>">
                            <?php wp_nonce_field('storekit_ticket_admin'); ?>
                            <select name="status">
                                <?php foreach (array('open', 'answered', 'closed') as $sv) : ?>
                                    <option value="<?php echo esc_attr($sv); ?>" <?php selected($st, $sv); ?>><?php echo esc_html(storekit_ticket_status_label($sv)); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="button">تغییر وضعیت</button>
                        </form>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" onsubmit="return confirm('این تیکت به سطل زباله منتقل شود؟');">
                            <input type="hidden" name="action" value="storekit_ticket_admin">
                            <input type="hidden" name="do" value="delete">
                            <input type="hidden" name="ticket" value="<?php echo (int) $t->ID; ?>">
                            <?php wp_nonce_field('storekit_ticket_admin'); ?>
                            <button type="submit" class="button button-link-delete">حذف تیکت</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
}

