<?php
/**
 * StoreKit — کیف پول در سبد خرید و تسویه‌حساب.
 *
 * @package StoreKit
 */

if (!defined('ABSPATH')) { exit; }

/* 1) گیت‌وی کیف پول: وقتی کاربر وارد شده و موجودی دارد، همیشه نمایش داده شود */
add_filter('woo_wallet_payment_is_available', function ($v) {
    if (!is_user_logged_in() || !function_exists('woo_wallet')) { return $v; }
    if (function_exists('is_wallet_account_locked') && is_wallet_account_locked()) { return false; }
    if (!woo_wallet()->wallet->accepts_currency(get_woocommerce_currency())) { return $v; }
    $balance = (float) woo_wallet()->wallet->get_wallet_balance(get_current_user_id(), 'edit');
    if ($balance <= 0) { return $v; }
    $gateways = WC()->payment_gateways()->payment_gateways();
    if (!isset($gateways['wallet']) || 'yes' !== $gateways['wallet']->enabled) { return $v; }
    return true;
}, 99);

/* 2) عنوان و توضیح گیت‌وی: موجودی و کسری مبلغ */
add_filter('woocommerce_gateway_title', function ($title, $id) {
    if ('wallet' !== $id || !is_user_logged_in() || !function_exists('woo_wallet')) { return $title; }
    if (!function_exists('is_checkout') || (!is_checkout() && !is_cart())) { return $title; }
    $bal = (float) woo_wallet()->wallet->get_wallet_balance(get_current_user_id(), 'edit');
    return $title . ' — موجودی: ' . wp_strip_all_tags(wc_price($bal));
}, 20, 2);

add_filter('woocommerce_gateway_description', function ($desc, $id) {
    if ('wallet' !== $id || !is_user_logged_in() || !function_exists('woo_wallet')) { return $desc; }
    if (!function_exists('is_checkout') || (!is_checkout() && !is_cart())) { return $desc; }
    $bal   = (float) woo_wallet()->wallet->get_wallet_balance(get_current_user_id(), 'edit');
    $total = (WC()->cart ? (float) WC()->cart->get_total('edit') : 0);
    $topup = home_url('/my-account/my-wallet/add/');
    $html  = '<div style="direction:rtl;text-align:right;font-size:12.5px;line-height:1.9;margin-top:6px">';
    $html .= 'موجودی کیف پول شما: <b>' . wp_strip_all_tags(wc_price($bal)) . '</b>';
    if ($total > 0 && $bal + 0.5 < $total) {
        $html .= '<br />برای پرداخت کامل این سفارش، <b>' . wp_strip_all_tags(wc_price($total - $bal)) . '</b> دیگر باید کیف پول را شارژ کنید.';
        $html .= '<br /><a href="' . esc_url($topup) . '" target="_blank" style="color:#6d5efc;font-weight:700">شارژ کیف پول</a>';
    } else {
        $html .= '<br />این سفارش به‌طور کامل از کیف پول پرداخت می‌شود.';
    }
    $html .= '</div>';
    return $desc . $html;
}, 20, 2);

/* 3) پیام کوتاه موجودی در سبد خرید و صفحه پرداخت */
add_action('woocommerce_before_checkout_form', 'storekit_wallet_notice', 5);
add_action('woocommerce_before_cart', 'storekit_wallet_notice', 5);
function storekit_wallet_notice() {
    if (!is_user_logged_in() || !function_exists('woo_wallet')) { return; }
    $bal   = (float) woo_wallet()->wallet->get_wallet_balance(get_current_user_id(), 'edit');
    $total = (WC()->cart ? (float) WC()->cart->get_total('edit') : 0);
    $topup = home_url('/my-account/my-wallet/add/');
    $enough = ($bal > 0 && $total > 0 && $bal + 0.5 >= $total);
    $color  = $enough ? '#22c55e' : '#f59e0b';
    echo '<div class="sk-wallet-note" style="direction:rtl;text-align:right;background:#101b2f;border:1px solid #22304b;border-right:4px solid ' . esc_attr($color) . ';border-radius:14px;padding:13px 16px;margin:0 0 18px;color:#c3d2e6;font-size:13px;line-height:1.9">';
    echo '<b style="color:#f1f5ff">کیف پول ' . esc_html(storekit_brand()) . ':</b> ';
    if ($bal > 0) {
        echo 'موجودی شما <b style="color:#fff">' . wp_strip_all_tags(wc_price($bal)) . '</b> است. ';
        echo $enough
            ? 'می‌توانید کل این سفارش را از کیف پول پرداخت کنید.'
            : 'با این موجودی می‌توانید بخشی از سفارش را بپردازید؛ برای پرداخت کامل، کیف پول را شارژ کنید.';
    } else {
        echo 'موجودی فعلی صفر است. با شارژ کیف پول می‌توانید سفارش‌ها را سریع‌تر و بدون درگاه بانکی بپردازید.';
    }
    echo ' <a href="' . esc_url($topup) . '" style="color:#a9b8ff;font-weight:700;text-decoration:none">شارژ کیف پول ←</a>';
    echo '</div>';
}

/* 3b) سبد خرید بلوکی: نمایش پیام موجودی */
add_filter('render_block', function ($content, $block) {
    if (is_admin() || !is_array($block) || empty($block['blockName'])) { return $content; }
    if ('woocommerce/cart' !== $block['blockName']) { return $content; }
    if (!is_user_logged_in() || !function_exists('woo_wallet')) { return $content; }
    ob_start();
    storekit_wallet_notice();
    $note = ob_get_clean();
    return $note . $content;
}, 10, 2);

/* 4) ترجمهٔ فارسی پیام‌های کیف پول */
add_filter('gettext', function ($t, $text, $domain) {
    if ('woo-wallet' !== $domain) { return $t; }
    $map = array(
        'Payment error: ' => 'خطا در پرداخت: ',
        'Your wallet balance is low. Please add %s to proceed with this transaction.' => 'موجودی کیف پول شما کافی نیست؛ %s دیگر شارژ کنید و دوباره تلاش کنید.',
        'Wallet payment is not available in this currency. Please choose another currency or payment method.' => 'پرداخت با کیف پول برای این واحد پول فعال نیست؛ روش پرداخت دیگری انتخاب کنید.',
        'Invalid order.' => 'سفارش معتبر نیست.',
        'Wallet Topup' => 'شارژ کیف پول',
        'Current Balance:' => 'موجودی:',
    );
    return isset($map[$text]) ? $map[$text] : $t;
}, 20, 3);

/* 4b) نمایش «شارژ کیف پول» به‌جای نام انگلیسی سفارش‌های شارژ کیف پول */
add_filter('woocommerce_order_item_get_name', function ($name) {
    return 'Wallet Topup' === trim((string) $name) ? 'شارژ کیف پول' : $name;
}, 20, 1);
add_filter('woocommerce_order_item_name', function ($name) {
    return 'Wallet Topup' === trim((string) $name) ? 'شارژ کیف پول' : $name;
}, 20, 1);
add_filter('woocommerce_cart_item_name', function ($name) {
    return 'Wallet Topup' === trim(wp_strip_all_tags((string) $name)) ? 'شارژ کیف پول' : $name;
}, 20, 1);

/* 5) حذف تب و مسیر «انتقال کیف پول» (درخواست مالک — کیف پول فقط شارژ و ریزحساب) */
add_filter('woo_wallet_nav_menu_items', function ($items) {
    if (is_array($items)) {
        unset($items['transfer']);
    }
    return $items;
}, 20);
add_filter('woo_wallet_is_enable_transfer', '__return_false');
add_action('template_redirect', function () {
    $p = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
    if ('' !== $p && (false !== strpos($p, '/my-wallet/transfer') || false !== strpos($p, 'wallet_action=transfer'))) {
        wp_safe_redirect(home_url('/my-account/my-wallet/'), 302);
        exit;
    }
}, 30);
