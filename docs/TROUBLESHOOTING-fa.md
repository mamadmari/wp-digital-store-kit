# عیب‌یابی — باگ‌های واقعی و راه‌حل‌ها

این‌ها همه در یک پروژهٔ واقعی رخ داده‌اند؛ اگر به همین نشانه‌ها برخوردید، پاسخ همین‌جاست.

## ۱) «متن روی متن» — کارت سفید حساب کاربری با متن روشن

**نشانه:** در `/my-account/` و زیرصفحه‌ها متن‌ها تقریباً دیده نمی‌شوند؛ با انتخاب متن (Ctrl+A) خوانا می‌شوند.
**علت:** تم تیره متن‌ها را روشن کرده ولی CSS قدیمی ووکامرس کارت را `background:#fff` گذاشته بود.
**راه‌حل:** در `storekit.css` بلوک «پوستهٔ حساب کاربری» کارت را تیره می‌کند:

```css
body.woocommerce-account .woocommerce-MyAccount-content{
  background:#101b2f !important;border:1px solid #22304b !important;color:#c3d2e6 !important;
}
```

نکته: برای همهٔ عناصر تودرتو `background:transparent` بگذارید، ولی روی همهٔ `span`ها اعمال نکنید (چیپ‌های وضعیت سفارش پس‌زمینه دارند).

## ۲) گزینهٔ «پرداخت با کیف پول» در تسویه‌حساب دیده نمی‌شود

**علت:** گیت‌وی کیف پول (`woo-wallet`) به‌صورت پیش‌فرض فقط زمانی نمایش داده می‌شود که موجودی کاربر **کل** مبلغ سفارش را پوشش دهد. کاربر با موجودی صفر هیچ گزینه‌ای نمی‌بیند و فکر می‌کند کیف پول وجود ندارد.
**راه‌حل:** فیلتر `woo_wallet_payment_is_available` (در `storekit-wallet-checkout.php`):

```php
add_filter('woo_wallet_payment_is_available', function ($v) {
    if (!is_user_logged_in() || !function_exists('woo_wallet')) return $v;
    if (is_wallet_account_locked()) return false;
    if ((float) woo_wallet()->wallet->get_wallet_balance(get_current_user_id(), 'edit') <= 0) return $v;
    return true;
}, 99);
```

و پیام «موجودی + کسری مبلغ» زیر گزینه، تا کاربر بداند چه اندازه باید شارژ کند.

## ۳) تغییرات CSS اعمال نمی‌شود (کش صفحه)

**نشانه:** فایل CSS را عوض می‌کنید، مرورگر نسخهٔ قدیم را نشان می‌دهد؛ حتی در حالت ناشناس.
**علت:** LiteSpeed Cache صفحات HTML را (که CSS داخلشان inline است) ۷ روز کش می‌کند.
**راه‌حل:**

```bash
wp litespeed-purge all
```

و در تنظیمات: `Cache TTL → Public = 3600` و افزودن `/my-account/`، `/cart/`، `/checkout/`، `/wp-login.php` به فهرست مستثناها. برای بررسی سریع: `https://site.com/?v=123` (هر کوئری‌استرینگ تازه یک کلید کش جدید است).

## ۴) Custom CSS وردپرس سلکتورها را می‌شکند

**نشانه:** بعد از ذخیره، استایل‌هایی که `>` دارند کار نمی‌کنند.
**علت:** سانیتایزر Custom CSS کاراکتر `>` را حذف می‌کند.
**راه‌حل:** از نسخهٔ ۱.۱.۰ به بعد CSS از داخل پلاگین صف می‌شود و این مشکل وجود ندارد. اگر هنوز CSS را دستی در **سفارشی‌سازی ← CSS اضافه** می‌چسبانید، همهٔ `>` را با فاصله جایگزین کنید (`sed 's/>/ /g'`) و **هرگز سلکتور فرزندی (`>`) در Custom CSS ننویسید**.

## ۵) بلاک Checkout فیلدهای آدرس را حذف نمی‌کند

**نشانه:** فیلتر `woocommerce_checkout_fields` را می‌گذارید ولی فیلدهای کشور/آدرس سر جایشان هستند.
**علت:** صفحهٔ تسویه‌حساب روی «بلاک» بود و بلاک‌ها از این فیلترها عبور نمی‌کنند.
**راه‌حل:** محتوای صفحهٔ Checkout را به شورت‌کد `[woocommerce_checkout]` تغییر دهید (قبلش نسخهٔ بلاک را جایی ذخیره کنید).

## ۶) ایمیل بازیابی رمز «ارسال می‌شود» ولی نمی‌رسد

**علت رایج روی cPanel:** `/usr/sbin/sendmail` وجود ندارد؛ PHP بی‌صدا به آن fallback می‌کند و `wp_mail()` مقدار `true` برمی‌گرداند در حالی که هیچ چیزی ارسال نشده.
**راه‌حل:** یک SMTP واقعی تنظیم کنید (WP Mail SMTP). روی سرور خودتان رلهٔ محلی `127.0.0.1:25` کافی است. بعد از آن با `port25.com` چک کنید که SPF و DKIM پاس باشند، وگرنه جیمیل ایمیل را drop/اسپم می‌کند.

## ۷) مهمان‌ها به `/cart/` می‌رسند و با خطا برمی‌گردند

**راه‌حل پیشنهادی کیت:** همهٔ مسیرهای خرید برای مهمان با `302` به `/my-account/` می‌روند:

```php
add_action('template_redirect', function () {
    if (!is_user_logged_in() && (is_cart() || is_checkout())) {
        wp_safe_redirect(add_query_arg('sk_err', 'login_required', wc_get_page_permalink('myaccount')));
        exit;
    }
});
```

و `woocommerce_add_to_cart_validation` هم `false` برمی‌گرداند تا آیتم به سبد اضافه نشود.

## ۸) متن فارسی بعد از ویرایش با PowerShell خراب می‌شود

**نشانه:** فایل PHP/CSS با کاراکترهای `Ø±ÛŒ` پر می‌شود.
**علت:** PowerShell 5.1 فایلِ UTF-8 بدون BOM را ANSI می‌خواند.
**راه‌حل:** فقط با ادیتور UTF-8 کار کنید؛ اگر مجبورید PowerShell استفاده کنید، اسکریپت را با BOM ذخیره کنید یا از `[IO.File]::ReadAllText($p, (New-Object System.Text.UTF8Encoding($false)))` استفاده کنید.

## ۹) پوزیشن/دکمه‌های فرم در RTL برعکس‌اند

**علت:** CSS خود ووکامرس `float:left` دارد.
**راه‌حل:** در `storekit.css`:

```css
body.woocommerce-account .woocommerce-MyAccount-content form .woocommerce-Button{
  float:right !important;margin-inline-start:0 !important;
}
```

## ۱۰) اسکرین‌شات موبایلِ هدلس قابل اعتماد نیست

اگر با `msedge --headless --window-size=400,...` تست می‌کنید، ممکن است صفحه با عرض دسکتاپ رندر و بریده شود (مشکل محیط ویندوز، نه سایت). برای تست موبایل از DevTools دستگاه‌های شبیه‌سازی‌شده یا گوشی واقعی استفاده کنید.
