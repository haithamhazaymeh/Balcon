<?php
/**
 * Tag Main File.
 *
 * @package SAWMALL
 * @author  Expert Themes
 * @version 1.0
 */

get_header();
global $wp_query;
$data  = \SAWMALL\Includes\Classes\Common::instance()->data('search')->get();
$layout = $data->get('layout');
$sidebar = $data->get('sidebar');
$layout = ($layout) ? $layout : 'right';
$sidebar = ($sidebar) ? $sidebar : 'default-sidebar';
if (is_active_sidebar($sidebar)) {
    $layout = 'right';
} else {
    $layout = 'full';
}
$class = (!$layout || $layout == 'full') ? 'col-xs-12 col-sm-12 col-md-12' : 'col-lg-8 col-md-12 col-sm-12';
if (class_exists('\Elementor\Plugin') and $data->get('tpl-type') == 'e' and $data->get('tpl-elementor')) {
    echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display($data->get('tpl-elementor'));
} else {
    ?>

    <?php if (class_exists('\Elementor\Plugin')):?>
        <?php do_action('sawmall_banner', $data); ?>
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
    <?php endif; ?>

    <!--Sidebar Page Container-->
    <div class="sidebar-page-container">
        <div class="auto-container">
            <div class="row clearfix">
                <?php
                        if ($data->get('layout') == 'left') {
                            do_action('sawmall_sidebar', $data);
                        } ?>
                <div class="content-side <?php echo esc_attr($class); ?>">
                    
                    <div class="blog-classic">
                        <?php if (have_posts()) : ?>
                        <div class="thm-unit-test">
                            
                            <?php
                                while (have_posts()) :
                                    the_post();
    sawmall_template_load('templates/blog/blog.php', compact('data'));
    endwhile;
    wp_reset_postdata(); ?>
                        </div>

                        <!--Pagination-->
                        <div class="styled-pagination text-center clearfix">
                            <?php sawmall_the_pagination($wp_query->max_num_pages); ?>
                        </div>

                        <?php else : ?>
                            <div class="search-notfound">
                                <h4>
                                    <?php printf(esc_html__('No result found for "%s"', 'sawmall'), get_search_query()); ?>
                                </h4>
                                <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'sawmall'); ?></p>
                                <div class="sidebar-side">
                                    <div class="sidebar">
                                        <?php get_search_form() ?>
                                    </div>
                                </div>
                            </div>

                        <?php endif; ?>
                    </div>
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
