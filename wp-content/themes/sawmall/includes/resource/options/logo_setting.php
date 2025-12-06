<?php
return array(
    'title'      => esc_html__('Logo Setting', 'sawmall'),
    'id'         => 'logo_setting',
    'desc'       => '',
    'subsection' => false,
    'icon'       => 'el el-wrench',
    'fields'     => array(
        array(
            'id'       => 'image_favicon',
            'type'     => 'media',
            'url'      => true,
            'title'    => esc_html__('Favicon', 'sawmall'),
            'subtitle' => esc_html__('Insert site favicon image', 'sawmall'),
            'default'  => array( 'url' => get_template_directory_uri() . '/assets/images/favicon.png' ),
        ),
        array(
            'id'       => 'main_logo_title',
            'type'     => 'text',
            'title'    => esc_html__('Logo Title', 'sawmall'),
            'desc'     => esc_html__('Enter logo title show on logo hover', 'sawmall'),
        ),
        //Normal Logo 
		array(
            'id' => 'normal_logo_show',
            'type' => 'switch',
            'title' => esc_html__('Enable Main Logo Image', 'sawmall'),
            'default' => true,
        ),
        array(
            'id'       => 'image_normal_logo',
            'type'     => 'media',
            'url'      => true,
            'title'    => esc_html__('Main Color Logo', 'sawmall'),
            'subtitle' => esc_html__('Upload Main Logo(Display on Dark Backgrounds)', 'sawmall'),
            'required' => array( 'normal_logo_show', '=', true ),
        ),
        array(
            'id'       => 'normal_logo_dimension',
            'type'     => 'dimensions',
            'title'    => esc_html__('Main Color Logo Dimentions', 'sawmall'),
            'subtitle' => esc_html__('Select Main Color Logo Dimentions', 'sawmall'),
            'units'    => array( 'em', 'px', '%' ),
            'default'  => array( 'Width' => '', 'Height' => '' ),
            'required' => array( 'normal_logo_show', '=', true ),
        ),
		//Sticky Logo
        array(
            'id' => 'sticky_logo_show',
            'type' => 'switch',
            'title' => esc_html__('Enable Sticky Logo', 'sawmall'),
            'default' => true,
        ),
        array(
            'id'       => 'image_sticky_logo',
            'type'     => 'media',
            'url'      => true,
            'title'    => esc_html__('Sticky Logo', 'sawmall'),
            'subtitle' => esc_html__('Upload sticky logo', 'sawmall'),
            'required' => array( 'sticky_logo_show', '=', true ),
        ),
        array(
            'id'       => 'sticky_logo_dimension',
            'type'     => 'dimensions',
            'title'    => esc_html__('Sticky Logo Dimentions', 'sawmall'),
            'subtitle' => esc_html__('Select Sticky Logo Dimentions', 'sawmall'),
            'units'    => array( 'em', 'px', '%' ),
            'default'  => array( 'Width' => '', 'Height' => '' ),
            'required' => array( 'sticky_logo_show', '=', true ),
        ),
		array(
            'id'       => 'logo_settings_section_end',
            'type'     => 'section',
            'indent'      => false,
        ),
    ),
);
