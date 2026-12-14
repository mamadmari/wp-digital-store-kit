<?php
/**
 * هدر قالب BatmanAI Store.
 *
 * @package BatmanAI_Store
 */

if (!defined('ABSPATH')) {
    exit;
}

$bm_cart_url = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart/');
$bm_acc_url  = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : home_url('/my-account/');
$bm_count    = (function_exists('WC') && WC()->cart) ? (int) WC()->cart->get_cart_contents_count() : 0;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#070b16">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="bm-skip" href="#bm-main">رفتن به محتوا</a>

<header class="bm-header" id="bm-header">
    <div class="bm-wrap bm-header-inner">
        <a class="bm-brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <span class="bm-mark" aria-hidden="true"><?php echo esc_html(batmanai_store_mark()); ?></span>
                <span class="bm-brand-txt"><?php echo esc_html(batmanai_store_brand()); ?></span>
            <?php endif; ?>
        </a>

        <button class="bm-burger" type="button" aria-expanded="false" aria-controls="bm-nav" aria-label="منو">
            <span></span><span></span><span></span>
        </button>

        <nav class="bm-nav" id="bm-nav" aria-label="منوی اصلی">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'bm-menu',
                'fallback_cb'    => 'batmanai_store_menu_fallback',
                'depth'          => 2,
            ));
            ?>
        </nav>

        <div class="bm-actions">
            <?php if (function_exists('wc_get_cart_url')) : ?>
                <a class="bm-act" href="<?php echo esc_url($bm_cart_url); ?>" aria-label="سبد خرید">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6h15l-1.6 8.4a2 2 0 0 1-2 1.6H9.2a2 2 0 0 1-2-1.6L5.2 3.8A1.6 1.6 0 0 0 3.6 2.5H2"/><circle cx="9.5" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/></svg>
                    <span class="bm-act-t">سبد خرید</span>
                    <?php if ($bm_count) : ?><i class="bm-badge"><?php echo esc_html($bm_count); ?></i><?php endif; ?>
                </a>
                <a class="bm-act" href="<?php echo esc_url($bm_acc_url); ?>" aria-label="حساب کاربری">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.6"/><path d="M4.8 20.2c.6-3.6 3.6-5.6 7.2-5.6s6.6 2 7.2 5.6"/></svg>
                    <span class="bm-act-t">حساب کاربری</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="bm-main" id="bm-main">
