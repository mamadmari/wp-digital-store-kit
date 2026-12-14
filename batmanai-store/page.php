<?php
/**
 * قالب تک‌برگه.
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
                    <h1><?php the_title(); ?></h1>
                </header>
                <div class="bm-prose"><?php the_content(); ?></div>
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
