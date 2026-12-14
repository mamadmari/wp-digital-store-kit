<?php
/**
 * فوتر قالب BatmanAI Store.
 *
 * اگر کیت استورکیت فعال باشد، فوتر استاندارد آن (با اطلاعات تماس تنظیمات)
 * استفاده می‌شود؛ در غیر این صورت فوتر سادهٔ قالب.
 *
 * @package BatmanAI_Store
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
</main><!-- #bm-main -->

<?php
if (function_exists('storekit_render_footer')) {
    storekit_render_footer();
} else {
    ?>
    <footer class="bm-footer" role="contentinfo">
        <div class="bm-wrap bm-footer-inner">
            <p class="bm-footer-brand">
                <span class="bm-mark" aria-hidden="true"><?php echo esc_html(batmanai_store_mark()); ?></span>
                <?php echo esc_html(batmanai_store_brand()); ?>
            </p>
            <?php
            wp_nav_menu(array(
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'bm-footer-menu',
                'depth'          => 1,
                'fallback_cb'    => false,
            ));
            ?>
            <p class="bm-footer-copy">&copy; <?php echo esc_html(gmdate('Y')); ?> <?php echo esc_html(batmanai_store_brand()); ?></p>
        </div>
    </footer>
    <?php
}
wp_footer();
?>
</body>
</html>
