<?php
/**
 * Comments Main File.
 *
 * @package SAWMALL
 * @author  Expert Themes
 * @version 1.0
 */
?>
<?php
if (post_password_required()) {
    return;
}
?>
<?php $count = wp_count_comments(get_the_ID()); ?>

<?php if (have_comments()) : ?>

    <div class="comments-area">

    <div class="group-title">
        <h3><?php esc_html_e('Comments', 'sawmall'); ?></h3>
    </div>

    <?php
        wp_list_comments(array(
            'style'       => 'div',
            'short_ping'  => true,
            'avatar_size' => 100,
            'callback'    => 'sawmall_list_comments',
        ));
    ?>

    <?php if (get_comment_pages_count() > 1 && get_option('page_comments')) : ?>
    <nav class="navigation comment-navigation" role="navigation">
        <h1 class="screen-reader-text section-heading">
            <?php esc_html_e('Comment navigation', 'sawmall'); ?>
        </h1>
        <div class="nav-previous">
            <?php previous_comments_link(esc_html__('&larr; Older Comments', 'sawmall')); ?>
        </div>
        <div class="nav-next">
            <?php next_comments_link(esc_html__('Newer Comments &rarr;', 'sawmall')); ?>
        </div>
    </nav><!-- .comment-navigation -->
    <?php endif; ?>

    <?php if (! comments_open() && get_comments_number()) : ?>
    <p class="no-comments">
        <?php esc_html_e('Comments are closed.', 'sawmall'); ?>
    </p>
    <?php endif; ?>

</div>
<?php endif; ?>

<?php sawmall_comment_form(); ?>
