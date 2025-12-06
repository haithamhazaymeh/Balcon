<?php

/**
 * Blog Content Template
 *
 * @package    WordPress
 * @subpackage SAWMALL
 * @author     Theme Kalia
 * @version    1.0
 */

if (class_exists('Sawmall_Resizer')) {
    $img_obj = new Sawmall_Resizer();
} else {
    $img_obj = array();
}

$options = sawmall_WSH()->option();

$allowed_tags = wp_kses_allowed_html('post');
?>

<!-- News Block -->
<div <?php post_class(); ?>>
    
    <!-- News Block -->
    <div class="news-block-three">
        <div class="inner-box">
            <?php if(has_post_thumbnail()): ?>
            <div class="image">
                <a href="<?php echo esc_url(the_permalink(get_the_id())); ?>"><?php the_post_thumbnail('full'); ?></a>
            </div>
            <?php endif; ?>
            <div class="lower-content">
                <?php if(! $options->get( 'blog_post_author' ) || ! $options->get( 'blog_post_date' ) || ! $options->get( 'blog_post_comments' )): ?>
                <ul class="post-meta">
                    <?php if(! $options->get( 'blog_post_author' ) ):?><li><span class="fa fa-user"></span> &nbsp; <?php the_author(); ?></li><?php endif; ?>
                    <?php if(! $options->get( 'blog_post_date' ) ):?><li><span class="fa fa-calendar"></span> &nbsp; <?php echo get_the_date(); ?></li><?php endif; ?>
                    <?php if(! $options->get( 'blog_post_comments' ) ):?><li><span class="fa fa-comments"></span> &nbsp; <?php comments_number( wp_kses(__('Comments 0' , 'sawmall'), $allowed_tags), wp_kses(__('Comment 1' , 'sawmall'), $allowed_tags), wp_kses(__('Comments %' , 'sawmall'), $allowed_tags)); ?></li><?php endif; ?>
                </ul>
                <?php endif; ?>
                <h3><a href="<?php echo esc_url(the_permalink(get_the_id())); ?>"><?php the_title(); ?></a></h3>
                <div class="text"><?php the_excerpt(); ?></div>
                <a href="<?php echo esc_url(the_permalink(get_the_id())); ?>" class="read-more"><?php esc_html_e('Read More', 'sawmall'); ?></a>
            </div>
        </div>
    </div>
    
</div>