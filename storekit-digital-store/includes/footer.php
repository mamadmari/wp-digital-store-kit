<?php
/**
 * StoreKit — فوتر اختصاصی فروشگاه.
 *
 * اگر قالب اعلام کند که فوتر خودش را دارد (`add_theme_support('storekit_footer')`)،
 * این فایل کاری نمی‌کند تا فوتر دوباره رندر نشود.
 *
 * @package StoreKit
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * دسته‌بندی‌هایی که در فوتر نمایش داده می‌شوند (اسلاگ => برچسب).
 *
 * @return array
 */
function storekit_footer_categories() {
    return (array) apply_filters('storekit_footer_categories', array(
        'gift-card'      => 'گیفت کارت',
        'game-currency'  => 'جم و ارز بازی',
        'game-accounts'  => 'اکانت بازی',
        'game-key'       => 'کرکی بازی',
        'streaming'      => 'استریم ویدیو',
        'ai'             => 'هوش مصنوعی',
        'design'         => 'طراحی و ادیت',
        'productivity'   => 'بهره‌وری و ابزار',
        'music'          => 'موسیقی',
    ));
}

/**
 * ستون‌های فوتر را چاپ می‌کند (برای استفاده در قالب هم قابل فراخوانی است).
 */
function storekit_render_footer() {
    $catLinks = '';
    foreach (storekit_footer_categories() as $slug => $label) {
        if (!taxonomy_exists('product_cat')) {
            continue;
        }
        $term = get_term_by('slug', $slug, 'product_cat');
        if ($term && !is_wp_error($term)) {
            $catLinks .= '<li><a href="' . esc_url(get_term_link($term)) . '">' . esc_html($label) . '</a></li>';
        }
    }

    $mail    = storekit_support_email();
    $phone   = storekit_support_phone();
    $id      = (string) storekit_opt('enamad_id', '');
    $code    = (string) storekit_opt('enamad_code', '');
    $showSeal = ('1' === storekit_opt('seal_show', '1') && $id !== '' && $code !== '');
    $credit  = (string) storekit_opt('footer_credit', '');
    $brand   = storekit_brand();

    $socials = '';
    foreach (array('social_telegram' => 'تلگرام', 'social_instagram' => 'اینستاگرام', 'social_whatsapp' => 'واتساپ') as $sk => $slabel) {
        $surl = trim((string) storekit_opt($sk, ''));
        if ($surl !== '') {
            $socials .= '<a href="' . esc_url($surl) . '" target="_blank" rel="noopener nofollow">' . esc_html($slabel) . '</a>';
        }
    }

    echo '<footer class="sk-footer" role="contentinfo"><div class="sk-wrap">'
        . '<div class="sk-foot-top">'
        . '<div class="sk-foot-brand">'
        . '<a class="sk-foot-logo" href="' . esc_url(home_url('/')) . '"><span class="sk-foot-mark">'
        . esc_html(mb_substr((string) storekit_opt('brand_initial', 'S'), 0, 1)) . '</span><b>' . esc_html($brand) . '</b></a>'
        . '<p>' . esc_html(storekit_opt('tagline', 'اکانت، اشتراک و محصول دیجیتال اورجینال')) . '. تحویل '
        . esc_html(storekit_opt('delivery', '۳ ساعت تا ۲ روز کاری')) . '، گارانتی تعویض و پشتیبانی در ساعات اداری.</p>'
        . '<div class="sk-foot-pills"><span>تحویل ' . esc_html(storekit_opt('delivery', '۳ ساعت تا ۲ روز کاری')) . '</span>'
        . '<span>گارانتی تعویض</span><span>پشتیبانی ' . esc_html(storekit_opt('hours', '۹ تا ۱۷ (اداری)')) . '</span></div>'
        . ($socials !== '' ? '<div class="sk-foot-social">' . $socials . '</div>' : '');

    if ($showSeal) {
        $sealHref = 'https://trustseal.enamad.ir/?id=' . rawurlencode($id) . '&Code=' . rawurlencode($code);
        $sealImg  = 'https://trustseal.enamad.ir/logo.aspx?id=' . rawurlencode($id) . '&Code=' . rawurlencode($code);
        echo '<a class="sk-seal-card" referrerpolicy="origin" target="_blank" rel="nofollow noopener" href="' . esc_url($sealHref) . '">'
            . '<img referrerpolicy="origin" src="' . esc_url($sealImg) . '" alt="' . esc_attr('نماد اعتماد الکترونیکی ' . $brand) . '" code="' . esc_attr($code) . '" loading="lazy">'
            . '<span><b>نماد اعتماد الکترونیکی</b><i>' . esc_html($brand . ' — شناسه ' . $id) . '</i></span></a>';
    }

    echo '</div>'
        . '<div class="sk-foot-cols">'
        . '<div class="sk-foot-col"><h4>دسته‌بندی محصولات</h4><ul>' . $catLinks . '</ul></div>'
        . '<div class="sk-foot-col"><h4>خدمات مشتریان</h4><ul>'
        . '<li><a href="' . esc_url(home_url('/blog/')) . '">' . esc_html('وبلاگ ' . $brand) . '</a></li>'
        . '<li><a href="' . esc_url(home_url('/faq/')) . '">سوالات متداول</a></li>'
        . '<li><a href="' . esc_url(home_url('/terms/')) . '">قوانین و مقررات</a></li>'
        . '<li><a href="' . esc_url(home_url('/refund-policy/')) . '">شرایط بازگشت وجه</a></li>'
        . '<li><a href="' . esc_url(home_url('/privacy-policy/')) . '">حریم خصوصی</a></li>'
        . '<li><a href="' . esc_url(home_url('/about/')) . '">درباره ما و تماس</a></li>'
        . '</ul></div>'
        . '<div class="sk-foot-col"><h4>حساب کاربری</h4><ul>'
        . '<li><a href="' . esc_url(home_url('/my-account/')) . '">ورود و ثبت‌نام</a></li>'
        . '<li><a href="' . esc_url(home_url('/my-account/orders/')) . '">سفارش‌های من</a></li>'
        . '<li><a href="' . esc_url(home_url('/my-account/tickets/')) . '">تیکت پشتیبانی</a></li>'
        . '<li><a href="' . esc_url(home_url('/my-account/my-wallet/')) . '">کیف پول</a></li>'
        . '<li><a href="' . esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/')) . '">سبد خرید</a></li>'
        . '</ul></div>'
        . '<div class="sk-foot-col"><h4>ارتباط با ما</h4><ul>'
        . '<li><a href="mailto:' . esc_attr($mail) . '">' . esc_html($mail) . '</a></li>'
        . ($phone !== '' ? '<li><a dir="ltr" href="tel:' . esc_attr($phone) . '">' . esc_html($phone) . '</a></li>' : '')
        . '<li>ساعات پاسخ‌گویی: ' . esc_html(storekit_opt('hours', '۹ تا ۱۷ (اداری)')) . '</li>'
        . '<li>تحویل سفارش: ' . esc_html(storekit_opt('delivery', '۳ ساعت تا ۲ روز کاری')) . '</li>'
        . '</ul></div>'
        . '</div></div>'
        . '<div class="sk-foot-bottom">'
        . '<span>&copy; ' . esc_html(date_i18n('Y')) . ' ' . esc_html($brand) . '</span>'
        . '<span class="sk-foot-trust">پرداخت امن · گارانتی تعویض · پشتیبانی اداری</span>'
        . ($credit !== '' ? '<a class="sk-credit" href="' . esc_url($credit) . '" target="_blank" rel="nofollow noopener">طراحی وب</a>' : '')
        . '</div></div></footer>';
}

add_action('wp_footer', function () {
    if (is_admin() || current_theme_supports('storekit_footer')) {
        return;
    }
    storekit_render_footer();
}, 5);
