<?php

namespace SAWMALLPLUGIN\Inc;

use SAWMALLPLUGIN\Inc\Abstracts\Taxonomy;

class Taxonomies extends Taxonomy
{
    public static function init()
    {
        $labels = array(
            'name'              => _x('Project Category', 'wpsawmall'),
            'singular_name'     => _x('Project Category', 'wpsawmall'),
            'search_items'      => __('Search Category', 'wpsawmall'),
            'all_items'         => __('All Categories', 'wpsawmall'),
            'parent_item'       => __('Parent Category', 'wpsawmall'),
            'parent_item_colon' => __('Parent Category:', 'wpsawmall'),
            'edit_item'         => __('Edit Category', 'wpsawmall'),
            'update_item'       => __('Update Category', 'wpsawmall'),
            'add_new_item'      => __('Add New Category', 'wpsawmall'),
            'new_item_name'     => __('New Category Name', 'wpsawmall'),
            'menu_name'         => __('Project Category', 'wpsawmall'),
        );
        $args   = array(
            'hierarchical'       => true,
            'labels'             => $labels,
            'show_ui'            => true,
            'show_admin_column'  => true,
            'query_var'          => true,
            'public'             => true,
            'publicly_queryable' => true,
            'rewrite'            => array( 'slug' => 'project_cat' ),
        );

        register_taxonomy('project_cat', 'sawmall_project', $args);

        //Services Taxonomy Start
        $labels = array(
            'name'              => _x('Service Category', 'wpsawmall'),
            'singular_name'     => _x('Service Category', 'wpsawmall'),
            'search_items'      => __('Search Category', 'wpsawmall'),
            'all_items'         => __('All Categories', 'wpsawmall'),
            'parent_item'       => __('Parent Category', 'wpsawmall'),
            'parent_item_colon' => __('Parent Category:', 'wpsawmall'),
            'edit_item'         => __('Edit Category', 'wpsawmall'),
            'update_item'       => __('Update Category', 'wpsawmall'),
            'add_new_item'      => __('Add New Category', 'wpsawmall'),
            'new_item_name'     => __('New Category Name', 'wpsawmall'),
            'menu_name'         => __('Service Category', 'wpsawmall'),
        );
        $args   = array(
            'hierarchical'       => true,
            'labels'             => $labels,
            'show_ui'            => true,
            'show_admin_column'  => true,
            'query_var'          => true,
            'public'             => true,
            'publicly_queryable' => true,
            'rewrite'            => array( 'slug' => 'service_cat' ),
        );


        register_taxonomy('service_cat', 'sawmall_service', $args);

        //Testimonials Taxonomy Start
        $labels = array(
            'name'              => _x('Testimonials Category', 'wpsawmall'),
            'singular_name'     => _x('Testimonials Category', 'wpsawmall'),
            'search_items'      => __('Search Category', 'wpsawmall'),
            'all_items'         => __('All Categories', 'wpsawmall'),
            'parent_item'       => __('Parent Category', 'wpsawmall'),
            'parent_item_colon' => __('Parent Category:', 'wpsawmall'),
            'edit_item'         => __('Edit Category', 'wpsawmall'),
            'update_item'       => __('Update Category', 'wpsawmall'),
            'add_new_item'      => __('Add New Category', 'wpsawmall'),
            'new_item_name'     => __('New Category Name', 'wpsawmall'),
            'menu_name'         => __('Testimonials Category', 'wpsawmall'),
        );
        $args   = array(
            'hierarchical'       => true,
            'labels'             => $labels,
            'show_ui'            => true,
            'show_admin_column'  => true,
            'query_var'          => true,
            'public'             => true,
            'publicly_queryable' => true,
            'rewrite'            => array( 'slug' => 'testimonials_cat' ),
        );


        register_taxonomy('testimonials_cat', 'sawmall_testimonials', $args);


        //Team Taxonomy Start
        $labels = array(
            'name'              => _x('Team Category', 'wpsawmall'),
            'singular_name'     => _x('Team Category', 'wpsawmall'),
            'search_items'      => __('Search Category', 'wpsawmall'),
            'all_items'         => __('All Categories', 'wpsawmall'),
            'parent_item'       => __('Parent Category', 'wpsawmall'),
            'parent_item_colon' => __('Parent Category:', 'wpsawmall'),
            'edit_item'         => __('Edit Category', 'wpsawmall'),
            'update_item'       => __('Update Category', 'wpsawmall'),
            'add_new_item'      => __('Add New Category', 'wpsawmall'),
            'new_item_name'     => __('New Category Name', 'wpsawmall'),
            'menu_name'         => __('Team Category', 'wpsawmall'),
        );
        $args   = array(
            'hierarchical'       => true,
            'labels'             => $labels,
            'show_ui'            => true,
            'show_admin_column'  => true,
            'query_var'          => true,
            'public'             => true,
            'publicly_queryable' => true,
            'rewrite'            => array( 'slug' => 'team_cat' ),
        );


        register_taxonomy('team_cat', 'sawmall_team', $args);

        //Faqs Taxonomy Start
        $labels = array(
            'name'              => _x('Faqs Category', 'wpsawmall'),
            'singular_name'     => _x('Faq Category', 'wpsawmall'),
            'search_items'      => __('Search Category', 'wpsawmall'),
            'all_items'         => __('All Categories', 'wpsawmall'),
            'parent_item'       => __('Parent Category', 'wpsawmall'),
            'parent_item_colon' => __('Parent Category:', 'wpsawmall'),
            'edit_item'         => __('Edit Category', 'wpsawmall'),
            'update_item'       => __('Update Category', 'wpsawmall'),
            'add_new_item'      => __('Add New Category', 'wpsawmall'),
            'new_item_name'     => __('New Category Name', 'wpsawmall'),
            'menu_name'         => __('Faq Category', 'wpsawmall'),
        );
        $args   = array(
            'hierarchical'       => true,
            'labels'             => $labels,
            'show_ui'            => true,
            'show_admin_column'  => true,
            'query_var'          => true,
            'public'             => true,
            'publicly_queryable' => true,
            'rewrite'            => array( 'slug' => 'faqs_cat' ),
        );


        register_taxonomy('faqs_cat', 'sawmall_faqs', $args);
    }
}
