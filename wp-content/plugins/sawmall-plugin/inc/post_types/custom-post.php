<?php

add_action( 'init', 'service_gallery' );
function service_gallery() {
    
    $options = sawmall_WSH()->option();
    $service_name = $options->get('service_name');
    $service_name = ($service_name) ? $service_name : 'Service';
    $service_slug = $options->get('service_slug');
    $service_slug = ($service_slug) ? $service_slug : 'sawmall_service';
    
	$labels = array(
		'name'               => $service_name,
		'singular_name'      => $service_name
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => 
		    array( 
		        'slug' => $service_slug 
		    ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'menu_icon'			 => 'dashicons-hammer',
		'supports'           => array( 'title', 'editor', 'thumbnail')
	);

	register_post_type( 'sawmall_service', $args );
}

add_action( 'init', 'emarat_project' );
function emarat_project() {
    
    $options = sawmall_WSH()->option();
    $project_name = $options->get('project_name');
    $project_name = ($project_name) ? $project_name : 'Project';
    $project_slug = $options->get('project_slug');
    $project_slug = ($project_slug) ? $project_slug : 'sawmall_project';
    
	$labels = array(
		'name'                  => $project_name,
		'singular_name'         => $project_name
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => 
		    array( 
		        'slug' => $project_slug 
		    ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'menu_icon'			 => 'dashicons-portfolio',
		'supports'           => array( 'title', 'editor', 'thumbnail','category','tag')
	);

	register_post_type( 'sawmall_project', $args );
}

add_action( 'init', 'emarat_team' );
function emarat_team() {
    
    $options = sawmall_WSH()->option();
    $team_name = $options->get('team_name');
    $team_name = ($team_name) ? $team_name : 'Team';
    $team_slug = $options->get('team_slug');
    $team_slug = ($team_slug) ? $team_slug : 'sawmall_team';
    
    
	$labels = array(
		'name'                  => $team_name,
		'singular_name'         => $team_name
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => 
		    array( 
		        'slug' => $team_slug
		    ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'menu_icon'			 => 'dashicons-businessman',
		'supports'           => array( 'title', 'thumbnail' , 'editor')
	);

	register_post_type( 'sawmall_team', $args );
}

add_action( 'init', 'testimonial_gallery' );
function testimonial_gallery() {
    
    $options = sawmall_WSH()->option();
    $testimonial_name = $options->get('testimonial_name');
    $testimonial_name = ($testimonial_name) ? $testimonial_name : 'Testimonial';
    $testimonial_slug = $options->get('testimonial_slug');
    $testimonial_slug = ($testimonial_slug) ? $testimonial_slug : 'sawmall_testimonials';
    
    
	$labels = array(
		'name'               => $testimonial_name,
		'singular_name'      => $testimonial_name
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => 
		    array( 
		        'slug' => $testimonial_slug
		    ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'menu_icon'			 => 'dashicons-pressthis',
		'supports'           => array( 'title', 'editor', 'thumbnail')
	);

	register_post_type( 'sawmall_testimonials', $args );
}

add_action( 'init', 'faqs_gallery' );
function faqs_gallery() {
    
    $options = sawmall_WSH()->option();
    $faqs_name = $options->get('faqs_name');
    $faqs_name = ($faqs_name) ? $faqs_name : 'Faqs';
    $faqs_slug = $options->get('faqs_slug');
    $faqs_slug = ($faqs_slug) ? $faqs_slug : 'sawmall_faqs';
    
    
	$labels = array(
		'name'               => $faqs_name,
		'singular_name'      => $faqs_name
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => 
		    array( 
		        'slug' => $faqs_slug
		    ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'menu_icon'			 => 'dashicons-pressthis',
		'supports'           => array( 'title', 'editor', 'thumbnail')
	);

	register_post_type( 'sawmall_faqs', $args );
}

add_action( 'after_setup_theme', 'custom_taxonomy' );
function custom_taxonomy() {
    
	register_taxonomy(
		'project_cat',
		'sawmall_project',
		array(
			'label' => esc_html__( 'Category', 'emarat-core' ),
			'rewrite' => true,
			'hierarchical' => true,
		)
	);
	register_taxonomy(
		'service_cat',
		'sawmall_service',
		array(
			'label' => esc_html__( 'Category', 'emarat-core' ),
			'rewrite' => true,
			'hierarchical' => true,
		)
	);
	register_taxonomy(
		'testimonials_cat',
		'sawmall_testimonials',
		array(
			'label' => esc_html__( 'Category', 'emarat-core' ),
			'rewrite' => true,
			'hierarchical' => true,
		)
	);
	register_taxonomy(
		'team_cat',
		'sawmall_team',
		array(
			'label' => esc_html__( 'Category', 'emarat-core' ),
			'rewrite' => true,
			'hierarchical' => true,
		)
	);
	register_taxonomy(
		'faqs_cat',
		'sawmall_faqs',
		array(
			'label' => esc_html__( 'Category', 'emarat-core' ),
			'rewrite' => true,
			'hierarchical' => true,
		)
	);
}

?>