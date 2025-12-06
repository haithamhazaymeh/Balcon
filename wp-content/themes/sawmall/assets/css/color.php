<?php


/** Set ABSPATH for execution */
define('ABSPATH', dirname(dirname(__FILE__)) . '/');
define('WPINC', 'wp-includes');


/**
 * @ignore
 */
function add_filter()
{
}

/**
 * @ignore
 */
function esc_attr($str)
{
    return $str;
}

/**
 * @ignore
 */
function apply_filters()
{
}

/**
 * @ignore
 */
function get_option()
{
}

/**
 * @ignore
 */
function is_lighttpd_before_150()
{
}

/**
 * @ignore
 */
function add_action()
{
}

/**
 * @ignore
 */
function did_action()
{
}

/**
 * @ignore
 */
function do_action_ref_array()
{
}

/**
 * @ignore
 */
function get_bloginfo()
{
}

/**
 * @ignore
 */
function is_admin()
{
    return true;
}

/**
 * @ignore
 */
function site_url()
{
}

/**
 * @ignore
 */
function admin_url()
{
}

/**
 * @ignore
 */
function home_url()
{
}

/**
 * @ignore
 */
function includes_url()
{
}

/**
 * @ignore
 */
function wp_guess_url()
{
}

if (! function_exists('json_encode')) :
/**
 * @ignore
 */
function json_encode()
{
}
endif;



/* Convert hexdec color string to rgb(a) string */

function hex2rgba($color, $opacity = false)
{
    $default = 'rgb(0,0,0)';

    //Return default if no color provided
    if (empty($color)) {
        return $default;
    }

    //Sanitize $color if "#" is provided
    if ($color[0] == '#') {
        $color = substr($color, 1);
    }

    //Check if color has 6 or 3 characters and get values
    if (strlen($color) == 6) {
        $hex = array( $color[0] . $color[1], $color[2] . $color[3], $color[4] . $color[5] );
    } elseif (strlen($color) == 3) {
        $hex = array( $color[0] . $color[0], $color[1] . $color[1], $color[2] . $color[2] );
    } else {
        return $default;
    }

    //Convert hexadec to rgb
    $rgb =  array_map('hexdec', $hex);

    //Check if opacity is set(rgba or rgb)
    if ($opacity) {
        if (abs($opacity) > 1) {
            $opacity = 1.0;
        }
        $output = 'rgba('.implode(",", $rgb).','.$opacity.')';
    } else {
        $output = 'rgb('.implode(",", $rgb).')';
    }

    //Return rgb(a) color string
    return $output;
}
$yellow = $_GET['main_color'];

ob_start(); ?>

@charset "utf-8";
/* Theme Color */

a,
.theme_color,
.featured-section .sec-title .view,
.featured-block .inner-box .image .content-box h3 a:hover,
.team-block-two .inner-box .lower-content h3,
.testimonial-block .inner-box .content-column .author-info .author-name,
.experiance-section .title-column .upper-box .number,
.experiance-section .title-column .upper-box .upper-title,
.main-header .outer-box .cart-box .cart-panel .btns-boxed li a:hover,
.main-header .outer-box .cart-product .inner .cross-icon:hover,
.main-header .outer-box .cart-product .inner h3 a:hover,
.gallery-section .filters li.active,
.gallery-section .filters li:hover,
.featured-section .owl-nav .owl-next,
.team-block-three .inner-box .lower-box h3 a:hover,
.team-block-three .inner-box .lower-box .designation,
.team-block-three .inner-box .image .social-box li a:hover,
.testimonial-section .owl-nav .owl-prev:hover,
.testimonial-section .owl-nav .owl-next:hover,
.services-block-two .inner-box .icon-box,
.services-block-two .inner-box .read-more,
.news-block .inner-box .lower-content h3 a:hover,
.news-block .inner-box .lower-content .read-more,
.main-header.header-style-two .btn-box .quote-btn,
.main-footer .footer-social-box .social-nav li a:hover,
.featured-section .owl-nav .owl-prev,
.social-icon-one li a:hover,
.social-icon-two li a:hover,
.list-style-one li .icon,
.list-style-two li:before,
.list-style-four li:before,
.shop-list li a,
.product-details .basic-details .details-header .rating span,
.project-detail-section .lower-section .contact-box .inner-box .contact-btn,
.project-detail-section .lower-section .contact-box .inner-box .title,
.blog-cat li.active a, .blog-cat li a:hover,
.project-tab .product-tab-btns .p-tab-btn:hover,
.project-tab .product-tab-btns .p-tab-btn.active-btn,
.team-block .inner-box .lower-box h3 a:hover,
.footer-style-two .news-widget .post h4 a:hover,
.team-block .inner-box .image .social-box li a:hover,
.main-header.header-style-three .info-box .icon-box,
.news-block-three .inner-box .lower-content h3 a:hover,
.news-block-three .inner-box .lower-content .read-more,
.time-counter .time-countdown .counter-column .count,
.sidebar .search-box .form-group button,
.sidebar .popular-posts .post a:hover,
.sidebar .popular-posts .post-info,
.social-icon-three li a:hover,
.error-section h1,
.cart-table tbody tr .remove-btn,
.author-box .social-icon li a,
.checkout-page .default-links li a,
.sidebar-page-container .group-title h4,
.contact-page-section .contact-info li .icon,
.shop-item .inner-box .lower-content h6 a:hover,
.sidebar-page-container .comments-area .comment-info .comment-time,
.news-posts .prev-post a:hover, .news-posts .next-post a:hover,
.news-detail .inner-box .lower-content .text blockquote .blockquote-author,
.testimonial-block-three .inner-box .upper-box .rating-outer .rating .fa,
.testimonial-block-two .inner-box .author-info .author-name,
.shop-page .prod-tabs .reviews-container .rev-header .rating,
.testimonial-section-two .carousel-column .inner-column .owl-nav .owl-prev:hover,
.testimonial-section-two .carousel-column .inner-column .owl-nav .owl-next:hover,
.gallery-block .inner-box .image .overlay-box .content h3 a:hover,
.shop-page .prod-tabs .add-review .rating .rate-box:hover,
.shop-page .prod-tabs .add-review .rating .rate-box:focus,
.shop-page .prod-tabs .add-review .rating .rate-box:active,
.main-footer .contact-link li span,
.footer-style-two .contact-link li span,
.footer-style-two .news-widget .post .date,
.news-block-four .inner-box .lower-content h3 a:hover,
.news-block-four .inner-box .lower-content .read-more,
.team-block-two .inner-box .lower-content h3 a, .team-block-two .inner-box .lower-content h3 a:hover,
.team-detail-section .content-column .title,
.team-detail-section .content-column .attorney-contact-info li span,
.widget ul > li > a:hover, .widget ol > li > a:hover, .sidebar .widget_block ul li a:hover, .sidebar .widget_block .wp-block-latest-comments li a:hover,
.author-box .social-icon li a i,
.sidebar-page-container .group-title h3,
.news-posts .arrow,
.woocommerce ul.products li.product:hover .post-content .cart,
.product-categories > li a:hover,
.woocommerce .woocommerce-Price-amount,
.woocommerce ul.product_list_widget li a:not(.remove):hover,
.woocommerce div.product .woocommerce-tabs ul.tabs li:hover a, .woocommerce div.product .woocommerce-tabs ul.tabs li.active a,
.woocommerce .woocommerce-info:before,
.woocommerce .woocommerce-info a
{
    color: #<?php echo esc_attr($yellow); ?>;
}

/*Background Color*/
.btn-style-one,
.btn-style-two:before,
.sec-title .separate:after,
.main-slider .color-two,
.page-breadcrumb,
.cart-table .cart-header,
.page-title h2:after,
.news-section .owl-dots .owl-dot,
.main-footer .footer-title:after,
.footer-style-two .footer-bottom,
.news-section-two .image-layer,
.call-to-action-section-three:before,
.comming-soon .emailed-form .form-group input[type="submit"],
.main-header.header-style-two .main-menu .navigation > li > a:before,
.main-header.header-style-three .main-menu .navigation > li > a:before,
.comming-soon .emailed-form button,
.blog-cat-two li a:hover,
.shop-item .inner-box .image .sale,
.main-footer .newsletter-form .form-group button,
.main-footer .footer-bottom .scroll-to-top:hover,
.testimonial-section .client-thumb-outer .thumb-item .thumb-box,
.gallery-block .inner-box .image .overlay-box .plus-icon,
.main-menu .navigation > li > ul > li > ul > li:hover > a,
.main-menu .navigation > li > ul > li:hover > a,
.footer-style-two .footer-title:before,
.main-header .outer-box .cart-box .cart-panel .btns-boxed li a,
.header-style-one .header-upper .upper-right .header-lower:before,
.main-header .header-upper .upper-right .header-lower,
.footer-style-two .newsletter-form .form-group button,
.main-slider .owl-dots .owl-dot.active,
.services-block .inner-box .lower-box:before,
.fact-counter .column .inner .count-outer:before,
.shop-item .inner-box .image .overlay-box .cart-option li a:hover,
.services-section .owl-dots .owl-dot,
.btn-style-three:before,
.blog-cat li:before,
.brochure-box:hover,
.checkout-btn,
.featured-section .owl-dots .owl-dot.active,
.featured-section .owl-dots .owl-dot:hover,
.services-block-two .inner-box:before,
.team-section .owl-dots .owl-dot.active,
.team-section .owl-dots .owl-dot:hover,
.services-section-two .owl-dots .owl-dot.active,
.services-section-two .owl-dots .owl-dot:hover,
.featured-block .inner-box .image .options .plus-icon,
.testimonial-section-two .form-column .inner-column,
.call-to-action-section-two .btn-column:before,
.testimonial-section-three .owl-nav .owl-prev:hover,
.testimonial-section-three .owl-nav .owl-next:hover,
.business-box .widget-content h3:before,
.sidebar .popular-tags a:hover,
.author-box .social-icon li a:hover,
.shop-item .inner-box .image .overlay-box .cart-option li a,
.styled-pagination li.active a, .styled-pagination li:hover a,
.project-detail-section .lower-section .contact-box .inner-box .contact-btn:hover,
.project-section .owl-nav .owl-prev:hover, .project-section .owl-nav .owl-next:hover,
.testimonial-section-two .carousel-column .client-thumb-outer .thumb-item .thumb-box,
.pricing-tabs .tab-buttons .tab-btn:hover, .pricing-tabs .tab-buttons .tab-btn.active-btn,
.main-header.header-style-two .outer-box .cart-box .cart-box-btn .total-cart,
.main-slider-two .owl-dots .owl-dot.active, .main-slider-two .owl-dots .owl-dot:hover,
.accordion-box .block .acc-btn.active .icon-outer .icon-minus,
.main-slider .owl-dots .owl-dot:hover,
.color-palate .rtl-version.option-box > li,
.color-palate .option-box > li,
.services-block .inner-box .image .overlay-box, .experiance-section .video-column .image .video-box .overlay-box:before,
.search-popup .close-search,
.pagination li a:focus, .pagination li a:hover, .pagination li span:focus, .pagination li span:hover, .pagination li span.current,
.woocommerce ul.products li.product .post-content .cart,
.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .woocommerce #place_order,
.shop-sidebar .widget .widget-title:before,
.page-pagination li span:hover, .page-pagination li a:hover, .page-pagination li a:focus,
.woocommerce div.product div.images .woocommerce-product-gallery__trigger,
.woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt,
.woocommerce div.product .woocommerce-tabs ul.tabs li a:before,
.woocommerce #respond input#submit.disabled, .woocommerce #respond input#submit:disabled, .woocommerce #respond input#submit[disabled]:disabled, .woocommerce a.button.disabled, .woocommerce a.button:disabled, .woocommerce a.button[disabled]:disabled, .woocommerce button.button.disabled, .woocommerce button.button:disabled, .woocommerce button.button[disabled]:disabled, .woocommerce input.button.disabled, .woocommerce input.button:disabled, .woocommerce input.button[disabled]:disabled {
    background-color: #<?php echo esc_attr($yellow); ?>;
}

.default-section .counter-column .inner-column .fact-counter:before{
    background:#<?php echo esc_attr($yellow); ?>;
    background:-webkit-linear-gradient(top,rgba(0,0,0,0),#<?php echo esc_attr($yellow); ?>,rgba(0,0,0,0));
    background:-moz-linear-gradient(top,rgba(0,0,0,0),#<?php echo esc_attr($yellow); ?>,rgba(0,0,0,0));
    background:-ms-linear-gradient(top,rgba(0,0,0,0),#<?php echo esc_attr($yellow); ?>,rgba(0,0,0,0));
    background:-o-linear-gradient(top,rgba(0,0,0,0),#<?php echo esc_attr($yellow); ?>,rgba(0,0,0,0));
}

.default-section .counter-column .inner-column .fact-counter:after{
    background:#<?php echo esc_attr($yellow); ?>;
    background:-webkit-linear-gradient(left,rgba(0,0,0,0),#<?php echo esc_attr($yellow); ?>,rgba(0,0,0,0));
    background:-moz-linear-gradient(left,rgba(0,0,0,0),#<?php echo esc_attr($yellow); ?>,rgba(0,0,0,0));
    background:-ms-linear-gradient(left,rgba(0,0,0,0),#<?php echo esc_attr($yellow); ?>,rgba(0,0,0,0));
    background:-o-linear-gradient(left,rgba(0,0,0,0),#<?php echo esc_attr($yellow); ?>,rgba(0,0,0,0));
}

.color-palate-head, .color-trigger {
    background: #<?php echo esc_attr($yellow); ?> none repeat scroll 0 0;
}

.widget .tagcloud a:hover,
rs-progress-bar{
    background: #<?php echo esc_attr($yellow); ?> !important;
}

/*Border Color*/

.brochure-box:hover,
.btn-style-three:hover,
.social-icon-two li a:hover,
.team-block .inner-box:before,
.author-box .social-icon li a,
.author-box .social-icon li a:hover,
.featured-section .owl-nav .owl-prev,
.featured-section .owl-dots .owl-dot:before,
.featured-section .owl-nav .owl-next,
.testimonial-section .owl-nav .owl-prev:hover,
.testimonial-section .owl-nav .owl-next:hover,
.team-block-two .inner-box:hover::before,
.testimonial-section-three .owl-nav .owl-prev:hover,
.testimonial-section-three .owl-nav .owl-next:hover,
.gallery-block .inner-box .image .overlay-box .plus-icon,
.news-detail .inner-box .lower-content .text blockquote,
.gallery-section .filters li.active, .gallery-section .filters li:hover,
.services-block .inner-box .lower-box,
.main-header.header-style-two .btn-box .quote-btn,
.main-header .outer-box .cart-box .cart-panel .btns-boxed li a,
.main-header .outer-box .cart-box .cart-panel,
.main-header .search-panel input:focus,
.main-header.header-style-three .header-upper,
.main-header .search-panel select:focus,
.blog-cat li.active a, .blog-cat li a:hover,
.main-header .search-box-outer .dropdown-menu,
.main-menu .navigation > li > ul > li > ul,
.sidebar .popular-tags a:hover,
.styled-form input:focus, .styled-form select:focus, .styled-form textarea:focus,
.shop-form input:focus, .shop-form select:focus, .shop-form textarea:focus,
.cart-section .apply-coupon .form-group input[type="text"],
.styled-pagination li.active a, .styled-pagination li:hover a,
.project-detail-section .lower-section .contact-box .inner-box .contact-btn:hover,
.project-detail-section .lower-section .contact-box .inner-box .contact-btn,
.project-section .owl-nav .owl-prev:hover, .project-section .owl-nav .owl-next:hover,
.project-tab .product-tab-btns .p-tab-btn:hover, .project-tab .product-tab-btns .p-tab-btn.active-btn,
.testimonial-section-two .carousel-column .inner-column .owl-nav .owl-prev:hover,
.testimonial-section-two .carousel-column .inner-column .owl-nav .owl-next:hover,
.featured-block .inner-box .image .options .plus-icon,
.main-menu .navigation > li > ul,
.comment-form .form-group input[type="text"]:focus,
.comment-form .form-group input[type="password"]:focus,
.comment-form .form-group input[type="tel"]:focus,
.comment-form .form-group input[type="email"]:focus,
.comment-form .form-group select:focus,
.comment-form .form-group textarea:focus,
.contact-form .form-group input[type="text"]:focus,
.contact-form .form-group input[type="password"]:focus,
.contact-form .form-group input[type="tel"]:focus,
.contact-form .form-group input[type="email"]:focus,
.contact-form .form-group select:focus,
.contact-form .form-group textarea:focus,
.pagination li a:focus, .pagination li a:hover, .pagination li span:focus, .pagination li span:hover, .pagination li span.current,
.page-pagination li span:hover, .page-pagination li a:hover, .page-pagination li a:focus,
.widget .tagcloud a:hover
{
    border-color: #<?php echo esc_attr($yellow); ?>;
}

.woocommerce .woocommerce-error, .woocommerce .woocommerce-info, .woocommerce .woocommerce-message {
    border-top: 2px solid #<?php echo esc_attr($yellow); ?>;
}

/*RGBA Color Light*/


.instagram-widget .post-thumb .overlay-box,
.sidebar .popular-posts .post .post-thumb .overlay-box,
.team-block-two .inner-box .image .social-nav:before{
    background-color:#<?php echo esc_attr($yellow); ?>;
}

/*RGBA Color Dark*/



@media only screen and (max-width: 767px){

    .main-menu .navbar-header .navbar-toggle{
        border-color:#<?php echo esc_attr($yellow); ?>;
    }
    
    .main-menu .navbar-header .navbar-toggle,
    .main-menu .navbar-collapse > .navigation,
    .main-menu .navbar-collapse > .navigation > li > ul,
    .main-menu .navbar-collapse > .navigation > li > ul > li > ul,
    .main-menu .navbar-collapse > .navigation > li > a,
    .main-menu .navbar-collapse > .navigation > li > ul > li > a,
    .main-menu .navbar-collapse > .navigation > li > ul > li > ul > li > a,
    .main-menu .navbar-collapse > .navigation > li > a:hover,
    .main-menu .navbar-collapse > .navigation > li > a:active,
    .main-menu .navbar-collapse > .navigation > li > a:focus,
    .main-menu .navbar-collapse > .navigation > li:hover > a,
    .main-menu .navbar-collapse > .navigation > li > ul > li:hover > a,
    .main-menu .navbar-collapse > .navigation > li > ul > li > ul > li:hover > a,
    .main-menu .navbar-collapse > .navigation > li.current > a,
    .main-menu .navbar-collapse > .navigation > li.current-menu-item > a,
    .header-style-two.inner-header .main-menu .navigation > li > a{
        background-color:#<?php echo esc_attr($yellow); ?>;
    }

}


<?php

$out = ob_get_clean();
$expires_offset = 31536000; // 1 year
header('Content-Type: text/css; charset=UTF-8');
header('Expires: ' . gmdate("D, d M Y H:i:s", time() + $expires_offset) . ' GMT');
header("Cache-Control: public, max-age=$expires_offset");
header('Vary: Accept-Encoding'); // Handle proxies
header('Content-Encoding: gzip');

echo gzencode($out);
exit;
