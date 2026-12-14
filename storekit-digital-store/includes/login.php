<?php
/**
 * StoreKit — اسکین صفحهٔ ورود و بازیابی رمز وردپرس.
 *
 * @package StoreKit
 */

if (!defined('ABSPATH')) { exit; }

add_filter('login_headerurl', function () { return home_url('/'); });
add_filter('login_headertext', function () { return storekit_brand(); });

/**
 * متن امن برای استفاده داخل CSS (حذف کوتیشن‌ها).
 *
 * @param string $text متن.
 * @return string
 */
function storekit_css_text($text) {
    return str_replace(array('"', "'", '<', '>'), '', (string) $text);
}

add_action('login_enqueue_scripts', 'storekit_login_skin');
function storekit_login_skin() {
    $fonts = STOREKIT_URL . 'assets/fonts/';
    $brand = storekit_css_text(storekit_brand());
    $tag   = storekit_css_text(storekit_opt('tagline', ''));
    ?>
<style type="text/css">
@font-face{font-family:'Vazirmatn';src:url('<?php echo esc_url($fonts . 'Vazirmatn-Regular.woff2'); ?>') format('woff2');font-weight:400;font-display:swap}
@font-face{font-family:'Vazirmatn';src:url('<?php echo esc_url($fonts . 'Vazirmatn-SemiBold.woff2'); ?>') format('woff2');font-weight:600;font-display:swap}
@font-face{font-family:'Vazirmatn';src:url('<?php echo esc_url($fonts . 'Vazirmatn-Bold.woff2'); ?>') format('woff2');font-weight:700 800;font-display:swap}
html,body.login{background:#0b1220 !important;font-family:'Vazirmatn',Tahoma,sans-serif !important;color:#e8eefb;min-height:100vh}
body.login{background-image:radial-gradient(900px 500px at 85% -10%,rgba(109,94,252,.35),transparent 60%),radial-gradient(700px 420px at 10% 110%,rgba(34,211,238,.18),transparent 60%) !important;background-repeat:no-repeat !important;background-attachment:fixed !important;display:flex;flex-direction:column;justify-content:center;align-items:center;padding:32px 16px;box-sizing:border-box}
body.login::before{content:"<?php echo esc_html($brand); ?>";display:block;margin:0 auto 4px;text-align:center;font-size:23px;font-weight:800;color:#f1f5ff;width:100%;max-width:430px;letter-spacing:.2px}
body.login::after{content:"";display:none}
#login::before{content:"<?php echo esc_html($tag); ?>";display:block;margin:0 auto 18px;text-align:center;font-size:12.5px;color:#93a6c2;line-height:1.8}

#login{width:100% !important;max-width:420px;padding:0 !important;margin:0 auto !important}
#login h1{display:none !important}
#login form{background:#101b2f !important;border:1px solid #22304b !important;border-radius:20px !important;padding:26px 24px 22px !important;box-shadow:0 30px 70px -50px #000 !important;margin-top:0 !important;color:#cfdcf0}
#login form p{margin-bottom:14px}
#login label{font-size:12.5px !important;font-weight:700 !important;color:#c9d6ea !important;display:block;margin-bottom:6px}
.login form .input,.login input[type=text],.login input[type=password],.login input[type=email]{background:#0b1220 !important;border:1.5px solid #22304b !important;border-radius:12px !important;color:#e8eefb !important;padding:11px 14px !important;font-size:14px !important;box-shadow:none !important;font-family:'Vazirmatn',Tahoma,sans-serif !important;min-height:44px;width:100% !important;box-sizing:border-box !important}
.login form .input:focus,.login input:focus{border-color:#6d5efc !important;box-shadow:0 0 0 3px rgba(109,94,252,.2) !important;outline:0 !important}
.wp-pwd button.button{background:transparent !important;border:0 !important;color:#93a6c2 !important;box-shadow:none !important}
.wp-pwd button.button:hover{color:#fff !important}
</style>
    <?php
}

add_action('login_enqueue_scripts', 'storekit_login_skin2', 20);
function storekit_login_skin2() {
    ?>
<style type="text/css">
.login .button-primary,#login .button-primary,p.submit .button,#resetpassform .button-primary{background:linear-gradient(135deg,#6d5efc,#8b7bff) !important;border:0 !important;border-radius:12px !important;color:#fff !important;font-weight:800 !important;font-size:14px !important;padding:12px 18px !important;height:auto !important;box-shadow:0 14px 30px -22px rgba(109,94,252,.95) !important;text-shadow:none !important;font-family:'Vazirmatn',Tahoma,sans-serif !important;transition:filter .18s;line-height:1.6}
.login .button-primary:hover{filter:brightness(1.07)}
.login .button-primary:focus{box-shadow:0 0 0 3px rgba(109,94,252,.35) !important;border:0 !important}
.login .forgetmenot{float:none !important;margin-bottom:10px !important}
.login .forgetmenot label{font-weight:500 !important;color:#9db0cc !important;font-size:12.5px !important}
.login .forgetmenot input[type=checkbox]{border-color:#33456b !important;background:#0b1220 !important}
#login .privacy-policy-page-link{margin:12px 0 0 !important}
#login p.submit{margin:16px 0 0 !important;clear:both;float:none !important;text-align:center}
#login p.submit .button-primary,#resetpassform p.submit .button-primary{width:100% !important}
.login #nav,.login #backtoblog{margin:14px 0 0 !important;padding:0 !important;text-align:center !important;font-size:12.5px !important;color:#93a6c2 !important;text-shadow:none !important}
.login #nav a,.login #backtoblog a,.login .privacy-policy-page-link a{color:#a9b8ff !important;text-decoration:none !important;text-shadow:none !important}
.login #nav a:hover,.login #backtoblog a:hover{color:#fff !important}
.login .message,.login .success,.login .notice,.login .error,#login_error{background:#101b2f !important;border:1px solid #22304b !important;border-right:4px solid #6d5efc !important;border-left:1px solid #22304b !important;border-radius:12px !important;color:#cfdcf0 !important;box-shadow:none !important;font-size:13px !important;line-height:1.9 !important;padding:12px 14px !important}
.login .success,.login .notice-success{border-right-color:#22c55e !important}
.login .error,#login_error{border-right-color:#ef4444 !important;background:#2a1214 !important;color:#ffd2d2 !important}
.login .message a,#login_error a{color:#a9b8ff !important}
.login form .reset-pass-submit .button-primary{width:100%}
.login .pw-weak .indicator-hint,.login .indicator-hint{color:#8ea1bd !important;font-size:11.5px !important}
.login .language-switcher{margin-top:22px !important;text-align:center}
.login .language-switcher select{background:#101b2f !important;border:1px solid #22304b !important;color:#cfdcf0 !important;border-radius:10px !important;padding:7px 10px !important;font-family:'Vazirmatn',Tahoma,sans-serif !important}
.login .language-switcher input[type=submit]{background:#1b2743 !important;border:1px solid #2a3a58 !important;color:#dbe6f7 !important;border-radius:10px !important;padding:7px 12px !important;font-family:'Vazirmatn',Tahoma,sans-serif !important;cursor:pointer}
.login .dashicons{color:#93a6c2 !important}
.login .backtoblog{padding-bottom:20px !important}
.wp-generate-pw{background:#16233c !important;border:1px solid #2a3a58 !important;color:#cfdcf0 !important;box-shadow:none !important;border-radius:12px !important;font-family:'Vazirmatn',Tahoma,sans-serif !important;padding:9px 14px !important;font-size:12.5px !important;height:auto !important}
.wp-generate-pw:hover{background:#1b2a46 !important;color:#fff !important}
.login input.password-input,.login .pw-weak input,#pass1,#pass2{direction:ltr !important;text-align:left !important;font-family:Menlo,Consolas,monospace !important}
#pass-strength-result{font-family:'Vazirmatn',Tahoma,sans-serif !important;padding:8px 12px !important;margin:8px 0 0 !important}
.login #pass-strength-result{background:#0b1220 !important;border:1px solid #22304b !important;color:#a9bbd6 !important;border-radius:10px !important}
@media (max-width:480px){body.login{padding:22px 12px}#login{max-width:100% !important}#login form{padding:20px 16px !important;border-radius:16px !important}}
</style>
    <?php
}

add_filter('login_errors', function () {
    return '<strong>ورود انجام نشد.</strong><br />ایمیل یا رمز عبور درست نیست. اگر رمزتان را فراموش کرده‌اید از لینک «رمز عبور را فراموش کرده‌اید؟» استفاده کنید.';
});