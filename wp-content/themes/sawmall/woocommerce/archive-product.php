<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 4.2.0
 */

defined('ABSPATH') || exit;
    get_header('shop');
    $options = sawmall_WSH()->option();
    $bg = $options->get('product_page_background');
    if($bg){
        $bg_img = $bg['url'];
    }
    else {
        $bg_img = get_template_directory_uri() .'/assets/images/background/12.jpg';
    }
    $shop_layout = $options->get('product_sidebar_layout');
    $shop_sidebar = $options->get('product_page_sidebar');
    $shop_sidebar = ($shop_sidebar) ? $shop_sidebar : 'shop-sidebar';

    if (is_active_sidebar($shop_sidebar) && ($shop_layout != 'full')) {
        $shop_layout = ($shop_layout) ? $shop_layout : 'full';
        $col = "content-area col-lg-8 col-md-12 col-sm-12 col-xs-12";
    } else {
        $shop_layout = ($shop_layout) ? $shop_layout : 'full';
        $col = "col-lg-12 col-md-12 col-sm-12";
    }
?>

<?php if ($options->get('product_page_banner', true)) : ?>
<!--Page Title-->
<section class="page-title" <?php if ($bg_img) :  ?>style="background-image:url('<?php echo esc_url($bg_img); ?>')" <?php endif; ?>>
    <div class="auto-container">
        <div class="clearfix">
            <div class="pull-left">
                <?php if($options->get('product_banner_title')) :  ?>
                    <h2><?php echo wp_kses($options->get('product_banner_title'), $allowed_html);?></h2>
                <?php else : ?>
                    <h2><?php echo esc_html_e('Shop', 'sawmall');  ?></h2>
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
<?php endif; ?>

<!--Sidebar Page Container-->
<div class="sidebar-page-container">
    <div class="auto-container">
        <div class="row clearfix">
            <!-- sidebar area -->
            <?php if ($shop_layout == 'left'): ?>
                <?php if (is_active_sidebar($shop_sidebar)) { ?>
                    <div class="shop-sidebar col-lg-4 col-md-12 col-sm-12 sidebar-side">
                        <aside class="sidebar">
                            <?php dynamic_sidebar($shop_sidebar); ?>
                        </aside>
                    </div>
                <?php } ?>
            <?php endif; ?>

            <!-- sidebar area -->

            <div class="<?php echo esc_attr($col);?>">
                <div class="our-shop">
                <?php if (apply_filters('woocommerce_show_page_title', true)) : ?>
                    <div class="items-sorting">
                        <div class="row clearfix">
                            <div class="select-column pull-right col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-group">
                                    <?php
                                        /**
                                         * woocommerce_before_shop_loop hook
                                         *
                                         * @hooked woocommerce_result_count - 20
                                         * @hooked woocommerce_catalog_ordering - 30
                                         */
                                        do_action('woocommerce_before_shop_loop');
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif;?>
                <?php
                    /**
                     * woocommerce_before_main_content hook
                     *
                     * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
                     * @hooked woocommerce_breadcrumb - 20
                     */
                    //do_action('woocommerce_before_main_content');
                ?>

                <?php
                    /**
                     * woocommerce_archive_description hook
                     *
                     * @hooked woocommerce_taxonomy_archive_description - 10
                     * @hooked woocommerce_product_archive_description - 10
                     */
                    do_action('woocommerce_archive_description');
                ?>

                <?php if (have_posts()) : ?>

                    <?php woocommerce_product_loop_start(); ?>

                        <?php woocommerce_product_subcategories(); ?>

                        <?php while (have_posts()) : the_post(); ?>

                            <?php wc_get_template_part('content', 'product'); ?>

                        <?php endwhile; // end of the loop.?>

                    <?php woocommerce_product_loop_end(); ?>

                    <?php
                        /**
                         * woocommerce_after_shop_loop hook
                         *
                         * @hooked woocommerce_pagination - 10
                         */
                        do_action('woocommerce_after_shop_loop');
                    ?>

                <?php elseif (! woocommerce_product_subcategories(array( 'before' => woocommerce_product_loop_start(false), 'after' => woocommerce_product_loop_end(false) ))) : ?>

                    <?php wc_get_template('loop/no-products-found.php'); ?>

                <?php endif; ?>

                <?php
                    /**
                     * woocommerce_after_main_content hook
                     *
                     * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
                     */
                    //do_action('woocommerce_after_main_content');
                ?>

                </div>
            </div>

            <!-- sidebar area -->
            <?php if ($shop_layout == 'right'): ?>
                <?php if (is_active_sidebar($shop_sidebar)) {
                    ?>
                    <div class="shop-sidebar col-lg-4 col-md-12 col-sm-12 sidebar-side">
                        <aside class="sidebar">
                            <?php dynamic_sidebar($shop_sidebar); ?>
                        </aside>
                    </div>
                <?php
                } ?>
            <?php endif; ?>
            <!--Sidebar-->

        </div>
    </div>
</div>    

<?php
get_footer( 'shop' );