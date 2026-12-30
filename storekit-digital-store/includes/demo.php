<?php
/**
 * StoreKit — نصب محتوای نمونه: صفحات، منو، محصولات نمایشی و افزونه‌های لازم.
 *
 * هیچ داده‌ای از فروشگاه‌های واقعی در این فایل نیست؛ همهٔ متن‌ها و تصاویر
 * عمومی هستند و با تنظیمات برند شما پر می‌شوند.
 *
 * @package StoreKit
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * محتوای خام نمونه (صفحات).
 *
 * @return array
 */
function storekit_demo_raw() {
    static $data = null;
    if ($data === null) {
        $file = STOREKIT_PATH . 'includes/demo-content.php';
        $data = file_exists($file) ? include $file : array('pages' => array());
        if (!is_array($data) || empty($data['pages'])) {
            $data = array('pages' => array());
        }
    }
    return $data;
}

/**
 * جای‌گذاری مقادیر برند در متن نمونه.
 *
 * @param string $text متن.
 * @return string
 */
function storekit_demo_text($text) {
    $brand = storekit_brand();
    $map   = array(
        '{{brand}}'   => $brand,
        '{{domain}}'  => (string) wp_parse_url(home_url('/'), PHP_URL_HOST),
        '{{email}}'   => storekit_support_email(),
        '{{phone}}'   => storekit_support_phone(),
        '{{owner}}'   => storekit_opt('owner', 'مدیر ' . $brand),
        '{{address}}' => storekit_opt('address', ''),
    );
    return strtr((string) $text, $map);
}

/**
 * صفحات نمونهٔ آماده (با جای‌گذاری برند).
 *
 * @return array
 */
function storekit_demo_pages() {
    $raw = storekit_demo_raw();
    $out = array();
    foreach ($raw['pages'] as $slug => $page) {
        $out[$slug] = array(
            'title'   => isset($page['title']) ? (string) $page['title'] : $slug,
            'content' => storekit_demo_text(isset($page['content']) ? $page['content'] : ''),
        );
    }
    return $out;
}

/**
 * ایجاد/به‌روزرسانی صفحات پیش‌فرض و اتصال صفحه‌های ووکامرس.
 *
 * @return array نقشهٔ slug => ID.
 */
function storekit_install_pages() {
    $pages   = storekit_demo_pages();
    $extra   = array(
        'shop'       => array('title' => 'فروشگاه', 'content' => ''),
        'checkout'   => array('title' => 'تسویه حساب', 'content' => '[woocommerce_checkout]'),
        'my-account' => array('title' => 'حساب کاربری', 'content' => '[woocommerce_my_account]'),
        'blog'       => array('title' => 'وبلاگ', 'content' => ''),
    );
    foreach ($extra as $slug => $page) {
        if (!isset($pages[$slug])) {
            $pages[$slug] = $page;
        }
    }

    $ids = array();
    foreach ($pages as $slug => $page) {
        $existing = get_page_by_path($slug, OBJECT, 'page');
        $args     = array(
            'post_title'   => $page['title'],
            'post_content' => $page['content'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_name'    => $slug,
        );
        if ($existing) {
            $args['ID'] = $existing->ID;
            wp_update_post($args);
            $ids[ $slug ] = (int) $existing->ID;
        } else {
            $new          = wp_insert_post($args);
            $ids[ $slug ] = is_wp_error($new) ? 0 : (int) $new;
        }
    }

    if (!empty($ids['home'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $ids['home']);
    }
    if (!empty($ids['blog'])) {
        update_option('page_for_posts', $ids['blog']);
    }
    if (class_exists('WooCommerce')) {
        $wc = array(
            'woocommerce_shop_page_id'     => 'shop',
            'woocommerce_cart_page_id'     => 'cart',
            'woocommerce_checkout_page_id' => 'checkout',
            'woocommerce_myaccount_page_id' => 'my-account',
        );
        foreach ($wc as $option => $slug) {
            if (!empty($ids[ $slug ])) {
                update_option($option, $ids[ $slug ]);
            }
        }
    }
    flush_rewrite_rules();
    return $ids;
}

/**
 * ساخت منوی اصلی و اتصال به جایگاه‌های قالب (بلوکسی و قالب‌های استاندارد).
 *
 * @param array $ids نقشهٔ slug => page ID (اختیاری).
 * @return string پیام نتیجه.
 */
function storekit_install_menu($ids = array()) {
    $name = 'منوی اصلی استورکیت';
    $menu = wp_get_nav_menu_object($name);
    if (!$menu) {
        $menu_id = wp_create_nav_menu($name);
        if (is_wp_error($menu_id)) {
            return 'ساخت منو ناموفق بود.';
        }
    } else {
        $menu_id = (int) $menu->term_id;
        foreach (wp_get_nav_menu_items($menu_id) as $item) {
            wp_delete_post($item->ID, true);
        }
    }

    $items = array(
        array('title' => 'خانه', 'page' => 0, 'url' => home_url('/')),
        array('title' => 'فروشگاه', 'page' => isset($ids['shop']) ? (int) $ids['shop'] : 0, 'url' => home_url('/shop/')),
        array('title' => 'وبلاگ', 'page' => isset($ids['blog']) ? (int) $ids['blog'] : 0, 'url' => home_url('/blog/')),
        array('title' => 'سوالات متداول', 'page' => isset($ids['faq']) ? (int) $ids['faq'] : 0, 'url' => home_url('/faq/')),
        array('title' => 'درباره ما', 'page' => isset($ids['about']) ? (int) $ids['about'] : 0, 'url' => home_url('/about/')),
    );
    foreach ($items as $item) {
        $args = array(
            'menu-item-title'  => $item['title'],
            'menu-item-url'    => $item['url'],
            'menu-item-status' => 'publish',
        );
        if (!empty($item['page'])) {
            // آیتم از نوع «برگه» تا نشانی همیشه از خود وردپرس خوانده شود؛
            // لینک ثابتِ ذخیره‌شده بعد از تغییر پیوند یکتا یا نامک خراب می‌شود.
            $args['menu-item-type']      = 'post_type';
            $args['menu-item-object']    = 'page';
            $args['menu-item-object-id'] = (int) $item['page'];
            $args['menu-item-url']       = get_permalink((int) $item['page']);
        }
        wp_update_nav_menu_item($menu_id, 0, $args);
    }

    $locations = get_theme_mod('nav_menu_locations', array());
    foreach (array('menu_1', 'menu_mobile', 'primary', 'main') as $loc) {
        $locations[ $loc ] = $menu_id;
    }
    set_theme_mod('nav_menu_locations', $locations);
    return 'منوی اصلی ساخته و به قالب متصل شد.';
}

/**
 * دسته‌ها و محصولات نمایشی (بدون هیچ نام برند واقعی).
 *
 * @return array
 */
function storekit_demo_products() {
    return array(
        'cats' => array(
            'game-key'      => 'کرکی بازی',
            'gift-card'     => 'گیفت کارت',
            'streaming'     => 'استریم ویدیو',
            'game-account'  => 'اکانت بازی',
            'game-currency' => 'جم و ارز بازی',
            'ai'            => 'هوش مصنوعی',
            'design'        => 'طراحی و ادیت',
            'productivity'  => 'بهره‌وری و ابزار',
            'music'         => 'موسیقی',
            'gaming'        => 'گیمینگ',
        ),
        'items' => array(
            array('name' => 'کلید بازی رایانه‌ای — نسخهٔ استاندارد', 'cat' => 'game-key', 'price' => 1290000, 'sale' => 1190000, 'img' => 'game-key.png', 'featured' => 1,
                'desc' => 'کلید اورجینال و یک‌بارمصرف برای فعال‌سازی کامل بازی روی حساب شما. کد بلافاصله پس از تأیید سفارش در حساب کاربری نمایش داده می‌شود و امکان فعال‌سازی روی پلتفرم رسمی را دارد. گارانتی تعویض در صورت کارنکردن کد.'),
            array('name' => 'کلید بازی رایانه‌ای — نسخهٔ ویژه', 'cat' => 'game-key', 'price' => 2150000, 'sale' => 0, 'img' => 'game-key.png', 'featured' => 0,
                'desc' => 'نسخهٔ ویژه شامل محتوای افزودنی و آیتم‌های ظاهری. کلید پس از پرداخت در بخش «سفارش‌ها» قرار می‌گیرد؛ برای فعال‌سازی به حساب سازندهٔ بازی نیاز دارید.'),
            array('name' => 'گیفت کارت ۱۰ دلاری', 'cat' => 'gift-card', 'price' => 1650000, 'sale' => 1620000, 'img' => 'gift-card.png', 'featured' => 1,
                'desc' => 'گیفت کارت منطقه‌ای برای شارژ کیف پول حساب شما. کد پس از تأیید سفارش تحویل داده می‌شود؛ منطقهٔ حساب را پیش از خرید بررسی کنید.'),
            array('name' => 'گیفت کارت ۲۵ دلاری', 'cat' => 'gift-card', 'price' => 3900000, 'sale' => 0, 'img' => 'gift-card.png', 'featured' => 0,
                'desc' => 'مناسب خرید اشتراک یا بازی‌های گران‌تر. کد یک‌بارمصرف است و در صورت استفاده‌نشدن تا ۲۴ ساعت پس از تحویل قابل پیگیری و تعویض است.'),
            array('name' => 'اشتراک یک‌ماهه سرویس پخش ویدیو (پروفایل اختصاصی)', 'cat' => 'streaming', 'price' => 890000, 'sale' => 850000, 'img' => 'streaming.png', 'featured' => 1,
                'desc' => 'پروفایل اختصاصی روی اشتراک معتبر، با امکان انتخاب نام و آواتار. کیفیت پخش بالا و امکان لغو در پایان دوره. اطلاعات ورود پس از تأیید سفارش ارسال می‌شود.'),
            array('name' => 'اشتراک سه‌ماهه سرویس پخش ویدیو', 'cat' => 'streaming', 'price' => 2450000, 'sale' => 0, 'img' => 'streaming.png', 'featured' => 0,
                'desc' => 'سه ماه دسترسی کامل با تخفیف نسبت به خرید ماهانه. در تمام مدت اشتراک، پشتیبانی و گارانتی تعویض فعال است.'),
            array('name' => 'اکانت بازی — اکانت اختصاصی', 'cat' => 'game-account', 'price' => 3200000, 'sale' => 3050000, 'img' => 'game-account.png', 'featured' => 1,
                'desc' => 'اکانت کامل با ایمیل شخصی خودتان؛ رمز و ایمیل را پس از تحویل تغییر دهید. مناسب بازی‌های تک‌نفره و آنلاین با ذخیره‌سازی ابری.'),
            array('name' => 'اکانت بازی — اکانت اشتراکی (۳ ماه)', 'cat' => 'game-account', 'price' => 1750000, 'sale' => 0, 'img' => 'game-account.png', 'featured' => 0,
                'desc' => 'اکانت مشترک با چند کاربر؛ برای بازی‌های تک‌نفره مناسب است. قوانین استفاده در صفحهٔ محصول توضیح داده شده است.'),
            array('name' => 'کیف امتیاز ۵۰۰ واحدی', 'cat' => 'game-currency', 'price' => 640000, 'sale' => 0, 'img' => 'game-currency.png', 'featured' => 0,
                'desc' => 'شارژ آنی امتیاز درون‌بازی از طریق شناسهٔ کاربری. برای بیشتر بازی‌ها کمتر از ۱۰ دقیقه انجام می‌شود.'),
            array('name' => 'کیف امتیاز ۱۲۰۰ واحدی + هدیه', 'cat' => 'game-currency', 'price' => 1420000, 'sale' => 1380000, 'img' => 'game-currency.png', 'featured' => 0,
                'desc' => 'بستهٔ پرفروش با امتیاز هدیهٔ اضافه. شناسهٔ کاربری را در فیلد توضیحات سفارش وارد کنید.'),
            array('name' => 'اشتراک یک‌ماهه سرویس هوش مصنوعی (پلن پایه)', 'cat' => 'ai', 'price' => 1100000, 'sale' => 1050000, 'img' => 'ai.png', 'featured' => 1,
                'desc' => 'دسترسی به مدل گفت‌وگوی پیشرفته با سقف استفادهٔ روزانه. مناسب نوشتن، خلاصه‌سازی و کدنویسی. تحویل بین ۳ ساعت تا ۲ روز کاری در حساب کاربری.'),
            array('name' => 'اشتراک سه‌ماهه ابزار طراحی حرفه‌ای', 'cat' => 'design', 'price' => 1980000, 'sale' => 0, 'img' => 'design.png', 'featured' => 0,
                'desc' => 'لایسنس ابزار ویرایش تصویر و ویدیو با کتابخانهٔ قالب و خروجی بدون واترمارک.'),
            array('name' => 'اشتراک یک‌ساله ابزار بهره‌وری تیمی', 'cat' => 'productivity', 'price' => 3400000, 'sale' => 3200000, 'img' => 'productivity.png', 'featured' => 0,
                'desc' => 'مدیریت پروژه و تسک برای تیم‌های کوچک؛ تا ۵ کاربر و فضای نامحدود فایل.'),
            array('name' => 'اشتراک شش‌ماهه سرویس موسیقی (دو کاربر)', 'cat' => 'music', 'price' => 1290000, 'sale' => 0, 'img' => 'music.png', 'featured' => 0,
                'desc' => 'شنیدن نامحدود آهنگ با کیفیت بالا روی دو دستگاه؛ پروفایل‌ها جدا از هم هستند.'),
        ),
    );
}

/**
 * درون‌ریزی دسته‌ها و محصولات نمایشی (به‌همراه تصویر شاخص تولیدشده).
 *
 * @return array گزارش کوتاه.
 */
function storekit_import_products() {
    if (!class_exists('WooCommerce')) {
        return array('ok' => false, 'msg' => 'اول افزونهٔ ووکامرس را نصب و فعال کنید.');
    }

    $demo = storekit_demo_products();
    $cats = array();
    foreach ($demo['cats'] as $slug => $name) {
        $term = get_term_by('slug', $slug, 'product_cat');
        if ($term) {
            $cats[ $slug ] = (int) $term->term_id;
        } else {
            $new = wp_insert_term($name, 'product_cat', array('slug' => $slug));
            $cats[ $slug ] = is_wp_error($new) ? 0 : (int) $new['term_id'];
        }
    }

    if (get_option('woocommerce_currency') === false || get_option('woocommerce_currency') === 'USD') {
        update_option('woocommerce_currency', 'IRT');
        update_option('woocommerce_price_num_decimals', 0);
    }

    $created = 0;
    $skipped = 0;
    foreach ($demo['items'] as $item) {
        $exists = get_posts(array(
            'post_type'      => 'product',
            'post_status'    => 'any',
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'meta_key'       => '_storekit_demo',
            'meta_value'     => md5($item['name']),
        ));
        if (!empty($exists)) {
            $skipped++;
            continue;
        }

        $product = new WC_Product_Simple();
        $product->set_name($item['name']);
        $product->set_status('publish');
        $product->set_catalog_visibility('visible');
        $product->set_description($item['desc']);
        $product->set_short_description($item['desc']);
        $product->set_regular_price((string) $item['price']);
        if (!empty($item['sale'])) {
            $product->set_sale_price((string) $item['sale']);
        }
        $product->set_virtual(true);
        $product->set_featured(!empty($item['featured']));
        if (!empty($cats[ $item['cat'] ])) {
            $product->set_category_ids(array($cats[ $item['cat'] ]));
        }
        $product->update_meta_data('_storekit_demo', md5($item['name']));
        $product_id = $product->save();

        if ($product_id && !empty($item['img'])) {
            $image_id = storekit_demo_attach_image($item['img']);
            if ($image_id) {
                set_post_thumbnail($product_id, $image_id);
            }
        }
        $created++;
    }

    return array(
        'ok'      => true,
        'msg'     => sprintf('درون‌ریزی انجام شد: %d محصول تازه، %d محصول از قبل موجود بود.', $created, $skipped),
        'created' => $created,
        'skipped' => $skipped,
    );
}

/**
 * افزودن تصویر نمونه به کتابخانهٔ رسانه (فقط یک‌بار برای هر فایل).
 *
 * @param string $file نام فایل در assets/demo.
 * @return int شناسهٔ پیوست یا صفر.
 */
function storekit_demo_attach_image($file) {
    $src = STOREKIT_PATH . 'assets/demo/' . basename($file);
    if (!file_exists($src)) {
        return 0;
    }
    $existing = get_posts(array(
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'meta_key'       => '_storekit_demo_img',
        'meta_value'     => basename($file),
    ));
    if (!empty($existing)) {
        return (int) $existing[0];
    }

    $upload = wp_upload_bits(basename($file), null, file_get_contents($src));
    if (!empty($upload['error'])) {
        return 0;
    }
    $type = wp_check_filetype($upload['file']);
    $id   = wp_insert_attachment(array(
        'post_mime_type' => $type['type'] ? $type['type'] : 'image/png',
        'post_title'     => preg_replace('/\.[^.]+$/', '', basename($file)),
        'post_status'    => 'inherit',
    ), $upload['file']);
    if (!$id || is_wp_error($id)) {
        return 0;
    }
    require_once ABSPATH . 'wp-admin/includes/image.php';
    wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $upload['file']));
    update_post_meta($id, '_storekit_demo_img', basename($file));
    return (int) $id;
}

/**
 * نصب و فعال‌سازی افزونه‌ها و قالب‌های لازم (از مخزن رسمی وردپرس + بستهٔ قالب فرزند همراه پلاگین).
 *
 * @return array پیام‌ها.
 */
function storekit_install_required() {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/misc.php';
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
    require_once ABSPATH . 'wp-admin/includes/theme.php';
    require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

    $log  = array();
    $skin = new Automatic_Upgrader_Skin();

    $plugins = array(
        'woocommerce'  => 'woocommerce/woocommerce.php',
        'woo-wallet'   => 'woo-wallet/woo-wallet.php',
        'wp-mail-smtp' => 'wp-mail-smtp/wp_mail_smtp.php',
    );
    foreach ($plugins as $slug => $file) {
        if (is_plugin_active($file)) {
            $log[] = $slug . ': فعال است';
            continue;
        }
        if (!file_exists(WP_PLUGIN_DIR . '/' . $file)) {
            $upgrader = new Plugin_Upgrader($skin);
            $result   = $upgrader->install('https://downloads.wordpress.org/plugin/' . $slug . '.latest-stable.zip');
            if (is_wp_error($result)) {
                $log[] = $slug . ': ' . $result->get_error_message();
                continue;
            }
        }
        $activated = activate_plugin($file);
        $log[]     = $slug . (is_wp_error($activated) ? ': ' . $activated->get_error_message() : ': نصب و فعال شد');
    }

    wp_clean_themes_cache();
    if (!file_exists(get_theme_root() . '/blocksy/style.css')) {
        $upgrader = new Theme_Upgrader($skin);
        $result   = $upgrader->install('https://downloads.wordpress.org/theme/blocksy.latest-stable.zip');
        $log[]    = 'blocksy (قالب پایه): ' . (is_wp_error($result) ? $result->get_error_message() : 'نصب شد');
        wp_clean_themes_cache();
    } else {
        $log[] = 'blocksy (قالب پایه): موجود است';
    }

    // قالب فرزند: اگر در پوشهٔ قالب‌ها نیست، از بستهٔ همراه پلاگین نصب می‌شود.
    if (!file_exists(get_theme_root() . '/storekit-blocksy/style.css')) {
        $bundle = STOREKIT_PATH . 'assets/theme/storekit-blocksy.zip';
        if (file_exists($bundle)) {
            $upgrader = new Theme_Upgrader($skin);
            $result   = $upgrader->install($bundle);
            $log[]    = 'قالب فرزند storekit-blocksy: ' . (is_wp_error($result) ? $result->get_error_message() : 'نصب شد');
            wp_clean_themes_cache();
        } else {
            $log[] = 'قالب فرزند storekit-blocksy: بستهٔ نصب همراه پلاگین پیدا نشد.';
        }
    } else {
        $log[] = 'قالب فرزند storekit-blocksy: موجود است';
    }

    $child  = wp_get_theme('storekit-blocksy');
    $parent = wp_get_theme('blocksy');
    if ($child->exists() && $parent->exists()) {
        switch_theme('storekit-blocksy');
        $log[] = 'قالب storekit-blocksy فعال شد.';
    } else {
        $log[] = 'فعال‌سازی قالب فرزند ممکن نشد؛ نصب Blocksy را بررسی کنید.';
    }

    return array_merge($log, storekit_apply_site_settings());
}

/**
 * تنظیمات پایهٔ سایت و ووکامرس برای فروشگاه محصولات دیجیتال.
 *
 * @return array پیام‌ها.
 */
function storekit_apply_site_settings() {
    $log = array();

    if (!get_option('permalink_structure')) {
        global $wp_rewrite;
        if (is_object($wp_rewrite)) {
            // set_permalink_structure both writes the option and rebuilds rewrite rules for the new structure.
            $wp_rewrite->set_permalink_structure('/%postname%/');
            $wp_rewrite->flush_rules(false);
        } else {
            update_option('permalink_structure', '/%postname%/');
        }
        $log[] = 'پیوند یکتا روی «نام نوشته» تنظیم شد.';
    }

    $opts = array(
        'woocommerce_currency'              => 'IRT',
        'woocommerce_currency_pos'          => 'right_space',
        'woocommerce_price_num_decimals'    => '0',
        'woocommerce_price_thousand_sep'    => ',',
        'woocommerce_price_decimal_sep'     => '.',
        'woocommerce_calc_taxes'            => 'no',
        'woocommerce_enable_guest_checkout' => 'no',
        'woocommerce_ship_to_countries'     => 'disabled',
        'woocommerce_enable_shipping_calc'  => 'no',
        'woocommerce_coming_soon'           => 'no',
        'woocommerce_store_pages_only'      => 'no',
        'woocommerce_task_list_hidden'      => 'yes',
    );
    foreach ($opts as $key => $value) {
        update_option($key, $value);
    }
    update_option('woocommerce_onboarding_profile', array('skipped' => true, 'completed' => true));
    $log[] = 'تنظیمات ووکامرس اعمال شد: تومان، بدون مالیات و ارسال، خرید فقط با حساب کاربری، حالت «به‌زودی» خاموش.';

    flush_rewrite_rules();
    return $log;
}