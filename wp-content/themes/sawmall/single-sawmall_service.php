<?php get_header();
    $data    = \SAWMALL\Includes\Classes\Common::instance()->data('single-sawmall_service')->get();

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
    $options = sawmall_WSH()->option();

    do_action('sawmall_banner', $data);
    $allowed_tags = wp_kses_allowed_html('post');
?>

<!--Sidebar Page Container-->
<div class="sidebar-page-container">
	<div class="auto-container">
    	<div class="row clearfix">

            <!-- sidebar area -->
            <?php
            if ($data->get('layout') == 'left') {
                do_action('sawmall_sidebar', $data);
            } ?>

            <?php while (have_posts()) : the_post();
                $service_image = get_post_meta(get_the_id(), 'service_image', true);
            ?>
            <!-- Content Side -->
            <div class="content-side <?php echo esc_attr($class); ?>">
                <div class="service-single">
					<div class="inner-box">

                        <div class="image">
                            <img src="<?php echo esc_url($service_image['url']);?>" alt="<?php esc_attr_e('Awesome Image', 'sawmall'); ?>" />
                        </div>

                        <div class="lower-content">
                            <h2><?php the_title(); ?></h2>
                            <div class="text">
                                <?php the_content(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>

            <!-- sidebar area -->
            <?php
            if ($data->get('layout') == 'right') {
                do_action('sawmall_sidebar', $data);
            } ?>

        </div>
    </div>
</div>

<?php get_footer(); ?>
