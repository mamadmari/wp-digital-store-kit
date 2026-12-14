# WP Digital Store Kit — کیت فروشگاه محصولات دیجیتال (وردپرس + ووکامرس)

![WP Digital Store Kit](assets/banner.svg)

کیت اختصاصی و آماده‌ی نصب برای راه‌اندازی یک **فروشگاه محصولات دیجیتال فارسی/راست‌چین** (گیفت کارت، اکانت، اشتراک، لایسنس) روی وردپرس و ووکامرس — بدون نیاز به قالب فرزند و بدون وابستگی به صفحه‌ساز.

> **A dark, RTL, production-grade WooCommerce kit for digital goods** — custom-account UI, wallet checkout, branded transactional email, support tickets, dark login/reset screens, full responsive CSS. Drop-in `mu-plugins` + one CSS file.

| | |
|---|---|
| **نسخه** | 1.0.0 |
| **سازگاری** | WordPress 6.4+ · WooCommerce 8+ · PHP 8.0+ |
| **زبان** | فارسی (RTL) — متن‌ها قابل تغییر به هر زبانی |
| **قالب پیشنهادی** | Blocksy (رایگان) — کیت با هر قالبی کار می‌کند |
| **پلاگین‌های همراه لازم** | WooCommerce · WooCommerce Wallet (`woo-wallet`) · WP Mail SMTP |
| **مجوز** | MIT |

---

## چرا این کیت؟

فروشگاه محصولات دیجیتال سه تفاوت اصلی با فروشگاه فیزیکی دارد و کیت روی همین سه محور ساخته شده:

1. **هیچ ارسال و آدرسی وجود ندارد.** همهٔ محصولات «مجازی» می‌شوند، فیلدهای آدرس از تسویه‌حساب حذف می‌شوند و فرم فقط «نام + موبایل + ایمیل» می‌ماند.
2. **خریدار باید حساب داشته باشد** تا لایسنس/اکانت به او تخصیص داده شود؛ پس ثبت‌نام با کد تأیید ایمیل و صفحه‌های حساب کاربری خوانا و تیره، بخش اصلی تجربه است.
3. **کیف پول** بهترین روش پرداخت است (بدون درگاه، بدون کارمزد) و باید به‌وضوح در سبد و تسویه‌حساب دیده شود.

## امکانات

| بخش | چه می‌کند | فایل |
|---|---|---|
| حساب کاربری اختصاصی | ورود، ثبت‌نام (نام/ایمیل/موبایل + کد تأیید ۶ رقمی با محدودیت ۶۰ ثانیه)، بازیابی رمز — همه روی `/my-account/` و هم‌رنگ قالب | `storekit-auth.php` |
| قالب تسویه‌حساب تک‌مرحله‌ای | حذف آدرس/کشور، اجبار `IR`، محصولات مجازی، فرم کلاسیک (نه بلاک) | `storekit-shop.php` |
| پرداخت با کیف پول | نمایش گیت‌وی کیف پول وقتی موجودی > 0، اعلام موجودی و مبلغ کسری، پیام فارسی، لینک شارژ | `storekit-wallet-checkout.php` |
| صفحهٔ ورود/بازیابی رمز | بازطراحی کامل `wp-login.php` + `?action=rp` + `?action=lostpassword` با تم تیره | `storekit-login.php` |
| ایمیل‌های برند | قالب HTML راست‌چین برای بازیابی رمز و همهٔ ایمیل‌های ووکامرس + لحن فارسی | `storekit-mail.php` |
| تیکت پشتیبانی | ثبت/پاسخ تیکت داخل حساب کاربری، بدون پلاگین بیرونی | `storekit-tickets.php` |
| فوتر اختصاصی | ستون‌های دسته/خدمات مشتریان/حساب کاربری + نماد اعتماد | `storekit-footer.php` |
| پاک‌سازی محتوا | حذف «ارسال به…» و متن‌های اضافی وردپرس از محصولات/برگه‌ها | `storekit-content.php` |
| CSS کامل | تم تیره، حساب کاربری، کیف پول، تیکت، تسویه‌حساب، فونت وزیرمتن، ریسپانسیو ۹۰۰/۸۲۰/۶۰۰/۴۸۰ | `css/storekit.css` |

## معماری

```mermaid
flowchart LR
  U[کاربر] --> H[Blocksy Header + منوی اصلی]
  H --> AC[/my-account/]
  AC --> AUTH[storekit-auth: ورود/ثبت‌نام/OTP]
  AC --> WAL[کیف پول woo-wallet]
  AC --> TK[storekit-tickets]
  AC --> SM[storekit-shop: سفارش‌ها بدون آدرس]
  U --> CART[/cart/] --> CO[/checkout/]
  CO --> GW1[پرداخت با کیف پول]
  CO --> GW2[کارت‌به‌کارت / درگاه]
  AUTH --> MAIL[storekit-mail: ایمیل برند]
  CO --> MAIL
  CSS[css/storekit.css] --> AC
  CSS --> CO
```

## ساختار مخزن

```
wp-digital-store-kit/
├─ mu-plugins/                 # پلاگین‌های Must-Use (فعال‌سازی خودکار)
│  ├─ storekit-auth.php
│  ├─ storekit-shop.php
│  ├─ storekit-wallet-checkout.php
│  ├─ storekit-login.php
│  ├─ storekit-mail.php
│  ├─ storekit-tickets.php
│  ├─ storekit-footer.php
│  ├─ storekit-content.php
│  └─ storekit-ui.php
├─ css/storekit.css            # کل CSS اختصاصی (Custom CSS قالب)
├─ docs/
│  ├─ INSTALL-fa.md            # نصب مرحله‌به‌مرحله
│  ├─ CUSTOMIZE-fa.md          # تغییر برند/رنگ/متن
│  ├─ TROUBLESHOOTING-fa.md    # باگ‌هایی که واقعاً رخ دادند و راه‌حل
│  └─ ARTICLE-fa.md            # مقاله سئو/جئو آمادهٔ انتشار + JSON-LD
├─ install.sh                  # نصب سریع روی سرور لینوکس
├─ CHANGELOG.md
└─ LICENSE
```

## نصب سریع (۵ دقیقه)

```bash
git clone https://github.com/mamadmari/wp-digital-store-kit.git
cd wp-digital-store-kit
sudo bash install.sh /var/www/html          # مسیر ریشهٔ وردپرس
```

سپس دو کار دستی (جزئیات در [`docs/INSTALL-fa.md`](docs/INSTALL-fa.md)):

1. محتوای `css/storekit.css` را در **سفارشی‌سازی → CSS اضافه** قالب بگذارید (باید `>` با فاصله جایگزین شود — دلیلش در بخش عیب‌یابی).
2. فونت‌های وزیرمتن را در `wp-content/uploads/storekit/fonts/` آپلود کنید.

## پیش‌نیازها

- PHP 8.0+، وردپرس 6.4+، ووکامرس 8+
- پلاگین `woo-wallet` (کیف پول) — برای بخش پرداخت با کیف پول
- یک SMTP (پیشنهاد: WP Mail SMTP روی رلهٔ محلی یا Brevo)
- (اختیاری) پلاگین کش — اگر LiteSpeed دارید، بخش «کش» در عیب‌یابی را بخوانید

## امنیت و نکات

- کدها فقط از هوک‌های رسمی وردپرس/ووکامرس استفاده می‌کنند؛ هیچ کوئری خام و بدون آماده‌سازی در آن‌ها نیست.
- کد تأیید ثبت‌نام در `transient` با اعتبار ۱۰ دقیقه ذخیره می‌شود و ارسال دوباره ۶۰ ثانیه قفل دارد.
- هیچ توکن یا رمزی در مخزن نیست؛ کلیدهای درگاه/کیف پول در تنظیمات خود وردپرس می‌مانند.

## مجوز

MIT — استفادهٔ تجاری آزاد است. لطفاً فایل `LICENSE` را نگه دارید.

---

ساخته‌شده در [bathmanai.ir](https://bathmanai.ir) — طراحی و توسعهٔ وب، قالب اختصاصی وردپرس.
