<?php
/**
 * صفحهٔ اصلی: هیرو + دسته‌بندی‌ها + محصولات تازه (اگر ووکامرس فعال باشد).
 *
 * @package BatmanAI_Store
 */

get_header();

$bm_shop = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/');
?>
<section class="bm-hero">
    <div class="bm-wrap bm-hero-inner">
        <span class="bm-kicker">فروشگاه محصولات دیجیتال</span>
        <h1><?php echo esc_html(batmanai_store_brand()); ?><br><small>اکانت، اشتراک و گیفت کارت — تحویل فوری</small></h1>
        <p class="bm-hero-sub">تحویل خودکار پس از پرداخت، پشتیبانی داخل حساب کاربری و کیف پول برای خرید بدون درگاه.</p>
        <div class="bm-hero-btns">
            <a class="bm-btn" href="<?php echo esc_url($bm_shop); ?>">ورود به فروشگاه</a>
            <a class="bm-btn bm-btn--ghost" href="<?php echo esc_url(wp_login_url()); ?>">ساخت حساب کاربری</a>
        </div>
        <ul class="bm-hero-pills">
            <li>تحویل ۳ ساعت تا ۲ روز</li>
            <li>گارانتی تعویض</li>
            <li>پشتیبانی داخل تیکت</li>
        </ul>
    </div>
</section>

<?php if (function_exists('wc_get_products')) : ?>
    <?php
    $bm_cats = get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => true, 'number' => 8));
    if (!is_wp_error($bm_cats) && $bm_cats) :
        ?>
        <section class="bm-section">
            <div class="bm-wrap">
                <h2 class="bm-h2">دسته‌بندی‌ها</h2>
                <div class="bm-cats">
                    <?php foreach ($bm_cats as $bm_cat) : ?>
                        <a class="bm-cat" href="<?php echo esc_url(get_term_link($bm_cat)); ?>">
                            <span class="bm-cat-name"><?php echo esc_html($bm_cat->name); ?></span>
                            <span class="bm-cat-count"><?php echo esc_html($bm_cat->count); ?> محصول</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="bm-section">
        <div class="bm-wrap">
            <div class="bm-section-head">
                <h2 class="bm-h2">تازه‌ترین محصولات</h2>
                <a class="bm-more" href="<?php echo esc_url($bm_shop); ?>">همهٔ محصولات ↗</a>
            </div>
            <?php echo do_shortcode('[products limit="8" columns="4" orderby="date" order="DESC"]'); ?>
        </div>
    </section>
<?php endif; ?>

<section class="bm-section bm-section--alt">
    <div class="bm-wrap bm-features">
        <div class="bm-feature"><b>۱</b><h3>ثبت‌نام با کد ایمیل</h3><p>حساب کاربری با ایمیل و شمارهٔ تماس ساخته می‌شود؛ کد تأیید ۶ رقمی برای امنیت ارسال می‌شود.</p></div>
        <div class="bm-feature"><b>۲</b><h3>پرداخت سریع</h3><p>چک‌اوت فقط نام، ایمیل و شماره می‌خواهد — بدون آدرس، بدون هزینهٔ ارسال.</p></div>
        <div class="bm-feature"><b>۳</b><h3>تحویل و پیگیری</h3><p>لایسنس/اکانت در پنل کاربری و ایمیل شما قرار می‌گیرد و پشتیبانی از همان‌جا پاسخ می‌دهد.</p></div>
    </div>
</section>

<?php
$bm_posts = get_posts(array('numberposts' => 3, 'post_status' => 'publish'));
if ($bm_posts) :
    ?>
    <section class="bm-section">
        <div class="bm-wrap">
            <h2 class="bm-h2">تازه‌های وبلاگ</h2>
            <div class="bm-grid">
                <?php
                foreach ($bm_posts as $bm_post) {
                    $GLOBALS['post'] = $bm_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
                    setup_postdata($bm_post);
                    get_template_part('template-parts/card');
                }
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php
get_footer();
