<?php
/**
 * StoreKit — تیکت پشتیبانی داخل حساب کاربری (endpoint «tickets»).
 *
 * @package StoreKit
 */

if (!defined('ABSPATH')) { exit; }

/**
 * ثبت نوع محتوا و endpoint تیکت‌ها (در فعال‌سازی هم صدا زده می‌شود).
 */
function storekit_register_ticket_post_type() {
    register_post_type('storekit_ticket', array(
        'label' => 'تیکت‌ها',
        'labels' => array('name' => 'تیکت‌ها', 'singular_name' => 'تیکت'),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-format-chat',
        'supports' => array('title', 'editor', 'comments'),
    ));
    add_rewrite_endpoint('tickets', EP_ROOT | EP_PAGES);
}

add_action('init', 'storekit_register_ticket_post_type', 5);

add_filter('woocommerce_get_query_vars', function ($vars) {
    $vars['tickets'] = 'tickets';
    return $vars;
});

add_filter('woocommerce_account_menu_items', function ($items) {
    $new = array();
    foreach ($items as $k => $v) {
        $new[$k] = $v;
        if ($k === 'orders') { $new['tickets'] = 'تیکت‌های پشتیبانی'; }
    }
    if (!isset($new['tickets'])) { $new['tickets'] = 'تیکت‌های پشتیبانی'; }
    return $new;
}, 40);

add_action('template_redirect', function () {
    if (empty($_POST['storekit_ticket_action']) || !is_user_logged_in()) { return; }
    if (empty($_POST['_storekit_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_storekit_nonce'])), 'storekit_ticket')) { return; }

    $uid = get_current_user_id();
    $act = sanitize_key($_POST['storekit_ticket_action']);
    $back = wc_get_endpoint_url('tickets', '', wc_get_page_permalink('myaccount'));

    if ($act === 'new') {
        $subject = sanitize_text_field(wp_unslash(isset($_POST['subject']) ? $_POST['subject'] : ''));
        $msg = wp_kses_post(wp_unslash(isset($_POST['message']) ? $_POST['message'] : ''));
        if ($subject !== '' && $msg !== '') {
            $id = wp_insert_post(array(
                'post_type' => 'storekit_ticket',
                'post_status' => 'publish',
                'post_title' => $subject,
                'post_content' => $msg,
                'post_author' => $uid,
            ));
            if ($id && !is_wp_error($id)) {
                update_post_meta($id, '_storekit_status', 'open');
                $user = wp_get_current_user();
                wp_mail(
                    get_option('admin_email'),
                    'تیکت جدید: ' . $subject,
                    'کاربر: ' . $user->display_name . ' (' . $user->user_email . ')' . "\n\n"
                        . wp_strip_all_tags($msg) . "\n\n" . admin_url('post.php?post=' . $id . '&action=edit')
                );
            }
        }
    } elseif ($act === 'reply' && !empty($_POST['ticket_id'])) {
        $tid = (int) $_POST['ticket_id'];
        $t = get_post($tid);
        $msg = wp_kses_post(wp_unslash(isset($_POST['message']) ? $_POST['message'] : ''));
        if ($t && $t->post_type === 'storekit_ticket' && (int) $t->post_author === $uid && $msg !== '') {
            $user = wp_get_current_user();
            wp_insert_comment(array(
                'comment_post_ID' => $tid,
                'comment_content' => $msg,
                'user_id' => $uid,
                'comment_author' => $user->display_name,
                'comment_author_email' => $user->user_email,
                'comment_approved' => 1,
            ));
            update_post_meta($tid, '_storekit_status', 'open');
            wp_mail(get_option('admin_email'), 'پاسخ جدید تیکت: ' . $t->post_title, wp_strip_all_tags($msg));
        }
    }

    wp_safe_redirect($back);
    exit;
}, 6);

/* ---------- render ---------- */
add_action('woocommerce_account_tickets_endpoint', function () {
    if (!is_user_logged_in()) {
        echo '<p class="sk-tk-empty">برای ثبت تیکت ابتدا وارد حساب کاربری شوید.</p>';
        return;
    }
    $uid = get_current_user_id();
    $nonce = wp_create_nonce('storekit_ticket');
    $tickets = get_posts(array(
        'post_type' => 'storekit_ticket',
        'author' => $uid,
        'numberposts' => 30,
        'post_status' => 'publish',
    ));

    echo '<h2 class="sk-tk-title">تیکت‌های پشتیبانی</h2>';
    echo '<p class="sk-tk-hint">پاسخ تیم پشتیبانی در همین صفحه ثبت می‌شود و به ایمیل شما هم اطلاع داده می‌شود. ساعات پاسخ‌گویی: ۹ تا ۱۷ (اداری).</p>';

    echo '<details class="sk-tk-new"><summary>ثبت تیکت جدید</summary><form method="post">'
        . '<input type="hidden" name="storekit_ticket_action" value="new">'
        . '<input type="hidden" name="_storekit_nonce" value="' . esc_attr($nonce) . '">'
        . '<label>موضوع<input type="text" name="subject" maxlength="120" required></label>'
        . '<label>پیام<textarea name="message" rows="4" required></textarea></label>'
        . '<button type="submit" class="sk-btn">ارسال تیکت</button>'
        . '</form></details>';

    if (!$tickets) {
        echo '<p class="sk-tk-empty">هنوز تیکتی ثبت نکرده‌اید.</p>';
        return;
    }

    foreach ($tickets as $t) {
        $status = get_post_meta($t->ID, '_storekit_status', true);
        if (!$status) { $status = 'open'; }
        $labels = array('open' => 'باز', 'answered' => 'پاسخ داده شد', 'closed' => 'بسته');
        $label = isset($labels[$status]) ? $labels[$status] : 'باز';

        echo '<div class="sk-tk">'
            . '<div class="sk-tk-head"><b>' . esc_html($t->post_title) . '</b>'
            . '<span class="sk-tk-st sk-st-' . esc_attr($status) . '">' . esc_html($label) . '</span>'
            . '<span class="sk-tk-date">' . esc_html(get_the_date('Y/m/d H:i', $t)) . '</span></div>'
            . '<div class="sk-tk-msg">' . wpautop(wp_kses_post($t->post_content)) . '</div>';

        $comments = get_comments(array('post_id' => $t->ID, 'status' => 'approve', 'order' => 'ASC'));
        foreach ($comments as $c) {
            $mine = ((int) $c->user_id === $uid);
            echo '<div class="sk-tk-reply' . ($mine ? ' me' : ' staff') . '">'
                . '<span>' . esc_html($mine ? 'شما' : 'پشتیبانی') . ' · ' . esc_html(get_comment_date('Y/m/d H:i', $c)) . '</span>'
                . '<div>' . wpautop(wp_kses_post($c->comment_content)) . '</div></div>';
        }

        echo '<form method="post" class="sk-tk-form">'
            . '<input type="hidden" name="storekit_ticket_action" value="reply">'
            . '<input type="hidden" name="_storekit_nonce" value="' . esc_attr($nonce) . '">'
            . '<input type="hidden" name="ticket_id" value="' . (int) $t->ID . '">'
            . '<textarea name="message" rows="2" placeholder="پاسخ خود را بنویسید…" required></textarea>'
            . '<button type="submit" class="sk-btn">ارسال پاسخ</button></form>'
            . '</div>';
    }
});

