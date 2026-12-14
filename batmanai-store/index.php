<?php
/**
 * فهرست نوشته‌ها / آرشیو.
 *
 * @package BatmanAI_Store
 */

get_header();
?>
<div class="bm-wrap bm-layout">
    <div class="bm-content">
        <?php if (have_posts()) : ?>
            <header class="bm-page-head">
                <h1><?php
                if (is_archive()) {
                    the_archive_title();
                } elseif (is_search()) {
                    echo 'نتایج جستجو برای: ' . esc_html(get_search_query());
                } else {
                    echo 'وبلاگ';
                }
                ?></h1>
                <?php the_archive_description('<div class="bm-page-sub">', '</div>'); ?>
            </header>

            <div class="bm-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <?php get_template_part('template-parts/card'); ?>
                <?php endwhile; ?>
            </div>

            <div class="bm-paging"><?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => 'قبلی', 'next_text' => 'بعدی')); ?></div>
        <?php else : ?>
            <p class="bm-empty">چیزی پیدا نشد. عبارت دیگری را جستجو کنید.</p>
            <?php get_search_form(); ?>
        <?php endif; ?>
    </div>
    <?php get_sidebar(); ?>
</div>
<?php
get_footer();
