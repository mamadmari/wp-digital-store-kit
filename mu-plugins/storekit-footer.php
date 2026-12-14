<?php
/**
 * GiftBox kit footer (replaces the old footer block in sk-clean-content.php).
 */
add_action('wp_footer', function () {
    if (is_admin()) { return; }

    $catLinks = '';
    $cats = array(
        'gift-card' => 'گیفت کارت',
        'game-currency' => 'جم و ارز بازی',
        'game-accounts' => 'اکانت بازی',
        'game-key' => 'کرکی بازی',
        'streaming' => 'استریم ویدیو',
        'ai' => 'هوش مصنوعی',
        'gaming' => 'گیمینگ',
        'design' => 'طراحی و ادیت',
        'productivity' => 'بهره‌وری و ابزار',
        'music' => 'موسیقی',
    );
    foreach ($cats as $slug => $label) {
        $term = get_term_by('slug', $slug, 'product_cat');
        if ($term && !is_wp_error($term)) {
            $catLinks .= '<li><a href="' . esc_url(get_term_link($term)) . '">' . esc_html($label) . '</a></li>';
        }
    }

    $sealHref = 'https://trustseal.enamad.ir/?id=0000000&Code=YOUR-ENAMAD-CODE';
    $sealImg = 'https://trustseal.enamad.ir/logo.aspx?id=0000000&Code=YOUR-ENAMAD-CODE';
    $sealFallback = home_url('/wp-content/uploads/storekit/img/enamad-badge.svg');

    echo '<footer class="sk-footer" role="contentinfo"><div class="sk-wrap">'
        . '<div class="sk-foot-top">'
        . '<div class="sk-foot-brand">'
        . '<a class="sk-foot-logo" href="' . esc_url(home_url('/')) . '"><span class="sk-foot-mark">G</span><b>گیفت باکس</b></a>'
        . '<p>فروشگاه تخصصی اکانت، اشتراک و گیفت کارت اورجینال. تحویل ۳ ساعت تا ۲ روز کاری، گارانتی تعویض و پشتیبانی در ساعات اداری.</p>'
        . '<div class="sk-foot-pills"><span>تحویل ۳ ساعت تا ۲ روز</span><span>گارانتی تعویض</span><span>پشتیبانی ۹ تا ۱۷</span></div>'
        . '<a class="sk-seal-card" referrerpolicy="origin" target="_blank" rel="nofollow noopener" href="' . esc_url($sealHref) . '">'
        . '<img referrerpolicy="origin" src="' . esc_url($sealImg) . '" alt="نماد اعتماد الکترونیکی گیفت باکس" code="YOUR-ENAMAD-CODE" loading="lazy" onerror="this.onerror=null;this.src=\'' . esc_url($sealFallback) . '\'">'
        . '<span><b>نماد اعتماد الکترونیکی</b><i>گیفت باکس — شناسه ۰۰۰۰۰۰۰</i></span></a>'
        . '</div>'
        . '<div class="sk-foot-cols">'
        . '<div class="sk-foot-col"><h4>دسته‌بندی محصولات</h4><ul>' . $catLinks . '</ul></div>'
        . '<div class="sk-foot-col"><h4>خدمات مشتریان</h4><ul>'
        . '<li><a href="' . esc_url(home_url('/blog/')) . '">وبلاگ گیفت باکس</a></li>'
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
        . '<li><a href="' . esc_url(home_url('/cart/')) . '">سبد خرید</a></li>'
        . '</ul></div>'
        . '<div class="sk-foot-col"><h4>ارتباط با ما</h4><ul>'
        . '<li><a href="mailto:support@example.com">support@example.com</a></li>'
        . '<li><a href="tel:09030731681">۰۹۰۳۰۷۳۱۶۸۱</a></li>'
        . '<li>ساعات پاسخ‌گویی: ۹ تا ۱۷ (اداری)</li>'
        . '<li>تحویل سفارش: ۳ ساعت تا ۲ روز کاری</li>'
        . '</ul></div>'
        . '</div></div>'
        . '<div class="sk-foot-bottom">'
        . '<span>&copy; ' . esc_html(date_i18n('Y')) . ' گیفت باکس</span>'
        . '<span class="sk-foot-trust">پرداخت امن · گارانتی تعویض · پشتیبانی اداری</span>'
        . '<a class="sk-credit" href="https://bathmanai.ir" target="_blank" rel="nofollow noopener">طراحی وب</a>'
        . '</div></div></footer>';
}, 5);
