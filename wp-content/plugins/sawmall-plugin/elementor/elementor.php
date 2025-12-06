<?php

namespace SAWMALLPLUGIN\Element;

class Elementor
{
    public static $widgets = array(
        //Home Page
        'slider',
		'about_us',
		'services_carousel',
		'funfacts_and_faqs',
		'our_projects',
		'team_grid',
		'our_testimonials',
		'our_clients',
		'latest_news',
		
		//Home Two
		'video_section',
        'call_to_action',
        'feature_projects',
		'pricing_plan',
        'team_carousel',
		'news_grid_view',
		
		//Home Three
		'what_we_do',
        'why_choose_us',
        'our_faqs',
		'projects_tabs',
		'our_experience',
		
		//Inner Pages
        'our_faqs_v2', 
        'faq_form',
        'testimonials_grid',
		'coming_soon',
        'services_grid',
		
        'blog_2_column',
        'contact_us',
        'google_map',
        
        
    );

    public static function init()
    {
        add_action('elementor/init', array( __CLASS__, 'loader' ));
        add_action('elementor/elements/categories_registered', array( __CLASS__, 'register_cats' ));
    }

    public static function loader()
    {
        foreach (self::$widgets as $widget) {
            $file = SAWMALLPLUGIN_PLUGIN_PATH . '/elementor/' . $widget . '.php';
            if (file_exists($file)) {
                require_once $file;
            }

            add_action('elementor/widgets/widgets_registered', array( __CLASS__, 'register' ));
        }
    }

    public static function register($elemntor)
    {
        foreach (self::$widgets as $widget) {
            $class = '\\SAWMALLPLUGIN\\Element\\' . ucwords($widget);

            if (class_exists($class)) {
                $elemntor->register_widget_type(new $class);
            }
        }
    }

    public static function register_cats($elements_manager)
    {
        $elements_manager->add_category(
            'sawmall',
            [
                'title' => esc_html__('Sawmall', 'sawmall'),
                'icon'  => 'fa fa-plug',
            ]
        );
        $elements_manager->add_category(
            'templatepath',
            [
                'title' => esc_html__('Template Path', 'sawmall'),
                'icon'  => 'fa fa-plug',
            ]
        );
    }
}

Elementor::init();
