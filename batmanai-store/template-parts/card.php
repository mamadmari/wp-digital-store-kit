<?php
/**
 * کارت نوشته در فهرست‌ها.
 *
 * @package BatmanAI_Store
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('bm-card'); ?>>
    <?php if (has_post_thumbnail()) : ?>
        <a class="bm-card-thumb" href="<?php the_permalink(); ?>">
            <?php the_post_thumbnail('medium_large', array('loading' => 'lazy')); ?>
        </a>
    <?php endif; ?>
    <div class="bm-card-body">
        <div class="bm-card-meta">
            <span><?php echo esc_html(get_the_date()); ?></span>
            <?php if (has_category()) : ?><span><?php the_category('، '); ?></span><?php endif; ?>
        </div>
        <h2 class="bm-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <p class="bm-card-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 26)); ?></p>
        <a class="bm-more" href="<?php the_permalink(); ?>">خواندن نوشته ↗</a>
    </div>
</article>
