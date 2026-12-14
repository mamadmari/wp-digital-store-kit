<?php
/**
 * قالب صفحهٔ ۴۰۴.
 *
 * @package BatmanAI_Store
 */

get_header();
?>
<div class="bm-wrap bm-404">
    <span class="bm-404-code">۴۰۴</span>
    <h1>این صفحه پیدا نشد</h1>
    <p>آدرس را بررسی کنید یا از فروشگاه شروع کنید.</p>
    <div class="bm-hero-btns">
        <a class="bm-btn" href="<?php echo esc_url(home_url('/')); ?>">بازگشت به خانه</a>
        <?php if (function_exists('wc_get_page_permalink')) : ?>
            <a class="bm-btn bm-btn--ghost" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">فروشگاه</a>
        <?php endif; ?>
    </div>
</div>
<?php
get_footer();
