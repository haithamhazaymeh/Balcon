<?php
/**
 * The Template for displaying all single products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce/Templates
 * @version     1.6.4
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

get_header(); 
$data    = \SAWMALL\Includes\Classes\Common::instance()->data('single')->get();
$options = sawmall_WSH()->option();
$bg = $options->get('product_detail_page_background'); 
if($bg){
    $bg_img = $bg['url'];
}
else {
    $bg_img = get_template_directory_uri() .'/assets/images/background/12.jpg';
}
$shop_layout = $options->get('product_detail_sidebar_layout');
$shop_sidebar = $options->get('product__detail_page_sidebar');
$shop_sidebar = ($shop_sidebar) ? $shop_sidebar : 'shop-sidebar';

if (is_active_sidebar($shop_sidebar)) {
    $shop_layout = ($shop_layout) ? $shop_layout : 'right';
    $col = "sidebar-side col-lg-8 col-sm-12";
} else {
    $shop_layout = ($shop_layout) ? $shop_layout : 'full';
    $col = "col-lg-12 col-md-12 col-sm-12";
}
?>

<?php if (class_exists('\Elementor\Plugin')):?>
    <?php do_action('sawmall_banner', $data); ?>
<?php else:?>
<?php if ($options->get('product_detail_page_banner', true)) : ?>
    <!--Page Title-->
    <section class="page-title" style="background-image:url('<?php echo esc_url($data->get('banner')); ?>')" >
    	<div class="auto-container">
			<div class="clearfix">
				<div class="pull-left">
					<div class="title"><?php echo wp_kses( $data->get( 'text' ), true ); ?></div>
					<?php if($options->get('product_detail_banner_title')) :  ?>
                        <h2><?php echo wp_kses($options->get('product_detail_banner_title'), $allowed_html);?></h2>
                    <?php else : ?>
                        <h2><?php echo wp_title( '' );  ?></2>
                    <?php endif; ?>
				</div>
				<div class="pull-right">
					<ul class="page-breadcrumb">
						<?php echo sawmall_the_breadcrumb(); ?>
					</ul>
				</div>
			</div>
        </div>
    </section>
    <!--End Page Title-->

<?php endif; endif; ?>

<!--Shop Single Section-->
<section class="shop-single-section">
    <div class="auto-container">
        <div class="row clearfix">
            <!-- sidebar area -->
            <?php if ($shop_layout == 'left'): ?>
                <?php if (is_active_sidebar($shop_sidebar)) {  ?>
                    <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                        <aside class="sidebar">
                            <?php dynamic_sidebar($shop_sidebar); ?>
                        </aside>
                    </div>
                <?php } ?>
            <?php endif; ?>


            <div class="<?php echo esc_attr($col);?>">
                <?php while (have_posts()) : the_post(); ?>

                    <?php wc_get_template_part('content', 'single-product'); ?>

                <?php endwhile; // end of the loop.?>

            </div>

            <?php if ($shop_layout == 'right'): ?>
                <?php if (is_active_sidebar($shop_sidebar)) {  ?>
                    <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                        <aside class="sidebar">
                            <?php dynamic_sidebar($shop_sidebar); ?>
                        </aside>
                    </div>
                <?php } ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php get_footer('shop');

/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */