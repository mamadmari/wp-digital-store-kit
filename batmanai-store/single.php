<?php
/**
 * قالب نوشتهٔ تکی.
 *
 * @package BatmanAI_Store
 */

get_header();
?>
<div class="bm-wrap bm-layout">
    <div class="bm-content">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('bm-single'); ?>>
                <header class="bm-page-head">
                    <div class="bm-card-meta"><span><?php echo esc_html(get_the_date()); ?></span><span><?php the_author(); ?></span></div>
                    <h1><?php the_title(); ?></h1>
                    <?php if (has_category()) : ?><div class="bm-page-sub"><?php the_category('، '); ?></div><?php endif; ?>
                </header>
                <?php if (has_post_thumbnail()) : ?>
                    <figure class="bm-single-cover"><?php the_post_thumbnail('large'); ?></figure>
                <?php endif; ?>
                <div class="bm-prose"><?php the_content(); ?></div>

                <div class="bm-single-nav">
                    <div><?php previous_post_link('%link', '← %title'); ?></div>
                    <div><?php next_post_link('%link', '%title →'); ?></div>
                </div>
            </article>
            <?php
            if (comments_open() || get_comments_number()) {
                comments_template();
            }
            ?>
        <?php endwhile; ?>
    </div>
    <?php get_sidebar(); ?>
</div>
<?php
get_footer();
