<?php
/**
 * Default Template Main File.
 *
 * @package SAWMALL
 * @author  Expert Themes
 * @version 1.0
 */

get_header();
$data  = \SAWMALL\Includes\Classes\Common::instance()->data('single')->get();
$layout = $data->get( 'layout' );
$sidebar = $data->get( 'sidebar' );
if (is_active_sidebar( $sidebar )) {$layout = 'right';} else{$layout = 'full';}
$class = ( !$layout || $layout == 'full' ) ? 'col-xs-12 col-sm-12 col-md-12' : 'col-xs-12 col-sm-12 col-md-12 col-lg-8';
?>

<?php if (class_exists('\Elementor\Plugin')):?>
    <?php do_action('sawmall_banner', $data);?>
<?php else:?>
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
<?php endif;?>

<!--Sidebar Page Container-->
<div class="sidebar-page-container">
    <div class="auto-container">
        <div class="row clearfix">

            <?php
            if ($data->get('layout') == 'left') {
                do_action('sawmall_sidebar', $data);
            }
            ?>
            <div class="content-side blog-details-content <?php echo esc_attr($class); ?>">
                <div class="thm-unit-test">
                    <div class="blog-classic text">
                        <?php while (have_posts()): the_post(); ?>
                            <?php the_content(); ?>
                        <?php endwhile; ?>
                    </div>

                    <div class="clearfix"></div>
                    <?php
                    $defaults = array(
                        'before' => '<div class="paginate-links">' . esc_html__('Pages:', 'sawmall'),
                        'after'  => '</div>',

                    );
                    wp_link_pages($defaults);
                    ?>
                    <?php comments_template() ?>
                </div>
            </div>
            <?php
            if ($layout == 'right') {
                $data->set('sidebar', 'default-sidebar');
                do_action('sawmall_sidebar', $data);
            }
            ?>

        </div>
    </div>
</div><!-- blog section with pagination -->
<?php get_footer(); ?>
