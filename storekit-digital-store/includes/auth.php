<?php
/**
 * StoreKit — ثبت‌نام/ورود اختصاصی با کد تأیید ایمیل + چک‌اوت بدون آدرس.
 *
 * @package StoreKit
 */

if (!defined('ABSPATH')) { exit; }

function storekit_auth_trace($what, $email = '') {
    $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
    error_log('[storekit-auth] ' . $what . ' | ' . $email . ' | ' . $ip);
}

function storekit_auth_msg() {
    $codes = array(
        'login_ok'   => 'خوش آمدید! وارد حساب کاربری شدید.',
        'reset_sent' => 'اگر این ایمیل در سایت ثبت شده باشد، لینک بازیابی رمز برایتان ارسال شد. صندوق ورودی و پوشه اسپم را ببینید.',
        'logged_out' => 'از حساب کاربری خارج شدید.',
    );
    $errors = array(
        'missing'        => 'لطفاً همه فیلدهای لازم را پر کنید.',
        'badlogin'       => 'ایمیل یا رمز عبور درست نیست.',
        'email_exists'   => 'این ایمیل قبلاً ثبت شده است. وارد شوید یا رمز را بازیابی کنید.',
        'signup_failed'  => 'ثبت‌نام انجام نشد؛ لطفاً دوباره تلاش کنید. اگر مشکل ادامه داشت با پشتیبانی تماس بگیرید.',
        'bad_email'      => 'ایمیل واردشده معتبر نیست.',
        'bad_phone'      => 'شماره تماس باید با ۰۹ شروع شود و ۱۱ رقم باشد.',
        'short_pass'     => 'رمز عبور باید حداقل ۸ نویسه باشد.',
        'otp_wrong'      => 'کد تأیید درست نیست یا منقضی شده است. دوباره کد بگیرید.',
        'otp_missing'    => 'ابتدا کد تأیید ایمیل را دریافت و وارد کنید.',
        'otp_expired'    => 'کد تأیید منقضی شده است؛ دوباره درخواست کد کنید.',
        'rate'           => 'کمی صبر کنید؛ تا یک دقیقه دیگر می‌توانید کد تازه بگیرید.',
        'notfound'       => 'کاربری با این ایمیل پیدا نشد.',
        'mail_fail'      => 'ارسال ایمیل ناموفق بود؛ لطفاً بعداً دوباره تلاش کنید.',
        'nonce'          => 'نشست شما منقضی شده است؛ صفحه را دوباره بارگذاری کنید.',
        'login_required' => 'برای خرید باید ابتدا وارد شوید یا ثبت‌نام کنید.',
    );
    $m = isset($_GET['storekit_msg']) ? sanitize_key($_GET['storekit_msg']) : '';
    $e = isset($_GET['storekit_err']) ? sanitize_key($_GET['storekit_err']) : '';
    if (!$m && !empty($_GET['reset-link-sent'])) { $m = 'reset_sent'; }
    $out = '';
    if ($m && isset($codes[$m])) { $out .= '<div class="sk-auth-note sk-ok">' . esc_html($codes[$m]) . '</div>'; }
    if ($e && isset($errors[$e])) { $out .= '<div class="sk-auth-note sk-bad">' . esc_html($errors[$e]) . '</div>'; }
    return $out;
}

function storekit_redirect_with($args) {
    $url = remove_query_arg(array('storekit_err', 'storekit_msg', 'reset-link-sent', 'action'));
    $url = add_query_arg($args, $url);
    wp_safe_redirect($url);
    exit;
}

/* ---------- 2) پردازش فرم‌ها ---------- */
add_action('template_redirect', 'storekit_handle_auth_posts');
function storekit_handle_auth_posts() {
    if (empty($_POST['storekit_auth'])) { return; }
    $act = sanitize_key($_POST['storekit_auth']);
    if (empty($_POST['storekit_nonce']) || !wp_verify_nonce($_POST['storekit_nonce'], 'storekit_auth')) {
        storekit_redirect_with(array('storekit_err' => 'nonce'));
    }

    if ($act === 'login') {
        $login = sanitize_text_field(isset($_POST['storekit_login']) ? wp_unslash($_POST['storekit_login']) : '');
        $pass  = isset($_POST['storekit_pass']) ? (string) $_POST['storekit_pass'] : '';
        if ($login === '' || $pass === '') { storekit_redirect_with(array('storekit_err' => 'missing')); }
        $user = wp_signon(array('user_login' => $login, 'user_password' => $pass, 'remember' => true), is_ssl());
        if (is_wp_error($user)) {
            $byEmail = get_user_by('email', $login);
            if ($byEmail) {
                $user = wp_signon(array('user_login' => $byEmail->user_login, 'user_password' => $pass, 'remember' => true), is_ssl());
            }
        }
        if (is_wp_error($user)) { storekit_redirect_with(array('storekit_err' => 'badlogin')); }
        wp_safe_redirect(wc_get_page_permalink('myaccount'));
        exit;
    }

    if ($act === 'reset') {
        $login = sanitize_text_field(isset($_POST['storekit_login']) ? wp_unslash($_POST['storekit_login']) : '');
        if ($login === '') { storekit_redirect_with(array('storekit_err' => 'missing')); }
        @retrieve_password($login);
        storekit_redirect_with(array('storekit_msg' => 'reset_sent'));
    }

    if ($act === 'register') {
        $first = sanitize_text_field(isset($_POST['storekit_first']) ? wp_unslash($_POST['storekit_first']) : '');
        $last  = sanitize_text_field(isset($_POST['storekit_last']) ? wp_unslash($_POST['storekit_last']) : '');
        $email = strtolower(sanitize_email(isset($_POST['storekit_email']) ? wp_unslash($_POST['storekit_email']) : ''));
        $phone = preg_replace('/[^0-9]/', '', isset($_POST['storekit_phone']) ? $_POST['storekit_phone'] : '');
        $pass  = isset($_POST['storekit_pass']) ? (string) $_POST['storekit_pass'] : '';
        $code  = preg_replace('/[^0-9]/', '', isset($_POST['storekit_code']) ? $_POST['storekit_code'] : '');

        if ($first === '' || $last === '' || $email === '' || $phone === '' || $pass === '') { storekit_redirect_with(array('storekit_err' => 'missing')); }
        if (!is_email($email)) { storekit_redirect_with(array('storekit_err' => 'bad_email')); }
        if (!preg_match('/^09[0-9]{9}$/', $phone)) { storekit_redirect_with(array('storekit_err' => 'bad_phone')); }
        if (strlen($pass) < 8) { storekit_redirect_with(array('storekit_err' => 'short_pass')); }
        storekit_auth_trace('register_check', $email);
        if (email_exists($email)) { storekit_redirect_with(array('storekit_err' => 'email_exists')); }
        if ($code === '') { storekit_redirect_with(array('storekit_err' => 'otp_missing')); }

        $stored = get_transient('storekit_otp_' . md5(strtolower($email)));
        if (!$stored || empty($stored['code'])) { storekit_redirect_with(array('storekit_err' => 'otp_expired')); }
        if (!hash_equals((string) $stored['code'], $code)) { storekit_redirect_with(array('storekit_err' => 'otp_wrong')); }

        storekit_auth_trace('register_submit', $email);
        $user_id = wp_create_user($email, $pass, $email);
        if (is_wp_error($user_id)) {
            $c_code = $user_id->get_error_code();
            storekit_auth_trace('create_failed:' . $c_code, $email);
            if (in_array($c_code, array('existing_user_email', 'existing_user_login'), true) || email_exists($email)) {
                storekit_redirect_with(array('storekit_err' => 'email_exists'));
            }
            storekit_redirect_with(array('storekit_err' => 'signup_failed'));
        }
        $u = new WP_User($user_id);
        $u->set_role('customer');
        wp_update_user(array('ID' => $user_id, 'first_name' => $first, 'last_name' => $last, 'display_name' => trim($first . ' ' . $last)));
        update_user_meta($user_id, 'billing_first_name', $first);
        update_user_meta($user_id, 'billing_last_name', $last);
        update_user_meta($user_id, 'billing_phone', $phone);
        delete_transient('storekit_otp_' . md5(strtolower($email)));

        wp_set_current_user($user_id);
        wp_set_auth_cookie($user_id, true);
        wp_safe_redirect(wc_get_page_permalink('myaccount'));
        exit;
    }
}

/* ---------- 3) ارسال کد یکبارمصرف ---------- */
add_action('wp_ajax_nopriv_storekit_send_otp', 'storekit_send_otp');
add_action('wp_ajax_storekit_send_otp', 'storekit_send_otp');
function storekit_send_otp() {
    $email = strtolower(sanitize_email(isset($_POST['email']) ? wp_unslash($_POST['email']) : ''));
    if (!is_email($email)) { wp_send_json_error(array('msg' => 'ایمیل معتبر نیست.')); }
    if (email_exists($email)) {
        storekit_auth_trace('otp_exists', $email);
        wp_send_json_error(array('msg' => 'این ایمیل قبلاً ثبت شده است؛ از فرم «ورود» در همین صفحه وارد شوید. اگر رمز را فراموش کرده‌اید از لینک «رمز عبور را فراموش کرده‌اید؟» استفاده کنید.', 'code' => 'email_exists'));
    }

    $key  = 'storekit_otp_' . md5(strtolower($email));
    $prev = get_transient($key);
    if ($prev && !empty($prev['at']) && (time() - $prev['at']) < 60) {
        wp_send_json_error(array('msg' => 'کمی صبر کنید؛ ' . (60 - (time() - $prev['at'])) . ' ثانیه دیگر می‌توانید کد تازه بگیرید.'));
    }

    $code = (string) wp_rand(100000, 999999);
    $body_text = "سلام،\n\nکد تأیید ثبت‌نام شما در " . storekit_brand() . ": " . $code . "\n\nاین کد ۱۰ دقیقه اعتبار دارد.\nاگر شما این درخواست را نداده‌اید، این ایمیل را نادیده بگیرید.\n\n" . storekit_brand() . " — " . wp_parse_url(home_url('/'), PHP_URL_HOST);
    if (function_exists('storekit_mail_wrap')) {
        $otp_html = '<p style="margin:0 0 14px">سلام 👋</p>'
            . '<p style="margin:0 0 16px">کد تأیید ثبت‌نام شما در ' . esc_html(storekit_brand()) . ':</p>'
            . '<div style="margin:0 0 18px;text-align:center"><span style="display:inline-block;direction:ltr;font-family:Tahoma,Arial,sans-serif;font-size:30px;font-weight:bold;letter-spacing:8px;color:#ffffff;background:#6d5efc;border-radius:14px;padding:12px 22px;">' . esc_html($code) . '</span></div>'
            . '<p style="margin:0 0 10px">این کد <b style="color:#f1f5ff">۱۰ دقیقه</b> اعتبار دارد و فقط برای ثبت‌نام در همین سایت استفاده می‌شود.</p>'
            . '<p style="margin:0;font-size:13px;color:#8ea1bd">اگر شما این درخواست را نداده‌اید، این ایمیل را نادیده بگیرید.</p>';
        $body = storekit_mail_wrap('کد تأیید ثبت‌نام', $otp_html, array('note' => 'کد را در صفحهٔ عضویت وارد کنید.'));
        $sent = wp_mail($email, 'کد تأیید ثبت‌نام ' . storekit_brand() . ': ' . $code, $body, array('Content-Type: text/html; charset=UTF-8'));
    } else {
        $sent = wp_mail($email, 'کد تأیید ثبت‌نام ' . storekit_brand() . ': ' . $code, $body_text, array('Content-Type: text/plain; charset=UTF-8'));
    }
    if (!$sent) { wp_send_json_error(array('msg' => 'ارسال ایمیل ناموفق بود؛ دوباره تلاش کنید.')); }

    set_transient($key, array('code' => $code, 'at' => time()), 10 * MINUTE_IN_SECONDS);
    storekit_auth_trace('otp_sent', $email);
    wp_send_json_success(array('msg' => 'کد تأیید به ' . $email . ' ارسال شد. پوشه اسپم را هم ببینید.'));
}

/* ---------- 4) فرم ورود / ثبت‌نام ---------- */
function storekit_field($label, $name, $type, $extra = '') {
    return '<p class="sk-field"><label for="' . esc_attr($name) . '">' . esc_html($label) . ' <span class="sk-req">*</span></label>'
        . '<input id="' . esc_attr($name) . '" name="' . esc_attr($name) . '" type="' . esc_attr($type) . '" ' . $extra . ' /></p>';
}

add_filter('the_content', 'storekit_account_content', 99);
function storekit_account_content($content) {
    if (is_admin() || !function_exists('is_account_page') || !is_account_page()) { return $content; }
    if (is_user_logged_in()) { return $content; }

    global $wp;
    $isLost  = isset($wp->query_vars['lost-password']) || (isset($_GET['action']) && $_GET['action'] === 'lostpassword');
    $accUrl  = wc_get_page_permalink('myaccount');
    $lostUrl = wc_lostpassword_url();
    $nonce   = wp_create_nonce('storekit_auth');
    $html    = '<div class="sk-auth">' . storekit_auth_msg();

    if ($isLost) {
        return $html . '<div class="sk-auth-one"><div class="sk-auth-card">'
            . '<h2>بازیابی رمز عبور</h2>'
            . '<p class="sk-auth-sub">ایمیل حسابتان را وارد کنید؛ لینک ساخت رمز تازه برایتان ایمیل می‌شود.</p>'
            . '<form method="post" action="' . esc_url($lostUrl) . '" class="sk-auth-form">'
            . '<input type="hidden" name="storekit_auth" value="reset" />'
            . '<input type="hidden" name="storekit_nonce" value="' . esc_attr($nonce) . '" />'
            . storekit_field('ایمیل حساب', 'storekit_login', 'email', 'required autocomplete="email" dir="ltr"')
            . '<button type="submit" class="sk-auth-btn">ارسال لینک بازیابی</button>'
            . '</form>'
            . '<p class="sk-auth-alt"><a href="' . esc_url($accUrl) . '">بازگشت به صفحه ورود</a></p>'
            . '</div></div></div>';
    }

    $html .= '<div class="sk-auth-grid">';

    $html .= '<div class="sk-auth-card"><h2>ورود</h2>'
        . '<p class="sk-auth-sub">با ایمیل و رمز عبور خود وارد شوید.</p>'
        . '<form method="post" action="' . esc_url($accUrl) . '" class="sk-auth-form">'
        . '<input type="hidden" name="storekit_auth" value="login" />'
        . '<input type="hidden" name="storekit_nonce" value="' . esc_attr($nonce) . '" />'
        . storekit_field('ایمیل', 'storekit_login', 'text', 'required autocomplete="username" dir="ltr"')
        . storekit_field('رمز عبور', 'storekit_pass', 'password', 'required autocomplete="current-password"')
        . '<button type="submit" class="sk-auth-btn">ورود به حساب</button>'
        . '</form>'
        . '<p class="sk-auth-alt"><a href="' . esc_url($lostUrl) . '">رمز عبور را فراموش کرده‌اید؟</a></p>'
        . '</div>';

    $html .= '<div class="sk-auth-card"><h2>عضویت</h2>'
        . '<p class="sk-auth-sub">اطلاعات زیر را کامل کنید؛ کد تأیید به ایمیل شما فرستاده می‌شود.</p>'
        . '<form method="post" action="' . esc_url($accUrl) . '" class="sk-auth-form">'
        . '<input type="hidden" name="storekit_auth" value="register" />'
        . '<input type="hidden" name="storekit_nonce" value="' . esc_attr($nonce) . '" />'
        . '<div class="sk-auth-two">'
        . storekit_field('نام', 'storekit_first', 'text', 'required autocomplete="given-name"')
        . storekit_field('نام خانوادگی', 'storekit_last', 'text', 'required autocomplete="family-name"')
        . '</div>'
        . storekit_field('ایمیل', 'storekit_email', 'email', 'required autocomplete="email" dir="ltr"')
        . storekit_field('شماره تماس', 'storekit_phone', 'tel', 'required autocomplete="tel" dir="ltr" placeholder="09121234567" inputmode="numeric"')
        . storekit_field('رمز عبور', 'storekit_pass', 'password', 'required autocomplete="new-password" minlength="8"')
        . '<p class="sk-field"><label for="storekit_code">کد تأیید ایمیل <span class="sk-req">*</span></label>'
        . '<span class="sk-otp-row"><input id="storekit_code" name="storekit_code" type="text" dir="ltr" inputmode="numeric" maxlength="6" placeholder="------" />'
        . '<button type="button" class="sk-otp-btn" id="storekit_otp_btn">ارسال کد</button></span>'
        . '<span class="sk-otp-hint" id="storekit_otp_hint">ابتدا ایمیل را وارد کنید و دکمه «ارسال کد» را بزنید.</span></p>'
        . '<button type="submit" class="sk-auth-btn">ساخت حساب و ورود</button>'
        . '</form>'
        . '<p class="sk-auth-alt">با ثبت‌نام، <a href="' . esc_url(get_privacy_policy_url()) . '">حریم خصوصی</a> و <a href="' . esc_url(home_url('/terms/')) . '">قوانین</a> را می‌پذیرید.</p>'
        . '</div>';

    return $html . '</div></div>';
}

/* ---------- 5) اسکریپت ارسال کد ---------- */
add_action('wp_footer', 'storekit_auth_scripts', 99);
function storekit_auth_scripts() {
    if (!function_exists('is_account_page') || !is_account_page() || is_user_logged_in()) { return; }
    $ajax = admin_url('admin-ajax.php');
    ?>
<script>
(function () {
  var btn = document.getElementById('storekit_otp_btn');
  if (!btn) { return; }
  var hint = document.getElementById('storekit_otp_hint');
  var mail = document.getElementById('storekit_email');
  var left = 0, timer = null;
  function tick() {
    if (left <= 0) { btn.disabled = false; btn.textContent = 'ارسال مجدد کد'; clearInterval(timer); return; }
    btn.textContent = 'ارسال مجدد تا ' + left + ' ثانیه';
    left--;
  }
  btn.addEventListener('click', function () {
    var email = ((mail && mail.value) || '').trim();
    if (!email || email.indexOf('@') < 0) { hint.textContent = 'اول ایمیل را درست وارد کنید.'; hint.className = 'sk-otp-hint bad'; return; }
    btn.disabled = true; hint.className = 'sk-otp-hint'; hint.textContent = 'در حال ارسال…';
    var body = new URLSearchParams(); body.append('action', 'storekit_send_otp'); body.append('email', email);
    fetch('<?php echo esc_url_raw($ajax); ?>', { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' }, body: body.toString() })
      .then(function (r) { return r.json(); })
      .then(function (j) {
        if (j && j.success) { hint.className = 'sk-otp-hint ok'; hint.textContent = j.data.msg; left = 60; timer = setInterval(tick, 1000); tick(); }
        else { hint.className = 'sk-otp-hint bad'; hint.textContent = (j && j.data && j.data.msg) ? j.data.msg : 'ارسال نشد.'; btn.disabled = false; }
      })
      .catch(function () { hint.className = 'sk-otp-hint bad'; hint.textContent = 'خطای شبکه؛ دوباره تلاش کنید.'; btn.disabled = false; });
  });
})();
</script>
    <?php
}

/* ---------- 6) اجبار ورود برای خرید ---------- */
add_filter('woocommerce_checkout_registration_required', '__return_true');

add_filter('woocommerce_add_to_cart_validation', 'storekit_require_login_cart', 10, 3);
function storekit_require_login_cart($valid, $product_id, $qty) {
    if (!is_user_logged_in()) {
        wc_add_notice('برای خرید باید ابتدا وارد شوید یا ثبت‌نام کنید.', 'error');
        return false;
    }
    return $valid;
}

add_action('template_redirect', 'storekit_guard_checkout_pages', 5);
function storekit_guard_checkout_pages() {
    if (is_user_logged_in() || is_admin()) { return; }
    if (function_exists('is_checkout') && (is_checkout() || is_cart())) {
        wc_add_notice('برای خرید باید ابتدا وارد شوید یا ثبت‌نام کنید.', 'notice');
        wp_safe_redirect(add_query_arg('storekit_err', 'login_required', wc_get_page_permalink('myaccount')));
        exit;
    }
}

/* ---------- 7) چک‌اوت بدون آدرس ---------- */
add_filter('woocommerce_checkout_fields', 'storekit_trim_checkout_fields', 99);
function storekit_trim_checkout_fields($fields) {
    $drop = array('billing_company', 'billing_address_1', 'billing_address_2', 'billing_city', 'billing_state', 'billing_postcode');
    foreach ($drop as $k) { unset($fields['billing'][$k]); }
    unset($fields['shipping'], $fields['order']['order_comments']);
    if (isset($fields['billing']['billing_first_name'])) { $fields['billing']['billing_first_name']['label'] = 'نام'; }
    if (isset($fields['billing']['billing_last_name'])) { $fields['billing']['billing_last_name']['label'] = 'نام خانوادگی'; }
    if (isset($fields['billing']['billing_email'])) { $fields['billing']['billing_email']['label'] = 'ایمیل (تحویل سفارش)'; }
    if (isset($fields['billing']['billing_phone'])) { $fields['billing']['billing_phone']['label'] = 'شماره تماس'; }
    if (isset($fields['billing']['billing_country'])) {
        $fields['billing']['billing_country']['type'] = 'hidden';
        $fields['billing']['billing_country']['required'] = false;
        $fields['billing']['billing_country']['default'] = 'IR';
    }
    return $fields;
}

add_filter('default_checkout_billing_country', function () { return 'IR'; });
add_filter('woocommerce_get_country_locale', function ($l) { return $l; });

add_filter('woocommerce_default_address_fields', function ($f) {
    foreach (array('company', 'country', 'address_1', 'address_2', 'city', 'state', 'postcode') as $k) { unset($f[$k]); }
    return $f;
}, 99);

add_filter('woocommerce_cart_needs_shipping_address', '__return_false');
add_filter('woocommerce_cart_needs_shipping', '__return_false');

/* ---------- 8) شمارنده محصولات (ارقام فارسی) ---------- */
add_shortcode('storekit_pcount', function () {
    $c = wp_count_posts('product');
    $n = number_format_i18n((int) $c->publish);
    return strtr($n, array('0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹'));
});
