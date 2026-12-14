#!/usr/bin/env bash
# نصب سریع StoreKit روی سرور لینوکس (وردپرس + ووکامرس)
# استفاده:  sudo bash install.sh /path/to/wordpress
set -euo pipefail

WP_ROOT="${1:-}"
if [ -z "$WP_ROOT" ] || [ ! -d "$WP_ROOT/wp-content" ]; then
  echo "مسیر ریشهٔ وردپرس را بدهید. مثال: sudo bash install.sh /var/www/html" >&2
  exit 1
fi

SRC_DIR="$(cd "$(dirname "$0")" && pwd)"
PLUGIN_SRC="$SRC_DIR/storekit-digital-store"
THEME_SRC="$SRC_DIR/batmanai-store"
PLUGIN_DST="$WP_ROOT/wp-content/plugins/storekit-digital-store"
THEME_DST="$WP_ROOT/wp-content/themes/batmanai-store"

echo "→ کپی پلاگین در $PLUGIN_DST"
mkdir -p "$WP_ROOT/wp-content/plugins"
rm -rf "$PLUGIN_DST"
cp -R "$PLUGIN_SRC" "$PLUGIN_DST"

echo "→ کپی قالب در $THEME_DST"
mkdir -p "$WP_ROOT/wp-content/themes"
rm -rf "$THEME_DST"
cp -R "$THEME_SRC" "$THEME_DST"

OWNER="$(stat -c '%U:%G' "$WP_ROOT/wp-content" 2>/dev/null || echo 'www-data:www-data')"
chown -R "$OWNER" "$PLUGIN_DST" "$THEME_DST" 2>/dev/null || true
find "$PLUGIN_DST" "$THEME_DST" -type d -exec chmod 755 {} \;
find "$PLUGIN_DST" "$THEME_DST" -type f -exec chmod 644 {} \;

if command -v wp >/dev/null 2>&1; then
  echo "→ فعال‌سازی با WP-CLI"
  (cd "$WP_ROOT" && wp plugin activate storekit-digital-store 2>/dev/null || true)
  (cd "$WP_ROOT" && wp theme activate batmanai-store 2>/dev/null || true)
  (cd "$WP_ROOT" && wp rewrite flush 2>/dev/null || true)
else
  echo "ℹ WP-CLI نصب نیست: از پیشخوان وردپرس پلاگین «StoreKit» و قالب «BatmanAI Store» را فعال کنید."
fi

cat <<'TXT'

✓ نصب انجام شد. قدم‌های بعدی:
  1) ووکامرس ← استورکیت: نام برند، ایمیل/شمارهٔ پشتیبانی، نماد اعتماد و لوگوی ایمیل را پر کنید.
  2) صفحه‌های سبد/تسویه‌حساب/حساب کاربری را با شورت‌کد بسازید:
     [woocommerce_cart] · [woocommerce_checkout] · [woocommerce_my_account]
  3) محصولات را «مجازی» کنید و یک خرید آزمایشی انجام دهید.
TXT
