<?php

require_once get_template_directory() . '/includes/loader.php';

add_action('after_setup_theme', 'sawmall_setup_theme');
add_action('after_setup_theme', 'sawmall_load_default_hooks');


function sawmall_setup_theme()
{
    load_theme_textdomain('sawmall', get_template_directory() . '/languages');

    // Add default posts and comments RSS feed links to head.

    /*
     * Let WordPress manage the document title.
     * By adding theme support, we declare that this theme does not use a
     * hard-coded <title> tag in the document head, and expect WordPress to
     * provide it for us.
     */
    add_theme_support( 'title-tag' );
    add_theme_support( 'custom-header' );
    add_theme_support( 'custom-background' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'woocommerce' );

    /*
     * Enable support for Post Thumbnails on posts and pages.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_theme_support('post', 'page-attributes');


    // Set the default content width.
    $GLOBALS['content_width'] = 525;

    //Register image sizes
    
    add_image_size('sawmall_370x470', 370, 470, true); //'sawmall_370x470 Our Services'
    add_image_size('sawmall_370x370', 370, 370, true); //'sawmall_370x370 Our Services style two'
    add_image_size('sawmall_320x470', 320, 470, true); //'sawmall_320x470 Our Team'
    add_image_size('sawmall_100x100', 100, 100, true); //'sawmall_100x100 Our Testimonials'
    add_image_size('sawmall_470x270', 470, 270, true); //'sawmall_470x270 Latest News '
	add_image_size('sawmall_970x570', 970, 570, true); //'sawmall_970x570 Our Projects V2'
	add_image_size('sawmall_500x330', 500, 330, true); //'sawmall_500x330 Latest News V2'
	add_image_size('sawmall_270x470', 270, 470, true); //'sawmall_270x470 Our Projects V3'
    add_image_size('sawmall_120x120', 120, 120, true); //'sawmall_120x120 Our Testimonials V3'
    add_image_size('sawmall_570x320', 570, 320, true); //'sawmall_570x320 Latest News V3'
    add_image_size('sawmall_1170x380', 1170, 380, true); //'sawmall_1170x380 Blog Classic'
    
    
    
    
    // This theme uses wp_nav_menu() in two locations.
    register_nav_menus(array(
        'main_menu' => esc_html__('Main Menu', 'sawmall'),
        'onepage_menu' => esc_html__('OnePage Menu', 'sawmall'),
        'rtl_page_menu' => esc_html__('RTL Page Menu', 'sawmall'),
        'footer_menu' => esc_html__('Footer Menu', 'sawmall'),
    ));

    /*
     * Switch default core markup for search form, comment form, and comments
     * to output valid HTML5.
     */
    add_theme_support('html5', array(
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    // Add theme support for Custom Logo.
    add_theme_support('custom-logo', array(
        'width'      => 250,
        'height'     => 250,
        'flex-width' => true,
    ));

    // Add theme support for selective refresh for widgets.
    add_theme_support('customize-selective-refresh-widgets');

    /*
     * This theme styles the visual editor to resemble the theme style,
     * specifically font, colors, and column width.
     */
    add_editor_style();
    add_action('admin_init', 'sawmall_admin_init', 2000000);
}

function sawmall_gutenberg_editor_palette_styles()
{
    add_theme_support('editor-color-palette', array(
        array(
            'name' => esc_html__('strong yellow', 'sawmall'),
            'slug' => 'strong-yellow',
            'color' => '#f7bd00',
        ),
        array(
            'name' => esc_html__('strong white', 'sawmall'),
            'slug' => 'strong-white',
            'color' => '#fff',
        ),
        array(
            'name' => esc_html__('light black', 'sawmall'),
            'slug' => 'light-black',
            'color' => '#242424',
        ),
        array(
            'name' => esc_html__('very light gray', 'sawmall'),
            'slug' => 'very-light-gray',
            'color' => '#797979',
        ),
        array(
            'name' => esc_html__('very dark black', 'sawmall'),
            'slug' => 'very-dark-black',
            'color' => '#000000',
        ),
    ));

    add_theme_support('editor-font-sizes', array(
        array(
            'name' => esc_html__('Small', 'sawmall'),
            'size' => 10,
            'slug' => 'small'
        ),
        array(
            'name' => esc_html__('Normal', 'sawmall'),
            'size' => 15,
            'slug' => 'normal'
        ),
        array(
            'name' => esc_html__('Large', 'sawmall'),
            'size' => 24,
            'slug' => 'large'
        ),
        array(
            'name' => esc_html__('Huge', 'sawmall'),
            'size' => 36,
            'slug' => 'huge'
        )
    ));
}
add_action('after_setup_theme', 'sawmall_gutenberg_editor_palette_styles');

/**
 * [sawmall_widgets_init]
 *
 * @param  array $data [description]
 *
 * @return [type]       [description]
 */
function sawmall_widgets_init()
{
    global $wp_registered_sidebars;

    $theme_options = get_theme_mod(SAWMALL_NAME . '_options-mods');

    register_sidebar(array(
        'name'          => esc_html__('Default Sidebar', 'sawmall'),
        'id'            => 'default-sidebar',
        'description'   => esc_html__('Widgets in this area will be shown on the right-hand side.', 'sawmall'),
        'before_widget' => '<div id="%1$s" class="widget sidebar-widget single-sidebar %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<div class="sidebar-title"><h4>',
        'after_title'   => '</h4></div>',
    ));
    register_sidebar(array(
        'name' => esc_html__('Footer Widget', 'sawmall'),
        'id' => 'footer-sidebar',
        'description' => esc_html__('Widgets in this area will be shown in Footer Area.', 'sawmall'),
        'before_widget'=>'<div class="footer-column col-lg-4 col-md-6 col-sm-12"><div id="%1$s" class="footer-widget %2$s">',
        'after_widget'=>'</div></div>',
        'before_title' => '<div class="footer-title"><h4>',
        'after_title' => '</h4></div>'
    ));
    if (class_exists('\Elementor\Plugin')) {
        register_sidebar(array(
        'name' => esc_html__('Footer Widget Two', 'sawmall'),
        'id' => 'footer-sidebar-2',
        'description' => esc_html__('Widgets in this area will be shown in Footer Area.', 'sawmall'),
        'before_widget'=>'<div class="footer-column col-lg-4 col-md-6 col-sm-12"><div id="%1$s" class="footer-widget %2$s">',
        'after_widget'=>'</div></div>',
        'before_title' => '<div class="footer-title"><h4>',
        'after_title' => '</h4></div>'
    ));
	register_sidebar(array(
        'name' => esc_html__('RTL Footer Widget', 'sawmall'),
        'id' => 'footer-sidebar-3',
        'description' => esc_html__('Widgets in this area will be shown in RTL Footer Area.', 'sawmall'),
        'before_widget'=>'<div class="footer-column col-lg-4 col-md-6 col-sm-12"><div id="%1$s" class="footer-widget %2$s">',
        'after_widget'=>'</div></div>',
        'before_title' => '<div class="footer-title"><h4>',
        'after_title' => '</h4></div>'
    ));
    register_sidebar(array(
        'name' => esc_html__('Services Widget', 'sawmall'),
        'id' => 'service-sidebar',
        'description' => esc_html__('Widgets in this area will be shown in Services Area.', 'sawmall'),
        'before_widget'=>'<div id="%1$s" class="service-widget %2$s">',
        'after_widget'=>'</div>',
        'before_title' => '<div class="widget-title"><h2>',
        'after_title' => '</h2></div>'
    ));
	register_sidebar(array(
        'name' => esc_html__('Shop Widget', 'sawmall'),
        'id' => 'shop-sidebar',
        'description' => esc_html__('Widgets in this area will be shown in Shop Area.', 'sawmall'),
        'before_widget'=>'<div id="%1$s" class="widget shop-sidebar sidebar-widget %2$s">',
        'after_widget'=>'</div>',
        'before_title' => '<div class="sidebar-title"><h4>',
        'after_title' => '</h4></div>'
    ));
    }
    register_sidebar(array(
      'name' => esc_html__('Blog Listing', 'sawmall'),
      'id' => 'blog-sidebar',
      'description' => esc_html__('Widgets in this area will be shown on the right-hand side.', 'sawmall'),
      'before_widget'=>'<div id="%1$s" class="widget sidebar-widget %2$s">',
      'after_widget'=>'</div>',
      'before_title' => '<div class="sidebar-title"><h4>',
      'after_title' => '</h4></div>'
    ));
    if (! is_object(sawmall_WSH())) {
        return;
    }

    $sidebars = sawmall_set($theme_options, 'custom_sidebar_name');

    foreach (array_filter((array) $sidebars) as $sidebar) {
        if (sawmall_set($sidebar, 'topcopy')) {
            continue;
        }

        $name = $sidebar;
        if (! $name) {
            continue;
        }
        $slug = str_replace(' ', '_', $name);

        register_sidebar(array(
            'name'          => $name,
            'id'            => sanitize_title($slug),
            'before_widget' => '<div id="%1$s" class="%2$s sidebar-widget ">',
            'after_widget'  => '</div>',
            'before_title'  => '<div class="sidebar-title"><h4>',
            'after_title'   => '</h4></div>',
        ));
    }

    update_option('wp_registered_sidebars', $wp_registered_sidebars);
}

add_action('widgets_init', 'sawmall_widgets_init');

/**
 * [sawmall_admin_init]
 *
 * @param  array $data [description]
 *
 * @return [type]       [description]
 */


function sawmall_admin_init()
{
    remove_action('admin_notices', array( 'ReduxFramework', '_admin_notices' ), 99);
}

/**
 * [sawmall_set description]
 *
 * @param  array $data [description]
 *
 * @return [type]       [description]
 */
if (! function_exists('sawmall_set')) {
    function sawmall_set($var, $key, $def = '')
    {
        //if( ! $var ) return false;

        if (is_object($var) && isset($var->$key)) {
            return $var->$key;
        } elseif (is_array($var) && isset($var[ $key ])) {
            return $var[ $key ];
        } elseif ($def) {
            return $def;
        } else {
            return false;
        }
    }
}
function sawmall_add_editor_styles()
{
    add_editor_style('editor-style.css');
}
add_action('admin_init', 'sawmall_add_editor_styles');

// Add specific CSS class by filter.
$options = sawmall_WSH()->option();
if (sawmall_set($options, 'boxed_wrapper')) {
    add_filter('body_class', function ($classes) {
        $classes[] = 'boxed_wrapper';
        return $classes;
    });
}


function sawmall_admin_style()
{
    wp_enqueue_style('admin-styles', get_template_directory_uri().'/assets/css/admin.css');
    wp_enqueue_media();
    wp_enqueue_script('sawmall-admin-scripts', get_template_directory_uri().'/assets/js/admin.js', array('jquery'), false, true);
    wp_enqueue_script('sawmall-upload-img', get_template_directory_uri() . '/assets/js/img_upload.js', array('jquery'), false, true);
}
add_action('admin_enqueue_scripts', 'sawmall_admin_style');



function sawmall_enqueue_scripts()
{
    $options = sawmall_WSH()->option();
    $custom_color = $options->get('sawmall_custom_color');
    

    if(isset($custom_color) && $custom_color == 'yes') {
        $maincolor = str_replace('#', '',$options->get('main_color_scheme', '#ab7442'));
    } else {
        $maincolor = str_replace('#', '', '#ab7442');
    }

    wp_enqueue_style('sawmall-main-colors', get_template_directory_uri() . '/assets/css/color.php?main_color='.$maincolor);
}

add_action('wp_enqueue_scripts', 'sawmall_enqueue_scripts', 14);

add_filter('doing_it_wrong_trigger_error', function () {return false;}, 10, 0);