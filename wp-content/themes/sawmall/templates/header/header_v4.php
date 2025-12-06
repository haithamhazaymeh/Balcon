<?php
$options = sawmall_WSH()->option();
$allowed_html = wp_kses_allowed_html('post');

$image_logo = $options->get('image_normal_logo');
$image_logo = ($image_logo) ? $image_logo : get_template_directory_uri() . '/assets/images/logo.png';
$logo_dimension = $options->get('normal_logo_dimension');

$logo_title = $options->get('main_logo_title');
$logo_title = ($logo_title) ? $logo_title : 'Sawmall';

$sticky_logo = $options->get('image_sticky_logo');
$sticky_logo_dimension = $options->get('sticky_logo_dimension');
$sticky_logo = ($sticky_logo) ? $sticky_logo : get_template_directory_uri() . '/assets/images/logo-small.png';

$sticky    = $options->get('disable_sticky_menus');

$logo_type = '';
$logo_text = '';
$logo_typography = '';
?>

<div class="page-wrapper">
    <?php if($options->get('theme_preloader')):?>
    <!-- preloader -->
    <div class="preloader"></div>
    <!-- preloader end -->
    <?php endif; ?>

    <!-- Main Header-->
    <header class="main-header header-style-one">
        <?php if ($options->get('welcome_text_v4')): ?>
        <div class="header-top-one">
            <div class="auto-container">
                <div class="text"><?php echo wp_kses($options->get('welcome_text_v4'), $allowed_html);?></div>
            </div>
        </div>
        <?php endif; ?>
        <!--Header-Upper-->
        <div class="header-upper">
            <div class="auto-container">
                <div class="clearfix">
                    
                    <div class="pull-left logo-box">
                        <div class="logo"><?php echo sawmall_logo($logo_type, $image_logo, $logo_dimension, $logo_text, $logo_typography, $logo_title); ?></div>
                    </div>
                    
                    <div class="pull-right upper-right">
                        <div class="info-outer clearfix">
                            <?php if ($options->get('working_hours_v4')): ?>
                            <!--Info Box-->
                            <div class="upper-column info-box">
                                <div class="icon-box"><span class="flaticon-24-hours-2"></span></div>
                                <ul>
                                    <li><?php echo wp_kses($options->get('working_hours_v4'), $allowed_html);?></li>
                                </ul>
                            </div>
                            <?php endif; ?>
                            <?php if ($options->get('phone_and_email_v4')): ?>
                            <!--Info Box-->
                            <div class="upper-column info-box">
                                <div class="icon-box"><span class="flaticon-call"></span></div>
                                <ul>
                                    <li><?php echo wp_kses($options->get('phone_and_email_v4'), $allowed_html);?></li>
                                </ul>
                            </div>
                            <?php endif; ?>
                            <?php if ($options->get('address_v4')): ?>
                            <!--Info Box-->
                            <div class="upper-column info-box">
                                <div class="icon-box"><span class="flaticon-placeholder-4"></span></div>
                                <ul>
                                    <li><?php echo wp_kses($options->get('address_v4'), $allowed_html);?></li>
                                </ul>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!--Header Lower-->
                        <div class="header-lower clearfix">
                            
                            <div class="nav-outer clearfix">
                                <!--Mobile Navigation Toggler-->
                                <div class="mobile-nav-toggler"><span class="icon flaticon-menu"></span></div>
                                <!-- Main Menu -->
                                <nav class="main-menu navbar-expand-md">
                                    <div class="navbar-header">
                                        <!-- Toggle Button -->    	
                                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                            <span class="icon-bar"></span>
                                            <span class="icon-bar"></span>
                                            <span class="icon-bar"></span>
                                        </button>
                                    </div>
                                    
                                    <div class="navbar-collapse collapse clearfix" id="navbarSupportedContent">
                                        <ul class="navigation scroll-nav clearfix">
                                            <?php wp_nav_menu(array( 'theme_location' => 'onepage_menu', 'container_id' => 'navbar-collapse-1',
    											'container_class'=>'navbar-collapse collapse navbar-right',
    											'menu_class'=>'nav navbar-nav',
    											'fallback_cb'=>false,
    											'items_wrap' => '%3$s',
    											'container'=>false,
    											'depth'=>'3',
    											'walker'=> new Bootstrap_walker()
    										)); ?> 
                                        </ul>
                                    </div>
                                </nav>
                                
                                <!-- Main Menu End-->
                                <div class="outer-box clearfix">
                                	<?php if ($options->get('show_shopping_cart_icon_v4')):?>
                                    <?php if( function_exists( 'WC' ) ): global $woocommerce; ?>
                                    <!-- Cart Box -->
                                    <div class="cart-box">
                                        <div class="dropdown">
                                            <button class="cart-box-btn dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="flaticon-shopping-bag-1"></span><span class="total-cart"><?php echo wp_kses( $woocommerce->cart->cart_contents_count, $allowed_html )?></span></button>
                                            <div class="dropdown-menu pull-right cart-panel">
    
                                                <?php get_template_part('templates/widgets/cart_items'); ?>
    
    											<?php if (WC()->cart->get_cart()): ?>
                                                
                                                <div class="cart-total"><?php esc_html_e('Sub Total: ', 'sawmall'); ?><span><?php echo wp_kses_post($woocommerce->cart->get_cart_total()); ?></span></div>
                                                <ul class="btns-boxed">
                                                    <?php
                                                        $cart_url = wc_get_cart_url();
                                                        if ($cart_url) :
                                                    ?>
                                                    <li><a href="<?php echo esc_url($cart_url); ?>"><?php esc_html_e('View Cart', 'sawmall'); ?></a></li>
                                                    <?php endif; ?>
                                                    <?php
                                                        $checkout_url = wc_get_checkout_url();
                                                        if ($checkout_url) :
                                                    ?>
                                                    <li><a href="<?php echo esc_url($checkout_url); ?>"><?php esc_html_e('Checkout', 'sawmall'); ?></a></li>
                                                    <?php endif; ?>
                                                </ul>
                                                <?php endif; ?>
    
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    <?php endif; ?>
    								                               
                                    <?php if ($options->get('show_search_icon_v4')):?>
                                    <!-- Search Btn -->
                                    <div class="search-box-btn search-box-outer"><span class="icon fa fa-search"></span></div>
                                    <?php endif; ?>
                                    
                                    <?php if ($options->get('show_quote_btn_v4')):?>
                                    <!-- Quote Btn -->
                                    <div class="btn-box">
                                        <a href="<?php echo esc_url($options->get('btn_link_v4'));?>" class="quote-btn theme-btn"><?php echo wp_kses($options->get('btn_title_v4'), $allowed_html);?></a>
                                    </div>
                                    <?php endif; ?> 
                                </div>
                                <div class="side-curve"></div>
                            </div>
                            
                        </div>
                        <!--End Header Lower-->
                        
                    </div>
                    
                </div>
                
            </div>
        </div>
        <!--End Header Upper-->
        
        <?php if ( ! $sticky ) :  ?>
        <!-- Sticky Header  -->
        <div class="sticky-header">
            <div class="auto-container clearfix">
                <!--Logo-->
                <div class="logo pull-left">
                    <?php echo sawmall_logo($logo_type, $sticky_logo, $sticky_logo_dimension, $logo_text, $logo_typography, $logo_title); ?>
                </div>
                <!--Right Col-->
                <div class="pull-right">
                    <!-- Main Menu -->
                    <nav class="main-menu">
                        <!--Keep This Empty / Menu will come through Javascript-->
                    </nav><!-- Main Menu End-->
                    
                    <!-- Main Menu End-->
                    <div class="outer-box clearfix">
                    	<?php if ($options->get('show_shopping_cart_icon_v4')):?>
                        <?php if( function_exists( 'WC' ) ): global $woocommerce; ?>
                        <!-- Cart Box -->
                        <div class="cart-box">
                            <div class="dropdown">
                                <button class="cart-box-btn dropdown-toggle" type="button" id="dropdownMenu2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="flaticon-shopping-bag-1"></span><span class="total-cart"><?php echo wp_kses( $woocommerce->cart->cart_contents_count, $allowed_html )?></span></button>
                                <div class="dropdown-menu pull-right cart-panel">
    
                                    <?php get_template_part('templates/widgets/cart_items'); ?>
    
    								<?php if (WC()->cart->get_cart()): ?>
                                    
                                    <div class="cart-total"><?php esc_html_e('Sub Total: ', 'sawmall'); ?><span><?php echo wp_kses_post($woocommerce->cart->get_cart_total()); ?></span></div>
                                    <ul class="btns-boxed">
                                        <?php
                                            $cart_url = wc_get_cart_url();
                                            if ($cart_url) :
                                        ?>
                                        <li><a href="<?php echo esc_url($cart_url); ?>"><?php esc_html_e('View Cart', 'sawmall'); ?></a></li>
                                        <?php endif; ?>
                                        <?php
                                            $checkout_url = wc_get_checkout_url();
                                            if ($checkout_url) :
                                        ?>
                                        <li><a href="<?php echo esc_url($checkout_url); ?>"><?php esc_html_e('Checkout', 'sawmall'); ?></a></li>
                                        <?php endif; ?>
                                    </ul>
                                    <?php endif; ?>
    
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php if ($options->get('show_search_icon_v4')):?>
                        <!-- Search Btn -->
                        <div class="search-box-btn search-box-outer"><span class="icon fa fa-search"></span></div>
                        <?php endif; ?>  
                    </div>
                    
                </div>
            </div>
        </div><!-- End Sticky Menu -->
    	<?php endif; ?>
        <!-- Mobile Menu  -->
        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><span class="icon flaticon-multiply"></span></div>
            
            <nav class="menu-box">
                <div class="nav-logo"><?php echo sawmall_logo($logo_type, $image_logo, $logo_dimension, $logo_text, $logo_typography, $logo_title); ?></div>
                <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
            </nav>
        </div><!-- End Mobile Menu -->
    
    </header>
    <!-- End Main Header -->
    
    <?php if ($options->get('show_search_icon_v4')):?>
    <!-- Search Popup -->
    <div class="search-popup">
    	<button class="close-search style-two"><span class="flaticon-multiply"></span></button>
    	<button class="close-search"><span class="flaticon-up-arrow-1"></span></button>
    	<?php echo esc_attr(get_template_part('searchform1')); ?>
    </div>
    <!-- End Header Search -->
    <?php endif; ?>
    
