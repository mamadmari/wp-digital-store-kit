<?php
/**
 * StoreKit — شخصی‌سازی فروشگاه: چک‌اوت سه‌فیلدی، حساب کاربری بدون آدرس، آیکون‌های هدر.
 *
 * @package StoreKit
 */

if (!defined('ABSPATH')) { exit; }

/* ---------- 1) checkout fields: email + name + phone only ---------- */
add_filter('woocommerce_default_address_fields', function ($fields) {
    unset($fields['company'], $fields['address_1'], $fields['address_2'], $fields['city'], $fields['state'], $fields['postcode'], $fields['country']);
    return $fields;
}, 30);

add_filter('woocommerce_checkout_fields', function ($fields) {
    unset($fields['shipping'], $fields['order']['order_comments']);
    if (isset($fields['billing'])) {
        foreach (array('billing_company', 'billing_country', 'billing_address_1', 'billing_address_2', 'billing_city', 'billing_state', 'billing_postcode') as $k) {
            unset($fields['billing'][$k]);
        }
        if (isset($fields['billing']['billing_first_name'])) { $fields['billing']['billing_first_name']['label'] = 'نام'; $fields['billing']['billing_first_name']['required'] = true; }
        if (isset($fields['billing']['billing_last_name'])) { $fields['billing']['billing_last_name']['label'] = 'نام خانوادگی'; }
        if (isset($fields['billing']['billing_email'])) { $fields['billing']['billing_email']['label'] = 'ایمیل (برای ارسال سفارش و اطلاعات اکانت)'; $fields['billing']['billing_email']['required'] = true; }
        if (isset($fields['billing']['billing_phone'])) { $fields['billing']['billing_phone']['label'] = 'شماره تماس'; $fields['billing']['billing_phone']['required'] = true; }
    }
    return $fields;
}, 30);

add_filter('woocommerce_billing_fields', function ($fields) {
    foreach (array('billing_company', 'billing_country', 'billing_address_1', 'billing_address_2', 'billing_city', 'billing_state', 'billing_postcode') as $k) {
        unset($fields[$k]);
    }
    return $fields;
}, 30);

/* no shipping for digital goods */
add_filter('woocommerce_cart_needs_shipping', '__return_false');

/* ---------- 2) my-account menu cleanup ---------- */
add_filter('woocommerce_account_menu_items', function ($items) {
    unset($items['edit-address'], $items['downloads'], $items['payment-methods']);
    if (!isset($items['wallet']) && function_exists('woo_wallet')) { /* plugin adds its own */ }
    return $items;
}, 30);

add_action('template_redirect', function () {
    if (function_exists('is_account_page') && is_account_page() && function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('edit-address')) {
        wp_safe_redirect(wc_get_page_permalink('myaccount'));
        exit;
    }
    $p = isset($_SERVER['REQUEST_URI']) ? rtrim(strtok($_SERVER['REQUEST_URI'], '?'), '/') : '';
    $home_path = (string) wp_parse_url(home_url('/'), PHP_URL_PATH);
    $home_path = rtrim($home_path, '/');
    $rel = ($home_path !== '' && strpos($p, $home_path) === 0) ? substr($p, strlen($home_path)) : $p;
    // فقط وقتی صفحه‌ای با نامک wallet وجود ندارد؛ وگرنه خود برگه باز می‌شود.
    if (rtrim($rel, '/') === '/wallet' && !get_page_by_path('wallet')) {
        wp_safe_redirect(home_url('/my-account/my-wallet/'), 301);
        exit;
    }
}, 5);

/* ---------- 4) header action icons (cart + account) ---------- */
add_action('wp_footer', function () {
    if (is_admin() || !function_exists('wc_get_cart_url')) { return; }

    $count  = (function_exists('WC') && WC()->cart) ? (int) WC()->cart->get_cart_contents_count() : 0;
    $cart   = esc_url(wc_get_cart_url());
    $acc    = esc_url(wc_get_page_permalink('myaccount'));
    $svCart = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.6 8.4a2 2 0 0 1-2 1.6H9.2a2 2 0 0 1-2-1.6L5.2 3.8A1.6 1.6 0 0 0 3.6 2.5H2"/><circle cx="9.5" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/></svg>';
    $svUser = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.6"/><path d="M4.8 20.2c.6-3.6 3.6-5.6 7.2-5.6s6.6 2 7.2 5.6"/></svg>';

    $html = '<div class="sk-hdr-actions">'
        . '<a class="sk-act sk-act-cart" href="' . $cart . '" aria-label="سبد خرید">' . $svCart
        . '<span class="sk-act-t">سبد خرید</span>' . ($count ? '<i class="sk-badge">' . $count . '</i>' : '') . '</a>'
        . '<a class="sk-act sk-act-acc" href="' . $acc . '" aria-label="حساب کاربری">' . $svUser
        . '<span class="sk-act-t">حساب کاربری</span></a>'
        . '</div>';

    echo '<script>(function(){var html=' . wp_json_encode($html) . ';'
        . 'function inject(){var boxes=document.querySelectorAll("#header [data-row=\\"middle\\"] .ct-container, #header [data-device=\\"mobile\\"] .ct-container");'
        . 'for(var i=0;i<boxes.length;i++){var c=boxes[i];if(!c||c.querySelector(".sk-hdr-actions")){continue;}var w=document.createElement("div");w.innerHTML=html;c.appendChild(w.firstChild);}}'
        . 'if(document.readyState!=="loading"){inject();}else{document.addEventListener("DOMContentLoaded",inject);}'
        . '})();</script>';
}, 20);

/* ---------- 5) persian labels for my-account tabs ---------- */
add_filter('woocommerce_account_menu_items', function ($items) {
    $labels = array(
        'dashboard' => 'داشبورد',
        'orders' => 'سفارش‌ها',
        'edit-account' => 'جزئیات حساب',
        'customer-logout' => 'خروج',
        'woo-wallet' => 'کیف پول',
        'my-wallet' => 'کیف پول',
        'tickets' => 'تیکت‌های پشتیبانی',
    );
    foreach ($labels as $k => $v) {
        if (isset($items[$k])) { $items[$k] = $v; }
    }
    return $items;
}, 99);

/* ---------- 6) hide postal address everywhere (digital store) ---------- */
add_filter('woocommerce_order_get_formatted_billing_address', function ($address, $raw, $order) {
    if (!$order) { return $address; }
    $name = trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name());
    $parts = array_filter(array($name, $order->get_billing_email(), $order->get_billing_phone()));
    return implode(' — ', $parts);
}, 10, 3);

add_filter('woocommerce_order_get_formatted_shipping_address', function ($address, $raw, $order) {
    return '';
}, 10, 3);

add_filter('woocommerce_email_customer_details_fields', function ($fields) {
    foreach (array('billing_address', 'shipping_address') as $k) {
        if (isset($fields[$k])) { unset($fields[$k]); }
    }
    return $fields;
}, 20);



add_action('init', function () {
    foreach (array(
        'woocommerce_customer_new_account_settings',
        'woocommerce_customer_reset_password_settings',
        'woocommerce_customer_processing_order_settings',
        'woocommerce_customer_completed_order_settings',
        'woocommerce_customer_on_hold_order_settings',
        'woocommerce_customer_refunded_order_settings',
        'woocommerce_customer_invoice_settings',
        'woocommerce_customer_note_settings',
    ) as $opt) {
        $v = get_option($opt);
        if (is_array($v) && isset($v['enabled']) && $v['enabled'] !== 'yes') { $v['enabled'] = 'yes'; update_option($opt, $v); }
    }
}, 20);
