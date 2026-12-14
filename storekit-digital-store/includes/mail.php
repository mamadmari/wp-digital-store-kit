<?php
/**
 * StoreKit — قالب و لحن ایمیل‌های سایت (بازیابی رمز + ووکامرس).
 *
 * @package StoreKit
 */

if (!defined('ABSPATH')) { exit; }

/**
 * قالب مشترک ایمیل‌ها (راست‌چین، تیره، برند از تنظیمات).
 *
 * @param string $title     عنوان.
 * @param string $body_html بدنهٔ HTML.
 * @param array  $opts      cta_text / cta_url / note.
 * @return string
 */
function storekit_mail_wrap($title, $body_html, $opts = array()) {
    $site    = storekit_brand();
    $url     = home_url('/');
    $support = storekit_support_email();
    $accent  = (string) storekit_opt('mail_accent', '#6d5efc');
    $logo    = (string) storekit_opt('mail_logo_url', '');
    $tagline = (string) storekit_opt('tagline', '');
    $cta     = isset($opts['cta_text']) ? $opts['cta_text'] : '';
    $ctaUrl  = isset($opts['cta_url']) ? $opts['cta_url'] : '';
    $note    = isset($opts['note']) ? $opts['note'] : '';

    $btn = '';
    if ($cta !== '' && $ctaUrl !== '') {
        $btn = '<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:26px auto 6px"><tr><td align="center" bgcolor="' . esc_attr($accent) . '" style="border-radius:12px">'
            . '<a href="' . esc_url($ctaUrl) . '" target="_blank" style="display:inline-block;padding:14px 28px;font-family:Tahoma,Arial,sans-serif;font-size:15px;font-weight:bold;color:#ffffff;text-decoration:none;border-radius:12px">' . esc_html($cta) . '</a>'
            . '</td></tr></table>';
    }

    $logoHtml = '';
    if ($logo !== '') {
        $logoHtml = '<img src="' . esc_url($logo) . '" width="48" height="48" alt="' . esc_attr($site) . '" style="display:block;margin:0 0 10px;border:0;border-radius:12px">';
    }

    return '<!DOCTYPE html><html dir="rtl" lang="fa"><head><meta charset="utf-8" />'
        . '<meta name="viewport" content="width=device-width,initial-scale=1" />'
        . '<title>' . esc_html($title) . '</title></head>'
        . '<body dir="rtl" style="margin:0;padding:0;background:#0b1220;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#0b1220;padding:26px 12px;">'
        . '<tr><td align="center">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:600px;background:#101b2f;border:1px solid #22304b;border-radius:18px;overflow:hidden;direction:rtl;">'
        . '<tr><td style="background:' . esc_attr($accent) . ';padding:20px 24px;text-align:right;">'
        . $logoHtml
        . '<div style="font-family:Tahoma,Arial,sans-serif;font-size:20px;font-weight:bold;color:#ffffff;">' . esc_html($site) . '</div>'
        . ($tagline !== '' ? '<div style="font-family:Tahoma,Arial,sans-serif;font-size:12px;color:#e9e6ff;margin-top:4px;">' . esc_html($tagline) . '</div>' : '')
        . '</td></tr>'
        . '<tr><td style="padding:26px 24px 8px;text-align:right;">'
        . '<h1 style="margin:0 0 14px;font-family:Tahoma,Arial,sans-serif;font-size:19px;line-height:1.7;color:#f1f5ff;font-weight:bold;">' . esc_html($title) . '</h1>'
        . '<div style="font-family:Tahoma,Arial,sans-serif;font-size:14px;line-height:2;color:#c3d2e6;">' . $body_html . '</div>'
        . $btn
        . ($note !== '' ? '<p style="margin:18px 0 0;font-family:Tahoma,Arial,sans-serif;font-size:12px;line-height:1.9;color:#8ea1bd;">' . $note . '</p>' : '')
        . '</td></tr>'
        . '<tr><td style="padding:20px 24px 24px;text-align:right;border-top:1px solid #1b2743;margin-top:20px;">'
        . '<p style="margin:0 0 6px;font-family:Tahoma,Arial,sans-serif;font-size:12px;color:#8ea1bd;line-height:1.9;">'
        . 'پشتیبانی: <a href="mailto:' . esc_attr($support) . '" style="color:#a9b8ff;text-decoration:none">' . esc_html($support) . '</a>'
        . ' &nbsp;|&nbsp; <a href="' . esc_url($url) . '" style="color:#a9b8ff;text-decoration:none">' . esc_html(wp_parse_url($url, PHP_URL_HOST)) . '</a>'
        . '</p>'
        . '<p style="margin:0;font-family:Tahoma,Arial,sans-serif;font-size:11.5px;color:#64748b;line-height:1.9;">این ایمیل به صورت خودکار ارسال شده است؛ لطفاً به آن پاسخ ندهید.</p>'
        . '</td></tr></table></td></tr></table></body></html>';
}

/* ---------- ایمیل بازیابی رمز (وردپرس) ---------- */
add_filter('retrieve_password_title', function () { return 'بازیابی رمز عبور — ' . storekit_brand(); }, 99);


add_filter('retrieve_password_message', function ($message, $key, $user_login, $user_data) {
    $reset = network_site_url('wp-login.php?action=rp&key=' . $key . '&login=' . rawurlencode($user_login), 'login');
    $name = '';
    if ($user_data && isset($user_data->first_name) && $user_data->first_name !== '') {
        $name = $user_data->first_name;
    } elseif ($user_data && isset($user_data->display_name)) {
        $name = $user_data->display_name;
    }
    $body = '<p style="margin:0 0 14px">سلام' . ($name ? ' ' . esc_html($name) . ' عزیز' : '') . ' 👋</p>'
        . '<p style="margin:0 0 14px">درخواست بازیابی رمز عبور برای حساب شما ثبت شد. با زدن دکمهٔ زیر می‌توانید رمز تازه بسازید.</p>'
        . '<p style="margin:0 0 14px"><b style="color:#f1f5ff">نکته:</b> این لینک تا ۲۴ ساعت معتبر است و فقط یک‌بار استفاده می‌شود.</p>'
        . '<p style="margin:0;font-size:13px;color:#8ea1bd">اگر این درخواست از سمت شما نبوده، نگران نباشید؛ همین ایمیل را نادیده بگیرید و رمز فعلی شما تغییر نمی‌کند.</p>';
    $note = 'لینک جایگزین (اگر دکمه باز نشد):<br /><span style="word-break:break-all;direction:ltr;display:inline-block;color:#a9b8ff">' . esc_html($reset) . '</span>';
    return storekit_mail_wrap('بازیابی رمز عبور', $body, array('cta_text' => 'ساخت رمز عبور جدید', 'cta_url' => $reset, 'note' => $note));
}, 99, 4);

/* اطمینان از اینکه ایمیل‌های خودمان HTML ارسال شوند */
add_filter('wp_mail_content_type', function ($type) {
    $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 12);
    foreach ($trace as $t) {
        if (isset($t['function']) && in_array($t['function'], array('retrieve_password', 'storekit_send_otp'), true)) { return 'text/html'; }
        if (isset($t['function']) && in_array($t['function'], array('wp_new_user_notification', 'wp_new_user_notification_email'), true)) { return 'text/html'; }
    }
    return $type;
});

/* ---------- ایمیل‌های ووکامرس: لحن و رنگ‌ها ---------- */
add_filter('woocommerce_email_from_name', function () { return storekit_brand(); }, 99);
add_filter('woocommerce_email_footer_text', function () {
    return '<span style="direction:rtl;display:block;text-align:center;line-height:2">'
        . esc_html(storekit_brand() . ' — ' . storekit_opt('tagline', '')) . '<br />'
        . 'سؤالی داشتید؟ به <a href="mailto:' . esc_attr(storekit_support_email()) . '" style="color:' . esc_attr(storekit_opt('mail_accent', '#6d5efc')) . ';text-decoration:none">' . esc_html(storekit_support_email()) . '</a> ایمیل بزنید یا از بخش «تیکت‌های پشتیبانی» حساب کاربری پیام بگذارید.<br />'
        . '<a href="' . esc_url(home_url('/')) . '" style="color:' . esc_attr(storekit_opt('mail_accent', '#6d5efc')) . ';text-decoration:none">' . esc_html(wp_parse_url(home_url('/'), PHP_URL_HOST)) . '</a>'
        . '</span>';
}, 99);

add_filter('woocommerce_email_styles', function ($css) {
    $accent = (string) storekit_opt('mail_accent', '#6d5efc');
    $extra  = '
    body, #wrapper, #template_container { direction:rtl !important; }
    #template_header, #template_header h1, #header_wrapper { direction:rtl !important; text-align:right !important; }
    #body_content, #body_content table td, #body_content_inner, td, th, p, h1, h2, h3, li { direction:rtl !important; text-align:right !important; }
    address { direction:rtl !important; text-align:right !important; }
    a { color:' . esc_attr($accent) . ' !important; }
    #template_header { background:#101b2f !important; border-bottom:3px solid ' . esc_attr($accent) . ' !important; }
    #template_header h1 { color:#ffffff !important; font-family:Tahoma,Arial,sans-serif !important; }
    #body_content { background:#ffffff !important; }
    h1, h2, h3 { font-family:Tahoma,Arial,sans-serif !important; color:#101b2f !important; }
    .td, td, th { font-family:Tahoma,Arial,sans-serif !important; }
    #template_footer td, #footer_wrapper { direction:rtl !important; text-align:center !important; }
    ';
    return $css . $extra;
}, 99);

/* عنوان و موضوع ایمیل‌ها: کوتاه، محترمانه، بدون لحن رباتیک */
add_filter('woocommerce_email_subject_customer_reset_password', function () { return 'بازیابی رمز عبور حساب شما — ' . storekit_brand(); }, 99);
add_filter('woocommerce_email_heading_customer_reset_password', function () { return 'بازیابی رمز عبور'; }, 99);
add_filter('woocommerce_email_subject_customer_new_account', function () { return 'حساب شما در ' . storekit_brand() . ' ساخته شد 🎉'; }, 99);
add_filter('woocommerce_email_heading_customer_new_account', function () { return 'به ' . storekit_brand() . ' خوش آمدید'; }, 99);
add_filter('woocommerce_email_subject_customer_processing_order', function () {
    return 'سفارش شما ثبت شد — ' . storekit_brand();
}, 99, 2);
add_filter('woocommerce_email_heading_customer_processing_order', function () { return 'سفارش شما ثبت شد ✅'; }, 99);
add_filter('woocommerce_email_subject_customer_completed_order', function () { return 'سفارش شما آماده است — ' . storekit_brand(); }, 99);
add_filter('woocommerce_email_heading_customer_completed_order', function () { return 'سفارش شما تکمیل شد 🎁'; }, 99);
add_filter('woocommerce_email_subject_customer_invoice', function () { return 'فاکتور سفارش شما — ' . storekit_brand(); }, 99);
add_filter('woocommerce_email_subject_customer_on_hold_order', function () { return 'سفارش شما در انتظار پرداخت است — ' . storekit_brand(); }, 99);
add_filter('woocommerce_email_subject_customer_refunded_order', function () { return 'بازگشت وجه سفارش شما — ' . storekit_brand(); }, 99);
add_filter('woocommerce_email_subject_customer_note', function () { return 'پیام تازه دربارهٔ سفارش شما — ' . storekit_brand(); }, 99);
add_filter('woocommerce_email_subject_new_order', function () { return 'سفارش تازه در ' . storekit_brand(); }, 99);
add_filter('woocommerce_email_subject_cancelled_order', function () { return 'سفارش لغو شد — ' . storekit_brand(); }, 99);
add_filter('woocommerce_email_subject_failed_order', function () { return 'سفارش ناموفق بود — ' . storekit_brand(); }, 99);
