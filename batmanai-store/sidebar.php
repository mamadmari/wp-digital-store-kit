<?php
/**
 * ستون کنار نوشته‌ها.
 *
 * @package BatmanAI_Store
 */

if (!is_active_sidebar('blog-sidebar')) {
    return;
}
?>
<aside class="bm-sidebar" aria-label="ستون کنار">
    <?php dynamic_sidebar('blog-sidebar'); ?>
</aside>
