#!/usr/bin/env bash
# نصب سریع StoreKit روی سرور لینوکس (وردپرس + ووکامرس + قالب فرزند Blocksy)
# استفاده:  sudo bash install.sh /path/to/wordpress
set -euo pipefail

WP_ROOT="${1:-}"
if [ -z "$WP_ROOT" ] || [ ! -d "$WP_ROOT/wp-content" ]; then
  echo "مسیر ریشهٔ وردپرس را بدهید. مثال: sudo bash install.sh /var/www/html" >&2
  exit 1
fi

SRC_DIR="$(cd "$(dirname "$0")" && pwd)"
PLUGIN_SRC="$SRC_DIR/storekit-digital-store"
THEME_SRC="$SRC_DIR/storekit-blocksy"
PLUGIN_DST="$WP_ROOT/wp-content/plugins/storekit-digital-store"
THEME_DST="$WP_ROOT/wp-content/themes/storekit-blocksy"

echo "→ کپی پلاگین در $PLUGIN_DST"
mkdir -p "$WP_ROOT/wp-content/plugins"
rm -rf "$PLUGIN_DST"
cp -R "$PLUGIN_SRC" "$PLUGIN_DST"

echo "→ کپی قالب فرزند در $THEME_DST"
mkdir -p "$WP_ROOT/wp-content/themes"
rm -rf "$THEME_DST"
cp -R "$THEME_SRC" "$THEME_DST"

OWNER="$(stat -c '%U:%G' "$WP_ROOT/wp-content" 2>/dev/null || echo 'www-data:www-data')"
chown -R "$OWNER" "$PLUGIN_DST" "$THEME_DST" 2>/dev/null || true
find "$PLUGIN_DST" "$THEME_DST" -type d -exec chmod 755 {} \;
find "$PLUGIN_DST" "$THEME_DST" -type f -exec chmod 644 {} \;

if command -v wp >/dev/null 2>&1; then
  echo "→ نصب پیش‌نیازها و فعال‌سازی با WP-CLI"
  (cd "$WP_ROOT" && wp plugin install woocommerce woo-wallet wp-mail-smtp --activate 2>/dev/null || true)
  if [ ! -d "$WP_ROOT/wp-content/themes/blocksy" ]; then
    (cd "$WP_ROOT" && wp theme install blocksy 2>/dev/null || true)
  fi
  (cd "$WP_ROOT" && wp plugin activate storekit-digital-store 2>/dev/null || true)
  (cd "$WP_ROOT" && wp theme activate storekit-blocksy 2>/dev/null || true)
  (cd "$WP_ROOT" && wp rewrite structure '/%postname%/' --hard 2>/dev/null || true)
else
  echo "ℹ WP-CLI نصب نیست: از پیشخوان وردپرس پلاگین «StoreKit»، قالب Blocksy و قالب فرزند «StoreKit Blocksy Child» را فعال کنید."
fi

cat <<'TXT'

✓ نصب انجام شد. قدم‌های بعدی (از پیشخوان وردپرس):
  1) ووکامرس ← استورکیت ← «راه‌اندازی سریع» ← «اجرای همهٔ مراحل»
     (نصب افزونه‌ها، ۱۰ صفحهٔ فروشگاه، منوی اصلی و ۱۴ محصول نمونه).
  2) همان داشبورد ← «برند و ظاهر»: نام برند، لوگو، رنگ اصلی/مکمل و اطلاعات تماس.
  3) ووکامرس ← استورکیت ← «راهنما و وضعیت»: چک‌لیست و راهنمای فعال‌سازی ایمیل (SMTP).
  4) تنظیمات ← پیوندهای یکتا را یک‌بار ذخیره کنید.
TXT
