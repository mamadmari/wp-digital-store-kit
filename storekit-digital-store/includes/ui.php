<?php
/**
 * StoreKit — کمک‌های ظاهری فروشگاه (چیپ‌های انتخاب متغیر محصول و…).
 *
 * @package StoreKit
 */

if (!defined('ABSPATH')) { exit; }

add_action('wp_footer', function () {
    if (is_admin() || !function_exists('is_product')) { return; }
    ?>
    <script>
    (function () {
      function buildChips() {
        document.querySelectorAll('form.variations_form select').forEach(function (sel) {
          if (sel.getAttribute('data-sk-chips') === '1') { return; }
          sel.setAttribute('data-sk-chips', '1');
          var wrap = document.createElement('div');
          wrap.className = 'sk-varchips';
          Array.prototype.forEach.call(sel.options, function (o) {
            if (!o.value) { return; }
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'sk-varchip';
            b.textContent = o.text.trim();
            b.addEventListener('click', function () {
              sel.value = o.value;
              sel.dispatchEvent(new Event('change', { bubbles: true }));
              wrap.querySelectorAll('.sk-varchip').forEach(function (x) { x.classList.remove('is-active'); });
              b.classList.add('is-active');
            });
            wrap.appendChild(b);
          });
          sel.classList.add('sk-hide-select');
          sel.parentNode.insertBefore(wrap, sel);
        });
      }
      if (document.readyState !== 'loading') { buildChips(); } else { document.addEventListener('DOMContentLoaded', buildChips); }
      if (window.jQuery) { jQuery(document).on('woocommerce_update_variation_values wc_variation_form', buildChips); }
    })();
    </script>
    <?php
}, 30);
