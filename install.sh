#!/usr/bin/env bash
# WP Digital Store Kit — installer
# Usage: sudo bash install.sh /path/to/wordpress
set -euo pipefail

WP_ROOT="${1:-}"
if [ -z "$WP_ROOT" ]; then
  echo "Usage: sudo bash install.sh /path/to/wordpress"
  exit 1
fi
if [ ! -f "$WP_ROOT/wp-load.php" ]; then
  echo "Error: $WP_ROOT does not look like a WordPress root (wp-load.php not found)."
  exit 1
fi

SRC_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
MU_DIR="$WP_ROOT/wp-content/mu-plugins"
FONTS_DIR="$WP_ROOT/wp-content/uploads/storekit/fonts"

echo "==> WordPress root: $WP_ROOT"
mkdir -p "$MU_DIR" "$FONTS_DIR"

for f in "$SRC_DIR"/mu-plugins/*.php; do
  base="$(basename "$f")"
  if [ -f "$MU_DIR/$base" ]; then
    cp -a "$MU_DIR/$base" "$MU_DIR/$base.bak-$(date +%Y%m%d%H%M)"
    echo "    backup: $base.bak"
  fi
  cp -a "$f" "$MU_DIR/$base"
  echo "==> installed mu-plugin: $base"
done

chmod 644 "$MU_DIR"/storekit-*.php 2>/dev/null || true

if [ "$(id -u)" = "0" ]; then
  OWNER="$(stat -c '%U' "$WP_ROOT/wp-content" 2>/dev/null || echo www-data)"
  chown -R "$OWNER":"$OWNER" "$MU_DIR" 2>/dev/null || true
  chown -R "$OWNER":"$OWNER" "$WP_ROOT/wp-content/uploads/storekit" 2>/dev/null || true
fi

cat <<'EOF'

==> Done. Next steps (manual):

1) Fonts: copy Vazirmatn-400/500/700/800.woff2 into
   wp-content/uploads/storekit/fonts/

2) CSS: paste css/storekit.css into Customizer -> Additional CSS.
   IMPORTANT: replace ">" with a space first:
     sed 's/>/ /g' css/storekit.css > storekit-safe.css
   and replace example.com with your own domain.

3) Checkout page must use the shortcode [woocommerce_checkout] (not the block).

4) WooCommerce -> Settings -> Accounts: disable guest checkout.

5) Set up SMTP (WP Mail SMTP) and verify SPF/DKIM.

Full guide: docs/INSTALL-fa.md
EOF
