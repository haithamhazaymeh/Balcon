<?php
/**
 * Blog Post Main File.
 *
 * @package SAWMALL
 * @author  Expert Themes
 * @version 1.0
 */

get_header();
$data    = \SAWMALL\Includes\Classes\Common::instance()->data('single')->get();
$layout = $data->get('layout');
$sidebar = $data->get('sidebar');
$class = (!$layout || $layout == 'full') ? 'col-xs-12 col-sm-12 col-md-12' : 'col-lg-8 col-md-12 col-sm-12';

$options = sawmall_WSH()->option();

$allowed_tags = wp_kses_allowed_html('post');

if (class_exists('\Elementor\Plugin') && $data->get('tpl-type') == 'e') {
    while (have_posts()) {
        the_post();
        the_content();
    }
} else {
    ?>

<!--Page Title-->
<section class="page-title" style="background-image:url('<?php echo esc_url( $data->get( 'banner' ) ); ?>')">
    <div class="auto-container">
        <div class="clearfix">
            <div class="pull-left">
                <h2><?php if( $data->get( 'title' ) ) echo wp_kses( $data->get( 'title' ), true ); else( wp_title( '' ) ); ?></h2>
            </div>
            <?php if(sawmall_the_breadcrumb()){ ?>
            <div class="pull-right">
                <ul class="page-breadcrumb">
                    <?php echo wp_kses(sawmall_the_breadcrumb(), true); ?>
                </ul>
            </div>
            <?php } ?>
        </div>
    </div>
</section>
<!--End Page Title-->

<!--Sidebar Page Container-->
<div class="sidebar-page-container">
    <div class="auto-container">
        <div class="row clearfix">
            <?php
            	if ($data->get('layout') == 'left') {
                do_action('sawmall_sidebar', $data);
            } ?>
            <div class="content-side <?php echo esc_attr($class); ?>">

                <?php while (have_posts()) : the_post(); ?>

                    <div <?php post_class('blog-post'); ?>>

                        <div class="news-detail">

                            <div class="thm-unit-test">

        						<div class="inner-box">
        							<?php if (has_post_thumbnail()):?>
                                    <div class="image">
        								<?php the_post_thumbnail('sawmall_1170x380'); ?>
        							</div>
                                    <?php endif; ?>
                                    
                                    <div class="lower-content">
                                        <?php if(! $options->get( 'single_post_author' ) ||  !$options->get( 'single_post_date' ) || !$options->get( 'single_post_comments' ) ) :  ?>
                                        <ul class="post-meta">
                                            <?php if(! $options->get( 'single_post_author' ) ):?><li><span class="fa fa-user"></span> &nbsp; <?php the_author(); ?></li><?php endif; ?>
                                            <?php if(! $options->get( 'single_post_date' ) ):?><li><span class="fa fa-calendar"></span> &nbsp; <?php echo get_the_date(); ?></li><?php endif; ?>
                                            <?php if(! $options->get( 'single_post_comments' ) ):?><li><span class="fa fa-comments"></span> &nbsp; <?php comments_number( wp_kses(__('Comments 0' , 'sawmall'), $allowed_tags), wp_kses(__('Comment 1' , 'sawmall'), $allowed_tags), wp_kses(__('Comments %' , 'sawmall'), $allowed_tags)); ?></li><?php endif; ?>
                                        </ul>
                                        <?php endif; ?>
                                        <div class="text">
                                            <?php the_content(); ?>
                                            <div class="clearfix"></div>
                                            <?php wp_link_pages(array('before'=>'<div class="paginate-links">'.esc_html__('Pages: ', 'sawmall'), 'after' => '</div>', 'link_before'=>'<span>', 'link_after'=>'</span>')); ?>
                                        </div>
                                    </div>
                                    <?php if (function_exists('bunch_share_us')):?>
                                    <!--post-share-options-->
                                    <div class="post-share-options clearfix">
                                        <div class="text-right">
                                            <?php echo wp_kses(bunch_share_us(get_the_id(), $post->post_name), true); ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if( $options->get( 'single_post_author_box' ) ):?>
                                    <!-- Author Box -->
                                    <div class="author-box">
                                        <div class="author-inner">
                                            <?php if( $options->get( 'single_post_author' ) ):?>
                                            <div class="thumb">
                                            	<?php if($avatar = get_avatar(get_the_author_meta('ID')) !== FALSE): ?>
													<?php echo get_avatar(get_the_author_meta('ID'), 145); ?>
                                                <?php endif; ?>
                                            </div>
                                            <?php endif; ?>
                                            <h4 class="name"><?php the_author(); ?></h4>
                                            <?php if( $options->get( 'single_post_author_links' ) ):?>
            								<?php $icons = $options->get( 'single_post_author_social_share' );
                                            if ( ! empty( $icons ) ) :
                                            ?>
                                            <ul class="social-icon clearfix">
                                                <?php
            									foreach ( $icons as $h_icon ) :
            									$header_social_icons = json_decode( urldecode( sawmall_set( $h_icon, 'data' ) ) );
            									if ( sawmall_set( $header_social_icons, 'enable' ) == '' ) {
            										continue;
            									}
            									$icon_class = explode( '-', sawmall_set( $header_social_icons, 'icon' ) );
            									?>
            									<li><a href="<?php echo esc_url(sawmall_set( $header_social_icons, 'url' )); ?>" style="background-color:<?php echo esc_attr(sawmall_set( $header_social_icons, 'background' )); ?>; color: <?php echo esc_attr(sawmall_set( $header_social_icons, 'color' )); ?>"><i class="fa <?php echo esc_attr( sawmall_set( $header_social_icons, 'icon' ) ); ?>"></i></a></li>
            									<?php endforeach; ?>
                                            </ul>
                                            <?php endif; endif;?>
                                            <div class="text"><?php the_author_meta( 'description', get_the_author_meta('ID') ); ?></div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if ((get_previous_post()) || (get_next_post())): ?>
                                    <!--New Posts-->
                                    <div class="news-posts">
                                        <div class="clearfix">
                                            <?php $prev_post = get_previous_post(); if (!empty($prev_post)):?>
                                            <div class="pull-left prev-post">
                                                <h4><a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>"><?php echo wp_kses(sawmall_trim(get_the_title($prev_post->ID), 8), true); ?></a></h4>
                                                <a class="arrow" href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>"><span class="fa fa-angle-double-left"></span> <?php esc_html_e('prev article', 'sawmall'); ?></a>
                                            </div>
                                            <?php endif; ?>
                                            <?php $next_post = get_next_post(); if (!empty($next_post)): ?>
                                            <div class="pull-right next-post">
                                                <h4><a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>"><?php echo wp_kses(sawmall_trim(get_the_title($next_post->ID), 8), true); ?></a></h4>
                                                <a class="arrow" href="<?php echo esc_url(get_permalink($next_post->ID)); ?>"><?php esc_html_e('next article', 'sawmall'); ?> <span class="fa fa-angle-double-right"></span></a>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                
                                <!--End Single blog Post-->
                                <?php comments_template(); ?>

                            </div>
							
                            </div>
                        
                        </div>

                    </div>

                <?php endwhile; ?>

            </div>
            <?php
            if ($data->get('layout') == 'right') {
                do_action('sawmall_sidebar', $data);
            } ?>
        </div>
    </div>
</div>
<!--End blog area-->

<?php
}
get_footer();
