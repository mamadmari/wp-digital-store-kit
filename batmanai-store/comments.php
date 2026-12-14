<?php
/**
 * قالب نظرات.
 *
 * @package BatmanAI_Store
 */

if (post_password_required()) {
    return;
}
?>
<section class="bm-comments" id="comments">
    <?php if (have_comments()) : ?>
        <h2 class="bm-h2"><?php echo esc_html(number_format_i18n(get_comments_number())); ?> نظر</h2>
        <ol class="bm-comment-list">
            <?php
            wp_list_comments(array(
                'style'      => 'ol',
                'short_ping' => true,
                'avatar_size' => 48,
            ));
            ?>
        </ol>
        <?php the_comments_pagination(array('prev_text' => 'قبلی', 'next_text' => 'بعدی')); ?>
    <?php endif; ?>

    <?php
    comment_form(array(
        'title_reply'  => 'نظر خود را بنویسید',
        'label_submit' => 'ارسال نظر',
    ));
    ?>
</section>
